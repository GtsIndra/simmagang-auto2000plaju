<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Attendance;
use Carbon\Carbon;

class AttendanceSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::where('role', 'user')->get();

        $start = Carbon::create(2026, 3, 1);
        $end = Carbon::create(2026, 5, 31);

        // helper to pick a random time between two HH:MM values
        $randTime = function ($from, $to) {
            $fromSec = Carbon::createFromFormat('H:i', $from)->hour * 3600 + Carbon::createFromFormat('H:i', $from)->minute * 60;
            $toSec = Carbon::createFromFormat('H:i', $to)->hour * 3600 + Carbon::createFromFormat('H:i', $to)->minute * 60;
            $rand = rand($fromSec, $toSec);
            $h = floor($rand / 3600);
            $m = floor(($rand % 3600) / 60);
            $s = rand(0,59);
            return sprintf('%02d:%02d:%02d', $h, $m, $s);
        };

        for ($date = $start->copy(); $date->lte($end); $date->addDay()) {
            if ($date->isSunday()) {
                continue;
            }

            $tanggal = $date->format('Y-m-d');

            foreach ($users as $user) {
                // avoid duplicate
                if (Attendance::where('user_id', $user->id)->where('tanggal', $tanggal)->exists()) {
                    continue;
                }

                // Weighted random status
                $r = rand(1, 100);
                if ($r <= 85) {
                    $status = 'hadir';
                } elseif ($r <= 92) {
                    $status = 'terlambat';
                } elseif ($r <= 96) {
                    $status = 'izin';
                } elseif ($r <= 98) {
                    $status = 'sakit';
                } else {
                    $status = 'tidak_hadir';
                }

                $jam_masuk = null;
                $jam_pulang = null;

                $isSaturday = $date->isSaturday();

                if ($status === 'hadir') {

                    $jam_masuk = $randTime('07:45', '08:00');

                    $jam_pulang = $isSaturday
                        ? $randTime('13:45', '14:15')
                        : $randTime('15:45', '16:15');

                } elseif ($status === 'terlambat') {

                    $jam_masuk = $randTime('08:01', '08:30');

                    $jam_pulang = $isSaturday
                        ? $randTime('13:45', '14:15')
                        : $randTime('15:45', '16:15');
                }

                Attendance::create([
                    'user_id' => $user->id,
                    'tanggal' => $tanggal,
                    'jam_masuk' => $jam_masuk,
                    'jam_pulang' => $jam_pulang,
                    'status' => $status,
                ]);
            }
        }
    }
}