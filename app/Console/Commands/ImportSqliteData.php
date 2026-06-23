<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

#[Signature('app:import-sqlite-data {--chunk=250 : Number of rows to process per batch}')] 
#[Description('Migrate all data from the old SQLite database to MySQL automatically')]
class ImportSqliteData extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $source = DB::connection('sqlite_old');
        $target = DB::connection('mysql');
        $chunkSize = (int) $this->option('chunk');

        $tables = $source->select("SELECT name FROM sqlite_master WHERE type = 'table' AND name NOT LIKE 'sqlite_%' ORDER BY name");

        if (empty($tables)) {
            $this->warn('Tidak ditemukan tabel pada SQLite lama. Pastikan database lama terhubung dan berisi tabel.');
            return 1;
        }

        $this->info('Ditemukan ' . count($tables) . ' tabel pada SQLite lama. Memulai migrasi...');

        $target->statement('SET FOREIGN_KEY_CHECKS = 0');

        foreach ($tables as $tableRow) {
            $table = $tableRow->name;
            $this->info("\n-- Migrasi tabel: {$table}");

            if (! Schema::connection('mysql')->hasTable($table)) {
                $this->warn("Tabel tujuan '{$table}' tidak ditemukan pada MySQL. Lewati tabel ini.");
                continue;
            }

            $sourceCount = (int) $source->table($table)->count();
            $targetCountBefore = (int) $target->table($table)->count();
            $this->line("Jumlah record sebelum migrasi: sumber={$sourceCount}, tujuan={$targetCountBefore}");

            if ($sourceCount === 0) {
                $this->info('Tidak ada data untuk migrasi.');
                continue;
            }

            $primaryKeyColumns = $this->getSqlitePrimaryKeyColumns($source, $table);
            $inserted = 0;
            $updated = 0;
            $skipped = 0;
            $buffer = [];
            $bufferRowCount = 0;

            foreach ($source->table($table)->cursor() as $row) {
                $rowData = (array) $row;

                if (empty($primaryKeyColumns)) {
                    $buffer[] = $rowData;
                    $bufferRowCount++;

                    if ($bufferRowCount >= $chunkSize) {
                        $insertedRows = $this->insertOrIgnoreBatch($target, $table, $buffer);
                        $inserted += $insertedRows;
                        $skipped += $bufferRowCount - $insertedRows;
                        $buffer = [];
                        $bufferRowCount = 0;
                    }

                    continue;
                }

                $key = [];
                foreach ($primaryKeyColumns as $column) {
                    if (! array_key_exists($column, $rowData)) {
                        $this->warn("Kolom kunci primer '{$column}' tidak ditemukan untuk tabel '{$table}'. Mengabaikan baris ini.");
                        continue 2;
                    }
                    $key[$column] = $rowData[$column];
                }

                $shouldUpdate = $target->table($table)->where($key)->exists();
                $target->table($table)->updateOrInsert($key, $rowData);

                if ($shouldUpdate) {
                    $updated++;
                } else {
                    $inserted++;
                }
            }

            if (! empty($buffer)) {
                $insertedRows = $this->insertOrIgnoreBatch($target, $table, $buffer);
                $inserted += $insertedRows;
                $skipped += $bufferRowCount - $insertedRows;
            }

            $targetCountAfter = (int) $target->table($table)->count();

            $this->line("Hasil migrasi untuk '{$table}': inserted={$inserted}, updated={$updated}, skipped={$skipped}");
            $this->line("Jumlah record setelah migrasi: tujuan={$targetCountAfter}");
        }

        $target->statement('SET FOREIGN_KEY_CHECKS = 1');

        $this->info('\nMigrasi selesai. Pastikan untuk memeriksa hasil dan menjalankan testing data di MySQL.');

        return 0;
    }

    protected function getSqlitePrimaryKeyColumns($connection, string $table): array
    {
        $columns = $connection->select("PRAGMA table_info('{$table}')");
        $primary = [];

        foreach ($columns as $column) {
            if (! empty($column->pk)) {
                $primary[$column->pk] = $column->name;
            }
        }

        ksort($primary);

        return array_values($primary);
    }

    protected function insertOrIgnoreBatch($connection, string $table, array $rows): int
    {
        if (empty($rows)) {
            return 0;
        }

        $inserted = $connection->table($table)->insertOrIgnore($rows);

        return $inserted === false ? 0 : $inserted;
    }
}
