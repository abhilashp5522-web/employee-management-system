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

        <p class="relative z-10 text-xs text-gray-500 dark:text-gray-400 font-bold uppercase tracking-widest mb-4">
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









<!-- TOTAL EMPLOYEES -->
<a href="{{ route('admin.show.employess') }}"
    class="group inline-flex items-center gap-3 px-5 py-3 rounded-full bg-gradient-to-br from-gray-100 to-gray-200 dark:from-gray-800 dark:to-gray-900 shadow-inner border border-white/20 backdrop-blur-md transform transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:border-blue-500/30">
    <div class="w-2 h-2 rounded-full bg-blue-600 shadow-[0_0_8px_rgba(37,99,235,0.6)]"></div>
    <div class="flex flex-col">
        <span
            class="text-[10px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400 group-hover:text-blue-600 dark:group-hover:text-blue-300">Total
            Employees</span>
        <span
            class="text-sm font-bold text-gray-900 dark:text-white group-hover:text-blue-700 dark:group-hover:text-blue-400 transition-colors">
            {{ $count }}
        </span>
    </div>
</a>