@extends('layouts.master')
@section('title', 'Invoice')
@section('content')
    <section
        class="mt-0
           bg-glassLight dark:bg-glassDark
           backdrop-blur-2xl
           border border-white/30 dark:border-white/15
           p-6 rounded-[2.5rem]
           shadow-neuLight dark:shadow-neuDark">

        <div class="text-center mb-10">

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
                            d="M6 3h12v16.5L15 18l-3 1.5L9 18l-3 1.5V3zm3 5h6m-6 4h4" />
                    </svg>
                </div>
            </div>

            <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 dark:text-gray-100">
                Leave Application Details
            </h1>

            <p class="text-gray-700 dark:text-gray-300 mt-3 max-w-2xl mx-auto leading-relaxed">
                Review the complete details of your leave request including dates,
                leave type, reason, and approval status.
            </p>

            <p class="text-gray-600 dark:text-gray-400 mt-2 max-w-2xl mx-auto">
                This leave application is subject to administrative approval.
            </p>

        </div>

        {{-- EDIT / DELETE BUTTONS
        <div class="flex justify-center gap-4 mb-4"> --}}

        {{-- EDIT --}}
        {{-- <a href="{{ route('invoices.edit', $invoice) }}"
                class="grey-glass px-6 py-2 rounded-full text-sm
               hover:scale-105 transition text-yellow-600">
                Edit
            </a> --}}

        {{-- DELETE --}}
        {{-- <form action="{{ route('invoices.destroy', $invoice) }}" method="POST"
                onsubmit="return confirm('Delete this invoice?');">
                @csrf
                @method('DELETE')

                <button type="submit"
                    class="grey-glass px-6 py-2 rounded-full text-sm
                   hover:scale-105 transition text-red-600">
                    Delete
                </button>
            </form>

        </div> --}}

        {{-- for the purpose of print button --}}

        <div class="flex justify-center mb-6">
            <button onclick="printInvoice()"
                class="px-6 py-2 rounded-full
               bg-black text-white
               dark:bg-white dark:text-black
               hover:scale-105 transition">
                🖨️ Print Invoice
            </button>
        </div>

        <script>
            function printInvoice() {
                const printContent = document.getElementById('printArea').innerHTML;
                const originalContent = document.body.innerHTML;

                document.body.innerHTML = `
            <html>
                <head>
                    <title>Invoice</title>
                    <style>
                        body {
                            font-family: Arial, sans-serif;
                            padding: 20px;
                        }
                        table {
                            width: 100%;
                            border-collapse: collapse;
                        }
                        th, td {
                            border: 1px solid #ccc;
                            padding: 8px;
                        }
                        th {
                            background: #f3f3f3;
                        }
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
        <div id="printArea"
            class="max-w-3xl mx-auto p-8
               bg-white/30 dark:bg-black/40
               backdrop-blur-md
               border border-white/30
               rounded-2xl
               shadow-lg">

            <h2 class="text-xl font-bold mb-4">
                Leave Application
            </h2>

            <p class="text-sm mb-4">
                <strong>Applied On:</strong>
                {{ $leave->created_at->format('d-m-Y') }}
            </p>

            <p class="text-sm mb-4">
                <strong>Employee Name:</strong> {{ $leave->user->name }} <br>
                <strong>Department:</strong>
                {{ $leave->user->department->depart_name ?? 'N/A' }} <br>
                <strong>Designation:</strong>
                {{ $leave->user->designation->title ?? 'N/A' }}
            </p>


            <p class="mb-4">
                To,<br>
                <strong>HR / Admin</strong>
            </p>

            <p class="mb-4">
                Subject: <strong>Request for {{ ucfirst($leave->leave_type) }} Leave</strong>
            </p>

            <p class="mb-4">
                Dear Sir/Madam,
            </p>

            <p class="mb-4 leading-relaxed">
                I would like to request
                <strong>{{ ucfirst($leave->leave_type) }} leave</strong>
                from
                <strong>{{ \Carbon\Carbon::parse($leave->start_date)->format('d-m-Y') }}</strong>
                to
                <strong>{{ \Carbon\Carbon::parse($leave->end_date)->format('d-m-Y') }}</strong>.
                The reason for my leave is mentioned below.
            </p>

            <p
                class="mb-6 p-4 rounded-lg
                  bg-white/40 dark:bg-black/50
                  border border-white/40">
                <strong>Reason:</strong><br>
                {{ $leave->reason }}
            </p>

            <p class="mb-6">
                Kindly grant approval for the same.
            </p>

            <div class="flex justify-between mt-10 text-sm">
                <div>
                    <p>
                        Status:
                        <strong
                            class="
                    @if ($leave->status === 'approved') text-green-600
                    @elseif($leave->status === 'rejected') text-red-600
                    @else text-yellow-600 @endif">
                            {{ ucfirst($leave->status) }}
                        </strong>
                    </p>

                    @if ($leave->status !== 'pending')
                        <p class="text-sm text-gray-600 mt-1">
                            {{ ucfirst($leave->status) }} by:
                            <strong>
                                {{ $leave->approver?->name ?? 'N/A' }}
                            </strong>
                        </p>
                    @endif
                </div>

                <div class="text-right">
                    <p>Yours sincerely,</p>
                    <p class="font-semibold">{{ auth()->user()->name }}</p>
                </div>
            </div>

        </div>

    </section>
@endsection
