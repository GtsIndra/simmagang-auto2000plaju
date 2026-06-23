<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Attendance;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\Participant\DailyExport;
use App\Exports\Participant\WeeklyExport;
use App\Exports\Participant\MonthlyExport;

use App\Models\LeaveRequest;

class ParticipantRekapController extends Controller
{
    public function index()
    {
        return view('participant.rekap.index');
    }

    public function daily(Request $request)
    {
        $user = $request->user();
        $date = $request->date ?? now()->format('Y-m-d');
        // Ensure we include leave requests (izin/sakit) when attendance row is absent
        $att = Attendance::where('user_id', $user->id)
            ->where('tanggal', $date)
            ->orderByDesc('tanggal')
            ->orderByDesc('jam_masuk')
            ->get();

        $rows = collect();

        if ($att->isNotEmpty()) {
            $rows = $att->map(function ($a, $i) {
                return (object)[
                    'no' => $i + 1,
                    'tanggal' => Carbon::parse($a->tanggal)->format('d/m/Y'),
                    'jam_masuk' => $a->jam_masuk ? substr($a->jam_masuk, 0, 5) : '-',
                    'jam_pulang' => $a->jam_pulang ? substr($a->jam_pulang, 0, 5) : '-',
                    'status' => $a->status,
                ];
            });
        } else {
            // check leave request for that date
            $leave = LeaveRequest::where('user_id', $user->id)
                ->whereDate('date', $date)
                ->where('status', '!=', 'ditolak')
                ->latest('created_at')
                ->first();

            if ($leave) {
                $rows->push((object)[
                    'no' => 1,
                    'tanggal' => Carbon::parse($leave->date)->format('d/m/Y'),
                    'jam_masuk' => '-',
                    'jam_pulang' => '-',
                    'status' => $leave->type,
                ]);
            }
        }

        return view('participant.rekap.daily', compact('rows', 'date'));
    }

    public function exportDaily(Request $request)
    {
        $request->validate(['date' => ['required','date']]);
        $user = $request->user();
        $date = $request->date;

        $att = Attendance::where('user_id', $user->id)->where('tanggal', $date)->orderBy('tanggal')->get();

        // if no attendance rows, include leave request if present
        if ($att->isEmpty()) {
            $leave = LeaveRequest::where('user_id', $user->id)
                ->whereDate('date', $date)
                ->where('status', '!=', 'ditolak')
                ->latest('created_at')
                ->first();

            if ($leave) {
                $att = collect([(object)[
                    'tanggal' => $leave->date,
                    'jam_masuk' => null,
                    'jam_pulang' => null,
                    'status' => $leave->type,
                ]]);
            }
        }

        $headings = ['No','Tanggal','Jam Masuk','Jam Pulang','Status'];
        $rows = [];
        foreach ($att as $i => $a) {
            $rows[] = [
                $i+1,
                Carbon::parse($a->tanggal)->format('d/m/Y'),
                $a->jam_masuk ? substr($a->jam_masuk,0,5) : '-',
                $a->jam_pulang ? substr($a->jam_pulang,0,5) : '-',
                $a->status,
            ];
        }

        $fileName = 'rekap_harian_' . str_replace('-','_',$date) . '.xlsx';
        return Excel::download(new DailyExport($headings, $rows), $fileName);
    }

    public function weekly(Request $request)
    {
        $user = $request->user();
        $start = $request->start_date ?? now()->startOfWeek()->format('Y-m-d');
        $end = $request->end_date ?? now()->endOfWeek()->format('Y-m-d');

        // Build rows per date ensuring leave requests are considered when attendance missing
        $period = new \DatePeriod(new \DateTime($start), new \DateInterval('P1D'), (new \DateTime($end))->modify('+1 day'));
        $rows = collect();
        $i = 0;
        foreach ($period as $d) {
            $date = $d->format('Y-m-d');
            $a = Attendance::where('user_id', $user->id)->where('tanggal', $date)->first();
            if ($a) {
                $rows->push((object)[
                    'no' => ++$i,
                    'tanggal' => Carbon::parse($a->tanggal)->format('d/m/Y'),
                    'jam_masuk' => $a->jam_masuk ? substr($a->jam_masuk,0,5) : '-',
                    'jam_pulang' => $a->jam_pulang ? substr($a->jam_pulang,0,5) : '-',
                    'status' => $a->status,
                ]);
            } else {
                $leave = LeaveRequest::where('user_id', $user->id)
                    ->whereDate('date', $date)
                    ->where('status', '!=', 'ditolak')
                    ->latest('created_at')
                    ->first();

                if ($leave) {
                    $rows->push((object)[
                        'no' => ++$i,
                        'tanggal' => Carbon::parse($leave->date)->format('d/m/Y'),
                        'jam_masuk' => '-',
                        'jam_pulang' => '-',
                        'status' => $leave->type,
                    ]);
                }
            }
        }

        return view('participant.rekap.weekly', compact('rows','start','end'));
    }

