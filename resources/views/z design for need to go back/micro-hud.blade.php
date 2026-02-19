<!-- MICRO-HUD STATS STRIP -->
<div class="mb-12 overflow-x-auto no-scrollbar pb-2">
    <div class="flex gap-4 min-w-max px-2 md:justify-center py-2">

        <!-- RESET FILTER
        <a href="{{ request()->fullUrlWithQuery(['status' => null]) }}" 
           class="group inline-flex items-center gap-3 px-5 py-3 rounded-full bg-white/20 dark:bg-white/10 border border-white/30 dark:border-white/20 backdrop-blur-md transform transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:bg-white/30 shadow-sm">
            <span class="text-gray-600 dark:text-gray-300 group-hover:text-white transition-colors">🔄</span>
            <div class="flex flex-col">
                <span class="text-[10px] font-bold uppercase tracking-wider text-gray-700 dark:text-gray-400 group-hover:text-gray-200">Filter</span>
                <span class="text-sm font-bold text-gray-900 dark:text-white group-hover:text-white">Reset</span>
            </div>
        </a> -->

        <!-- TOTAL HOURS -->
        <div class="inline-flex items-center gap-3 px-5 py-3 rounded-full bg-gradient-to-br from-gray-100 to-gray-200 dark:from-gray-800 dark:to-gray-900 shadow-inner border border-white/20 backdrop-blur-md transform transition-all duration-300 hover:-translate-y-1 hover:shadow-lg">
            <span class="text-gray-600 dark:text-gray-300">⏳</span>
            <div class="flex flex-col">
                <span class="text-[10px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">Hours</span>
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
        <div class="inline-flex items-center gap-3 px-5 py-3 rounded-full bg-gradient-to-br from-orange-50 to-orange-100 dark:from-gray-800 dark:to-gray-900 shadow-inner border border-white/20 backdrop-blur-md transform transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:bg-orange-100 dark:hover:bg-orange-900/20">
            <span class="text-orange-600 dark:text-orange-400">☕</span>
            <div class="flex flex-col">
                <span class="text-[10px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">Break</span>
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
            <div class="w-2 h-2 rounded-full bg-blue-600 shadow-[0_0_8px_rgba(37,99,235,0.6)]"></div>
            <div class="flex flex-col">
                <span class="text-[10px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400 group-hover:text-blue-600 dark:group-hover:text-blue-300">Days</span>
                <span class="text-sm font-bold text-gray-900 dark:text-white group-hover:text-blue-700 dark:group-hover:text-blue-400">{{ $totalDays }}</span>
            </div>
        </a>

        <!-- OVERTIME -->
        <a href="{{ request()->fullUrlWithQuery(['status' => 'overtime']) }}"
            class="group inline-flex items-center gap-3 px-5 py-3 rounded-full bg-white/20 dark:bg-white/10 border border-white/30 dark:border-white/20 backdrop-blur-md transform transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:bg-pink-500/20 hover:border-pink-500/30 shadow-sm {{ $status === 'overtime' ? '!bg-pink-500/30 !border-pink-500/40 shadow-[0_0_15px_rgba(236,72,153,0.3)] -translate-y-1' : '' }}">
            <div class="w-2 h-2 rounded-full bg-pink-500 shadow-[0_0_8px_rgba(236,72,153,0.6)]"></div>
            <div class="flex flex-col">
                <span class="text-[10px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400 group-hover:text-pink-600 dark:group-hover:text-pink-300 {{ $status === 'overtime' ? '!text-pink-700 dark:!text-pink-300' : '' }}">Overtime</span>
                <span class="text-sm font-bold text-gray-900 dark:text-white group-hover:text-pink-700 dark:group-hover:text-pink-400 {{ $status === 'overtime' ? '!text-pink-800 dark:!text-pink-400 underline decoration-2 underline-offset-2' : '' }}">{{ $totalOvertime }}</span>
            </div>
        </a>

        <!-- FULL DAY -->
        <a href="{{ request()->fullUrlWithQuery(['status' => 'full_day']) }}"
            class="group inline-flex items-center gap-3 px-5 py-3 rounded-full bg-white/20 dark:bg-white/10 border border-white/30 dark:border-white/20 backdrop-blur-md transform transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:bg-green-500/20 hover:border-green-500/30 shadow-sm {{ $status === 'full_day' ? '!bg-green-500/30 !border-green-500/40 shadow-[0_0_15px_rgba(34,197,94,0.3)] -translate-y-1' : '' }}">
            <div class="w-2 h-2 rounded-full bg-green-500 shadow-[0_0_8px_rgba(34,197,94,0.6)]"></div>
            <div class="flex flex-col">
                <span class="text-[10px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400 group-hover:text-green-600 dark:group-hover:text-green-300 {{ $status === 'full_day' ? '!text-green-700 dark:!text-green-300' : '' }}">Full Day</span>
                <span class="text-sm font-bold text-gray-900 dark:text-white group-hover:text-green-700 dark:group-hover:text-green-400 {{ $status === 'full_day' ? '!text-green-800 dark:!text-green-400 underline decoration-2 underline-offset-2' : '' }}">{{ $fullDayCount }}</span>
            </div>
        </a>

        <!-- HALF DAY -->
        <a href="{{ request()->fullUrlWithQuery(['status' => 'half_day']) }}"
            class="group inline-flex items-center gap-3 px-5 py-3 rounded-full bg-white/20 dark:bg-white/10 border border-white/30 dark:border-white/20 backdrop-blur-md transform transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:bg-orange-500/20 hover:border-orange-500/30 shadow-sm {{ $status === 'half_day' ? '!bg-orange-500/30 !border-orange-500/40 shadow-[0_0_15px_rgba(249,115,22,0.3)] -translate-y-1' : '' }}">
            <div class="w-2 h-2 rounded-full bg-orange-500 shadow-[0_0_8px_rgba(249,115,22,0.6)]"></div>
            <div class="flex flex-col">
                <span class="text-[10px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400 group-hover:text-orange-600 dark:group-hover:text-orange-300 {{ $status === 'half_day' ? '!text-orange-700 dark:!text-orange-300' : '' }}">Half Day</span>
                <span class="text-sm font-bold text-gray-900 dark:text-white group-hover:text-orange-700 dark:group-hover:text-orange-400 {{ $status === 'half_day' ? '!text-orange-800 dark:!text-orange-400 underline decoration-2 underline-offset-2' : '' }}">{{ $halfDayCount }}</span>
            </div>
        </a>

        <!-- EARLY LEAVE -->
        <a href="{{ request()->fullUrlWithQuery(['status' => 'early_leave']) }}"
            class="group inline-flex items-center gap-3 px-5 py-3 rounded-full bg-white/20 dark:bg-white/10 border border-white/30 dark:border-white/20 backdrop-blur-md transform transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:bg-yellow-500/20 hover:border-yellow-500/30 shadow-sm {{ $status === 'early_leave' ? '!bg-yellow-500/30 !border-yellow-500/40 shadow-[0_0_15px_rgba(234,179,8,0.3)] -translate-y-1' : '' }}">
            <div class="w-2 h-2 rounded-full bg-yellow-500 shadow-[0_0_8px_rgba(234,179,8,0.6)]"></div>
            <div class="flex flex-col">
                <span class="text-[10px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400 group-hover:text-yellow-600 dark:group-hover:text-yellow-300 {{ $status === 'early_leave' ? '!text-yellow-700 dark:!text-yellow-300' : '' }}">Early</span>
                <span class="text-sm font-bold text-gray-900 dark:text-white group-hover:text-yellow-700 dark:group-hover:text-yellow-400 {{ $status === 'early_leave' ? '!text-yellow-800 dark:!text-yellow-400 underline decoration-2 underline-offset-2' : '' }}">{{ $earlyLeaveCount }}</span>
            </div>
        </a>

        <!-- SHORT -->
        <a href="{{ request()->fullUrlWithQuery(['status' => 'short']) }}"
            class="group inline-flex items-center gap-3 px-5 py-3 rounded-full bg-white/20 dark:bg-white/10 border border-white/30 dark:border-white/20 backdrop-blur-md transform transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:bg-red-500/20 hover:border-red-500/30 shadow-sm {{ $status === 'short' ? '!bg-red-500/30 !border-red-500/40 shadow-[0_0_15px_rgba(239,68,68,0.3)] -translate-y-1' : '' }}">
            <div class="w-2 h-2 rounded-full bg-red-500 shadow-[0_0_8px_rgba(239,68,68,0.6)]"></div>
            <div class="flex flex-col">
                <span class="text-[10px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400 group-hover:text-red-600 dark:group-hover:text-red-300 {{ $status === 'short' ? '!text-red-700 dark:!text-red-300' : '' }}">Short</span>
                <span class="text-sm font-bold text-gray-900 dark:text-white group-hover:text-red-700 dark:group-hover:text-red-400 {{ $status === 'short' ? '!text-red-800 dark:!text-red-400 underline decoration-2 underline-offset-2' : '' }}">{{ $shortAttendanceCount }}</span>
            </div>
        </a>

    </div>
</div>