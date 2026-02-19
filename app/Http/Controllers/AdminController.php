<?php

namespace App\Http\Controllers;

use App\Models\Leave;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function home()
    {
        return view('admin.admin_home');
    }

    public function index(Request $request)
    {
        $query = Leave::with('user')->orderBy('created_at', 'desc');

        if ($request->filled('year')) {
            $query->whereYear('start_date', $request->year);
        }

        if ($request->filled('month')) {
            $query->whereMonth('start_date', $request->month);
        }

        if ($request->filled('day')) {
            $query->whereDay('start_date', $request->day);
        }


        // 👉 Status filter (NEW)
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Counts (without status filter)
        $baseQuery = Leave::query();

        if ($request->filled('year')) {
            $baseQuery->whereYear('start_date', $request->year);
        }
        if ($request->filled('month')) {
            $baseQuery->whereMonth('start_date', $request->month);
        }
        if ($request->filled('day')) {
            $baseQuery->whereDay('start_date', $request->day);
        }

        $count = $baseQuery->count();
        $approvedLeavesCount = (clone $baseQuery)->where('status', 'approved')->count();
        $pendingLeavesCount = (clone $baseQuery)->where('status', 'pending')->count();
        $rejectedLeavesCount = (clone $baseQuery)->where('status', 'rejected')->count();

        $leaves = $query->get()->groupBy(function ($leave) {
            return Carbon::parse($leave->start_date)->format('Y-m-d');
        });

        return view('admin.index', [
            'leaves' => $leaves,
            'count' => $count,
            'approvedLeavesCount' => $approvedLeavesCount,
            'rejectedLeavesCount' => $rejectedLeavesCount,
            'pendingLeavesCount' => $pendingLeavesCount,
            'year' => $request->year,
            'month' => $request->month,
            'day' => $request->day,
            'status' => $request->status, // 👈 pass to blade

        ]);
    }

    public function show(Leave $leave)
    {
        $leave->load('user');
        return view('admin.show', compact('leave'));
    }

    public function approve(Request $request, Leave $leave)
    {
        if ($leave->status !== 'pending') {
            return redirect()->back()->with('error', 'Only pending leaves can be edited.');
        }

        $leave->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
        ]);

        return redirect()->route('admin.show.leave', $leave);
    }

    public function reject(Request $request, Leave $leave)
    {
        if ($leave->status !== 'pending') {
            return redirect()->back()->with('error', 'Only pending leaves can be edited.');
        }

        $leave->update([
            'status' => 'rejected',
            'approved_by' => auth()->id(),
        ]);

        return redirect()->route('admin.show.leave', $leave);
    }

    public function employeeView(Request $request)
    {
        $users = User::where('role', '!=', 'admin')->withCount([
            'leaves',
            'leaves as approvedLeavesCount' => function ($q) {
                $q->where('status', 'approved');
            },
            'leaves as rejectedLeavesCount' => function ($q) {
                $q->where('status', 'rejeced');
            },
            'leaves as pendingLeavesCount' => function ($q) {
                $q->where('status', 'pending');
            },
        ])->with('leaves')->get();

        $count = $users->count();

        return view('admin.users', compact('users', 'count'));
    }

    public function employeeIndex(Request $request, User $user)
    {
        $query = $user->leaves()->with('user')->orderBy('start_date', 'desc');

        if ($request->filled('year')) {
            $query->whereYear('start_date', $request->year);
        }

        if ($request->filled('month')) {
            $query->whereMonth('start_date', $request->month);
        }

        if ($request->filled('day')) {
            $query->whereDay('start_date', $request->day);
        }


        if ($request->filled('status')) {
            $query->whereYear('status', $request->status);
        }

        $baseQuery = Leave::query();

        if ($request->filled('year')) {
            $baseQuery->whereYear('start_date', $request->year);
        }

        if ($request->filled('month')) {
            $baseQuery->whereMonth('start_date', $request->month);
        }

        if ($request->filled('day')) {
            $baseQuery->whereDay('start_date', $request->day);
        }

        $count = $baseQuery->count();

        $approvedLeavesCount = (clone $baseQuery)
            ->where('status', 'approved')->count();

        $rejectedLeavesCount = (clone $baseQuery)
            ->where('status', 'rejected')->count();

        $pendingLeavesCount = (clone $baseQuery)
            ->where('status', 'pending')->count();

        $leaves = $query->get()->groupBy(function ($leave) {
            return Carbon::parse($leave->start_date)->format('Y-m-d');
        });

        return view('admin.index2', [
            'leaves' => $leaves,
            'count' => $count,
            'approvedLeavesCount' => $approvedLeavesCount,
            'rejectedLeavesCount' => $rejectedLeavesCount,
            'pendingLeavesCount' => $pendingLeavesCount,
            'year' => $request->year,
            'month' => $request->month,
            'day' => $request->day,
            'user' => $user,
            'status' => $request->status,
        ]);
    }

    public function attendanceIndex(Request $request, User $user)
    {
        $query = $user->attendances()->with('breaks')->orderBy('date', 'desc');

        if ($request->filled('year')) {
            $query->whereYear('date', $request->year);
        }

        if ($request->filled('month')) {
            $query->whereMonth('date', $request->month);
        }

        if ($request->filled('day')) {
            $query->whereDay('date', $request->day);
        }

        $allAttendances = $query->get();

        // Calculate Statistics
        $totalDays = $allAttendances->count();
        $totalHours = $allAttendances->sum('hours_worked');
        $totalOvertime = $allAttendances->sum('overtime');
        $totalHistoryBreakSeconds = $allAttendances->pluck('breaks')->flatten()->sum('duration');

        // --- NEW: Live Status for Widget ---
        $today = Carbon::today()->format('Y-m-d');
        // Check for active approved leave
        $currentLeave = Leave::where('user_id', $user->id)
            ->where('status', 'approved')
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->first();

        $attendance = $user->attendances()
            ->where('date', $today)
            ->with('breaks')
            ->first();

        $isOnBreak = false;
        $currentBreakStart = null;
        $totalBreakSeconds = 0;

        if ($attendance) {
            $totalBreakSeconds = $attendance->breaks->sum('duration') ?? 0;
            $openBreak = $attendance->breaks->whereNull('break_end')->first();
            if ($openBreak) {
                $isOnBreak = true;
                $currentBreakStart = $openBreak->break_start;
            }
        }
        // -----------------------------------


        $fullDayCount = 0;
        $earlyLeaveCount = 0;
        $halfDayCount = 0;
        $shortAttendanceCount = 0;

        foreach ($allAttendances as $record) {
            $hours = $record->hours_worked;
            $status = $record->status;

            // Note: Assuming hours_worked is in seconds based on AttendanceController logic.
            // Adjusting thresholds to seconds to match AttendanceController.
            // 8 hours = 28800, 7 hours = 25200, 4 hours = 14400
            if ($status === 'Full Day Present' || ($status === 'present' && $hours >= 28800)) {
                $fullDayCount++;
            } elseif ($status === 'Early Leave' || ($status === 'present' && $hours >= 25200 && $hours < 28800)) {
                $earlyLeaveCount++;
            } elseif ($status === 'Half Day' || ($status === 'present' && $hours >= 14400 && $hours < 25200)) {
                $halfDayCount++;
            } elseif ($status === 'Short Attendance' || ($status === 'present' && $hours < 14400)) {
                $shortAttendanceCount++;
            }
        }

        // Filter for Table View
        $attendances = $allAttendances;
        if ($request->filled('status')) {
            $statusFilter = $request->status;
            $attendances = $allAttendances->filter(function ($record) use ($statusFilter) {
                $hours = $record->hours_worked;
                $status = $record->status;

                if ($statusFilter === 'full_day') {
                    return $status === 'Full Day Present' || ($status === 'present' && $hours >= 28800);
                } elseif ($statusFilter === 'early_leave') {
                    return $status === 'Early Leave' || ($status === 'present' && $hours >= 25200 && $hours < 28800);
                } elseif ($statusFilter === 'half_day') {
                    return $status === 'Half Day' || ($status === 'present' && $hours >= 14400 && $hours < 25200);
                } elseif ($statusFilter === 'short') {
                    return $status === 'Short Attendance' || ($status === 'present' && $hours < 14400);
                } elseif ($statusFilter === 'overtime') {
                    return $record->overtime > 0;
                }

                return true;
            });
        }

        // Helper to format seconds to "12h 30m 10s"
        $formatDuration = function ($seconds) {
            $hours = floor($seconds / 3600);
            $minutes = floor(($seconds / 60) % 60);
            $seconds = $seconds % 60;
            return sprintf('%dh %dm %ds', $hours, $minutes, $seconds);
        };

        $totalHoursFormatted = $formatDuration($totalHours);
        $totalOvertimeFormatted = $formatDuration($totalOvertime);
        $totalBreakFormatted = $formatDuration($totalHistoryBreakSeconds);

        return view('admin.attendance_index', [
            'attendances' => $attendances,
            'user' => $user,
            'year' => $request->year,
            'month' => $request->month,
            'day' => $request->day,
            'status' => $request->status,
            'totalDays' => $totalDays,
            'totalHours' => $totalHours,
            'totalHoursFormatted' => $totalHoursFormatted,
            'totalOvertime' => $totalOvertime,
            'totalOvertimeFormatted' => $totalOvertimeFormatted,
            'totalBreakFormatted' => $totalBreakFormatted,
            'totalHistoryBreakSeconds' => $totalHistoryBreakSeconds, // RESTORED
            'fullDayCount' => $fullDayCount,
            'earlyLeaveCount' => $earlyLeaveCount,
            'halfDayCount' => $halfDayCount,
            'shortAttendanceCount' => $shortAttendanceCount,
            'attendance' => $attendance, // Today's record for widget
            'currentLeave' => $currentLeave, // Pass leave status
            'isOnBreak' => $isOnBreak,
            'currentBreakStart' => $currentBreakStart,
            'totalBreakSeconds' => $totalBreakSeconds,
        ]);
    }

}
