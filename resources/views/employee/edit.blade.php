@extends('layouts.master')
@section('title', 'Edit Invoice')
@section('content')

    <section
        class="mt-0
           bg-glassLight dark:bg-glassDark
           backdrop-blur-2xl
           border border-white/30 dark:border-white/15
           p-6 rounded-[2.5rem]
           shadow-neuLight dark:shadow-neuDark">

        <div class="max-w-4xl mx-auto p-4">

            <!-- ===== HEADER ===== -->
            <div class="mb-8 text-center">

                <div class="flex justify-center mb-4">
                    <div
                        class="p-6 rounded-full shadow-lg
                bg-gradient-to-br
                   from-[#0f172a]
                   via-[#334155]
                   to-[#64748b]
                   text-white
                   backdrop-blur-md">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="w-10 h-10">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M16.862 4.487l1.687 1.687a1.5 1.5 0 0 1 0 2.121l-8.25 8.25-3.75.75.75-3.75 8.25-8.25a1.5 1.5 0 0 1 2.121 0z" />
                        </svg>
                    </div>
                </div>

                <h1 class="text-3xl font-extrabold text-gray-900 dark:text-gray-100">
                    Edit Leave Request
                </h1>

                <p class="text-gray-700 dark:text-gray-300 mt-2 max-w-2xl mx-auto">
                    Update your leave dates or reason before approval.
                </p>

                <p class="text-gray-600 dark:text-gray-400 mt-3">
                    Only pending leave requests can be modified.
                </p>
            </div>

            <!-- ===== ERRORS ===== -->
            @if ($errors->any())
                <div
                    class="bg-red-500/10 text-red-600
                       border border-red-500/20
                       p-3 mb-4 rounded-xl">
                    <ul>
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- ===== FORM ===== -->
            <form action="{{ route('employee.show.leave.update.submit', $leave) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- DATES -->
                <div class="flex gap-4">
                    <div class="flex-1">
                        <label class="block text-sm">Start Date</label>
                        <input type="date" name="start_date" value="{{ old('start_date', $leave->start_date) }}"
                            class="grey-glass p-2 rounded-lg w-full" required>
                    </div>

                    <div class="flex-1">
                        <label class="block text-sm">End Date</label>
                        <input type="date" name="end_date" value="{{ old('end_date', $leave->end_date) }}"
                            class="grey-glass p-2 rounded-lg w-full" required>
                    </div>
                </div>

                <!-- LEAVE TYPE -->
                <div>
                    <label class="block text-sm">Leave Type</label>
                    <select name="leave_type" class="grey-glass p-2 rounded-lg w-full" required>
                        <option value="sick" {{ $leave->leave_type === 'sick' ? 'selected' : '' }}>
                            Sick Leave
                        </option>
                        <option value="casual" {{ $leave->leave_type === 'casual' ? 'selected' : '' }}>
                            Casual Leave
                        </option>
                        <option value="earned" {{ $leave->leave_type === 'earned' ? 'selected' : '' }}>
                            Earned Leave
                        </option>
                    </select>
                </div>

                <!-- REASON -->
                <div>
                    <label class="block text-sm">Reason</label>
                    <textarea name="reason" rows="4" class="grey-glass p-2 rounded-lg w-full" required>{{ old('reason', $leave->reason) }}</textarea>
                </div>

                <!-- STATUS INFO -->
                <div class="text-sm text-gray-600 dark:text-gray-400">
                    Current Status:
                    <span
                        class="font-semibold
                    @if ($leave->status === 'approved') text-green-600
                    @elseif($leave->status === 'rejected') text-red-600
                    @else text-yellow-600 @endif">
                        {{ ucfirst($leave->status) }}
                    </span>
                </div>

                <!-- SUBMIT -->
                <div class="text-right">
                    <button type="submit"
                        class="bg-black text-white
                           dark:bg-white dark:text-black
                           px-6 py-3 rounded-full font-medium
                           hover:scale-105 transition">
                        Update Leave
                    </button>
                </div>

            </form>
        </div>

    </section>

@endsection
