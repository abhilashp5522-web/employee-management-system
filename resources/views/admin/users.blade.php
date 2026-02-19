@extends('layouts.main')
@section('title', 'Dashboard')
@section('content')
    <section class="
                                                   border border-white/30 dark:border-white/15
                                                   rounded-[2.5rem] p-10
                                                   shadow-neuLight dark:shadow-neuDark
                                                   transition-all duration-500">

        <div class="max-w-6xl mx-auto">

            <!-- HEADER & ACTIONS -->
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6">
                <div>
                    <h1 class="text-4xl font-extrabold tracking-tight">Employees Overview</h1>
                    <p class="text-gray-600 dark:text-gray-400 mt-2">
                        View and manage all employees, including their <br>leave requests and attendance records.
                    </p>
                </div>

                <div
                    class="px-6 py-3 rounded-2xl bg-white/40 dark:bg-black/40 backdrop-blur-xl border border-white/20 shadow-lg">
                    <span
                        class="text-sm font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400 mr-2">Today:</span>
                    <span class="text-xl font-bold font-mono">{{ \Carbon\Carbon::now()->format('D, M d, Y') }}</span>
                </div>
            </div>



            <!-- MICRO-HUD STATS STRIP -->
            <div class="mb-10 overflow-x-auto no-scrollbar pb-2">
                <div class="flex gap-4 min-w-max px-2 md:justify-center py-2">

                    <!-- TOTAL EMPLOYEES -->
                    <a href="{{ route('admin.show.employess') }}"
                        class="group inline-flex items-center gap-3 px-5 py-3 rounded-full bg-gradient-to-br from-blue-50 to-blue-100 dark:from-gray-800 dark:to-gray-900 shadow-inner border border-white/20 backdrop-blur-md transform transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:bg-blue-100 dark:hover:bg-blue-900/20">

                        <!-- Google Contacts Style Icon -->
                        <div
                            class="relative w-10 h-10 bg-blue-600 rounded-full shadow-md flex items-center justify-center group-hover:bg-blue-700 transition-all duration-300">
                            <svg class="w-6 h-6 text-white" viewBox="0 0 24 24" fill="currentColor">
                                <path fill-rule="evenodd"
                                    d="M7.5 6a4.5 4.5 0 119 0 4.5 4.5 0 01-9 0zM3.751 20.105a8.25 8.25 0 0116.498 0 .75.75 0 01-.437.695A18.683 18.683 0 0112 22.5c-2.786 0-5.433-.608-7.812-1.7a.75.75 0 01-.437-.695z"
                                    clip-rule="evenodd" />
                            </svg>
                        </div>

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

                </div>
            </div>



            @if ($users->isEmpty())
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

                        {{-- <p class="text-gray-600 dark:text-gray-400 text-sm">
                            No records match the selected
                            {{ $year ? 'year' : '' }}
                            {{ $month ? 'month' : '' }}
                            {{ $day ? 'day' : '' }}.
                        </p> --}}

                        <div class="mt-6">
                            <a href="{{ route('admin.show.employess') }}"
                                class="px-6 py-3 rounded-full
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
            {{-- <h2 class="mt-12 mb-4 text-lg font-semibold">
                Start Date: {{ \Carbon\Carbon::parse($date)->format('d-m-Y') }}
            </h2> --}}

            <div class="overflow-x-auto rounded-2xl
                                                               grey-glass
                                                               border border-white/30
                                                               shadow-lg mb-10">

                <table class="min-w-full text-sm border-collapse">
                    <thead>
                        <tr class="border-b border-white/30 text-left">
                            <th class="px-5 py-4 ">Employee Name</th>
                            <th class="px-5 py-4 ">Department</th>
                            <th class="px-5 py-4 ">No of Leaves</th>
                            <th class="px-5 py-4 ">Join Date</th>
                            <th class="px-5 py-4 ">Approved Leaves</th>
                            <th class="px-5 py-4 ">Rejected Leaves</th>
                            <th class="px-5 py-4 ">Pending Leaves</th>
                            <th class="px-5 py-4 text-center">Actions</th>

                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($users as $user)
                            <tr
                                class="border-b border-white/20
                                                                                                                       hover:bg-white/20 transition">

                                <td class="px-5 py-4 font-medium">
                                    {{ $user->name }}
                                    <div class="text-xs text-gray-500">
                                        {{ $user->email }}
                                    </div>
                                </td>

                                <td class="px-5 py-4 font-medium">
                                    {{ $user->department->depart_name }}
                                    <div class="text-xs text-gray-500">
                                        {{ $user->designation->title }}
                                    </div>
                                </td>

                                <td class="px-5 py-4 capitalize">
                                    {{ $user->leaves_count }}
                                </td>

                                <td class="px-5 py-4">
                                    {{ \Carbon\Carbon::parse($user->created_at)->format('d-m-Y') }}
                                </td>

                                <td class="px-5 py-4 ">
                                    <span
                                        class="
                                                                                                                        px-3 py-1 rounded-full text-xs font-semibold bg-green-500/20 text-green-600">
                                        {{ $user->approvedLeavesCount }}
                                    </span>
                                </td>

                                <td class="px-5 py-4">
                                    <span
                                        class="
                                                                                                                        px-3 py-1 rounded-full text-xs font-semibold bg-red-500/20 text-red-600">
                                        {{ $user->rejectedLeavesCount }}
                                    </span>
                                </td>

                                <td class="px-5 py-4">
                                    <span
                                        class="
                                                                                                                        px-3 py-1 rounded-full text-xs font-semibold bg-yellow-500/20 text-yello-600">
                                        {{ $user->pendingLeavesCount }}
                                    </span>
                                </td>

                                {{-- <td class="px-5 py-4 text-center">
                                    <span
                                        class="
                                                                                                                        px-3 py-1 rounded-full text-xs font-semibold
                                                                                                                        @if ($leave->status === 'approved') bg-green-500/20 text-green-600
                                                                                                                        @elseif($leave->status === 'rejected') bg-red-500/20 text-red-600
                                                                                                                        @else bg-yellow-500/20 text-yellow-600 @endif">
                                        {{ ucfirst($leave->status) }}
                                    </span>
                                </td> --}}

                                <td class="px-5 py-4 text-center">
                                    <div class="flex justify-center gap-4 text-xs">
                                        <a href="{{ route('admin.show.employess.index', $user) }}"
                                            class="underline text-green-500 opacity-100 hover:opacity-100">
                                            View Leaves
                                        </a>

                                        <a href="{{ route('admin.show.employees.attendance', $user) }}"
                                            class="underline text-blue-500 opacity-100 hover:opacity-100">
                                            View Attendance
                                        </a>
                                    </div>
                                </td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>

    </section>
@endsection