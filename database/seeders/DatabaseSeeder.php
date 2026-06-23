<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create 3 admin accounts
        $admins = [
            ['name' => 'Indra Wijaya', 'email' => 'indra@auto2000.com'],
            ['name' => 'Luki Raden', 'email' => 'luki@auto2000.com'],
            ['name' => 'Admin Sistem', 'email' => 'admin@auto2000.com'],
        ];

        foreach ($admins as $a) {
            User::updateOrCreate(
                ['email' => $a['email']],
                [
                    'name' => $a['name'],
                    'email' => $a['email'],
                    'password' => bcrypt('password'),
                    'role' => 'admin',
                ]
            );
        }

        // Create 30 peserta magang (users) with Indonesian names and deterministic NIMs
        $names = [
            'Ahmad Fauzi','Budi Santoso','Citra Dewi','Dedi Prasetyo','Eka Putri',
            'Fajar Hidayat','Gita Ramadhani','Hendra Saputra','Ika Nuraini','Joko Susilo',
            'Kiki Aditya','Lia Mariana','Maya Sari','Nadia Putra','Oki Rahman',
            'Putri Handayani','Qori Ramadhan','Rina Suryani','Sandi Wijaya','Tina Marlina',
            'Umar Effendi','Vina Anggraini','Wawan Kurniawan','Xavier Nugroho','Yuniastuti',
            'Zulkifli','Aulia Pratama','Bayu Prakoso','Cahaya Lestari','Dewi Maharani'
        ];

        $startNim = 231410001;

        foreach ($names as $i => $name) {
            $nim = (string) ($startNim + $i);
            $email = $nim . '@binadarma.ac.id';
            $phone = '0812' . str_pad(1000 + $i, 7, '0', STR_PAD_LEFT);

            User::updateOrCreate([
                'email' => $email,
            ], [
                'name' => $name,
                'email' => $email,
                'password' => bcrypt('password'),
                'role' => 'user',
                'nim' => $nim,
                'jurusan' => 'Sistem Informasi',
                'semester' => 6,
                'asal_kampus' => 'Universitas Bina Darma',
                'phone' => $phone,
                'divisi_magang' => 'PTM',
            ]);
        }

        // Seed attendances after users exist
        $this->call([
            AttendanceSeeder::class,
            JuneAttendanceSeeder::class,
        ]);
    }
}
