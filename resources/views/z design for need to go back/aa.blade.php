@extends('layouts.main')
@section('title', 'Attendance Tracking')
@section('content')
    <section class="
                            border border-white/30 dark:border-white/15
                            rounded-[2.5rem] p-10
                            shadow-neuLight dark:shadow-neuDark
                            transition-all duration-500">
        <div class="max-w-6xl mx-auto">
            <!-- ===== HEADER ===== -->
            <div class="mb-14 text-center">
                <!-- ICON -->
                <div class="flex justify-center mb-6">
                    <div class="p-6 rounded-full shadow-lg
                                    bg-gradient-to-br
                                    from-blue-600
                                    via-blue-500
                                    to-cyan-400
                                    text-white
                                    backdrop-blur-md">
                        <span class="text-3xl">🕒</span>
                    </div>
                </div>
                <h1 class="text-4xl font-extrabold tracking-tight mb-4">
                    Attendance Records
                </h1>
                <p class="text-gray-700 dark:text-gray-300 max-w-2xl mx-auto leading-relaxed">
                    Viewing attendance details for <span class="font-bold text-blue-600">{{ $user->name }}</span>.
                </p>
                <div class="mt-8">
                    <a href="{{ route('admin.show.employess') }}" class="px-8 py-3 rounded-full
                                    bg-gray-200 text-gray-800
                                    dark:bg-gray-800 dark:text-white
                                    font-medium hover:scale-105 transition">
                        ← Back to Employees
                    </a>
                </div>
            </div>
            <!-- MINIMAL GLOW WIDGET (Read-Only) -->
            <div class="relative max-w-5xl mx-auto mb-12">
                <!-- Background Glow -->
                <div
                    class="absolute inset-0 bg-gradient-to-r from-blue-500/10 via-purple-500/10 to-pink-500/10 blur-3xl rounded-full">
                </div>

                <div
                    class="relative bg-white/40 dark:bg-black/40 backdrop-blur-2xl border border-white/20 dark:border-white/5 rounded-[2rem] p-4 shadow-xl flex flex-col md:flex-row items-center justify-between gap-6 group overflow-hidden">

                    @if($attendance && !$attendance->clock_out)
                        <div class="absolute bottom-0 left-0 h-0.5 bg-green-500 w-full animate-progress-indeterminate"></div>
                    @endif

                    <!-- LEFT: User Context -->
                    <div class="flex items-center gap-5 px-4 w-full md:w-auto">
                        <div
                            class="w-14 h-14 rounded-full bg-gradient-to-br from-gray-100 to-gray-200 dark:from-gray-800 dark:to-gray-900 flex items-center justify-center text-2xl shadow-inner border border-white/20">
                            {{ $user->name[0] ?? 'U' }}
                        </div>
                        <div>
                            <p class="text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-widest">
                                {{ \Carbon\Carbon::now()->format('l, M d') }}
                            </p>
                            <h2 class="text-xl font-bold text-gray-800 dark:text-white">
                                {{ $user->name }}'s Status
                            </h2>
                        </div>
                    </div>

                    <!-- CENTER: Status Indicator -->
                    <div
                        class="flex-1 flex justify-center w-full md:w-auto border-y md:border-y-0 md:border-x border-gray-200/50 dark:border-white/5 py-4 md:py-0">
                        @if(!$attendance)
                            <div class="flex items-center gap-3 text-gray-500 dark:text-gray-400">
                                <span class="relative flex h-3 w-3">
                                    <span class="relative inline-flex rounded-full h-3 w-3 bg-gray-400"></span>
                                </span>
                                <span class="font-medium">Not Clocked In Today</span>
                            </div>
                        @elseif(!$attendance->clock_out)
                            @if($isOnBreak)
                                <div class="text-center">
                                    <div id="timer-display"
                                        class="text-3xl font-mono font-bold text-gray-800 dark:text-white tracking-widest">
                                        {{ \Carbon\Carbon::parse($currentBreakStart)->diff(now())->format('%H:%I:%S') }}
                                    </div>
                                    <div
                                        class="text-xs font-bold text-orange-600 dark:text-orange-400 uppercase tracking-widest mt-1 flex items-center justify-center gap-2">
                                        <span class="relative flex h-3 w-3">
                                            <span
                                                class="animate-ping absolute inline-flex h-full w-full rounded-full bg-orange-400 opacity-75"></span>
                                            <span
                                                class="relative inline-flex rounded-full h-3 w-3 bg-orange-500 shadow-[0_0_15px_rgba(249,115,22,0.8)]"></span>
                                        </span>
                                        On Break
                                    </div>
                                    <div class="mt-3 text-xs text-gray-400 dark:text-gray-500 font-medium">
                                        Break started at <span
                                            class="text-gray-600 dark:text-gray-300 font-bold ml-1">{{ \Carbon\Carbon::parse($currentBreakStart)->format('h:i A') }}</span>
                                    </div>
                                </div>
                            @else
                                <div class="text-center">
                                    <div id="timer-display"
                                        class="text-3xl font-mono font-bold text-gray-800 dark:text-white tracking-widest">
                                        {{ \Carbon\Carbon::parse($attendance->clock_in)->addSeconds($totalBreakSeconds)->diff(now())->format('%H:%I:%S') }}
                                    </div>
                                    <div
                                        class="text-xs font-bold text-green-600 dark:text-green-400 uppercase tracking-widest mt-1 flex items-center justify-center gap-2">
                                        <span class="relative flex h-3 w-3">
                                            <span
                                                class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                                            <span
                                                class="relative inline-flex rounded-full h-3 w-3 bg-green-500 shadow-[0_0_15px_rgba(34,197,94,0.8)]"></span>
                                        </span>
                                        Session Active
                                    </div>
                                    <div class="mt-3 text-xs text-gray-400 dark:text-gray-500 font-medium">
                                        Started at <span
                                            class="text-gray-600 dark:text-gray-300 font-bold ml-1">{{ \Carbon\Carbon::parse($attendance->clock_in)->format('h:i A') }}</span>
                                    </div>
                                </div>
                            @endif

                            <!-- Simple JS Timer -->
                            <script>
                                document.addEventListener('DOMContentLoaded', function () {
                                    @if($isOnBreak)
                                        // Counting break duration
                                        const startTime = {{ \Carbon\Carbon::parse($currentBreakStart)->timestamp }} * 1000;
                                    @else
                                        // Counting work duration (ClockIn + TotalBreaks)
                                        const startTime = {{ \Carbon\Carbon::parse($attendance->clock_in)->addSeconds($totalBreakSeconds)->timestamp }} * 1000;
                                    @endif

                                                            const timerDisplay = document.getElementById('timer-display');

                                    function updateTimer() {
                                        const now = new Date().getTime();
                                        const diff = Math.max(0, now - startTime);

                                        const hours = Math.floor(diff / (1000 * 60 * 60));
                                        const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
                                        const seconds = Math.floor((diff % (1000 * 60)) / 1000);

                                        timerDisplay.textContent =
                                            (hours < 10 ? "0" + hours : hours) + ":" +
                                            (minutes < 10 ? "0" + minutes : minutes) + ":" +
                                            (seconds < 10 ? "0" + seconds : seconds);
                                    }

                                    // Update every second
                                    setInterval(updateTimer, 1000);
                                    updateTimer(); // Initial call
                                });
                            </script>

                        @else
                            <div class="flex flex-col gap-1 items-center">
                                <div class="flex items-center gap-2 text-blue-600 dark:text-blue-400 font-bold text-lg">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    Day Complete
                                </div>
                                <div class="flex gap-4 text-xs font-mono text-gray-500 dark:text-gray-400 mt-1">
                                    <span class="bg-gray-100 dark:bg-white/10 px-2 py-1 rounded">IN:
                                        {{ \Carbon\Carbon::parse($attendance->clock_in)->format('h:i A') }}</span>
                                    <span class="bg-gray-100 dark:bg-white/10 px-2 py-1 rounded">OUT:
                                        {{ \Carbon\Carbon::parse($attendance->clock_out)->format('h:i A') }}</span>
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- RIGHT: Read Only Message -->
                    <div class="w-full md:w-auto flex justify-end px-4">
                        <div
                            class="px-6 py-3 rounded-2xl bg-gray-50 dark:bg-white/5 border border-gray-200 dark:border-white/10 text-gray-500 dark:text-gray-400 text-sm font-semibold flex items-center gap-2">
                            <span class="relative flex h-2 w-2">
                                <span
                                    class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-blue-500"></span>
                            </span>
                            Live Monitor
                        </div>
                    </div>

                </div>
            </div>

            <!-- BUTTON: Back to Employees
                <div class="mb-10 text-center">
                    <a href="{{ route('admin.show.employess') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full
                                    bg-gray-100 text-gray-600
                                    dark:bg-gray-800 dark:text-gray-300
                                    font-medium hover:bg-gray-200 dark:hover:bg-gray-700 transition">
                        <span>←</span> Back to Employees
                    </a>
                </div> -->
            <!-- ===== FILTERS ===== -->
            <form method="GET" class="mb-12 flex flex-wrap justify-center gap-4">
                <!-- YEAR -->
                <select name="year" class="grey-glass
                                        px-4 py-2 rounded-full
                                        text-sm">
                    <option value="">Year</option>
                    @for ($y = now()->year; $y >= now()->year - 5; $y--)
                        <option value="{{ $y }}" {{ ($year ?? '') == $y ? 'selected' : '' }}>
                            {{ $y }}
                        </option>
                    @endfor
                </select>
                <!-- MONTH -->
                <select name="month" class="grey-glass
                                        px-4 py-2 rounded-full
                                        text-sm">
                    <option value="">Month</option>
                    @foreach (range(1, 12) as $m)
                        <option value="{{ sprintf('%02d', $m) }}" {{ ($month ?? '') == sprintf('%02d', $m) ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::create()->month($m)->format('F') }}
                        </option>
                    @endforeach
                </select>
                <!-- DAY -->
                <select name="day" class="grey-glass
                                        px-4 py-2 rounded-full
                                        text-sm">
                    <option value="">Day</option>
                    @foreach (range(1, 31) as $d)
                        <option value="{{ sprintf('%02d', $d) }}" {{ ($day ?? '') == sprintf('%02d', $d) ? 'selected' : '' }}>
                            {{ $d }}
                        </option>
                    @endforeach
                </select>
                <!-- APPLY -->
                <button type="submit" class="px-6 py-2 rounded-full
                                        bg-black text-white
                                        dark:bg-white dark:text-black
                                        font-medium hover:scale-105 transition">
                    Apply Filter
                </button>
                <!-- RESET -->
                <a href="{{ route('admin.show.employees.attendance', $user->id) }}" class="grey-glass
                                        px-6 py-2 rounded-full
                                        text-sm hover:scale-105 transition text-black-500">
                    Reset
                </a>
            </form>


            <!-- STATISTICS WIDGET: WIDGET SIZE LAYOUT -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-10 max-w-3xl mx-auto">

                <!-- LEFT: TOTALS CARD -->
                <div class="group relative overflow-hidden rounded-3xl p-6
                                        bg-white/60 dark:bg-gray-900/40
                                        backdrop-blur-xl
                                        border border-white/50 dark:border-gray-700/50
                                        shadow-xl dark:shadow-2xl
                                        transition-all duration-300 hover:-translate-y-1 hover:shadow-blue-500/10
                                        text-center flex flex-col justify-center">

                    <!-- Decorative Gradient Blob -->
                    <div
                        class="absolute -top-10 -right-10 w-32 h-32 bg-blue-500/10 rounded-full blur-3xl group-hover:bg-blue-500/20 transition-all duration-700">
                    </div>

                    <p
                        class="relative z-10 text-xs text-gray-500 dark:text-gray-400 font-bold uppercase tracking-widest mb-4">
                        Overview
                    </p>
                    <div class="relative z-10 flex items-center justify-center gap-8">
                        <!-- LEFT SIDE: DAYS & HOURS -->
                        <div class="flex flex-col gap-4">
                            <!-- TOTAL DAYS -->
                            <a href="{{ request()->fullUrlWithQuery(['status' => null]) }}"
                                class="group/item hover:scale-105 transition-transform duration-300">
                                <p
                                    class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1 group-hover/item:text-blue-600 transition-colors">
                                    Total Days
                                </p>
                                <p
                                    class="text-2xl font-extrabold text-gray-800 dark:text-white group-hover/item:text-blue-600 transition-colors">
                                    {{ $totalDays }}
                                </p>
                            </a>

                            <!-- DIVIDER -->
                            <div
                                class="w-12 h-px bg-gray-200 dark:bg-gray-700 mx-auto group-hover:w-20 transition-all duration-500">
                            </div>

                            <!-- TOTAL HOURS -->
                            <div class="cursor-default group/item">
                                <p
                                    class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1 group-hover/item:text-purple-600 transition-colors">
                                    Total Hours
                                </p>
                                <p
                                    class="text-1xl font-extrabold text-gray-800 dark:text-white group-hover/item:text-purple-600 transition-colors">
                                    {{ $totalHoursFormatted }}
                                </p>
                            </div>
                        </div>

                        <!-- VERTICAL DIVIDER -->
                        <div class="w-px h-40 bg-gray-200 dark:bg-gray-700"></div>

                        <!-- RIGHT SIDE: OVERTIME & BREAK -->
                        <div class="flex flex-col gap-4">
                            <!-- TOTAL OVERTIME -->
                            <a href="{{ request()->fullUrlWithQuery(['status' => 'overtime']) }}"
                                class="group/item hover:scale-105 transition-transform duration-300">
                                <p
                                    class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1 group-hover/item:text-pink-600 transition-colors">
                                    Total Overtime
                                </p>
                                <p
                                    class="text-1xl font-extrabold text-pink-600 {{ $status === 'overtime' ? 'underline' : '' }} transition-colors">
                                    {{ $totalOvertimeFormatted }}
                                </p>
                            </a>

                            <!-- DIVIDER -->
                            <div
                                class="w-12 h-px bg-gray-200 dark:bg-gray-700 mx-auto group-hover:w-20 transition-all duration-500">
                            </div>

                            <!-- TOTAL BREAK -->
                            <div class="cursor-default group/item">
                                <p
                                    class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1 group-hover/item:text-yellow-600 transition-colors">
                                    Total Break
                                </p>
                                <p
                                    class="text-1xl font-extrabold text-gray-800 dark:text-white group-hover/item:text-yellow-600 transition-colors">
                                    {{ $totalBreakFormatted }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- RIGHT: BREAKDOWN CARD -->
                <div class="group relative overflow-hidden rounded-3xl p-6
                                        bg-white/60 dark:bg-gray-900/40
                                        backdrop-blur-xl
                                        border border-white/50 dark:border-gray-700/50
                                        shadow-xl dark:shadow-2xl
                                        transition-all duration-300 hover:-translate-y-1 hover:shadow-purple-500/10">

                    <!-- Decorative Gradient Blob -->
                    <div
                        class="absolute -bottom-10 -left-10 w-32 h-32 bg-purple-500/10 rounded-full blur-3xl group-hover:bg-purple-500/20 transition-all duration-700">
                    </div>

                    <p
                        class="relative z-10 text-xs text-gray-500 dark:text-gray-400 font-bold uppercase tracking-widest mb-4 text-center">
                        Status Breakdown
                    </p>
                    <div class="relative z-10 grid grid-cols-2 gap-3">
                        <!-- FULL DAY -->
                        <a href="{{ request()->fullUrlWithQuery(['status' => 'full_day']) }}" class="group/stat p-2 rounded-2xl transition-all duration-300 text-center flex flex-col justify-center items-center 
                                                        border hover:shadow-md hover:bg-green-50/50 dark:hover:bg-green-900/10 hover:border-green-200 dark:hover:border-green-800/30
                                                        {{ $status === 'full_day'
        ? 'bg-green-50/50 dark:bg-green-900/10 border-green-200 dark:border-green-800/30 shadow-md'
        : 'bg-white/40 dark:bg-white/5 border-transparent shadow-sm' }}">
                            <p
                                class="text-[9px] font-bold text-gray-500 group-hover/stat:text-green-600 uppercase tracking-wider mb-1 transition-colors">
                                Full Day</p>
                            <p
                                class="text-xl font-extrabold text-gray-700 dark:text-gray-200 group-hover/stat:text-green-600 {{ $status === 'full_day' ? 'text-green-600 underline decoration-2 underline-offset-2 decoration-green-600' : '' }} transition-colors">
                                {{ $fullDayCount }}
                            </p>
                        </a>

                        <!-- EARLY LEAVE -->
                        <a href="{{ request()->fullUrlWithQuery(['status' => 'early_leave']) }}" class="group/stat p-2 rounded-2xl transition-all duration-300 text-center flex flex-col justify-center items-center 
                                                    border hover:shadow-md hover:bg-yellow-50/50 dark:hover:bg-yellow-900/10 hover:border-yellow-200 dark:hover:border-yellow-800/30
                                                    {{ $status === 'early_leave'
        ? 'bg-yellow-50/50 dark:bg-yellow-900/10 border-yellow-200 dark:border-yellow-800/30 shadow-md'
        : 'bg-white/40 dark:bg-white/5 border-transparent shadow-sm' }}">
                            <p
                                class="text-[9px] font-bold text-gray-500 group-hover/stat:text-yellow-600 uppercase tracking-wider mb-1 transition-colors">
                                Early Leave</p>
                            <p
                                class="text-xl font-extrabold text-gray-700 dark:text-gray-200 group-hover/stat:text-yellow-600 {{ $status === 'early_leave' ? 'text-yellow-600 underline decoration-2 underline-offset-2 decoration-yellow-600' : '' }} transition-colors">
                                {{ $earlyLeaveCount }}
                            </p>
                        </a>

                        <!-- HALF DAY -->
                        <a href="{{ request()->fullUrlWithQuery(['status' => 'half_day']) }}" class="group/stat p-2 rounded-2xl transition-all duration-300 text-center flex flex-col justify-center items-center 
                                        border hover:shadow-md hover:bg-orange-50/50 dark:hover:bg-orange-900/10 hover:border-orange-200 dark:hover:border-orange-800/30
                                        {{ $status === 'half_day'
        ? 'bg-orange-50/50 dark:bg-orange-900/10 border-orange-200 dark:border-orange-800/30 shadow-md'
        : 'bg-white/40 dark:bg-white/5 border-transparent shadow-sm' }}">
                            <p
                                class="text-[9px] font-bold text-gray-500 group-hover/stat:text-orange-500 uppercase tracking-wider mb-1 transition-colors">
                                Half Day</p>
                            <p
                                class="text-xl font-extrabold text-gray-700 dark:text-gray-200 group-hover/stat:text-orange-500 {{ $status === 'half_day' ? 'text-orange-500 underline decoration-2 underline-offset-2 decoration-orange-600' : '' }} transition-colors">
                                {{ $halfDayCount }}
                            </p>
                        </a>

                        <!-- SHORT -->
                        <a href="{{ request()->fullUrlWithQuery(['status' => 'short']) }}" class="group/stat p-2 rounded-2xl transition-all duration-300 text-center flex flex-col justify-center items-center 
                                        border hover:shadow-md hover:bg-red-50/50 dark:hover:bg-red-900/10 hover:border-red-200 dark:hover:border-red-800/30
                                        {{ $status === 'short'
        ? 'bg-red-50/50 dark:bg-red-900/10 border-red-200 dark:border-red-800/30 shadow-md'
        : 'bg-white/40 dark:bg-white/5 border-transparent shadow-sm' }}">
                            <p
                                class="text-[9px] font-bold text-gray-500 group-hover/stat:text-red-500 uppercase tracking-wider mb-1 transition-colors">
                                Short</p>
                            <p
                                class="text-xl font-extrabold text-gray-700 dark:text-gray-200 group-hover/stat:text-red-500 {{ $status === 'short' ? 'text-red-500 underline decoration-2 underline-offset-2 decoration-red-600' : '' }} transition-colors">
                                {{ $shortAttendanceCount }}
                            </p>
                        </a>
                    </div>

                    @if ($year || $month || $day)
                        <div class="mt-4 pt-2 border-t border-gray-200 dark:border-gray-700 text-center">
                            <p class="text-[10px] text-gray-500">
                                Filtered by:
                                <span class="font-medium text-gray-700 dark:text-gray-300">
                                    {{ $year ?? 'Any Year' }}
                                    @if($month) • {{ \Carbon\Carbon::create()->month($month)->format('F') }} @endif
                                    @if($day) • Day {{ $day }} @endif
                                </span>
                            </p>
                        </div>
                    @endif
                </div>
            </div>


            @if ($attendances->isEmpty())
                <div class="mt-16 flex justify-center">
                    <div class="px-40 py-8 rounded-3xl
                                                        grey-glass
                                                        shadow-neuLight dark:shadow-neuDark
                                                        text-center max-w-md">

                        <h3 class="text-xl font-semibold mb-2">
                            No attendance records found
                        </h3>

                        <p class="text-gray-600 dark:text-gray-400 text-sm">
                            Try adjusting the filters.
                        </p>
                    </div>
                </div>
            @else
                <div class="overflow-x-auto rounded-2xl
                                                        grey-glass
                                                        border border-white/30
                                                        shadow-lg mb-10">

                    <table class="min-w-full text-sm border-collapse">
                        <thead>
                            <tr class="border-b border-white/30 text-left">
                                <th class="px-5 py-4">Date</th>
                                <th class="px-5 py-4">Clock In</th>
                                <th class="px-5 py-4">Clock Out</th>
                                <th class="px-5 py-4">Break Time</th>
                                <th class="px-5 py-4">Hours Worked</th>
                                <th class="px-5 py-4 text-center">Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($attendances as $attendance)
                                        <tr class="border-b border-white/20 hover:bg-white/20 transition">
                                            <td class="px-5 py-4 font-medium">
                                                {{ \Carbon\Carbon::parse($attendance->date)->format('D, M d, Y') }}
                                            </td>
                                            <td class="px-5 py-4 text-green-600">
                                                {{ \Carbon\Carbon::parse($attendance->clock_in)->format('h:i A') }}
                                            </td>
                                            <td class="px-5 py-4 text-red-600">
                                                {{ $attendance->clock_out ? \Carbon\Carbon::parse($attendance->clock_out)->format('h:i A') : '-' }}
                                            </td>
                                            <td class="px-5 py-4 text-orange-600 font-medium">
                                                @php
                                                    $breakSeconds = $attendance->breaks->sum('duration') ?? 0;
                                                    $hours = floor($breakSeconds / 3600);
                                                    $mins = floor(($breakSeconds % 3600) / 60);
                                                    $secs = $breakSeconds % 60;
                                                @endphp
                                                {{ sprintf('%02dh %02dm %02ds', $hours, $mins, $secs) }}
                                            </td>
                                            <td class="px-5 py-4 font-bold text-blue-600">
                                                @if($attendance->hours_worked)
                                                    @php
                                                        $totalSeconds = $attendance->hours_worked;
                                                        $h = floor($totalSeconds / 3600);
                                                        $m = floor(($totalSeconds % 3600) / 60);
                                                        $s = $totalSeconds % 60;
                                                    @endphp
                                                    {{ sprintf('%02dh %02dm %02ds', $h, $m, $s) }}
                                                @else
                                                    -
                                                @endif
                                                @if($attendance->overtime > 0)
                                                    @php
                                                        $otSeconds = $attendance->overtime;
                                                        $otH = floor($otSeconds / 3600);
                                                        $otM = floor(($otSeconds % 3600) / 60);
                                                        $otS = $otSeconds % 60;
                                                    @endphp
                                                    <span
                                                        class="text-xs text-pink-600 block">(+{{ sprintf('%02dh %02dm %02ds', $otH, $otM, $otS) }}
                                                        OT)</span>
                                                @endif
                                            </td>
                                            <td class="px-5 py-4 text-center">
                                                <span
                                                    class="px-3 py-1 rounded-full text-xs font-semibold
                                                                                                                            @if ($attendance->status === 'Full Day Present' || ($attendance->status === 'present' && $attendance->hours_worked >= 28800)) bg-green-500/20 text-green-600
                                                                                                                            @elseif($attendance->status === 'Half Day' || $attendance->status === 'Early Leave' || $attendance->status === 'late' || ($attendance->status === 'present' && $attendance->hours_worked >= 14400)) bg-yellow-500/20 text-yellow-600
                                                                                                                            @elseif($attendance->status === 'Short Attendance' || $attendance->status === 'absent' || ($attendance->status === 'present' && $attendance->hours_worked < 14400)) bg-red-500/20 text-red-600
                                                                                                                            @else bg-gray-500/20 text-gray-600 @endif">
                                                    {{ 
                                                                                                                                $attendance->status === 'present' && $attendance->hours_worked
                                ? ($attendance->hours_worked >= 28800 ? 'Full Day Present' : ($attendance->hours_worked >= 25200 ? 'Early Leave' : ($attendance->hours_worked >= 14400 ? 'Half Day' : 'Short Attendance')))
                                : ucfirst($attendance->status) 
                                                                                                                            }}
                                                </span>
                                            </td>
                                        </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

        </div>

    </section>
@endsection