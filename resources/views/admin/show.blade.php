@extends('layouts.main')
@section('title', 'Leave Application')

@section('content')
    <section class="mt-0
               bg-glassLight dark:bg-glassDark
               backdrop-blur-2xl
               border border-white/30 dark:border-white/15
               p-6 rounded-[2.5rem]
               shadow-neuLight dark:shadow-neuDark">

        <!-- ===== HEADER ===== -->
        <div class="text-center mb-10">

            <div class="flex justify-center mb-4">
                <div class="p-6 rounded-full shadow-lg
                           bg-gradient-to-br
                           from-[#0f172a]
                           via-[#334155]
                           to-[#64748b]
                           text-white">
                    📝
                </div>
            </div>

            <h1 class="text-3xl md:text-4xl font-extrabold">
                Leave Application Details
            </h1>

            <p class="text-gray-700 dark:text-gray-300 mt-3 max-w-2xl mx-auto">
                Review the employee leave request and take necessary action.
            </p>
        </div>

        <!-- ===== ACTION BUTTONS ===== -->
        <div class="flex justify-center gap-4 mb-6">

            @if ($leave->status === 'pending')
                <form action="{{ route('admin.approve.leave', $leave) }}" method="POST">
                    @csrf
                    <button type="submit" class="px-6 py-2 rounded-full
                                   bg-green-600 text-white
                                   hover:scale-105 transition">
                        ✔ Approve
                    </button>
                </form>

                <form action="{{ route('admin.reject.leave', $leave) }}" method="POST"
                    onsubmit="return confirm('Reject this leave request?');">
                    @csrf
                    <button type="submit" class="px-6 py-2 rounded-full
                                   bg-red-600 text-white
                                   hover:scale-105 transition">
                        ✖ Reject
                    </button>
                </form>
            @endif

            <button onclick="printLeave()" class="px-6 py-2 rounded-full
                       bg-black text-white
                       dark:bg-white dark:text-black
                       hover:scale-105 transition">
                🖨️ Print Leave
            </button>
        </div>

        <!-- ===== PRINT SCRIPT ===== -->
        <script>
            function printLeave() {
                const printContent = document.getElementById('printArea').innerHTML;
                const originalContent = document.body.innerHTML;

                document.body.innerHTML = `
                    <html>
                        <head>
                            <title>Leave Application</title>
                            <style>
                                body { font-family: Arial; padding: 20px; }
                            </style>
                        </head>
                        <body>
                            ${printContent}
                        </body>
                    </html>
                `;

                window.print();
                document.body.innerHTML = originalContent;
                location.reload();
            }
        </script>

        <!-- ===== LEAVE LETTER ===== -->
        <div id="printArea" class="max-w-3xl mx-auto p-8
                   bg-white/30 dark:bg-black/40
                   backdrop-blur-md
                   border border-white/30
                   rounded-2xl
                   shadow-lg">

            <h2 class="text-xl font-bold mb-4">Leave Application</h2>

            <!-- Employee Details -->
            <p class="text-sm mb-4">
                <strong>Employee:</strong> {{ $leave->user->name }} <br>
                <strong>Email:</strong> {{ $leave->user->email }} <br>

                <strong>Department:</strong>
                {{ $leave->user->department->depart_name ?? 'N/A' }} <br>

                <strong>Designation:</strong>
                {{ $leave->user->designation->title ?? 'N/A' }} <br>

                <strong>Applied On:</strong>
                {{ $leave->created_at->format('d-m-Y') }}
            </p>

            <p class="mb-4">
                Subject:
                <strong>Request for {{ ucfirst($leave->leave_type) }} Leave</strong>
            </p>

            <p class="mb-4 leading-relaxed">
                The employee has requested
                <strong>{{ ucfirst($leave->leave_type) }} leave</strong>
                from
                <strong>{{ \Carbon\Carbon::parse($leave->start_date)->format('d-m-Y') }}</strong>
                to
                <strong>{{ \Carbon\Carbon::parse($leave->end_date)->format('d-m-Y') }}</strong>
                for a total of
                <strong>{{ $leave->total_days }} day(s)</strong>.
            </p>

            <div class="mb-6 p-4 rounded-lg bg-white/40 border border-white/40">
                <strong>Reason:</strong><br>
                {{ $leave->reason }}
            </div>

            <div class="flex justify-between mt-10 text-sm">
                <div>
                    <p>Status:
                        <strong class="
                            @if ($leave->status === 'approved') text-green-600
                            @elseif($leave->status === 'rejected') text-red-600
                            @else text-yellow-600 @endif">
                            {{ ucfirst($leave->status) }}
                        </strong>
                    </p>
                </div>

                <div class="text-right">
                    <p>Reviewed by,</p>
                    <p class="font-semibold">{{ auth()->user()->name }}</p>
                    <p class="text-xs">Administrator</p>
                </div>
            </div>

        </div>

    </section>
@endsection