    public function exportWeekly(Request $request)
    {
        $request->validate(['start_date' => ['required','date'], 'end_date' => ['required','date']]);
        $user = $request->user();
        $start = $request->start_date;
        $end = $request->end_date;

        $period = new \DatePeriod(new \DateTime($start), new \DateInterval('P1D'), (new \DateTime($end))->modify('+1 day'));
        $headings = ['No','Tanggal','Jam Masuk','Jam Pulang','Status'];
        $rows = [];
        $i = 0;
        foreach ($period as $d) {
            $date = $d->format('Y-m-d');
            $a = Attendance::where('user_id', $user->id)->where('tanggal', $date)->first();
            if ($a) {
                $rows[] = [
                    ++$i,
                    Carbon::parse($a->tanggal)->format('d/m/Y'),
                    $a->jam_masuk ? substr($a->jam_masuk,0,5) : '-',
                    $a->jam_pulang ? substr($a->jam_pulang,0,5) : '-',
                    $a->status,
                ];
                continue;
            }

            $leave = LeaveRequest::where('user_id', $user->id)
                ->whereDate('date', $date)
                ->where('status', '!=', 'ditolak')
                ->latest('created_at')
                ->first();

            if ($leave) {
                $rows[] = [
                    ++$i,
                    Carbon::parse($leave->date)->format('d/m/Y'),
                    '-',
                    '-',
                    $leave->type,
                ];
                continue;
            }
        }

        $fileName = 'rekap_mingguan_' . str_replace('-','',$start) . '_' . str_replace('-','',$end) . '.xlsx';
        return Excel::download(new WeeklyExport($headings, $rows), $fileName);
    }

    public function monthly(Request $request)
    {
        $user = $request->user();
        $month = $request->month ?? now()->month;
        $year = $request->year ?? now()->year;


        $start = Carbon::createFromDate($year, $month, 1)->startOfMonth()->format('Y-m-d');
        $end = Carbon::createFromDate($year, $month, 1)->endOfMonth()->format('Y-m-d');

        $period = new \DatePeriod(new \DateTime($start), new \DateInterval('P1D'), (new \DateTime($end))->modify('+1 day'));

        $rows = [];
        foreach ($period as $d) {
            $date = $d->format('Y-m-d');
            $a = Attendance::where('user_id', $user->id)->where('tanggal', $date)->first();
            if ($a) {
                $rows[] = (object)[
                    'tanggal' => Carbon::parse($date)->format('d/m/Y'),
                    'jam_masuk' => $a->jam_masuk ? substr($a->jam_masuk,0,5) : '-',
                    'jam_pulang' => $a->jam_pulang ? substr($a->jam_pulang,0,5) : '-',
                    'status' => $a->status,
                ];
                continue;
            }

            $leave = LeaveRequest::where('user_id', $user->id)
                ->whereDate('date', $date)
                ->where('status', '!=', 'ditolak')
                ->latest('created_at')
                ->first();

            if ($leave) {
                $rows[] = (object)[
                    'tanggal' => Carbon::parse($leave->date)->format('d/m/Y'),
                    'jam_masuk' => '-',
                    'jam_pulang' => '-',
                    'status' => $leave->type,
                ];
                continue;
            }

            $rows[] = (object)[
                'tanggal' => Carbon::parse($date)->format('d/m/Y'),
                'jam_masuk' => '-',
                'jam_pulang' => '-',
                'status' => '-',
            ];
        }

        return view('participant.rekap.monthly', compact('rows','month','year'));
    }

    public function exportMonthly(Request $request)
    {
        $request->validate(['month' => ['required','integer','min:1','max:12'], 'year' => ['required','integer','min:2000']]);
        $user = $request->user();
        $month = (int) $request->month;
        $year = (int) $request->year;

        $start = Carbon::createFromDate($year, $month, 1)->startOfMonth()->format('Y-m-d');
        $end = Carbon::createFromDate($year, $month, 1)->endOfMonth()->format('Y-m-d');

        $period = new \DatePeriod(new \DateTime($start), new \DateInterval('P1D'), (new \DateTime($end))->modify('+1 day'));

        $headings = ['No','Tanggal','Jam Masuk','Jam Pulang','Status'];
        $rows = [];
        $i = 0;
        foreach ($period as $d) {
            $date = $d->format('Y-m-d');
            $a = Attendance::where('user_id', $user->id)->where('tanggal', $date)->first();
            if ($a) {
                $rows[] = [
                    ++$i,
                    Carbon::parse($a->tanggal)->format('d/m/Y'),
                    $a->jam_masuk ? substr($a->jam_masuk,0,5) : '-',
                    $a->jam_pulang ? substr($a->jam_pulang,0,5) : '-',
                    $a->status,
                ];
                continue;
            }

            $leave = LeaveRequest::where('user_id', $user->id)
                ->whereDate('date', $date)
                ->where('status', '!=', 'ditolak')
                ->latest('created_at')
                ->first();

            if ($leave) {
                $rows[] = [
                    ++$i,
                    Carbon::parse($leave->date)->format('d/m/Y'),
                    '-',
                    '-',
                    $leave->type,
                ];
                continue;
            }

            $rows[] = [
                ++$i,
                Carbon::parse($date)->format('d/m/Y'),
                '-',
                '-',
                '-',
            ];
        }

        $fileName = 'rekap_bulanan_' . str_pad($month,2,'0',STR_PAD_LEFT) . "_{$year}.xlsx";
        return Excel::download(new MonthlyExport($headings, $rows), $fileName);
    }
}
