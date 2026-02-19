@extends('layouts.main')
@section('title', 'Dashboard')
@section('content')
    <section class="
                       border border-white/30 dark:border-white/15
                       rounded-[2.5rem] p-10
                       shadow-neuLight dark:shadow-neuDark
                       transition-all duration-500">

        <div class="max-w-6xl mx-auto">

            <!-- ===== HEADER ===== -->
            <div class="mb-12 text-center">

                <!-- ICON -->
                <div class="flex justify-center mb-6">
                    <div class="p-6 rounded-full shadow-lg
                            bg-gradient-to-br
                               from-[#0f172a]
                               via-[#334155]
                               to-[#64748b]
                               text-white
                               backdrop-blur-md">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="w-10 h-10">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12h6m-6 4h6m-3-12h.01M9 4h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H9a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2z" />
                        </svg>
                    </div>
                </div>

                <h1 class="text-4xl font-extrabold tracking-tight mb-4">
                    Applied Leave Overview
                </h1>

                <p class="text-gray-700 dark:text-gray-300 max-w-2xl mx-auto leading-relaxed">
                    View all leave requests submitted by you along with their current approval status.
                </p>

                <p class="text-gray-600 dark:text-gray-400 mt-2 max-w-2xl mx-auto">
                    Leave requests are reviewed and updated by the administrator.
                </p>

                <div class="mt-8">
                    <a href="#" class="px-8 py-4 rounded-full
                                       bg-black text-white
                                       dark:bg-white dark:text-black
                                       font-medium hover:scale-105 transition">
                        Apply New Leave
                    </a>
                </div>
            </div>


            <!-- MICRO-HUD STATS STRIP -->
            <div class="mb-4 overflow-x-auto no-scrollbar pb-2">
                <div class="flex gap-4 min-w-max px-2 md:justify-center py-2">

                    <!-- TOTAL LEAVES -->
                    <a href="{{ route('admin.show.leave.index', request()->except('status')) }}"
                        class="group inline-flex items-center gap-3 px-5 py-3 rounded-full bg-gradient-to-br from-gray-100 to-gray-200 dark:from-gray-800 dark:to-gray-900 shadow-inner border border-white/20 backdrop-blur-md transform transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:border-blue-500/30">
                        <div class="w-2 h-2 rounded-full bg-blue-600 shadow-[0_0_8px_rgba(37,99,235,0.6)]"></div>
                        <div class="flex flex-col">
                            <span
                                class="text-[10px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400 group-hover:text-blue-600 dark:group-hover:text-blue-300">Total</span>
                            <span
                                class="text-sm font-bold text-gray-900 dark:text-white group-hover:text-blue-700 dark:group-hover:text-blue-400 transition-colors {{ !$status ? 'underline decoration-2 underline-offset-2 decoration-blue-500' : '' }}">
                                {{ $count }}
                            </span>
                        </div>
                    </a>

                    <!-- APPROVED -->
                    <a href="{{ route('admin.show.leave.index', array_merge(request()->query(), ['status' => 'approved'])) }}"
                        class="group inline-flex items-center gap-3 px-5 py-3 rounded-full bg-white/20 dark:bg-white/10 border border-white/30 dark:border-white/20 backdrop-blur-md transform transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:bg-green-500/20 hover:border-green-500/30 shadow-sm {{ $status === 'approved' ? '!bg-green-500/30 !border-green-500/40 shadow-[0_0_15px_rgba(34,197,94,0.3)] -translate-y-1' : '' }}">
                        <div class="w-2 h-2 rounded-full bg-green-500 shadow-[0_0_8px_rgba(34,197,94,0.6)]"></div>
                        <div class="flex flex-col">
                            <span
                                class="text-[10px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400 group-hover:text-green-600 dark:group-hover:text-green-300 {{ $status === 'approved' ? '!text-green-700 dark:!text-green-300' : '' }}">Approved</span>
                            <span
                                class="text-sm font-bold text-gray-900 dark:text-white group-hover:text-green-700 dark:group-hover:text-green-400 {{ $status === 'approved' ? '!text-green-800 dark:!text-green-400 underline decoration-2 underline-offset-2' : '' }}">{{ $approvedLeavesCount }}</span>
                        </div>
                    </a>

                    <!-- PENDING -->
                    <a href="{{ route('admin.show.leave.index', array_merge(request()->query(), ['status' => 'pending'])) }}"
                        class="group inline-flex items-center gap-3 px-5 py-3 rounded-full bg-white/20 dark:bg-white/10 border border-white/30 dark:border-white/20 backdrop-blur-md transform transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:bg-yellow-500/20 hover:border-yellow-500/30 shadow-sm {{ $status === 'pending' ? '!bg-yellow-500/30 !border-yellow-500/40 shadow-[0_0_15px_rgba(234,179,8,0.3)] -translate-y-1' : '' }}">
                        <div class="w-2 h-2 rounded-full bg-yellow-500 shadow-[0_0_8px_rgba(234,179,8,0.6)]"></div>
                        <div class="flex flex-col">
                            <span
                                class="text-[10px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400 group-hover:text-yellow-600 dark:group-hover:text-yellow-300 {{ $status === 'pending' ? '!text-yellow-700 dark:!text-yellow-300' : '' }}">Pending</span>
                            <span
                                class="text-sm font-bold text-gray-900 dark:text-white group-hover:text-yellow-700 dark:group-hover:text-yellow-400 {{ $status === 'pending' ? '!text-yellow-800 dark:!text-yellow-400 underline decoration-2 underline-offset-2' : '' }}">{{ $pendingLeavesCount }}</span>
                        </div>
                    </a>

                    <!-- REJECTED -->
                    <a href="{{ route('admin.show.leave.index', array_merge(request()->query(), ['status' => 'rejected'])) }}"
                        class="group inline-flex items-center gap-3 px-5 py-3 rounded-full bg-white/20 dark:bg-white/10 border border-white/30 dark:border-white/20 backdrop-blur-md transform transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:bg-red-500/20 hover:border-red-500/30 shadow-sm {{ $status === 'rejected' ? '!bg-red-500/30 !border-red-500/40 shadow-[0_0_15px_rgba(239,68,68,0.3)] -translate-y-1' : '' }}">
                        <div class="w-2 h-2 rounded-full bg-red-500 shadow-[0_0_8px_rgba(239,68,68,0.6)]"></div>
                        <div class="flex flex-col">
                            <span
                                class="text-[10px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400 group-hover:text-red-600 dark:group-hover:text-red-300 {{ $status === 'rejected' ? '!text-red-700 dark:!text-red-300' : '' }}">Rejected</span>
                            <span
                                class="text-sm font-bold text-gray-900 dark:text-white group-hover:text-red-700 dark:group-hover:text-red-400 {{ $status === 'rejected' ? '!text-red-800 dark:!text-red-400 underline decoration-2 underline-offset-2' : '' }}">{{ $rejectedLeavesCount }}</span>
                        </div>
                    </a>

                </div>
            </div>


            <!-- ===== LEAVE HISTORY FILTERS ===== -->
            <h2 class="text-2xl font-bold mb-6 px-2">Leave History</h2>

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
                <a href="{{ route('admin.show.leave.index') }}"
                    class="grey-glass px-6 py-2 rounded-full text-sm hover:bg-white/10 transition">
                    Reset
                </a>

                <!-- TODAY -->
                <a href="{{ route('admin.show.leave.index', ['year' => now()->year, 'month' => now()->format('m'), 'day' => now()->format('d')]) }}"
                    class="ml-auto px-6 py-2 rounded-full bg-blue-600 text-white font-medium hover:scale-105 transition text-sm shadow-lg shadow-blue-500/30">
                    Today
                </a>
            </form>


            <!-- ===== DATE SORT FILTER ===== -->
            <!-- <div class="mb-10 flex justify-center gap-4"> -->

            <!-- ASCENDING -->
            {{-- <a href="{{ route('invoices.index', array_merge(request()->query(), ['sort' => 'asc'])) }}#totals"
                class="grey-glass
                           px-6 py-2 rounded-full
                           text-sm hover:scale-105 transition
                           {{ ($sort ?? 'desc') === 'asc' ? 'font-semibold ring-2 ring-black/40 dark:ring-white/40' : '' }}">
                Date ↑ Ascending
            </a> --}}

            <!-- DESCENDING -->
            {{-- <a href="{{ route('invoices.index', array_merge(request()->query(), ['sort' => 'desc'])) }}#totals"
                class="grey-glass
                           px-6 py-2 rounded-full
                           text-sm hover:scale-105 transition
                           {{ ($sort ?? 'desc') === 'desc' ? 'font-semibold ring-2 ring-black/40 dark:ring-white/40' : '' }}">
                Date ↓ Descending
            </a> --}}

            <!-- </div> -->



            @if ($leaves->isEmpty())
                <div class="mt-16 flex justify-center">
                    <div class="px-40 py-8 rounded-3xl
                                           grey-glass
                                           shadow-neuLight dark:shadow-neuDark
                                           text-center max-w-md">

                        <!-- ICON -->
                        <div class="flex justify-center mb-4">
                            <div class="p-4 rounded-full
                                                   bg-white/40 dark:bg-black/50
                                                   border border-white/40">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                    stroke="currentColor" class="w-8 h-8 opacity-70">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3 3v18h18M9 9h.01M15 9h.01M9 15h.01M15 15h.01" />
                                </svg>
                            </div>
                        </div>

                        <h3 class="text-xl font-semibold mb-2">
                            No invoices found
                        </h3>

                        <p class="text-gray-600 dark:text-gray-400 text-sm">
                            No records match the selected
                            {{ $year ? 'year' : '' }}
                            {{ $month ? 'month' : '' }}
                            {{ $day ? 'day' : '' }}.
                        </p>

                        <div class="mt-6">
                            <a href="{{ route('admin.show.leave.index') }}" class="px-6 py-3 rounded-full
                                                  bg-black text-white
                                                  dark:bg-white dark:text-black
                                                  text-sm font-medium
                                                  hover:scale-105 transition">
                                Clear Filters
                            </a>
                        </div>

                    </div>
                </div>
            @endif

            <!-- ===== LEAVE GROUPS ===== -->
            @foreach ($leaves as $date => $group)
                <h2 class="mt-12 mb-4 text-lg font-semibold">
                    Start Date: {{ \Carbon\Carbon::parse($date)->format('d-m-Y') }}
                </h2>

                <div class="overflow-x-auto rounded-2xl
                                               grey-glass
                                               border border-white/30
                                               shadow-lg mb-10">

                    <table class="min-w-full text-sm border-collapse">
                        <thead>
                            <tr class="border-b border-white/30 text-left">
                                <th class="px-5 py-4">Employee</th>
                                <th class="px-5 py-4">Leave Type</th>
                                <th class="px-5 py-4">Start Date</th>
                                <th class="px-5 py-4">End Date</th>
                                <th class="px-5 py-4">Total Days</th>
                                <th class="px-5 py-4 text-center">Status</th>
                                <th class="px-5 py-4 text-center">Actions</th>

                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($group as $leave)
                                <tr class="border-b border-white/20
                                                                           hover:bg-white/20 transition">

                                    <td class="px-5 py-4 font-medium">
                                        {{ $leave->user->name }}
                                        <div class="text-xs text-gray-500">
                                            {{ $leave->user->email }}
                                        </div>
                                    </td>

                                    <td class="px-5 py-4 capitalize">
                                        {{ $leave->leave_type }}
                                    </td>

                                    <td class="px-5 py-4">
                                        {{ \Carbon\Carbon::parse($leave->start_date)->format('d-m-Y') }}
                                    </td>

                                    <td class="px-5 py-4">
                                        {{ \Carbon\Carbon::parse($leave->end_date)->format('d-m-Y') }}
                                    </td>

                                    <td class="px-5 py-4">
                                        {{ $leave->total_days }}
                                    </td>

                                    <td class="px-5 py-4 text-center">
                                        <span class="
                                                                            px-3 py-1 rounded-full text-xs font-semibold
                                                                            @if ($leave->status === 'approved') bg-green-500/20 text-green-600
                                                                            @elseif($leave->status === 'rejected') bg-red-500/20 text-red-600
                                                                            @else bg-yellow-500/20 text-yellow-600 @endif">
                                            {{ ucfirst($leave->status) }}
                                        </span>
                                    </td>

                                    <td class="px-5 py-4 text-center">
                                        <div class="flex justify-center gap-4 text-xs">
                                            <a href="{{ route('admin.show.leave', $leave) }}"
                                                class="underline text-green-500 opacity-100 hover:opacity-100">
                                                View
                                            </a>

                                            {{-- <a href="{{ route('employee.leave.edit', $leave) }}"
                                                class="underline text-yellow-500 opacity-100 hover:opacity-100">
                                                Edit
                                            </a>

                                            <form action="{{ route('employee.leaves.destroy', $leave) }}" method="POST"
                                                onsubmit="return confirm('Delete this invoice?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="underline text-red-500 opacity-100 hover:opacity-100">
                                                    Delete
                                                </button>
                                            </form> --}}
                                        </div>
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endforeach

        </div>

    </section>
@endsection