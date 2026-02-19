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
                Invoice Details
            </h1>

            <p class="text-gray-700 dark:text-gray-300 mt-3 max-w-2xl mx-auto leading-relaxed">
                Review the complete breakdown of this invoice including the purchase date,
                customer information, itemized details, and final billing summary.
            </p>

            <p class="text-gray-600 dark:text-gray-400 mt-2 max-w-2xl mx-auto">
                This section helps you quickly understand the structure and total
                costs associated with this transaction.
            </p>

        </div>

        {{-- EDIT / DELETE BUTTONS --}}
        <div class="flex justify-center gap-4 mb-4">

            {{-- EDIT --}}
            <a href="{{ route('invoices.edit', $invoice) }}"
                class="grey-glass px-6 py-2 rounded-full text-sm
               hover:scale-105 transition text-yellow-600">
                Edit
            </a>

            {{-- DELETE --}}
            <form action="{{ route('invoices.destroy', $invoice) }}" method="POST"
                onsubmit="return confirm('Delete this invoice?');">
                @csrf
                @method('DELETE')

                <button type="submit"
                    class="grey-glass px-6 py-2 rounded-full text-sm
                   hover:scale-105 transition text-red-600">
                    Delete
                </button>
            </form>

        </div>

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


        <div id="printArea"
            class="max-w-3xl mx-auto p-6
               bg-white/30 dark:bg-black/40
               backdrop-blur-md
               border border-white/30
               rounded-2xl
               shadow-lg">

            <h2 class="text-xl font-bold mb-4">
                Invoice: {{ $invoice->invoice_number }}
            </h2>

            <div class="flex justify-between mb-6 text-sm">
                <div class="space-y-1">
                    <div><strong>Date:</strong> {{ $invoice->date->format('d-m-Y') }}</div>
                    <div><strong>Customer:</strong> {{ $invoice->customer_name }}</div>
                </div>

                <div class="text-right space-y-1">
                    <div><strong>Subtotal:</strong> {{ number_format($invoice->subtotal, 2) }}</div>
                    <div><strong>Discount:</strong> {{ number_format($invoice->discount, 2) }}</div>
                    <div><strong>Tax:</strong> {{ number_format($invoice->tax, 2) }}</div>
                    <div class="font-bold text-lg">
                        <strong>Total:</strong> {{ number_format($invoice->total, 2) }}
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table
                    class="grey-glass
                    w-full table-auto border-collapse
                       {{-- bg-white/20 dark:bg-black/20
                       backdrop-blur-md
                       border border-white/30 --}}
                       rounded-xl overflow-hidden text-sm">

                    <thead>
                        <tr class="border-b border-white/30">
                            <th class="p-3 text-left">Item</th>
                            <th class="p-3 text-center">Qty</th>
                            <th class="p-3 text-right">Price</th>
                            <th class="p-3 text-right">Line</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($invoice->items as $it)
                            <tr class="border-b border-white/20">
                                <td class="p-3">{{ $it->item_name }}</td>
                                <td class="p-3 text-center">{{ $it->quantity }}</td>
                                <td class="p-3 text-right">{{ number_format($it->price, 2) }}</td>
                                <td class="p-3 text-right">{{ number_format($it->line_total, 2) }}</td>
                            </tr>
                        @endforeach

                        <tr class="font-bold">
                            <td colspan="3" class="p-3 text-right">Total</td>
                            <td class="p-3 text-right">
                                {{ number_format($invoice->total, 2) }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>

    </section>
@endsection
