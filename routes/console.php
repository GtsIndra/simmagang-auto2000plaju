<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Models\Attendance;
use App\Models\Setting;
use Carbon\Carbon;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Recalculate attendance status based on jam_masuk and late_limit setting.
Artisan::command('attendance:recalculate', function () {
    $setting = Setting::first();
    $lateLimit = Carbon::parse($setting->late_limit ?? '08:05');

    $attendances = Attendance::whereNotNull('jam_masuk')->get();
    $updated = 0;

    foreach ($attendances as $attendance) {
        $calculatedStatus = Carbon::parse($attendance->jam_masuk)->greaterThan($lateLimit)
            ? 'terlambat'
            : 'hadir';

        if ($attendance->status !== $calculatedStatus) {
            $attendance->status = $calculatedStatus;
            $attendance->save();
            $updated++;
        }
    }

    $this->info("Recalculation finished. {$updated} records updated.");
})->purpose('Recalculate attendance statuses from jam_masuk and settings');
