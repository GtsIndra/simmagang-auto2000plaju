<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Attendance;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class JuneAttendanceSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::where('role', 'user')->get();

        $dates = [
            '2026-06-01',
            '2026-06-02',
            '2026-06-03',
            '2026-06-04',
            '2026-06-05',
            '2026-06-06',
            '2026-06-08',
        ];

        foreach ($users as $user) {

            foreach ($dates as $date) {

                Attendance::create([
                    'user_id' => $user->id,
                    'tanggal' => $date,
                    'jam_masuk' => '07:55:00',
                    'jam_pulang' => '16:00:00',
                    'status' => 'hadir',
                ]);
            }
        }
    }
}