@extends('layouts.main')
@section('title', 'Attendance Tracking')
@section('content')
    <section class="
                                        border border-white/30 dark:border-white/15
                                        rounded-[2.5rem] p-10
                                        shadow-neuLight dark:shadow-neuDark
                                        transition-all duration-500">
        <div class="space-y-8">

            <!-- HEADER & ACTIONS -->
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <h1 class="text-4xl font-extrabold tracking-tight">Attendance</h1>
                    <p class="text-gray-600 dark:text-gray-400 mt-2">
                        Manage daily attendance and view history for <span
                            class="font-bold text-blue-600">{{ $user->name }}</span>.
                    </p>
                </div>

                <div
                    class="px-6 py-3 rounded-2xl bg-white/40 dark:bg-black/40 backdrop-blur-xl border border-white/20 shadow-lg">
                    <span
                        class="text-sm font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400 mr-2">Today:</span>
                    <span class="text-xl font-bold font-mono">{{ \Carbon\Carbon::now()->format('D, M d, Y') }}</span>
                </div>
            </div>

            <!-- ALERTS -->
            @if(session('success'))
                <div class="p-4 rounded-xl bg-green-100 text-green-800 border border-green-200 shadow-sm">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="p-4 rounded-xl bg-red-100 text-red-800 border border-red-200 shadow-sm">
                    {{ session('error') }}
                </div>
            @endif

            <!-- MINIMAL GLOW WIDGET -->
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
                                {{ $user->name }}'s Dashboard
                            </h2>
                        </div>
                    </div>

                    <!-- CENTER: Status Indicator -->
                    <div
                        class="flex-1 flex justify-center w-full md:w-auto border-y md:border-y-0 md:border-x border-gray-200/50 dark:border-white/5 py-4 md:py-0">
                        @if($currentLeave)
                             <div class="text-center">
                                <div class="text-3xl font-mono font-bold text-gray-800 dark:text-white tracking-widest">
                                    ON LEAVE
                                </div>
                                <div
                                    class="text-xs font-bold text-purple-600 dark:text-purple-400 uppercase tracking-widest mt-1 flex items-center justify-center gap-2">
                                    <span class="relative flex h-3 w-3">
                                        <span
                                            class="animate-ping absolute inline-flex h-full w-full rounded-full bg-purple-400 opacity-75"></span>
                                        <span
                                            class="relative inline-flex rounded-full h-3 w-3 bg-purple-500 shadow-[0_0_15px_rgba(168,85,247,0.8)]"></span>
                                    </span>
                                    Approved Leave
                                </div>
                                <div class="mt-3 text-xs text-gray-400 dark:text-gray-500 font-medium">
                                    Ends on <span
                                        class="text-gray-600 dark:text-gray-300 font-bold ml-1">{{ \Carbon\Carbon::parse($currentLeave->end_date)->format('M d, Y') }}</span>
                                </div>
                            </div>
                        @elseif(!$attendance)
                            <div class="flex items-center gap-3 text-gray-500 dark:text-gray-400">
                                <span class="relative flex h-3 w-3">
                                    <span class="relative inline-flex rounded-full h-3 w-3 bg-gray-400"></span>
                                </span>
                                <span class="font-medium">Not Clocked In</span>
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
                                        // We add total break seconds to start time, so the difference (Now - Start) is effectively (Now - ClockIn - Breaks)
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

                    <!-- RIGHT: Action (Read Only for Admin) -->
                    <div class="w-full md:w-auto flex justify-end px-4">
                        @if($currentLeave)
                            <div
                                class="px-8 py-4 rounded-2xl bg-purple-100 dark:bg-purple-500/10 border border-purple-200 dark:border-purple-500/20 text-purple-600 dark:text-purple-300 font-bold text-center">
                                <div>User is on Leave</div>
                                <div class="text-xs font-normal opacity-70 mt-1">Returns on
                                    {{ \Carbon\Carbon::parse($currentLeave->end_date)->addDay()->format('M d') }}</div>
                            </div>
                        @elseif(!$attendance)
                            <div class="w-full md:w-auto opacity-50 cursor-not-allowed">
                                <div
                                    class="w-full md:w-auto bg-black dark:bg-white text-white dark:text-black px-8 py-4 rounded-2xl font-bold text-lg shadow-lg flex items-center justify-center gap-3">
                                    <span class="text-xl">🕑</span> Clock In
                                </div>
                            </div>
                        @elseif(!$attendance->clock_out)
                            <div
                                class="flex flex-wrap gap-4 w-full md:w-auto justify-center md:justify-start opacity-60 cursor-not-allowed select-none">
                                @if($isOnBreak)
                                    <!-- RESUME BUTTON (Disabled Style) -->
                                    <div
                                        class="group w-full md:w-auto backdrop-blur-md bg-emerald-500/10 border border-emerald-500/20 text-emerald-600 dark:text-emerald-400 px-8 py-4 rounded-2xl font-bold text-lg shadow-sm flex items-center justify-center gap-3">
                                        <div class="p-1 rounded-full bg-emerald-500/10">
                                            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                                                <path d="M8 5v14l11-7z" />
                                            </svg>
                                        </div>
                                        Resume
                                    </div>
                                @else
                                    <!-- PAUSE BUTTON (Disabled Style) -->
                                    <div
                                        class="group w-full md:w-auto backdrop-blur-md bg-amber-500/10 border border-amber-500/20 text-amber-600 dark:text-amber-400 px-8 py-4 rounded-2xl font-bold text-lg shadow-sm flex items-center justify-center gap-3">
                                        <div class="p-1 rounded-full bg-amber-500/10">
                                            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                                                <path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z" />
                                            </svg>
                                        </div>
                                        Pause
                                    </div>
                                @endif

                                <!-- CLOCK OUT BUTTON (Disabled Style) -->
                                <div
                                    class="group w-full md:w-auto backdrop-blur-md bg-rose-500/10 border border-rose-500/20 text-rose-600 dark:text-rose-400 px-8 py-4 rounded-2xl font-bold text-lg shadow-sm flex items-center justify-center gap-3">
                                    <div class="p-1 rounded-full bg-rose-500/10">
                                        <svg class="w-5 h-5 stroke-current fill-none" viewBox="0 0 24 24" stroke-width="2.5"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M18.36 6.64a9 9 0 1 1-12.73 0"></path>
                                            <line x1="12" y1="2" x2="12" y2="12"></line>
                                        </svg>
                                    </div>
                                    Clock Out
                                </div>
                            </div>
                        @else
                            <div
                                class="px-8 py-4 rounded-2xl bg-gray-100 dark:bg-white/5 border border-gray-200 dark:border-white/10 text-gray-500 dark:text-gray-400 font-bold">
                                See You Tomorrow!
                            </div>
                        @endif
                    </div>

                </div>
            </div>


            <!-- MICRO-HUD STATS STRIP -->
            <div class="mb-12 overflow-x-auto no-scrollbar pb-2">
                <div class="flex gap-4 min-w-max px-2 md:justify-center py-2">

                    <!-- TOTAL HOURS -->
                    <div
                        class="inline-flex items-center gap-3 px-5 py-3 rounded-full bg-gradient-to-br from-gray-100 to-gray-200 dark:from-gray-800 dark:to-gray-900 shadow-inner border border-white/20 backdrop-blur-md transform transition-all duration-300 hover:-translate-y-1 hover:shadow-lg">
                        <span class="text-gray-600 dark:text-gray-300 inline-block"
                            style="animation: hourglass-flip 3s ease-in-out infinite;">
                            ⏳
                            <style>
                                @keyframes hourglass-flip {

                                    0%,
                                    80% {
                                        transform: rotate(0);
                                    }

                                    100% {
                                        transform: rotate(180deg);
                                    }
                                }
                            </style>
                        </span>
                        <div class="flex flex-col">
                            <span
                                class="text-[10px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">Hours</span>
                            <span class="text-sm font-bold text-gray-800 dark:text-gray-200">
                                @php
                                    $totalH = floor($totalHours / 3600);
                                    $totalM = floor(($totalHours % 3600) / 60);
                                    $totalS = $totalHours % 60;
                                @endphp
                                {{ sprintf('%02dh %02dm %02ds', $totalH, $totalM, $totalS) }}
                            </span>
                        </div>
                    </div>

                    <!-- TOTAL BREAK TIME -->
                    <div
                        class="inline-flex items-center gap-3 px-5 py-3 rounded-full bg-gradient-to-br from-orange-50 to-orange-100 dark:from-gray-800 dark:to-gray-900 shadow-inner border border-white/20 backdrop-blur-md transform transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:bg-orange-100 dark:hover:bg-orange-900/20">
                        <div class="relative inline-flex items-center justify-center">
                            <span class="text-orange-600 dark:text-orange-400 relative z-10 text-xl">☕</span>
                            <div
                                class="absolute -top-3 left-1/2 -translate-x-1/2 w-8 h-8 opacity-0 animate-feed-in pointer-events-none">
                                <!-- Realistic Vapor Steam SVG -->
                                <svg class="w-full h-full text-orange-300 dark:text-orange-200" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" style="filter: blur(1px);">
                                    <path class="vapor-wave" d="M10 16c0-1.5 1.5-3 1.5-4.5S10 7 10 5.5"
                                        style="--d: 2s; --defs: 0s; opacity: 0.4;" />
                                    <path class="vapor-wave" d="M14 16c0-1.5-1.5-3-1.5-4.5S14 7 14 5.5"
                                        style="--d: 2.5s; --defs: 0.5s; opacity: 0.3;" />
                                    <path class="vapor-wave" d="M12 15c0-1.5 1.5-2 1.5-4S12 6 12 4.5"
                                        style="--d: 2.2s; --defs: 1.2s; opacity: 0.5;" />
                                </svg>
                            </div>
                            <style>
                                .vapor-wave {
                                    stroke-dasharray: 12;
                                    stroke-dashoffset: 12;
                                    animation: vapor-rise var(--d) infinite linear;
                                    animation-delay: var(--defs);
                                    opacity: 0;
                                    vector-effect: non-scaling-stroke;
                                }

                                @keyframes vapor-rise {
                                    0% {
                                        stroke-dashoffset: 12;
                                        opacity: 0;
                                        transform: translateY(2px) scaleY(0.8) translateX(0);
                                    }

                                    20% {
                                        opacity: var(--max-op, 0.6);
                                        stroke-dashoffset: 0;
                                    }

                                    60% {
                                        opacity: var(--max-op, 0.4);
                                    }

                                    100% {
                                        stroke-dashoffset: -12;
                                        opacity: 0;
                                        transform: translateY(-8px) scaleY(1.3) translateX(1px);
                                    }
                                }

                                .animate-feed-in {
                                    animation: feed-in 0.5s ease-out forwards;
                                }

                                @keyframes feed-in {
                                    from {
                                        opacity: 0;
                                    }

                                    to {
                                        opacity: 1;
                                    }
                                }
                            </style>
                        </div>
                        <div class="flex flex-col">
                            <span
                                class="text-[10px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">Break</span>
                            <span class="text-sm font-bold text-orange-600 dark:text-orange-400">
                                @php
                                    $tbH = floor($totalHistoryBreakSeconds / 3600);
                                    $tbM = floor(($totalHistoryBreakSeconds % 3600) / 60);
                                    $tbS = $totalHistoryBreakSeconds % 60;
                                @endphp
                                {{ sprintf('%02dh %02dm %02ds', $tbH, $tbM, $tbS) }}
                            </span>
                        </div>
                    </div>

                    <!-- TOTAL DAYS -->
                    <a href="{{ request()->fullUrlWithQuery(['status' => null]) }}"
                        class="group inline-flex items-center gap-3 px-5 py-3 rounded-full bg-white/20 dark:bg-white/10 border border-white/30 dark:border-white/20 backdrop-blur-md transform transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:bg-blue-500/20 hover:border-blue-500/30 shadow-sm">
                        <!-- Animated Calendar Icon -->
                        <div
                            class="relative w-8 h-8 bg-blue-50 dark:bg-gray-800 rounded-md border border-blue-200 dark:border-blue-900 shadow-sm overflow-hidden flex flex-col group-hover:border-blue-400 transition-colors">
                            <div
                                class="h-2.5 w-full bg-blue-600 flex items-end justify-center pb-[1px] relative z-20 shadow-sm">
                                <!-- Spirals -->
                                <div class="flex gap-1">
                                    <div class="w-0.5 h-1.5 bg-white/60 rounded-full shadow-sm"></div>
                                    <div class="w-0.5 h-1.5 bg-white/60 rounded-full shadow-sm"></div>
                                    <div class="w-0.5 h-1.5 bg-white/60 rounded-full shadow-sm"></div>
                                </div>
                            </div>

                            <div
                                class="flex-1 flex items-center justify-center relative overflow-hidden bg-white dark:bg-gray-800">
                                <!-- Next Page (Background) -->
                                <span
                                    class="text-[10px] font-bold text-gray-400 dark:text-gray-600 z-0 scale-90">{{ $totalDays + 1 }}</span>

                                <!-- Tearing Page (Foreground) -->
                                <div
                                    class="absolute inset-0 bg-white dark:bg-gray-800 border-t border-gray-100 dark:border-gray-700 origin-top-left animate-tear-off z-10 flex items-center justify-center shadow-md">
                                    <span
                                        class="text-[10px] font-bold text-blue-600 dark:text-blue-400">{{ $totalDays }}</span>
                                    <!-- Subtle Torn Edge (Pseudo) -->
                                    <div class="absolute top-0 inset-x-0 h-[1px] bg-gray-200 dark:bg-gray-600"></div>
                                </div>
                            </div>

                            <style>
                                @keyframes tear-off {
                                    0% {
                                        transform: rotate(0deg) translateY(0);
                                        opacity: 1;
                                    }

                                    20% {
                                        transform: rotate(-5deg);
                                        /* Pull Anticipation */
                                    }

                                    40% {
                                        transform: rotate(15deg) translateY(2px);
                                        /* Start Tear */
                                    }

                                    100% {
                                        transform: rotate(45deg) translateY(20px) translateX(10px);
                                        /* Rip Away */
                                        opacity: 0;
                                    }
                                }

                                .animate-tear-off {
                                    animation: tear-off 2s cubic-bezier(0.68, -0.55, 0.27, 1.55) infinite;
                                    /* Elastic "Snap" feel */
                                    transform-origin: top left;
                                }
                            </style>
                        </div>
                        <div class="flex flex-col">
                            <span
                                class="text-[10px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400 group-hover:text-blue-600 dark:group-hover:text-blue-300">Days</span>
                            <span
                                class="text-sm font-bold text-gray-900 dark:text-white group-hover:text-blue-700 dark:group-hover:text-blue-400">{{ $totalDays }}</span>
                        </div>
                    </a>

                    <!-- OVERTIME -->
                    <a href="{{ request()->fullUrlWithQuery(['status' => 'overtime']) }}"
                        class="group inline-flex items-center gap-3 px-5 py-3 rounded-full bg-white/20 dark:bg-white/10 border border-white/30 dark:border-white/20 backdrop-blur-md transform transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:bg-pink-500/20 hover:border-pink-500/30 shadow-sm {{ $status === 'overtime' ? '!bg-pink-500/30 !border-pink-500/40 shadow-[0_0_15px_rgba(236,72,153,0.3)] -translate-y-1' : '' }}">
                        <!-- Animated Overtime Clock -->
                        <div
                            class="relative w-8 h-8 bg-white dark:bg-gray-800 rounded-full border border-pink-200 dark:border-pink-900 shadow-sm overflow-hidden flex items-center justify-center group-hover:border-pink-400 transition-colors">
                            <!-- Clock Face with Markers -->
                            <div
                                class="relative w-6 h-6 rounded-full border-[1.5px] border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-800/50">
                                <!-- Overtime Fill (Sweeping Pink Background) -->
                                <div class="absolute inset-0 rounded-full animate-clock-fill-hour"
                                    style="background: conic-gradient(from 0deg, var(--ot-color) 0deg, var(--ot-color) var(--fill-angle), transparent var(--fill-angle));">
                                </div>

                                <!-- Markers -->
                                <div
                                    class="absolute top-0.5 left-1/2 -translate-x-1/2 w-0.5 h-1 bg-gray-300 dark:bg-gray-500">
                                </div> <!-- 12 -->
                                <div
                                    class="absolute bottom-0.5 left-1/2 -translate-x-1/2 w-0.5 h-1 bg-gray-300 dark:bg-gray-500">
                                </div> <!-- 6 -->
                                <div
                                    class="absolute left-0.5 top-1/2 -translate-y-1/2 w-1 h-0.5 bg-gray-300 dark:bg-gray-500">
                                </div> <!-- 9 -->
                                <div
                                    class="absolute right-0.5 top-1/2 -translate-y-1/2 w-1 h-0.5 bg-gray-300 dark:bg-gray-500">
                                </div> <!-- 3 -->

                                <!-- Hour Hand (Small Black Needle) -->
                                <div
                                    class="absolute top-1/2 left-1/2 w-1.5 h-0.5 bg-gray-600 dark:bg-gray-400 origin-left -translate-y-1/2 animate-clock-hour rounded-full">
                                </div>

                                <!-- Minute Hand (Fast Spin) -->
                                <div
                                    class="absolute top-1/2 left-1/2 w-2.5 h-[1.5px] bg-pink-500 origin-left -translate-y-1/2 animate-clock-minute rounded-full shadow-[0_0_2px_rgba(236,72,153,0.8)]">
                                </div>

                                <!-- Center Dot -->
                                <div
                                    class="absolute top-1/2 left-1/2 w-1 h-1 bg-gray-700 dark:bg-gray-300 rounded-full -translate-x-1/2 -translate-y-1/2">
                                </div>
                            </div>

                            <style>
                                @property --fill-angle {
                                    syntax: '<angle>';
                                    initial-value: 0deg;
                                    inherits: false;
                                }

                                @keyframes clock-spin {
                                    0% {
                                        transform: translateY(-50%) rotate(-90deg);
                                    }

                                    100% {
                                        transform: translateY(-50%) rotate(270deg);
                                    }
                                }

                                @keyframes clock-fill {
                                    0% {
                                        --fill-angle: 0deg;
                                    }

                                    100% {
                                        --fill-angle: 360deg;
                                    }
                                }

                                .animate-clock-hour {
                                    animation: clock-spin 12s linear infinite;
                                }

                                .animate-clock-minute {
                                    animation: clock-spin 2s linear infinite;
                                }

                                .animate-clock-fill-hour {
                                    --ot-color: #fce7f3;
                                    /* pink-100 */
                                    animation: clock-fill 12s linear infinite;
                                    /* Synced with hour hand */
                                }

                                .dark .animate-clock-fill-hour {
                                    --ot-color: rgba(131, 24, 67, 0.4);
                                    /* pink-900/40 */
                                }
                            </style>
                        </div>
                        <div class="flex flex-col">
                            <span
                                class="text-[10px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400 group-hover:text-pink-600 dark:group-hover:text-pink-300 {{ $status === 'overtime' ? '!text-pink-700 dark:!text-pink-300' : '' }}">Overtime</span>
                            <span
                                class="text-sm font-bold text-gray-900 dark:text-white group-hover:text-pink-700 dark:group-hover:text-pink-400 {{ $status === 'overtime' ? '!text-pink-800 dark:!text-pink-400 underline decoration-2 underline-offset-2' : '' }}">{{ $totalOvertimeFormatted ?? $totalOvertime }}</span>
                        </div>
                    </a>

                    <!-- FULL DAY -->
                    <a href="{{ request()->fullUrlWithQuery(['status' => 'full_day']) }}"
                        class="group inline-flex items-center gap-3 px-5 py-3 rounded-full bg-white/20 dark:bg-white/10 border border-white/30 dark:border-white/20 backdrop-blur-md transform transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:bg-green-500/20 hover:border-green-500/30 shadow-sm {{ $status === 'full_day' ? '!bg-green-500/30 !border-green-500/40 shadow-[0_0_15px_rgba(34,197,94,0.3)] -translate-y-1' : '' }}">
                        <!-- Animated Full Day Icon (Circle Check) -->
                        <div
                            class="relative w-8 h-8 bg-white dark:bg-gray-800 rounded-full border border-green-200 dark:border-green-900 shadow-sm overflow-hidden flex items-center justify-center group-hover:border-green-400 transition-colors">
                            <svg class="w-5 h-5 text-green-500 dark:text-green-400" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <!-- Background Circle (Faint) -->
                                <circle cx="12" cy="12" r="9" class="text-green-100 dark:text-green-900 overflow-visible"
                                    stroke-width="2" />

                                <!-- Animated Progress Line (The "Full Day Line") -->
                                <circle cx="12" cy="12" r="9" class="animate-progress-circle origin-center -rotate-90"
                                    stroke-dasharray="56.5" stroke-dashoffset="56.5" />

                                <!-- Checkmark -->
                                <path d="M8 12.5l2.5 2.5 5.5 -5.5" class="animate-checkmark opacity-0" stroke-dasharray="12"
                                    stroke-dashoffset="12" />
                            </svg>

                            <style>
                                @keyframes progress-draw {
                                    0% {
                                        stroke-dashoffset: 56.5;
                                    }

                                    100% {
                                        stroke-dashoffset: 0;
                                    }
                                }

                                @keyframes check-draw {
                                    0% {
                                        stroke-dashoffset: 12;
                                        opacity: 0;
                                    }

                                    50% {
                                        opacity: 1;
                                    }

                                    100% {
                                        stroke-dashoffset: 0;
                                        opacity: 1;
                                    }
                                }

                                .animate-progress-circle {
                                    animation: progress-draw 1.5s ease-out forwards;
                                }

                                .group:hover .animate-progress-circle {
                                    animation: progress-draw-hover 1.5s ease-out forwards;
                                }

                                @keyframes progress-draw-hover {
                                    0% {
                                        stroke-dashoffset: 56.5;
                                    }

                                    100% {
                                        stroke-dashoffset: 0;
                                    }
                                }

                                .animate-checkmark {
                                    animation: check-draw 0.5s ease-out 1.2s forwards;
                                    /* Starts after circle is mostly done */
                                }

                                .group:hover .animate-checkmark {
                                    animation: check-draw-hover 0.5s ease-out 1.2s forwards;
                                }

                                @keyframes check-draw-hover {
                                    0% {
                                        stroke-dashoffset: 12;
                                        opacity: 0;
                                    }

                                    50% {
                                        opacity: 1;
                                    }

                                    100% {
                                        stroke-dashoffset: 0;
                                        opacity: 1;
                                    }
                                }
                            </style>
                        </div>
                        <div class="flex flex-col">
                            <span
                                class="text-[10px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400 group-hover:text-green-600 dark:group-hover:text-green-300 {{ $status === 'full_day' ? '!text-green-700 dark:!text-green-300' : '' }}">Full
                                Day</span>
                            <span
                                class="text-sm font-bold text-gray-900 dark:text-white group-hover:text-green-700 dark:group-hover:text-green-400 {{ $status === 'full_day' ? '!text-green-800 dark:!text-green-400 underline decoration-2 underline-offset-2' : '' }}">{{ $fullDayCount }}</span>
                        </div>
                    </a>

                    <!-- HALF DAY -->
                    <a href="{{ request()->fullUrlWithQuery(['status' => 'half_day']) }}"
                        class="group inline-flex items-center gap-3 px-5 py-3 rounded-full bg-white/20 dark:bg-white/10 border border-white/30 dark:border-white/20 backdrop-blur-md transform transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:bg-orange-500/20 hover:border-orange-500/30 shadow-sm {{ $status === 'half_day' ? '!bg-orange-500/30 !border-orange-500/40 shadow-[0_0_15px_rgba(249,115,22,0.3)] -translate-y-1' : '' }}">
                        <!-- Refined Animated Half Day Icon (50% Stroke with Dotted Remainder) -->
                        <div
                            class="relative w-8 h-8 bg-white dark:bg-gray-800 rounded-full border border-orange-200 dark:border-orange-900 shadow-sm overflow-hidden flex items-center justify-center group-hover:border-orange-400 transition-colors">
                            <svg class="w-5 h-5 text-orange-500 dark:text-orange-400" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <!-- Background Circle (Dotted - Represents Full Day placeholder) -->
                                <circle cx="12" cy="12" r="9" class="text-orange-200 dark:text-orange-900/50"
                                    stroke-dasharray="2 2.7" />

                                <!-- Animated Half Progress Line (Solid - Represents Half Day worked) -->
                                <circle cx="12" cy="12" r="9" class="animate-half-stroke origin-center -rotate-90"
                                    stroke-dasharray="56.5" stroke-dashoffset="56.5" />

                                <!-- Center Text removed as requested -->
                            </svg>

                            <style>
                                @keyframes half-stroke-draw {
                                    0% {
                                        stroke-dashoffset: 56.5;
                                    }

                                    100% {
                                        stroke-dashoffset: 28.25;
                                    }

                                    /* 50% of 56.5 */
                                }

                                .animate-half-stroke {
                                    animation: half-stroke-draw 1.5s ease-out forwards;
                                }

                                .group:hover .animate-half-stroke {
                                    animation: half-stroke-draw-hover 1.5s ease-out forwards;
                                }

                                @keyframes half-stroke-draw-hover {
                                    0% {
                                        stroke-dashoffset: 56.5;
                                    }

                                    100% {
                                        stroke-dashoffset: 28.25;
                                    }
                                }
                            </style>
                        </div>
                        <div class="flex flex-col">
                            <span
                                class="text-[10px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400 group-hover:text-orange-600 dark:group-hover:text-orange-300 {{ $status === 'half_day' ? '!text-orange-700 dark:!text-orange-300' : '' }}">Half
                                Day</span>
                            <span
                                class="text-sm font-bold text-gray-900 dark:text-white group-hover:text-orange-700 dark:group-hover:text-orange-400 {{ $status === 'half_day' ? '!text-orange-800 dark:!text-orange-400 underline decoration-2 underline-offset-2' : '' }}">{{ $halfDayCount }}</span>
                        </div>
                    </a>

                    <!-- EARLY LEAVE -->
                    <a href="{{ request()->fullUrlWithQuery(['status' => 'early_leave']) }}"
                        class="group inline-flex items-center gap-3 px-5 py-3 rounded-full bg-white/20 dark:bg-white/10 border border-white/30 dark:border-white/20 backdrop-blur-md transform transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:bg-yellow-500/20 hover:border-yellow-500/30 shadow-sm {{ $status === 'early_leave' ? '!bg-yellow-500/30 !border-yellow-500/40 shadow-[0_0_15px_rgba(234,179,8,0.3)] -translate-y-1' : '' }}">
                        <!-- Animated Early Leave Icon (75% Stroke with Dotted Remainder) -->
                        <div
                            class="relative w-8 h-8 bg-white dark:bg-gray-800 rounded-full border border-yellow-200 dark:border-yellow-900 shadow-sm overflow-hidden flex items-center justify-center group-hover:border-yellow-400 transition-colors">
                            <svg class="w-5 h-5 text-yellow-500 dark:text-yellow-400" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <!-- Background Circle (Dotted - Represents Full Day placeholder) -->
                                <circle cx="12" cy="12" r="9" class="text-yellow-200 dark:text-yellow-900/50"
                                    stroke-dasharray="2 2.7" />

                                <!-- Animated Progress Line (Solid - Represents Day worked before leaving early) -->
                                <circle cx="12" cy="12" r="9" class="animate-early-stroke origin-center -rotate-90"
                                    stroke-dasharray="56.5" stroke-dashoffset="56.5" />
                            </svg>

                            <style>
                                @keyframes early-stroke-draw {
                                    0% {
                                        stroke-dashoffset: 56.5;
                                    }

                                    100% {
                                        stroke-dashoffset: 14.125;
                                    }

                                    /* 75% of 56.5 (Left 25% empty) */
                                }

                                .animate-early-stroke {
                                    animation: early-stroke-draw 1.5s ease-out forwards;
                                }

                                .group:hover .animate-early-stroke {
                                    animation: early-stroke-draw-hover 1.5s ease-out forwards;
                                }

                                @keyframes early-stroke-draw-hover {
                                    0% {
                                        stroke-dashoffset: 56.5;
                                    }

                                    100% {
                                        stroke-dashoffset: 14.125;
                                    }
                                }
                            </style>
                        </div>
                        <div class="flex flex-col">
                            <span
                                class="text-[10px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400 group-hover:text-yellow-600 dark:group-hover:text-yellow-300 {{ $status === 'early_leave' ? '!text-yellow-700 dark:!text-yellow-300' : '' }}">Early</span>
                            <span
                                class="text-sm font-bold text-gray-900 dark:text-white group-hover:text-yellow-700 dark:group-hover:text-yellow-400 {{ $status === 'early_leave' ? '!text-yellow-800 dark:!text-yellow-400 underline decoration-2 underline-offset-2' : '' }}">{{ $earlyLeaveCount }}</span>
                        </div>
                    </a>

                    <!-- SHORT -->
                    <a href="{{ request()->fullUrlWithQuery(['status' => 'short']) }}"
                        class="group inline-flex items-center gap-3 px-5 py-3 rounded-full bg-white/20 dark:bg-white/10 border border-white/30 dark:border-white/20 backdrop-blur-md transform transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:bg-red-500/20 hover:border-red-500/30 shadow-sm {{ $status === 'short' ? '!bg-red-500/30 !border-red-500/40 shadow-[0_0_15px_rgba(239,68,68,0.3)] -translate-y-1' : '' }}">
                        <!-- Animated Short Attendance Icon (25% Stroke with Dashed Remainder) -->
                        <div
                            class="relative w-8 h-8 bg-white dark:bg-gray-800 rounded-full border border-red-200 dark:border-red-900 shadow-sm overflow-hidden flex items-center justify-center group-hover:border-red-400 transition-colors">
                            <svg class="w-5 h-5 text-red-500 dark:text-red-400" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <!-- Background Circle (Dashed - Represents Full Day placeholder) -->
                                <circle cx="12" cy="12" r="9" class="text-red-200 dark:text-red-900/50"
                                    stroke-dasharray="2 2.7" />

                                <!-- Animated Short Progress Line (Solid - Represents Short Day worked) -->
                                <circle cx="12" cy="12" r="9" class="animate-short-stroke origin-center -rotate-90"
                                    stroke-dasharray="56.5" stroke-dashoffset="56.5" />
                            </svg>

                            <style>
                                @keyframes short-stroke-draw {
                                    0% {
                                        stroke-dashoffset: 56.5;
                                    }

                                    100% {
                                        stroke-dashoffset: 42.375;
                                    }

                                    /* 25% of 56.5 (75% empty) */
                                }

                                .animate-short-stroke {
                                    animation: short-stroke-draw 1.5s ease-out forwards;
                                }

                                .group:hover .animate-short-stroke {
                                    animation: short-stroke-draw-hover 1.5s ease-out forwards;
                                }

                                @keyframes short-stroke-draw-hover {
                                    0% {
                                        stroke-dashoffset: 56.5;
                                    }

                                    100% {
                                        stroke-dashoffset: 42.375;
                                    }
                                }
                            </style>
                        </div>
                        <div class="flex flex-col">
                            <span
                                class="text-[10px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400 group-hover:text-red-600 dark:group-hover:text-red-300 {{ $status === 'short' ? '!text-red-700 dark:!text-red-300' : '' }}">Short</span>
                            <span
                                class="text-sm font-bold text-gray-900 dark:text-white group-hover:text-red-700 dark:group-hover:text-red-400 {{ $status === 'short' ? '!text-red-800 dark:!text-red-400 underline decoration-2 underline-offset-2' : '' }}">{{ $shortAttendanceCount }}</span>
                        </div>
                    </a>

                </div>
            </div>


            <!-- HISTORY SECTION -->
            <div class="mt-12">
                <h2 class="text-2xl font-bold mb-6 px-2">Attendance History</h2>

                <!-- FILTERS -->
                <form method="GET" class="mb-8 flex flex-wrap gap-4 px-2">
                    <!-- YEAR -->
                    <select name="year" class="grey-glass px-4 py-2 rounded-full text-sm">
                        <option value="">Year</option>
                        @for ($y = now()->year; $y >= now()->year - 5; $y--)
                            <option value="{{ $y }}" {{ ($year ?? '') == $y ? 'selected' : '' }}>
                                {{ $y }}
                            </option>
                        @endfor
                    </select>

                    <!-- MONTH -->
                    <select name="month" class="grey-glass px-4 py-2 rounded-full text-sm">
                        <option value="">Month</option>
                        @foreach (range(1, 12) as $m)
                            <option value="{{ sprintf('%02d', $m) }}" {{ ($month ?? '') == sprintf('%02d', $m) ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create()->month($m)->format('F') }}
                            </option>
                        @endforeach
                    </select>

                    <!-- DAY -->
                    <select name="day" class="grey-glass px-4 py-2 rounded-full text-sm">
                        <option value="">Day</option>
                        @foreach (range(1, 31) as $d)
                            <option value="{{ sprintf('%02d', $d) }}" {{ ($day ?? '') == sprintf('%02d', $d) ? 'selected' : '' }}>
                                {{ $d }}
                            </option>
                        @endforeach
                    </select>

                    <!-- APPLY -->
                    <button type="submit"
                        class="px-6 py-2 rounded-full bg-black text-white dark:bg-white dark:text-black font-medium hover:scale-105 transition text-sm">
                        Apply
                    </button>

                    <!-- RESET -->
                    <a href="{{ route('admin.show.employees.attendance', $user->id) }}"
                        class="grey-glass px-6 py-2 rounded-full text-sm hover:bg-white/10 transition">
                        Reset
                    </a>

                    <!-- TODAY -->
                    <a href="{{ route('admin.show.employees.attendance', array_merge(['user' => $user->id], ['year' => now()->year, 'month' => now()->format('m'), 'day' => now()->format('d')])) }}"
                        class="ml-auto px-6 py-2 rounded-full bg-blue-600 text-white font-medium hover:scale-105 transition text-sm shadow-lg shadow-blue-500/30">
                        Today
                    </a>
                </form>


                <!-- TABLE CONTAINER -->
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
                                <th class="px-5 py-4">Total Hours</th>
                                <th class="px-5 py-4 text-center">Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($attendances as $record)
                                <tr class="border-b border-white/20
                                                                           hover:bg-white/20 transition">

                                    <td class="px-5 py-4 font-medium capitalize">
                                        {{ \Carbon\Carbon::parse($record->date)->format('D, M d, Y') }}
                                    </td>

                                    <td class="px-5 py-4 text-green-600">
                                        {{ $record->clock_in ? \Carbon\Carbon::parse($record->clock_in)->format('h:i A') : '-' }}
                                    </td>

                                    <td class="px-5 py-4 text-red-600">
                                        {{ $record->clock_out ? \Carbon\Carbon::parse($record->clock_out)->format('h:i A') : '-' }}
                                    </td>

                                    <td class="px-5 py-4 text-orange-600 font-medium">
                                        @php
                                            $breakSeconds = $record->breaks->sum('duration') ?? 0;
                                            $hours = floor($breakSeconds / 3600);
                                            $mins = floor(($breakSeconds % 3600) / 60);
                                            $secs = $breakSeconds % 60;
                                        @endphp
                                        {{ sprintf('%02dh %02dm %02ds', $hours, $mins, $secs) }}
                                    </td>

                                    <td class="px-5 py-4 font-bold text-blue-600">
                                        @if($record->hours_worked)
                                            @php
                                                $totalSeconds = $record->hours_worked;
                                                $h = floor($totalSeconds / 3600);
                                                $m = floor(($totalSeconds % 3600) / 60);
                                                $s = $totalSeconds % 60;
                                            @endphp
                                            {{ sprintf('%02dh %02dm %02ds', $h, $m, $s) }}
                                        @else
                                            -
                                        @endif
                                        @if($record->overtime > 0)
                                            @php
                                                $otSeconds = $record->overtime;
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
                                        @if ($record->status == 'Full Day Present' || ($record->status == 'present' && (!$record->clock_out || $record->hours_worked >= 28800)))
                                            <span
                                                class="px-3 py-1 rounded-full bg-green-500/20 text-green-600 text-xs font-bold uppercase">
                                                {{ $record->status == 'present' && $record->hours_worked >= 28800 ? 'Full Day Present' : $record->status }}
                                            </span>
                                        @elseif($record->status == 'Half Day' || $record->status == 'Early Leave' || $record->status == 'late' || ($record->status == 'present' && $record->hours_worked >= 14400))
                                            <span
                                                class="px-3 py-1 rounded-full bg-yellow-500/20 text-yellow-600 text-xs font-bold uppercase">
                                                {{ $record->status == 'present' ? ($record->hours_worked >= 25200 ? 'Early Leave' : 'Half Day') : $record->status }}
                                            </span>
                                        @elseif($record->status == 'Short Attendance' || $record->status == 'absent' || ($record->status == 'present' && $record->hours_worked < 14400))
                                            <span
                                                class="px-3 py-1 rounded-full bg-red-500/20 text-red-600 text-xs font-bold uppercase">
                                                {{ $record->status == 'present' ? 'Short Attendance' : $record->status }}
                                            </span>
                                        @else
                                            <span
                                                class="px-3 py-1 rounded-full bg-gray-500/20 text-gray-600 text-xs font-bold uppercase">{{ $record->status }}</span>
                                        @endif
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="p-8 text-center text-gray-500">No attendance records found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>

        </div>
    </section>
@endsection