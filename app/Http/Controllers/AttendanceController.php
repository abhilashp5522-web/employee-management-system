<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Attendance;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\AttendanceBreak;

use App\Models\Leave; // Added Leave model

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $today = Carbon::today()->format('Y-m-d');

        // Check for active approved leave
        $currentLeave = Leave::where('user_id', $user->id)
            ->where('status', 'approved')
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->first();

        $attendance = Attendance::where('user_id', $user->id)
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

        $query = Attendance::where('user_id', $user->id)->with('breaks')->orderBy('date', 'desc');

        if ($request->filled('year')) {
            $query->whereYear('date', $request->year);
        }

        if ($request->filled('month')) {
            $query->whereMonth('date', $request->month);
        }

        if ($request->filled('day')) {
            $query->whereDay('date', $request->day);
        }

        $allHistory = $query->get();

        $totalDays = $allHistory->count();
        $totalHours = $allHistory->sum('hours_worked');
        $totalOvertime = $allHistory->sum('overtime');
        $totalHistoryBreakSeconds = $allHistory->pluck('breaks')->flatten()->sum('duration');

        $fullDayCount = 0;
        $earlyLeaveCount = 0;
        $halfDayCount = 0;
        $shortAttendanceCount = 0;

        foreach ($allHistory as $record) {
            $hours = $record->hours_worked;
            $status = $record->status;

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
        $history = $allHistory;
        if ($request->filled('status')) {
            $statusFilter = $request->status;
            $history = $allHistory->filter(function ($record) use ($statusFilter) {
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


        return view('attendance.index', [
            'attendance' => $attendance,
            'currentLeave' => $currentLeave, // Pass leave status
            'history' => $history,
            'year' => $request->year,
            'month' => $request->month,
            'day' => $request->day,
            'status' => $request->status,
            'totalDays' => $totalDays,
            'totalHours' => $totalHours, // Keep original for reference if needed, or just relying on formatted. View uses formatted now for display.
            'totalHoursFormatted' => $totalHoursFormatted,
            'totalOvertime' => $totalOvertime,
            'totalOvertimeFormatted' => $totalOvertimeFormatted,
            'totalHistoryBreakSeconds' => $totalHistoryBreakSeconds,
            'totalBreakFormatted' => $totalBreakFormatted,
            'fullDayCount' => $fullDayCount,
            'earlyLeaveCount' => $earlyLeaveCount,
            'halfDayCount' => $halfDayCount,
            'shortAttendanceCount' => $shortAttendanceCount,
            'isOnBreak' => $isOnBreak,
            'currentBreakStart' => $currentBreakStart,
            'totalBreakSeconds' => $totalBreakSeconds,
        ]);
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $today = Carbon::today()->format('Y-m-d');

        // PREVENT CHECK-IN IF ON LEAVE
        $onLeave = Leave::where('user_id', $user->id)
            ->where('status', 'approved')
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->first();

        if ($onLeave) {
            $endDate = Carbon::parse($onLeave->end_date)->format('M d, Y');
            return redirect()->back()->with('error', "You are on approved leave until $endDate. You cannot clock in today.");
        }

        // Check if already clocked in
        $existing = Attendance::where('user_id', $user->id)
            ->where('date', $today)
            ->first();

        if ($existing) {
            return redirect()->back()->with('error', 'You have already clocked in today.');
        }

        Attendance::create([
            'user_id' => $user->id,
            'date' => $today,
            'clock_in' => Carbon::now()->format('H:i:s'),
            'status' => 'present',
        ]);

        return redirect()->back()->with('success', 'Clocked in successfully!');
    }

    public function update(Request $request, $id)
    {
        $attendance = Attendance::findOrFail($id);

        if ($attendance->user_id !== Auth::id()) {
            abort(403);
        }

        if ($attendance->clock_out) {
            return redirect()->back()->with('error', 'You have already clocked out today.');
        }

        $clockInTime = Carbon::parse($attendance->clock_in);
        $clockOutTime = Carbon::now();

        // 1. Close any open breaks
        $openBreak = $attendance->breaks()->whereNull('break_end')->first();
        if ($openBreak) {
            $breakStart = Carbon::parse($openBreak->break_start);
            $breakDuration = $breakStart->diffInSeconds($clockOutTime);
            $openBreak->update([
                'break_end' => $clockOutTime,
                'duration' => $breakDuration,
            ]);
        }

        // 2. Refresh breaks to get updated total
        $attendance->refresh();
        $totalBreakSeconds = $attendance->breaks->sum('duration'); // duration is seconds

        // 3. Calculate actual work duration
        $totalSessionSeconds = $clockInTime->diffInSeconds($clockOutTime);
        $netWorkSeconds = max(0, $totalSessionSeconds - $totalBreakSeconds);

        // Store directly in seconds
        $hoursWorked = $netWorkSeconds;

        $status = 'Short Attendance';
        // 8 hours = 28800 seconds
        // 7 hours = 25200 seconds
        // 4 hours = 14400 seconds
        if ($hoursWorked >= 28800) {
            $status = 'Full Day Present';
        } elseif ($hoursWorked >= 25200) {
            $status = 'Early Leave';
        } elseif ($hoursWorked >= 14400) {
            $status = 'Half Day';
        }

        $overtime = 0;
        if ($hoursWorked > 28800) {
            $overtime = $hoursWorked - 28800;
        }

        $attendance->update([
            'clock_out' => $clockOutTime->format('H:i:s'),
            'hours_worked' => $hoursWorked, // stored as double
            'overtime' => $overtime, // stored as double
            'status' => $status,
        ]);

        return redirect()->back()->with('success', 'Clocked out successfully!');
    }

    public function pause(Request $request, $id)
    {
        $attendance = Attendance::findOrFail($id);

        if ($attendance->user_id !== Auth::id()) {
            abort(403);
        }

        // internal check if already paused
        $openBreak = $attendance->breaks()->whereNull('break_end')->first();
        if ($openBreak) {
            return redirect()->back()->with('error', 'You are already on a break.');
        }

        $attendance->breaks()->create([
            'break_start' => Carbon::now(),
        ]);

        return redirect()->back()->with('success', 'Break started.');
    }

    public function resume(Request $request, $id)
    {
        $attendance = Attendance::findOrFail($id);

        if ($attendance->user_id !== Auth::id()) {
            abort(403);
        }

        $openBreak = $attendance->breaks()->whereNull('break_end')->first();

        if (!$openBreak) {
            return redirect()->back()->with('error', 'You are not currently on a break.');
        }

        $start = Carbon::parse($openBreak->break_start);
        $end = Carbon::now();
        $duration = $start->diffInSeconds($end);

        $openBreak->update([
            'break_end' => $end,
            'duration' => $duration, // seconds
        ]);

        return redirect()->back()->with('success', 'Break ended.');
    }
}
