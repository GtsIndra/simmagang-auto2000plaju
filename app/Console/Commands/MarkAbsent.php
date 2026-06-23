<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\Holiday;
use App\Models\Setting;
use Carbon\Carbon;

class MarkAbsent extends Command
{
    protected $signature = 'mark:absent {date? : Date to process (Y-m-d), default today}';

    protected $description = 'Mark users as tidak_hadir when they did not check in/out or request leave on a workday.';

    public function handle()
    {
        $date = $this->argument('date') ? Carbon::parse($this->argument('date'))->format('Y-m-d') : now()->format('Y-m-d');

        $setting = Setting::first();

        // Skip if configured as non-workday
        $now = Carbon::parse($date);
        if ($setting && ! app(\App\Http\Controllers\AttendanceController::class)->isWorkday($setting, $now)) {
            $this->info("{$date} is not a workday or is a holiday. Skipping.");
            return 0;
        }

        $users = User::where('role', '!=', 'admin')->get();
        $created = 0;

        foreach ($users as $user) {
            $hasLeave = LeaveRequest::where('user_id', $user->id)
                ->whereDate('date', $date)
                ->where('status', 'terkirim')
                ->exists();

            if ($hasLeave) {
                continue;
            }

            $attendance = Attendance::where('user_id', $user->id)
                ->where('tanggal', $date)
                ->first();

            if ($attendance) {
                // If already has check-in or check-out, skip
                if ($attendance->jam_masuk || $attendance->jam_pulang) {
                    continue;
                }

                // If record exists but empty, mark as tidak_hadir
                if ($attendance->status !== 'tidak_hadir') {
                    $attendance->status = 'tidak_hadir';
                    $attendance->save();
                    $created++;
                }

                continue;
            }

            // No attendance and no leave -> mark absent
            Attendance::create([
                'user_id' => $user->id,
                'tanggal' => $date,
                'status' => 'tidak_hadir',
            ]);
            $created++;
        }

        $this->info("Marked {$created} users as tidak_hadir for {$date}.");
        return 0;
    }
}
