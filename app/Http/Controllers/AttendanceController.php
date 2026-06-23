<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Models\Setting;
use App\Models\User;
use App\Models\LeaveRequest;
use App\Models\Holiday;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\MonthlyAttendanceExport;
use App\Exports\DailyAttendanceExport;
use App\Exports\WeeklyAttendanceExport;
use App\Exports\UserAttendanceExport;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $setting = Setting::first();
        $today = now()->format('Y-m-d');
        $holiday = Holiday::whereDate('date', $today)->first();
        $isHoliday = (bool) $holiday;
        $activeLeaveRequest = $this->activeLeaveRequestForToday($user);

        $currentMonth = now()->month;
        $currentYear = now()->year;

        $monthlyAttendances = Attendance::where('user_id', $user->id)
            ->whereYear('tanggal', $currentYear)
            ->whereMonth('tanggal', $currentMonth);

        $totalAbsensi = $monthlyAttendances->count();
        $totalHadir = (clone $monthlyAttendances)->where('status', 'hadir')->count();
        $totalTerlambat = (clone $monthlyAttendances)->where('status', 'terlambat')->count();
        $totalTidakHadir = (clone $monthlyAttendances)->whereIn('status', ['tidak_hadir', 'alpha'])->count();
        $totalIzin = LeaveRequest::where('user_id', $user->id)
            ->whereYear('date', $currentYear)
            ->whereMonth('date', $currentMonth)
            ->where('type', 'izin')
            ->count();
        $totalSakit = LeaveRequest::where('user_id', $user->id)
            ->whereYear('date', $currentYear)
            ->whereMonth('date', $currentMonth)
            ->where('type', 'sakit')
            ->count();

        $attendancePercentage = $totalAbsensi > 0
            ? round(($totalHadir / $totalAbsensi) * 100)
            : 0;

        $todayAttendance = Attendance::where('user_id', $user->id)
            ->where('tanggal', $today)
            ->first();

        $todayStatus = 'Belum Absen';
        if ($activeLeaveRequest) {
            $todayStatus = 'Pengajuan ' . ucfirst($activeLeaveRequest->type) . ' Terkirim';
        } elseif ($todayAttendance && ! $todayAttendance->jam_pulang) {
            $todayStatus = 'Sudah Check In';
        } elseif ($todayAttendance && $todayAttendance->jam_pulang) {
            $todayStatus = 'Sudah Check Out';
        }

        $historyQuery = Attendance::where('user_id', $user->id)
            ->orderBy('tanggal', 'desc')
            ->orderBy('jam_masuk', 'desc');

        $recentAttendances = $historyQuery->limit(5)->get();
        $allAttendances = Attendance::where('user_id', $user->id)
            ->orderBy('tanggal', 'desc')
            ->orderBy('jam_masuk', 'desc')
            ->get();

        $showAll = $request->query('show_all') === '1';
        $historyData = $showAll ? $allAttendances : $recentAttendances;

        $formatAttendance = function ($attendance) {
            $attendance->formatted_tanggal = Carbon::parse($attendance->tanggal)->format('d/m/Y');
            $attendance->formatted_jam_masuk = $attendance->jam_masuk ? substr($attendance->jam_masuk, 0, 5) : '-';
            $attendance->formatted_jam_pulang = $attendance->jam_pulang ? substr($attendance->jam_pulang, 0, 5) : '-';
            return $attendance;
        };

        $recentAttendances = $recentAttendances->map($formatAttendance);
        $historyData = $historyData->map($formatAttendance);

        $checkInTime = $setting?->check_in_time
            ? Carbon::parse($setting->check_in_time)->format('H:i')
            : '--:--';
        $lateLimitTime = $setting?->late_limit
            ? Carbon::parse($setting->late_limit)->format('H:i')
            : '--:--';
        $checkOutTime = $setting?->check_out_time
            ? Carbon::parse($setting->check_out_time)->format('H:i')
            : '--:--';

        return view('attendance.index', compact(
            'user',
            'setting',
            'todayAttendance',
            'todayStatus',
            'isHoliday',
            'holiday',
            'totalAbsensi',
            'totalHadir',
            'totalTerlambat',
            'totalTidakHadir',
            'totalIzin',
            'totalSakit',
            'attendancePercentage',
            'checkInTime',
            'lateLimitTime',
            'checkOutTime',
            'recentAttendances',
            'historyData',
            'showAll',
            'activeLeaveRequest'
        ));
    }

    public function dashboard()
    {
        $user = auth()->user();
        $setting = Setting::first();
        $today = now()->format('Y-m-d');
        $holiday = Holiday::whereDate('date', $today)->first();
        $isHoliday = (bool) $holiday;
        $activeLeaveRequest = $this->activeLeaveRequestForToday($user);

        $totalAbsensi = Attendance::where('user_id', $user->id)->count();
        $totalHadir = Attendance::where('user_id', $user->id)
            ->where('status', 'hadir')
            ->count();
        $totalTerlambat = Attendance::where('user_id', $user->id)
            ->where('status', 'terlambat')
            ->count();

        $attendancePercentage = $totalAbsensi > 0
            ? round(($totalHadir / $totalAbsensi) * 100)
            : 0;

        $todayAttendance = Attendance::where('user_id', $user->id)
            ->where('tanggal', $today)
            ->first();

        $todayStatus = 'Belum Absen';
        if ($activeLeaveRequest) {
            $todayStatus = 'Pengajuan ' . ucfirst($activeLeaveRequest->type) . ' Terkirim';
        } elseif ($todayAttendance && ! $todayAttendance->jam_pulang) {
            $todayStatus = 'Sudah Check In';
        } elseif ($todayAttendance && $todayAttendance->jam_pulang) {
            $todayStatus = 'Sudah Check Out';
        }

        $recentAttendances = Attendance::where('user_id', $user->id)
            ->latest('tanggal')
            ->latest('jam_masuk')
            ->take(5)
            ->get()
            ->map(function ($attendance) {
                $attendance->formatted_tanggal = Carbon::parse($attendance->tanggal)->format('d/m/Y');
                $attendance->formatted_jam_masuk = $attendance->jam_masuk ? substr($attendance->jam_masuk, 0, 5) : '-';
                $attendance->formatted_jam_pulang = $attendance->jam_pulang ? substr($attendance->jam_pulang, 0, 5) : '-';
                return $attendance;
            });

        $checkInTime = $setting?->check_in_time
            ? Carbon::parse($setting->check_in_time)->format('H:i')
            : '--:--';
        $lateLimitTime = $setting?->late_limit
            ? Carbon::parse($setting->late_limit)->format('H:i')
            : '--:--';
        $checkOutTime = $setting?->check_out_time
            ? Carbon::parse($setting->check_out_time)->format('H:i')
            : '--:--';

        return view('dashboard', compact(
            'user',
            'setting',
            'totalAbsensi',
            'totalHadir',
            'totalTerlambat',
            'attendancePercentage',
            'todayAttendance',
            'todayStatus',
            'isHoliday',
            'holiday',
            'recentAttendances',
            'checkInTime',
            'lateLimitTime',
            'checkOutTime',
            'activeLeaveRequest'
        ));
    }

    public function checkIn(Request $request)
    {
        if ($activeLeaveRequest = $this->activeLeaveRequestForToday(auth()->user())) {
            return back()->with('error', 'Anda telah mengajukan ' . ucfirst($activeLeaveRequest->type) . ' untuk hari ini sehingga absensi tidak diperlukan.');
        }

        $setting = Setting::first();
        $now = Carbon::now();
        $currentTime = $now->format('H:i');

        if ($setting && $setting->attendance_status !== 'Aktif') {
            return back()->with('error', 'Sistem Presensi sedang dalam maintenance.');
        }

        if ($setting && ! $this->isWorkday($setting, $now)) {
            return back()->with('error', 'Hari ini bukan hari kerja.');
        }

        if ($setting && $setting->max_check_in && $currentTime > substr($setting->max_check_in, 0, 5)) {
            return back()->with('error', 'Sudah melewati batas maksimal check-in.');
        }

        $photoRule = $this->photoValidationEnabled($setting)
            ? 'required|image|mimes:jpg,jpeg,png|max:5120'
            : 'nullable|image|mimes:jpg,jpeg,png|max:5120';

        $request->validate([
            'checkin_photo' => $photoRule,
        ], [
            'checkin_photo.required' => 'Foto kehadiran wajib diisi.',
            'checkin_photo.image' => 'Foto kehadiran harus berupa gambar.',
            'checkin_photo.mimes' => 'Foto kehadiran harus berformat JPG, JPEG, atau PNG.',
            'checkin_photo.max' => 'Ukuran foto kehadiran maksimal 5MB.',
        ]);

        $latitude = $request->input('latitude');
        $longitude = $request->input('longitude');
        $distance = null;

        if ($setting && $setting->gps_validation_enabled) {
            if (! is_numeric($latitude) || ! is_numeric($longitude)) {
                return back()->with('error', 'Harus mengambil lokasi saat ini sebelum melakukan absensi.');
            }

            if (! is_numeric($setting->office_latitude) || ! is_numeric($setting->office_longitude) || ! is_numeric($setting->attendance_radius)) {
                return back()->with('error', 'Pengaturan lokasi kantor belum lengkap. Silakan hubungi admin.');
            }

            $distance = $this->haversineDistance(
                (float) $setting->office_latitude,
                (float) $setting->office_longitude,
                (float) $latitude,
                (float) $longitude
            );

            if ($distance > (float) $setting->attendance_radius) {
                return back()->with('error', "Anda berada di luar area absensi. Jarak Anda " . round($distance) . " meter dari lokasi kantor.");
            }
        }

        $status = 'hadir';
        $lateLimit = Carbon::parse($setting->late_limit ?? '08:05');

        if ($now->greaterThan($lateLimit)) {
            $status = 'terlambat';
        }

        $checkinPhotoPath = null;
        if ($request->hasFile('checkin_photo')) {
            $checkinPhotoPath = $this->storeAttendancePhoto($request->file('checkin_photo'));
            if (!$checkinPhotoPath) {
                return back()->with('error', 'Gagal menyimpan foto check-in.');
            }
        }

        Attendance::create([
            'user_id' => auth()->id(),
            'tanggal' => $now->format('Y-m-d'),
            'jam_masuk' => $now->format('H:i:s'),
            'status' => $status,
            'latitude' => is_numeric($latitude) ? $latitude : null,
            'longitude' => is_numeric($longitude) ? $longitude : null,
            'distance' => is_numeric($distance) ? round($distance) : null,
            'checkin_photo' => $checkinPhotoPath,
        ]);

        return back()->with('success', 'Absensi masuk berhasil dicatat.');
    }

    public function checkOut(Request $request)
    {
        if ($activeLeaveRequest = $this->activeLeaveRequestForToday(auth()->user())) {
            return back()->with('error', 'Anda telah mengajukan ' . ucfirst($activeLeaveRequest->type) . ' untuk hari ini sehingga absensi tidak diperlukan.');
        }

        $setting = Setting::first();
        $now = Carbon::now();
        $currentTime = $now->format('H:i');

        if ($setting && $setting->attendance_status !== 'Aktif') {
            return back()->with('error', 'Sistem Presensi sedang dalam maintenance.');
        }

        if ($setting && ! $this->isWorkday($setting, $now)) {
            return back()->with('error', 'Hari ini bukan hari kerja.');
        }

        if ($setting && $setting->max_check_out && $currentTime > substr($setting->max_check_out, 0, 5)) {
            return back()->with('error', 'Sudah melewati batas maksimal check-out.');
        }

        $photoRule = $this->photoValidationEnabled($setting)
            ? 'required|image|mimes:jpg,jpeg,png|max:5120'
            : 'nullable|image|mimes:jpg,jpeg,png|max:5120';

        $request->validate([
            'checkout_photo' => $photoRule,
        ], [
            'checkout_photo.required' => 'Foto kehadiran wajib diisi.',
            'checkout_photo.image' => 'Foto kehadiran harus berupa gambar.',
            'checkout_photo.mimes' => 'Foto kehadiran harus berformat JPG, JPEG, atau PNG.',
            'checkout_photo.max' => 'Ukuran foto kehadiran maksimal 5MB.',
        ]);

        $attendance = Attendance::where('user_id', auth()->id())
            ->where('tanggal', $now->format('Y-m-d'))
            ->first();

        if ($attendance && ! $attendance->jam_pulang) {
            $checkoutPhotoPath = null;
            if ($request->hasFile('checkout_photo')) {
                $checkoutPhotoPath = $this->storeAttendancePhoto($request->file('checkout_photo'));
                if (!$checkoutPhotoPath) {
                    return back()->with('error', 'Gagal menyimpan foto check-out.');
                }
            }

            $attendance->update([
                'jam_pulang' => $now->format('H:i:s'),
                'checkout_photo' => $checkoutPhotoPath,
            ]);

            return back()->with('success', 'Absensi pulang berhasil dicatat.');
        }

        return back()->with('error', 'Absensi pulang tidak dapat diproses. Pastikan kamu sudah absen masuk hari ini.');
    }

    private function storeAttendancePhoto($file): ?string
    {
        try {
            $validated = ['photo' => $file];
            \Illuminate\Support\Facades\Validator::make(
                $validated,
                ['photo' => 'required|image|mimes:jpg,jpeg,png|max:5120']
            )->validate();

            $filename = 'attendance_' . auth()->id() . '_' . now()->timestamp . '.' . $file->getClientOriginalExtension();
            $path = Storage::disk('public')->putFileAs('attendance', $file, $filename);

            return $path;
        } catch (\Exception $e) {
            Log::error('Attendance photo upload failed: ' . $e->getMessage());
            return null;
        }
    }

    private function photoValidationEnabled(?Setting $setting): bool
    {
        return (bool) ($setting?->photo_validation_enabled ?? true);
    }

    private function haversineDistance(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earthRadius = 6371000; // meter

        $latFrom = deg2rad($lat1);
        $lonFrom = deg2rad($lng1);
        $latTo = deg2rad($lat2);
        $lonTo = deg2rad($lng2);

        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;

        $a = sin($latDelta / 2) * sin($latDelta / 2)
             + cos($latFrom) * cos($latTo)
             * sin($lonDelta / 2) * sin($lonDelta / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }

    public function form(Request $request)
    {
        $user = auth()->user();
        $setting = Setting::first();
        $today = now()->format('Y-m-d');
        $holiday = Holiday::whereDate('date', $today)->first();
        $isHoliday = (bool) $holiday;
        $activeLeaveRequest = $this->activeLeaveRequestForToday($user);

        $todayAttendance = Attendance::where('user_id', $user->id)
            ->where('tanggal', $today)
            ->first();

        $todayStatus = 'Belum Absen';
        if ($activeLeaveRequest) {
            $todayStatus = 'Pengajuan ' . ucfirst($activeLeaveRequest->type) . ' Terkirim';
        } elseif ($todayAttendance && ! $todayAttendance->jam_pulang) {
            $todayStatus = 'Sudah Check In';
        } elseif ($todayAttendance && $todayAttendance->jam_pulang) {
            $todayStatus = 'Sudah Check Out';
        }

        $checkInTime = $setting?->check_in_time
            ? Carbon::parse($setting->check_in_time)->format('H:i')
            : '--:--';
        $lateLimitTime = $setting?->late_limit
            ? Carbon::parse($setting->late_limit)->format('H:i')
            : '--:--';
        $checkOutTime = $setting?->check_out_time
            ? Carbon::parse($setting->check_out_time)->format('H:i')
            : '--:--';

        return view('attendance.form', compact(
            'user',
            'setting',
            'todayAttendance',
            'todayStatus',
            'isHoliday',
            'holiday',
            'checkInTime',
            'lateLimitTime',
            'checkOutTime',
            'activeLeaveRequest'
        ));
    }

    public function leave()
    {
        return view('attendance.leave');
    }

    public function submitLeaveRequest(Request $request)
    {
        $request->validate([
            'type' => ['required', 'in:izin,sakit'],
            'date' => ['required', 'date'],
            'reason' => ['required', 'string', 'max:1000'],
            'proof' => ['nullable', 'file', 'max:10240'],
        ]);
        $proofPath = null;
        if ($request->hasFile('proof')) {
            $proofPath = $request->file('proof')->store('leave_requests', 'public');
        }

        LeaveRequest::create([
            'user_id' => auth()->id(),
            'type' => $request->type,
            'date' => $request->date,
            'reason' => $request->reason,
            'proof_path' => $proofPath,
            'status' => 'terkirim',
        ]);

        return back()->with('success', 'Permohonan izin/sakit berhasil dikirim.');
    }

    public function isWorkday(Setting $setting, Carbon $now): bool
    {
        $workDays = $setting->work_days ?? 'Senin-Sabtu';

        // Weekend check
        if ($workDays === 'Senin-Sabtu') {
            if ($now->isSunday()) {
                return false;
            }
        } else {
            if ($now->isSaturday() || $now->isSunday()) {
                return false;
            }
        }

        // Holiday check
        if (Holiday::whereDate('date', $now->toDateString())->exists()) {
            return false;
        }

        return true;
    }

    private function activeLeaveRequestForToday(User $user): ?LeaveRequest
    {
        return LeaveRequest::where('user_id', $user->id)
            ->whereDate('date', now()->toDateString())
            ->where('status', 'terkirim')
            ->latest('created_at')
            ->first();
    }

    public function admin()
    {
        if(auth()->user()->role != 'admin') {
            abort(403);
        }

        $setting = Setting::first();
        $today = now()->format('Y-m-d');
        $startOfMonth = now()->startOfMonth()->format('Y-m-d');
        $endOfMonth = now()->endOfMonth()->format('Y-m-d');

        $recentAttendances = Attendance::with('user')
            ->latest()
            ->take(5)
            ->get();

        // Prepare formatted fields for recent attendances to avoid using Carbon in Blade
        foreach ($recentAttendances as $a) {
            try {
                $a->formatted_tanggal = Carbon::parse($a->tanggal)->format('d/m/Y');
            } catch (\Throwable $e) {
                $a->formatted_tanggal = $a->tanggal;
            }

            $a->formatted_jam_masuk = $a->jam_masuk ? substr($a->jam_masuk, 0, 5) : '--:--';
        }

        $totalPeserta = User::where('role', '!=', 'admin')->count();

        // Attendance counts for the current month (use start/end computed above)
        $monthlyHadir = Attendance::whereBetween('tanggal', [$startOfMonth, $endOfMonth])
            ->where('status', 'hadir')
            ->count();

        $monthlyTerlambat = Attendance::whereBetween('tanggal', [$startOfMonth, $endOfMonth])
            ->where('status', 'terlambat')
            ->count();

        $monthlyIzin = Attendance::whereBetween('tanggal', [$startOfMonth, $endOfMonth])
            ->where('status', 'izin')
            ->count();

        $monthlySakit = Attendance::whereBetween('tanggal', [$startOfMonth, $endOfMonth])
            ->where('status', 'sakit')
            ->count();

        $monthlyTidakHadir = Attendance::whereBetween('tanggal', [$startOfMonth, $endOfMonth])
            ->whereIn('status', ['tidak_hadir', 'alpha'])
            ->count();

        $monthlyTotal = Attendance::whereBetween('tanggal', [$startOfMonth, $endOfMonth])->count();
        $attendanceToday = Attendance::where('tanggal', $today)->count();

        // Expose monthly values into variables used by the view (keep same names where used)
        $totalAbsensi = $monthlyTotal;
        $totalHadir = $monthlyHadir;
        $totalTerlambat = $monthlyTerlambat;

        // Chart data for current month: Hadir, Terlambat, Izin, Sakit, Tidak Hadir
        $chartData = [
            $monthlyHadir,
            $monthlyTerlambat,
            $monthlyIzin,
            $monthlySakit,
            $monthlyTidakHadir,
        ];

        // Top performer (current month) - user with most 'hadir' in this month
        $topPerformer = User::where('role', '!=', 'admin')
            ->withCount(['attendances as hadir_count' => function($query) use ($startOfMonth, $endOfMonth) {
                $query->where('status', 'hadir')
                    ->whereBetween('tanggal', [$startOfMonth, $endOfMonth]);
            }])
            ->orderByDesc('hadir_count')
            ->first();

        // Most late (current month) - user with most 'terlambat' in this month
        $mostLate = User::where('role', '!=', 'admin')
            ->withCount(['attendances as terlambat_count' => function($query) use ($startOfMonth, $endOfMonth) {
                $query->where('status', 'terlambat')
                    ->whereBetween('tanggal', [$startOfMonth, $endOfMonth]);
            }])
            ->orderByDesc('terlambat_count')
            ->first();
        // Prepare formatted time values for the dashboard view to avoid using Carbon in Blade
        $checkInTime = $setting?->check_in_time
            ? Carbon::parse($setting->check_in_time)->format('H:i')
            : '--:--';

        $lateLimitTime = $setting?->late_limit
            ? Carbon::parse($setting->late_limit)->format('H:i')
            : '--:--';

        $checkOutTime = $setting?->check_out_time
            ? Carbon::parse($setting->check_out_time)->format('H:i')
            : '--:--';

        return view('admin.dashboard', compact(
            'recentAttendances',
            'totalPeserta',
            'totalHadir',
            'totalTerlambat',
            'totalAbsensi',
            'attendanceToday',
            'monthlyHadir',
            'monthlyTerlambat',
            'monthlyIzin',
            'monthlySakit',
            'monthlyTidakHadir',
            'monthlyTotal',
            'topPerformer',
            'mostLate',
            'chartData',
            'setting',
            'checkInTime',
            'lateLimitTime',
            'checkOutTime'
        ));
    }
    public function recalculateAttendanceStatus(Request $request)
    {
        if(auth()->user()->role != 'admin') {
            abort(403);
        }

        $setting = Setting::first();
        $lateLimit = Carbon::parse($setting->late_limit ?? '08:05');

        // Recalculate for any record that has a check-in time (jam_masuk).
        // Do not filter by current status so older records with incorrect
        // values (including izin/alpha) will be corrected when jam_masuk exists.
        $attendances = Attendance::whereNotNull('jam_masuk')
            ->get();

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

        return back()->with('success', "Status absensi lama berhasil diperbarui. {$updated} data diperbarui.");
    }

    public function attendanceData(Request $request)
    {
        if(auth()->user()->role != 'admin') {
            abort(403);
        }

        $users = User::where('role', '!=', 'admin')->orderBy('name')->get();
        $totalAbsensi = Attendance::count();
        $totalHadir = Attendance::where('status', 'hadir')->count();
        $totalTidakHadir = Attendance::where('status', 'tidak_hadir')->count();
        $totalTerlambat = Attendance::where('status', 'terlambat')->count();
        $pesertaAktif = User::where('role', '!=', 'admin')->count();
        $data = $this->integratedAttendanceForAdmin($request);

        return view('admin.attendance', compact('data', 'users', 'totalAbsensi', 'totalHadir', 'totalTerlambat', 'pesertaAktif', 'totalTidakHadir'));
    }

    // User: Riwayat Absensi
    public function attendanceHistory(Request $request)
    {
        $user = auth()->user();
        $data = $this->integratedAttendanceForUser($user, $request);

        $totalHadir = Attendance::where('user_id', $user->id)
            ->where('status', 'hadir')
            ->count();

        $totalTerlambat = Attendance::where('user_id', $user->id)
            ->where('status', 'terlambat')
            ->count();

        $totalTidakHadir = Attendance::where('user_id', $user->id)
            ->whereIn('status', ['tidak_hadir', 'alpha'])
            ->count();

        $totalIzin = LeaveRequest::where('user_id', $user->id)
            ->where('type', 'izin')
            ->count();

        return view('history.attendance.index', compact(
            'data',
            'totalHadir',
            'totalTerlambat',
            'totalTidakHadir',
            'totalIzin'
        ));
    }

    public function attendanceHistoryShow(Attendance $attendance)
    {
        if ($attendance->user_id !== auth()->id()) {
            abort(403);
        }

        // prepare formatted fields
        $attendance->formatted_tanggal = Carbon::parse($attendance->tanggal)->format('d/m/Y');
        $attendance->formatted_jam_masuk = $attendance->jam_masuk ? substr($attendance->jam_masuk, 0, 5) : '-';
        $attendance->formatted_jam_pulang = $attendance->jam_pulang ? substr($attendance->jam_pulang, 0, 5) : '-';

        return view('history.attendance.show', compact('attendance'));
    }

    private function integratedAttendanceForAdmin(Request $request): LengthAwarePaginator|Collection
    {
        $attendanceRows = Attendance::with(['user', 'updatedBy'])->get()->map(function ($attendance) {
            return (object) [
                'source' => 'attendance',
                'id' => $attendance->id,
                'user' => $attendance->user,
                'tanggal' => $attendance->tanggal,
                'status' => $attendance->status,
                'sort_date' => $attendance->tanggal . ' ' . ($attendance->jam_masuk ?? '00:00:00'),
                'model' => $attendance,
            ];
        });

        $requestRows = LeaveRequest::with(['user'])->get()->map(function ($leaveRequest) {
            return (object) [
                'source' => 'leave_request',
                'id' => $leaveRequest->id,
                'user' => $leaveRequest->user,
                'tanggal' => optional($leaveRequest->date)->format('Y-m-d'),
                'status' => $leaveRequest->type,
                'sort_date' => optional($leaveRequest->date)->format('Y-m-d') . ' ' . optional($leaveRequest->created_at)->format('H:i:s'),
                'model' => $leaveRequest,
            ];
        });

        $rows = $attendanceRows->concat($requestRows);

        if ($request->filled('search')) {
            $search = mb_strtolower($request->search);
            $rows = $rows->filter(function ($row) use ($search) {
                return str_contains(mb_strtolower($row->user->name ?? ''), $search)
                    || str_contains(mb_strtolower($row->user->nim ?? ''), $search)
                    || str_contains(mb_strtolower($row->user->email ?? ''), $search);
            });
        }

        if ($request->filled('status')) {
            $rows = $rows->where('status', $request->status);
        }

        $start = $request->filled('start_date') ? $request->start_date : null;
        $end = $request->filled('end_date') ? $request->end_date : null;

        if ($start && $end && $start > $end) {
            [$start, $end] = [$end, $start];
        }

        if ($start) {
            $rows = $rows->filter(fn ($row) => $row->tanggal >= $start);
        }

        if ($end) {
            $rows = $rows->filter(fn ($row) => $row->tanggal <= $end);
        }

        $rows = $rows->sortByDesc('sort_date')->values();

        if ($request->filled('show_all')) {
            return $rows;
        }

        return $this->paginateCollection($rows, 15, $request);
    }

    private function integratedAttendanceForUser(User $user, Request $request): LengthAwarePaginator
    {
        $attendanceRows = Attendance::where('user_id', $user->id)->get()->map(function ($attendance) {
            return (object) [
                'source' => 'attendance',
                'id' => $attendance->id,
                'tanggal' => $attendance->tanggal,
                'formatted_tanggal' => Carbon::parse($attendance->tanggal)->format('d/m/Y'),
                'formatted_jam_masuk' => $attendance->jam_masuk ? substr($attendance->jam_masuk, 0, 5) : '-',
                'formatted_jam_pulang' => $attendance->jam_pulang ? substr($attendance->jam_pulang, 0, 5) : '-',
                'status' => $attendance->status,
                'sort_date' => $attendance->tanggal . ' ' . ($attendance->jam_masuk ?? '00:00:00'),
            ];
        });

        $requestRows = LeaveRequest::where('user_id', $user->id)->get()->map(function ($leaveRequest) {
            $date = optional($leaveRequest->date)->format('Y-m-d');

            return (object) [
                'source' => 'leave_request',
                'id' => $leaveRequest->id,
                'tanggal' => $date,
                'formatted_tanggal' => $leaveRequest->date ? $leaveRequest->date->format('d/m/Y') : '-',
                'formatted_jam_masuk' => '-',
                'formatted_jam_pulang' => '-',
                'status' => $leaveRequest->type,
                'sort_date' => $date . ' ' . optional($leaveRequest->created_at)->format('H:i:s'),
            ];
        });

        $rows = $attendanceRows->concat($requestRows);

        // Filter by search (date substring)
        if ($request->filled('search')) {
            $rows = $rows->filter(fn ($row) => str_contains($row->tanggal ?? '', $request->search));
        }

        // Filter by status (hadir, terlambat, izin, sakit, tidak_hadir/alpha)
        if ($request->filled('status')) {
            $status = $request->status;
            $rows = $rows->filter(fn ($row) => ($row->status ?? '') === $status);
        }

        // Filter by date range
        $start = $request->filled('start_date') ? $request->start_date : null;
        $end = $request->filled('end_date') ? $request->end_date : null;

        if ($start && $end && $start > $end) {
            [$start, $end] = [$end, $start];
        }

        if ($start) {
            $rows = $rows->filter(fn ($row) => ($row->tanggal ?? '') >= $start);
        }

        if ($end) {
            $rows = $rows->filter(fn ($row) => ($row->tanggal ?? '') <= $end);
        }

        $sorted = $rows->sortByDesc('sort_date')->values();

        $perPageParam = $request->query('per_page', '15');
        if (strtolower($perPageParam) === 'all') {
            $perPage = $sorted->count() > 0 ? $sorted->count() : 1;
        } else {
            $perPage = (int) $perPageParam > 0 ? (int) $perPageParam : 15;
        }

        return $this->paginateCollection($sorted, $perPage, $request);
    }

    private function paginateCollection(Collection $items, int $perPage, Request $request): LengthAwarePaginator
    {
        $page = LengthAwarePaginator::resolveCurrentPage();
        $pageItems = $items->slice(($page - 1) * $perPage, $perPage)->values();

        return new LengthAwarePaginator(
            $pageItems,
            $items->count(),
            $perPage,
            $page,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );
    }

    public function showAttendanceDetail(Attendance $attendance)
    {
        if(auth()->user()->role != 'admin') {
            abort(403);
        }

        $attendance->load(['user', 'updatedBy']);

        return response()->json($attendance);
    }

    public function updateAttendance(Request $request, Attendance $attendance)
    {
        if(auth()->user()->role != 'admin') {
            abort(403);
        }

        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'jam_masuk' => ['required', 'date_format:H:i:s'],
            'jam_pulang' => ['nullable', 'date_format:H:i:s'],
            'status' => ['required', 'in:hadir,terlambat,izin,alpha,tidak_hadir'],
            'checkin_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
            'checkout_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
        ]);

        $validated['updated_by'] = auth()->id();

        if ($request->hasFile('checkin_photo')) {
            if ($attendance->checkin_photo) {
                Storage::disk('public')->delete($attendance->checkin_photo);
            }
            $checkinPath = $this->storeAttendancePhoto($request->file('checkin_photo'));
            if ($checkinPath) {
                $validated['checkin_photo'] = $checkinPath;
            }
        }

        if ($request->hasFile('checkout_photo')) {
            if ($attendance->checkout_photo) {
                Storage::disk('public')->delete($attendance->checkout_photo);
            }
            $checkoutPath = $this->storeAttendancePhoto($request->file('checkout_photo'));
            if ($checkoutPath) {
                $validated['checkout_photo'] = $checkoutPath;
            }
        }

        $attendance->update($validated);

        return back()->with('success', 'Data absensi berhasil diperbarui.');
    }

    public function destroyAttendance(Attendance $attendance)
    {
        if(auth()->user()->role != 'admin') {
            abort(403);
        }

        if ($attendance->checkin_photo) {
            Storage::disk('public')->delete($attendance->checkin_photo);
        }

        if ($attendance->checkout_photo) {
            Storage::disk('public')->delete($attendance->checkout_photo);
        }

        $attendance->delete();

        return redirect()->route('admin.attendance')
            ->with('success', 'Data absensi berhasil dihapus.');
    }

    public function userData()
    {
        if(auth()->user()->role != 'admin') {
            abort(403);
        }

        $users = User::orderBy('id', 'asc')->get();

        return view('admin.users', compact('users'));
    }

    public function settings()
    {
        if(auth()->user()->role != 'admin') {
            abort(403);
        }

        $setting = Setting::first();

        return view('admin.settings', compact('setting'));
    }

    public function updateSettings(Request $request)
    {
        if(auth()->user()->role != 'admin') {
            abort(403);
        }


        $data = $request->validate([
            'check_in_time' => ['required', 'date_format:H:i'],
            'check_out_time' => ['required', 'date_format:H:i'],
            'late_limit' => ['required', 'date_format:H:i'],
            'max_check_in' => ['nullable', 'date_format:H:i'],
            'max_check_out' => ['nullable', 'date_format:H:i'],
            'gps_validation_enabled' => ['nullable', 'in:1'],
            'photo_validation_enabled' => ['nullable', 'in:1'],
            'office_latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'office_longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'attendance_radius' => ['nullable', 'numeric', 'min:1'],
            'work_days' => ['required', 'in:Senin-Jumat,Senin-Sabtu'],
            'attendance_status' => ['required', 'in:Aktif,Maintenance'],
            'announcement' => ['nullable', 'string', 'max:500'],
        ]);

        // If admin did not enable the max check-in/out, store as NULL
        $data['max_check_in'] = $request->has('enable_max_check_in') ? $data['max_check_in'] ?? null : null;
        $data['max_check_out'] = $request->has('enable_max_check_out') ? $data['max_check_out'] ?? null : null;
        $data['gps_validation_enabled'] = $request->has('gps_validation_enabled') ? 1 : 0;
        $data['photo_validation_enabled'] = $request->has('photo_validation_enabled') ? 1 : 0;
        $data['office_latitude'] = $request->has('gps_validation_enabled') ? $data['office_latitude'] : null;
        $data['office_longitude'] = $request->has('gps_validation_enabled') ? $data['office_longitude'] : null;
        $data['attendance_radius'] = $request->has('gps_validation_enabled') ? $data['attendance_radius'] : null;

        Setting::updateOrCreate([], $data);

        return redirect()->route('admin.settings')
            ->with('success', 'Pengaturan Presensi berhasil diperbarui.');
    }

    public function report(Request $request)
    {
        if(auth()->user()->role != 'admin') {
            abort(403);
        }

        $startDate = $request->start_date
            ?? now()->startOfMonth()->format('Y-m-d');

        $endDate = $request->end_date
            ?? now()->endOfMonth()->format('Y-m-d');

        $attendanceQuery = Attendance::whereBetween(
            'tanggal',
            [$startDate, $endDate]
        );

        $totalAttendance = $attendanceQuery->count();

        $totalHadir = Attendance::whereBetween(
            'tanggal',
            [$startDate, $endDate]
        )
        ->where('status', 'hadir')
        ->count();

        $totalTerlambat = Attendance::whereBetween(
            'tanggal',
            [$startDate, $endDate]
        )
        ->where('status', 'terlambat')
        ->count();

        $totalIzin = LeaveRequest::whereBetween('date', [$startDate, $endDate])
            ->where('type', 'izin')
            ->count();

        $totalSakit = LeaveRequest::whereBetween('date', [$startDate, $endDate])
            ->where('type', 'sakit')
            ->count();

        $totalTidakHadir = Attendance::whereBetween('tanggal', [$startDate, $endDate])
            ->whereIn('status', ['tidak_hadir', 'alpha'])
            ->count();

        $persentase = $totalAttendance > 0
            ? round(($totalHadir / $totalAttendance) * 100)
            : 0;

        $topPerformer = User::where('role', '!=', 'admin')
            ->withCount([
                'attendances as hadir_count' => function($query) use ($startDate, $endDate) {

                    $query->where('status', 'hadir')
                        ->whereBetween('tanggal', [$startDate, $endDate]);

                }
            ])
            ->orderByDesc('hadir_count')
            ->first();

        // Most absent (alpha / tidak_hadir)
        $mostAbsent = User::where('role', '!=', 'admin')
            ->withCount([
                'attendances as absent_count' => function($query) use ($startDate, $endDate) {
                    $query->whereIn('status', ['tidak_hadir', 'alpha'])
                        ->whereBetween('tanggal', [$startDate, $endDate]);
                }
            ])
            ->orderByDesc('absent_count')
            ->first();

        $topThree = User::where('role', '!=', 'admin')
            ->withCount([
                'attendances as hadir_count' => function($query) use ($startDate, $endDate) {

                    $query->where('status', 'hadir')
                        ->whereBetween('tanggal', [$startDate, $endDate]);

                }
            ])
            ->orderByDesc('hadir_count')
            ->take(3)
            ->get();

        $selectedUser = null;

        if($request->user_id){

            $selectedUser = User::with([
                'attendances'
            ])->find($request->user_id);

        }

        $users = User::where(
            'role',
            '!=',
            'admin'
        )->get();

        // Chart: Hadir, Terlambat, Izin, Sakit, Tidak Hadir
        $chartData = [
            $totalHadir,
            $totalTerlambat,
            $totalIzin,
            $totalSakit,
            $totalTidakHadir
        ];

        return view(
            'admin.report',
            compact(
                'startDate',
                'endDate',
                'totalAttendance',
                'totalHadir',
                'totalTerlambat',
                'persentase',
                'topPerformer',
                'mostAbsent',
                'topThree',
                'users',
                'selectedUser',
                'chartData'
            )
        );
    }

    public function exportMonthlyExcel(Request $request)
    {
        if (auth()->user()->role != 'admin') {
            abort(403);
        }

        $request->validate([
            'month' => ['required', 'integer', 'min:1', 'max:12'],
            'year' => ['required', 'integer', 'min:2000'],
        ]);

        $month = (int) $request->month;
        $year = (int) $request->year;

        $startDate = \Carbon\Carbon::createFromDate($year, $month, 1)->startOfDay();
        $endDate = (clone $startDate)->endOfMonth()->startOfDay();

        $daysInMonth = (int) $startDate->daysInMonth;

        $setting = Setting::first();

        $users = User::where('role', '!=', 'admin')->orderBy('name')->get();

        $headings = array_merge([
            'No',
            'Nama Peserta',
            'NIM'
        ], array_map(fn($d) => (string) $d, range(1, $daysInMonth)), [
            'Total H', 'Total T', 'Total I', 'Total S', 'Total A', 'Persentase Kehadiran'
        ]);

        $rows = [];

        $today = now()->startOfDay();
        foreach ($users as $index => $user) {
            $row = [];
            $row[] = $index + 1;
            $row[] = $user->name;
            $row[] = $user->nim ?? '';

            $totalH = $totalT = $totalI = $totalS = $totalA = 0;
            $workdayCount = 0;

            for ($d = 1; $d <= $daysInMonth; $d++) {
                $dateObj = \Carbon\Carbon::createFromDate($year, $month, $d);
                $date = $dateObj->format('Y-m-d');

                // Holiday or weekend check
                $isHoliday = Holiday::whereDate('date', $date)->exists();
                $isWeekend = false;
                if ($setting?->work_days === 'Senin-Jumat') {
                    $isWeekend = $dateObj->isWeekend();
                } else {
                    $isWeekend = $dateObj->isSunday();
                }

                if ($isHoliday || $isWeekend) {
                    $code = 'L';
                    $row[] = $code;
                    continue;
                }

                $leave = LeaveRequest::where('user_id', $user->id)
                    ->whereDate('date', $date)
                    ->latest('created_at')
                    ->first();

                $attendance = Attendance::where('user_id', $user->id)
                    ->where('tanggal', $date)
                    ->first();

                if ($dateObj->gt($today) && !$leave && !$attendance) {
                    $row[] = '';
                    continue;
                }

                $workdayCount++;

                if ($leave) {
                    if ($leave->type === 'izin') {
                        $code = 'I';
                        $totalI++;
                    } else {
                        $code = 'S';
                        $totalS++;
                    }
                    $row[] = $code;
                    continue;
                }

                if ($attendance) {
                    $s = $attendance->status;
                    if ($s === 'hadir') {
                        $code = 'H';
                        $totalH++;
                    } elseif ($s === 'terlambat') {
                        $code = 'T';
                        $totalT++;
                    } elseif ($s === 'izin') {
                        $code = 'I';
                        $totalI++;
                    } elseif ($s === 'sakit') {
                        $code = 'S';
                        $totalS++;
                    } elseif ($s === 'tidak_hadir' || $s === 'alpha') {
                        $code = 'A';
                        $totalA++;
                    } else {
                        $code = strtoupper(substr($s, 0, 1));
                    }
                    $row[] = $code;
                    continue;
                }

                // Past workday with no attendance and no leave -> Absent
                $code = 'A';
                $totalA++;
                $row[] = $code;
            }

            $row[] = $totalH;
            $row[] = $totalT;
            $row[] = $totalI;
            $row[] = $totalS;
            $row[] = $totalA;

            $percentage = $workdayCount > 0 ? round((($totalH + $totalT) / $workdayCount) * 100, 2) : 0;
            $row[] = $percentage . '%';

            $rows[] = $row;
        }

        // Generate CSV file using native PHP (no external package needed)
       $monthName = \Carbon\Carbon::createFromDate($year, $month, 1)
            ->translatedFormat('F');

        $fileName = 'rekap_absensi_' .
            strtolower($monthName) .
            "_{$year}.xlsx";

        return Excel::download(
            new MonthlyAttendanceExport($headings, $rows),
            $fileName
        );
    }

    public function dailyReport(Request $request)
    {
        if (auth()->user()->role != 'admin') abort(403);

        $date = $request->date ?? now()->format('Y-m-d');

        $users = User::where('role', '!=', 'admin')->orderBy('name')->get();

        $rows = collect();
        $counts = ['H' => 0, 'T' => 0, 'I' => 0, 'S' => 0, 'A' => 0, 'L' => 0];

        foreach ($users as $user) {
            $statusCode = 'A';

            $holiday = Holiday::whereDate('date', $date)->exists();
            $workDaysSetting = Setting::first();
            $isWeekend = false;
            if ($workDaysSetting?->work_days === 'Senin-Jumat') {
                $isWeekend = \Carbon\Carbon::parse($date)->isWeekend();
            } else {
                $isWeekend = \Carbon\Carbon::parse($date)->isSunday();
            }

            if ($holiday || $isWeekend) {
                $statusCode = 'L';
                $counts['L']++;
            } else {
                $leave = LeaveRequest::where('user_id', $user->id)->whereDate('date', $date)->where('status','!=','ditolak')->first();
                if ($leave) {
                    $statusCode = $leave->type === 'izin' ? 'I' : 'S';
                    $counts[$statusCode]++;
                } else {
                    $att = Attendance::where('user_id', $user->id)->where('tanggal', $date)->first();
                    if ($att) {
                        if ($att->status === 'hadir') { $statusCode = 'H'; $counts['H']++; }
                        elseif ($att->status === 'terlambat') { $statusCode = 'T'; $counts['T']++; }
                        elseif ($att->status === 'tidak_hadir' || $att->status === 'alpha') { $statusCode = 'A'; $counts['A']++; }
                        else { $statusCode = strtoupper(substr($att->status,0,1)); }
                    } else {
                        $statusCode = 'A'; $counts['A']++;
                    }
                }
            }

            $rows->push((object)[ 'user' => $user, 'status' => $statusCode ]);
        }

        return view('admin.report-daily', compact('date', 'rows', 'counts'));
    }

    public function exportDailyExcel(Request $request)
    {
        if (auth()->user()->role != 'admin') abort(403);

        $request->validate(['date' => ['required','date']]);
        $date = $request->date;

        $users = User::where('role', '!=', 'admin')->orderBy('name')->get();

        $headings = ['No','Nama Peserta','NIM','Status'];
        $rows = [];
        foreach ($users as $i => $user) {
            $status = 'A';
            $holiday = Holiday::whereDate('date', $date)->exists();
            $isWeekend = \Carbon\Carbon::parse($date)->isWeekend();
            if ($holiday || $isWeekend) $status = 'L';
            else {
                $leave = LeaveRequest::where('user_id',$user->id)->whereDate('date',$date)->where('status','!=','ditolak')->first();
                if ($leave) $status = $leave->type==='izin'?'I':'S';
                else {
                    $att = Attendance::where('user_id',$user->id)->where('tanggal',$date)->first();
                    if ($att) {
                        if ($att->status==='hadir') $status='H';
                        elseif ($att->status==='terlambat') $status='T';
                        elseif ($att->status==='tidak_hadir' || $att->status==='alpha') $status='A';
                        else $status = strtoupper(substr($att->status,0,1));
                    } else $status='A';
                }
            }

            $rows[] = [ $i+1, $user->name, $user->nim ?? '', $status ];
        }

        // Use Maatwebsite Excel to download .xlsx
        $fileName = 'rekap_harian_' . str_replace('-','_',$date) . '.xlsx';
        return Excel::download(new DailyAttendanceExport($headings, $rows), $fileName);
    }

    public function weeklyReport(Request $request)
    {
        if (auth()->user()->role != 'admin') abort(403);

        $start = $request->start_date ?? now()->startOfWeek()->format('Y-m-d');
        $end = $request->end_date ?? now()->endOfWeek()->format('Y-m-d');

        $startDt = \Carbon\Carbon::parse($start);
        $endDt = \Carbon\Carbon::parse($end);
        $period = new \DatePeriod($startDt, new \DateInterval('P1D'), (clone $endDt)->addDay());
        $dates = [];
        foreach ($period as $d) $dates[] = $d->format('Y-m-d');

        $users = User::where('role','!=','admin')->orderBy('name')->get();

        $setting = Setting::first();

        $rows = [];
        foreach ($users as $i => $user) {
            $codes = [];
            $totals = ['H' => 0, 'T' => 0, 'I' => 0, 'S' => 0, 'A' => 0];
            $workdayCount = 0;

            foreach ($dates as $date) {
                $code = 'A';
                $isHoliday = Holiday::whereDate('date', $date)->exists();
                if ($setting?->work_days === 'Senin-Jumat') {
                    $isWeekend = \Carbon\Carbon::parse($date)->isWeekend();
                } else {
                    $isWeekend = \Carbon\Carbon::parse($date)->isSunday();
                }

                if ($isHoliday || $isWeekend) {
                    $code = 'L';
                    $codes[] = $code;
                    continue;
                }

                $workdayCount++;

                $leave = LeaveRequest::where('user_id', $user->id)
                    ->whereDate('date', $date)
                    ->where('status', '!=', 'ditolak')
                    ->latest('created_at')
                    ->first();

                if ($leave) {
                    if ($leave->type === 'izin') { $code = 'I'; $totals['I']++; }
                    else { $code = 'S'; $totals['S']++; }
                    $codes[] = $code;
                    continue;
                }

                $att = Attendance::where('user_id', $user->id)->where('tanggal', $date)->first();
                if ($att) {
                    if ($att->status === 'hadir') { $code = 'H'; $totals['H']++; }
                    elseif ($att->status === 'terlambat') { $code = 'T'; $totals['T']++; }
                    elseif ($att->status === 'izin') { $code = 'I'; $totals['I']++; }
                    elseif ($att->status === 'sakit') { $code = 'S'; $totals['S']++; }
                    elseif ($att->status === 'tidak_hadir' || $att->status === 'alpha') { $code = 'A'; $totals['A']++; }
                    else { $code = strtoupper(substr($att->status,0,1)); }
                    $codes[] = $code;
                } else {
                    $code = 'A'; $totals['A']++; $codes[] = $code;
                }
            }

            $percentage = $workdayCount > 0 ? round((($totals['H'] + $totals['T']) / $workdayCount) * 100, 2) : 0;

            $rows[] = (object)[
                'no' => $i + 1,
                'user' => $user,
                'codes' => $codes,
                'totalH' => $totals['H'],
                'totalT' => $totals['T'],
                'totalI' => $totals['I'],
                'totalS' => $totals['S'],
                'totalA' => $totals['A'],
                'percentage' => $percentage,
            ];
        }

        return view('admin.report-weekly', compact('start','end','users','dates','rows'));
    }

    public function exportWeeklyExcel(Request $request)
    {
        if (auth()->user()->role != 'admin') abort(403);
        $request->validate(['start_date' => ['required','date'], 'end_date' => ['required','date']]);
        $start = \Carbon\Carbon::parse($request->start_date);
        $end = \Carbon\Carbon::parse($request->end_date);
        $period = new \DatePeriod($start, new \DateInterval('P1D'), $end->addDay());
        $dates = [];
        foreach ($period as $d) $dates[] = $d->format('Y-m-d');

        // Format headings: show day numbers for date columns and include Persentase Kehadiran
        $dateHeads = array_map(fn($d) => (int) \Carbon\Carbon::parse($d)->format('j'), $dates);
        $headings = array_merge(['No','Nama Peserta','NIM'], $dateHeads, ['Total H','Total T','Total I','Total S','Total A','Persentase Kehadiran']);

        $users = User::where('role','!=','admin')->orderBy('name')->get();
        $rows = [];
        foreach ($users as $i => $user) {
            $row = [$i+1, $user->name, $user->nim ?? ''];
            $totals = ['H'=>0,'T'=>0,'I'=>0,'S'=>0,'A'=>0];
            foreach ($dates as $date) {
                $code = 'A';
                $holiday = Holiday::whereDate('date',$date)->exists();
                $isWeekend = \Carbon\Carbon::parse($date)->isWeekend();
                if ($holiday || $isWeekend) { $code='L'; }
                else {
                    $leave = LeaveRequest::where('user_id',$user->id)->whereDate('date',$date)->where('status','!=','ditolak')->first();
                    if ($leave) { $code = $leave->type==='izin'?'I':'S'; $totals[$code]++; }
                    else {
                        $att = Attendance::where('user_id',$user->id)->where('tanggal',$date)->first();
                        if ($att) {
                            if ($att->status==='hadir'){ $code='H'; $totals['H']++; }
                            elseif ($att->status==='terlambat'){ $code='T'; $totals['T']++; }
                            elseif ($att->status==='tidak_hadir' || $att->status==='alpha'){ $code='A'; $totals['A']++; }
                        } else { $code='A'; $totals['A']++; }
                    }
                }
                $row[] = $code;
            }
            $row[] = $totals['H']; $row[] = $totals['T']; $row[] = $totals['I']; $row[] = $totals['S']; $row[] = $totals['A'];
            // compute workday count for percentage
            $workdayCount = 0;
            foreach ($dates as $date) {
                $holiday = Holiday::whereDate('date',$date)->exists();
                $isWeekend = \Carbon\Carbon::parse($date)->isWeekend();
                if (!($holiday || $isWeekend)) $workdayCount++;
            }
            $percentage = $workdayCount > 0 ? round((($totals['H'] + $totals['T']) / $workdayCount) * 100, 2) : 0;
            $row[] = $percentage . '%';
            $rows[] = $row;
        }

        // Use Maatwebsite Excel to download .xlsx
        $fileName = 'rekap_mingguan_' . $start->format('Ymd') . '_' . $end->format('Ymd') . '.xlsx';
        return Excel::download(new WeeklyAttendanceExport($headings, $rows), $fileName);
    }

    public function exportWeeklyPdf(Request $request)
    {
        if (auth()->user()->role != 'admin') abort(403);
        $request->validate(['start_date' => ['required','date'], 'end_date' => ['required','date']]);
        $start = $request->start_date; $end = $request->end_date;

        $data = Attendance::with('user')->whereBetween('tanggal', [$start, $end])->get();
        $pdf = Pdf::loadView('admin.report-weekly-pdf', compact('data','start','end'));
        return $pdf->download('rekap_mingguan_' . str_replace('-','',$start) . '_' . str_replace('-','',$end) . '.pdf');
    }

    public function monthlyReport(Request $request)
    {
        if (auth()->user()->role != 'admin') abort(403);

        $month = $request->month ?? now()->month;
        $year = $request->year ?? now()->year;

        $users = User::where('role','!=','admin')->orderBy('name')->get();

        $daysInMonth = \Carbon\Carbon::createFromDate($year, $month, 1)->daysInMonth;

        $setting = Setting::first();

        $today = now()->startOfDay();
        $rows = [];
        foreach ($users as $index => $user) {
            $dayCodes = [];
            $totalH = $totalT = $totalI = $totalS = $totalA = 0;
            $workdayCount = 0;

            for ($d = 1; $d <= $daysInMonth; $d++) {
                $dateObj = \Carbon\Carbon::createFromDate($year, $month, $d);
                $date = $dateObj->format('Y-m-d');

                $isHoliday = Holiday::whereDate('date', $date)->exists();
                if ($setting?->work_days === 'Senin-Jumat') {
                    $isWeekend = $dateObj->isWeekend();
                } else {
                    $isWeekend = $dateObj->isSunday();
                }

                if ($isHoliday || $isWeekend) {
                    $dayCodes[] = 'L';
                    continue;
                }

                $leave = LeaveRequest::where('user_id', $user->id)
                    ->whereDate('date', $date)
                    ->where('status', '!=', 'ditolak')
                    ->latest('created_at')
                    ->first();

                $attendance = Attendance::where('user_id', $user->id)->where('tanggal', $date)->first();

                if ($dateObj->gt($today) && !$leave && !$attendance) {
                    $dayCodes[] = '';
                    continue;
                }

                $workdayCount++;

                if ($leave) {
                    if ($leave->type === 'izin') { $dayCodes[] = 'I'; $totalI++; }
                    else { $dayCodes[] = 'S'; $totalS++; }
                    continue;
                }

                if ($attendance) {
                    $s = $attendance->status;
                    if ($s === 'hadir') { $dayCodes[] = 'H'; $totalH++; }
                    elseif ($s === 'terlambat') { $dayCodes[] = 'T'; $totalT++; }
                    elseif ($s === 'izin') { $dayCodes[] = 'I'; $totalI++; }
                    elseif ($s === 'sakit') { $dayCodes[] = 'S'; $totalS++; }
                    elseif ($s === 'tidak_hadir' || $s === 'alpha') { $dayCodes[] = 'A'; $totalA++; }
                    else { $dayCodes[] = strtoupper(substr($s,0,1)); }
                } else {
                    $dayCodes[] = 'A'; $totalA++;
                }
            }

            $percentage = $workdayCount > 0 ? round((($totalH + $totalT) / $workdayCount) * 100, 2) : 0;

            $rows[] = (object) [
                'no' => $index + 1,
                'user' => $user,
                'codes' => $dayCodes,
                'totalH' => $totalH,
                'totalT' => $totalT,
                'totalI' => $totalI,
                'totalS' => $totalS,
                'totalA' => $totalA,
                'percentage' => $percentage,
            ];
        }

        return view('admin.report-monthly', compact('month','year','users','daysInMonth','rows'));
    }
    
    public function userReport(Request $request)
    {
        if(auth()->user()->role != 'admin') {
            abort(403);
        }

        $users = User::where('role', '!=', 'admin')->get();

        $selectedUser = null;
        $attendances = collect();

        $startDate = $request->start_date ?? now()->startOfMonth()->format('Y-m-d');
        $endDate = $request->end_date ?? now()->endOfMonth()->format('Y-m-d');

        $hadir = 0;
        $terlambat = 0;
        $total = 0;
        $persentase = 0;
        $tidakHadir = 0;
        $izin = 0;
        $sakit = 0;

        if($request->user_id){

            $selectedUser = User::find($request->user_id);

            $attendances = Attendance::where('user_id', $request->user_id)
                ->whereBetween('tanggal', [$startDate, $endDate])
                ->orderByDesc('tanggal')
                ->get();

            $hadir = $attendances
                ->where('status', 'hadir')
                ->count();

            $terlambat = $attendances
                ->where('status', 'terlambat')
                ->count();

            $tidakHadir = $attendances
                ->whereIn('status', ['alpha', 'tidak_hadir'])
                ->count();

            $izin = LeaveRequest::where('user_id', $request->user_id)
                ->whereBetween('date', [$startDate, $endDate])
                ->where('type', 'izin')
                ->count();

            $sakit = LeaveRequest::where('user_id', $request->user_id)
                ->whereBetween('date', [$startDate, $endDate])
                ->where('type', 'sakit')
                ->count();
            $total = $attendances->count();

            $persentase = $total > 0
                ? round(($hadir / $total) * 100)
                : 0;
        }

        return view(
            'admin.user-report',
            compact(
                'users',
                'selectedUser',
                'attendances',
                'startDate',
                'endDate',
                'hadir',
                'terlambat',
                'total',
                'persentase',
                'tidakHadir',
                'izin',
                'sakit'
            )
        );
    }

    public function exportUserExcel(Request $request)
    {
        if(auth()->user()->role != 'admin') {
            abort(403);
        }

        $user = null;
        if ($request->filled('user_id')) {
            $user = User::find($request->user_id);
        }

        $start = $request->filled('start_date') ? Carbon::parse($request->start_date) : Carbon::now()->startOfMonth();
        $end = $request->filled('end_date') ? Carbon::parse($request->end_date) : Carbon::now()->endOfMonth();

        $setting = Setting::first();

        $rows = [];

        // Metadata rows (we will place header at row 7)
        $title = 'LAPORAN ABSENSI PESERTA MAGANG';
        $nimOrNisn = $user?->nim ?? '';

        $months = [1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
        $formatIndo = function($dt, $withTime = false) use ($months) {
            $c = Carbon::parse($dt);
            $d = $c->day;
            $m = $months[(int)$c->month];
            $y = $c->year;
            if ($withTime) {
                return sprintf('%02d %s %04d %s', $d, $m, $y, $c->format('H:i'));
            }
            return sprintf('%02d %s %04d', $d, $m, $y);
        };

        $rows[] = [$title, '', '', '', '', ''];
        $rows[] = ['Nama Peserta: ' . ($user->name ?? 'Semua Peserta'), '', '', '', '', ''];
        $rows[] = ['NIM/NISN: ' . ($nimOrNisn ?: ''), '', '', '', '', ''];
        $rows[] = ['Periode: ' . $formatIndo($start->format('Y-m-d')) . ' - ' . $formatIndo($end->format('Y-m-d')), '', '', '', '', ''];
        $rows[] = ['Dicetak Pada: ' . $formatIndo(now()->format('Y-m-d H:i'), true) . ' WIB', '', '', '', '', ''];
        $rows[] = ['', '', '', '', '', ''];

        // Header row (will be at index 7)
        $rows[] = ['Tanggal', 'Hari', 'Nama', 'Jam Masuk', 'Jam Pulang', 'Status'];

        // iterate full date range (inclusive)
        $period = new \DatePeriod($start->startOfDay(), new \DateInterval('P1D'), $end->addDay()->startOfDay());

        $dayMap = [
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
            'Sunday' => 'Minggu'
        ];

        foreach ($period as $dt) {
            $dtCarbon = Carbon::instance($dt);
            $date = $dtCarbon->format('Y-m-d');
            $dayName = $dayMap[$dtCarbon->format('l')] ?? $dtCarbon->format('l');

            // Check holiday
            $holiday = Holiday::whereDate('date', $date)->first();

            // weekend handling depending on settings
            if ($setting?->work_days === 'Senin-Jumat') {
                $isWeekend = $dtCarbon->isWeekend();
            } else {
                $isWeekend = $dtCarbon->isSunday();
            }

            $leave = null;
            if ($user) {
                $leave = LeaveRequest::where('user_id', $user->id)
                    ->whereDate('date', $date)
                    ->where('status', '!=', 'ditolak')
                    ->latest('created_at')
                    ->first();
            }

            $attendance = null;
            if ($user) {
                $attendance = Attendance::where('user_id', $user->id)->where('tanggal', $date)->first();
            }

            $jam_masuk = '-';
            $jam_pulang = '-';
            if ($attendance && $attendance->jam_masuk) {
                try { $jam_masuk = Carbon::parse($attendance->jam_masuk)->format('H:i'); } catch(\Exception $e) { $jam_masuk = substr($attendance->jam_masuk,0,5); }
            }
            if ($attendance && $attendance->jam_pulang) {
                try { $jam_pulang = Carbon::parse($attendance->jam_pulang)->format('H:i'); } catch(\Exception $e) { $jam_pulang = substr($attendance->jam_pulang,0,5); }
            }

            // Determine status
            if ($holiday) {
                $status = 'LIBUR';
            } elseif ($isWeekend) {
                $status = 'LIBUR';
            } elseif ($leave) {
                $status = strtoupper($leave->type === 'izin' ? 'IZIN' : 'SAKIT');
            } elseif ($attendance) {
                $s = $attendance->status;
                if ($s === 'hadir') $status = 'HADIR';
                elseif ($s === 'terlambat') $status = 'TERLAMBAT';
                elseif ($s === 'izin') $status = 'IZIN';
                elseif ($s === 'sakit') $status = 'SAKIT';
                elseif (in_array($s, ['tidak_hadir','alpha'])) $status = 'TIDAK HADIR';
                else $status = strtoupper($s);
            } else {
                // Workday without attendance
                $status = 'TIDAK HADIR';
            }

            $rows[] = [$date, $dayName, $user->name ?? '-', $jam_masuk, $jam_pulang, $status];
        }

        $exportName = 'Laporan_Absensi_' . ($user?->name ? preg_replace('/[^A-Za-z0-9_-]/', '_', $user->name) : 'Semua') . '.xlsx';

        // instantiate export with header row index = 6
        $export = new \App\Exports\UserAttendanceExport($user, $start->format('Y-m-d'), $end->format('Y-m-d'), $rows, 7);

        return Excel::download($export, $exportName);
    }

    public function exportPdf(Request $request)
    {
        if(auth()->user()->role != 'admin') {
            abort(403);
        }

        $query = Attendance::with('user');

        // Search by peserta name or email
        if ($request->filled('search')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        // Filter by user
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Filter by date range
        if ($request->filled('start_date')) {
            $query->where('tanggal', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->where('tanggal', '<=', $request->end_date);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $data = $query->latest()->get();

        $pdf = Pdf::loadView(
            'admin.pdf',
            compact('data')
        );

        return $pdf->download(
            'laporan-absensi.pdf'
        );
    }
}
