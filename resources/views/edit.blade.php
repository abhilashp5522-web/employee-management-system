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
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke-width="1.5" stroke="currentColor" class="w-10 h-10">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M16.862 4.487l1.687 1.687a1.5 1.5 0 0 1 0 2.121l-8.25 8.25-3.75.75.75-3.75 8.25-8.25a1.5 1.5 0 0 1 2.121 0z" />
                    </svg>
                </div>
            </div>

            <h1 class="text-3xl font-extrabold text-gray-900 dark:text-gray-100">
                Edit Invoice
            </h1>

            <p class="text-gray-700 dark:text-gray-300 mt-2 max-w-2xl mx-auto">
                Update invoice details, customer information, and item pricing.
            </p>

            <p class="text-gray-600 dark:text-gray-400 mt-3">
                Changes are recalculated automatically.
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
        <form action="{{ route('invoices.update', $invoice) }}"
              method="post"
              id="invoiceForm"
              class="space-y-4">
            @csrf
            @method('PUT')

            <!-- DATE & CUSTOMER -->
            <div class="flex gap-4">
                <div>
                    <label class="block text-sm">Date</label>
                    <input type="date" name="date"
                        value="{{ old('date', $invoice->date->format('Y-m-d')) }}"
                        class="grey-glass
                        {{-- bg-white/40 dark:bg-black/40
                               backdrop-blur-md
                               border border-white/40 --}}
                               p-2 rounded-lg">
                </div>

                <div class="flex-1">
                    <label class="block text-sm">Customer</label>
                    <input type="text" name="customer_name"
                        value="{{ old('customer_name', $invoice->customer_name) }}"
                        class="grey-glass
                        {{-- bg-white/40 dark:bg-black/40
                               backdrop-blur-md
                               border border-white/40 --}}
                               p-2 rounded-lg w-full">
                </div>
            </div>

            <!-- ITEMS TABLE -->
            <div>
                <h2 class="font-semibold mb-2">Items</h2>

                <table
                    class="grey-glass
                    w-full table-auto border-collapse
                           {{-- bg-white/30 dark:bg-black/40
                           backdrop-blur-md
                           border border-white/30 --}}
                           rounded-xl overflow-hidden">

                    <thead>
                        <tr class="border-b border-white/30">
                            <th class="p-2">Item</th>
                            <th class="p-2 w-24">Qty</th>
                            <th class="p-2 w-36">Price</th>
                            <th class="p-2 w-36">Line Total</th>
                            <th class="p-2 w-20"></th>
                        </tr>
                    </thead>

                    <tbody id="itemsBody">
                        @foreach ($invoice->items as $i => $it)
                            <tr class="item-row border-b border-white/20">
                                <td class="p-2">
                                    <input type="text"
                                           name="items[{{ $i }}][item]"
                                           value="{{ $it->item }}"
                                           class="w-full p-2 rounded-lg
                                                  bg-white/40 dark:bg-black/40
                                                  border border-white/40">
                                </td>

                                <td class="p-2">
                                    <input type="number"
                                           name="items[{{ $i }}][quantity]"
                                           value="{{ $it->quantity }}"
                                           min="1"
                                           class="w-full p-2 qty rounded-lg
                                                  bg-white/40 dark:bg-black/40
                                                  border border-white/40">
                                </td>

                                <td class="p-2">
                                    <input type="number"
                                           step="0.01"
                                           name="items[{{ $i }}][price]"
                                           value="{{ $it->price }}"
                                           class="w-full p-2 price rounded-lg
                                                  bg-white/40 dark:bg-black/40
                                                  border border-white/40">
                                </td>

                                <td class="p-2 line-total text-right">
                                    {{ number_format($it->line_total, 2) }}
                                </td>

                                <td class="p-2 text-center">
                                    <button type="button" class="remove-row text-red-500">✖</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-2">
                    <button type="button" id="addRow"
                        class="bg-black text-white
                               dark:bg-white dark:text-black
                               px-4 py-2 rounded-full text-sm hover:scale-105 transition">
                        + Add Item
                    </button>
                </div>
            </div>

            <!-- TOTALS -->
            <div class="flex justify-end gap-6">
                <div class="w-64">
                    <label class="block text-sm">Subtotal</label>
                    <div id="subtotal"
                        class="grey-glass
                        {{-- bg-white/30 dark:bg-black/40
                               backdrop-blur-md
                               border border-white/40 --}}
                               p-2 rounded-lg">
                        {{ number_format($invoice->subtotal, 2) }}
                    </div>
                </div>

                <div class="w-48">
                    <label class="block text-sm">Discount</label>
                    <input type="number" step="0.01"
                        name="discount" id="discount"
                        value="{{ $invoice->discount }}"
                        class="grey-glass
                        w-full p-2 rounded-lg
                               {{-- bg-white/40 dark:bg-black/40
                               border border-white/40 --}}
                               ">
                </div>

                <div class="w-48">
                    <label class="block text-sm">Tax</label>
                    <input type="number" step="0.01"
                        name="tax" id="tax"
                        value="{{ $invoice->tax }}"
                        class="grey-glass
                        w-full p-2 rounded-lg
                               {{-- bg-white/40 dark:bg-black/40
                               border border-white/40 --}}
                               ">
                </div>

                <div class="w-64">
                    <label class="block text-sm">Total</label>
                    <div id="total"
                        class="grey-glass
                        {{-- bg-white/30 dark:bg-black/40
                               backdrop-blur-md
                               border border-white/40 --}}
                               p-2 rounded-lg font-bold">
                        {{ number_format($invoice->total, 2) }}
                    </div>
                </div>
            </div>

            <!-- SUBMIT -->
            <div class="text-right">
                <button type="submit"
                    class="bg-black text-white
                           dark:bg-white dark:text-black
                           px-6 py-3 rounded-full font-medium hover:scale-105 transition">
                    Update Invoice
                </button>
            </div>

        </form>
    </div>

    <script>
document.addEventListener('DOMContentLoaded', () => {

    // start index based on existing rows
    let idx = document.querySelectorAll('#itemsBody .item-row').length;

    function recalc() {
        const rows = document.querySelectorAll('#itemsBody .item-row');
        let subtotal = 0;

        rows.forEach(row => {
            const qty = parseFloat(row.querySelector('.qty')?.value || 0);
            const price = parseFloat(row.querySelector('.price')?.value || 0);
            const line = qty * price;

            const lineCell = row.querySelector('.line-total');
            if (lineCell) lineCell.textContent = line.toFixed(2);

            subtotal += line;
        });

        document.getElementById('subtotal').textContent = subtotal.toFixed(2);

        const discount = parseFloat(document.getElementById('discount').value || 0);
        const tax = parseFloat(document.getElementById('tax').value || 0);

        const total = subtotal - discount + tax;
        document.getElementById('total').textContent = total.toFixed(2);
    }

    // Add new row
    document.getElementById('addRow').addEventListener('click', () => {
        const tbody = document.getElementById('itemsBody');
        const tr = document.createElement('tr');
        tr.className = 'item-row border-b border-white/20';

        tr.innerHTML = `
            <td class="p-2">
                <input type="text" name="items[${idx}][item]"
                    class="w-full p-2 rounded-lg
                           bg-white/40 dark:bg-black/40
                           border border-white/40" />
            </td>
            <td class="p-2">
                <input type="number" name="items[${idx}][quantity]"
                    class="w-full p-2 qty rounded-lg
                           bg-white/40 dark:bg-black/40
                           border border-white/40"
                    min="1" value="1" />
            </td>
            <td class="p-2">
                <input type="number" step="0.01" name="items[${idx}][price]"
                    class="w-full p-2 price rounded-lg
                           bg-white/40 dark:bg-black/40
                           border border-white/40"
                    value="0.00" />
            </td>
            <td class="p-2 line-total text-right">0.00</td>
            <td class="p-2 text-center">
                <button type="button" class="remove-row text-red-500">✖</button>
            </td>
        `;

        tbody.appendChild(tr);
        idx++;
    });

    // Recalculate on input
    document.getElementById('itemsBody').addEventListener('input', e => {
        if (e.target.matches('.qty') || e.target.matches('.price')) {
            recalc();
        }
    });

    // Remove row
    document.getElementById('itemsBody').addEventListener('click', e => {
        if (e.target.matches('.remove-row')) {
            e.target.closest('tr').remove();
            recalc();
        }
    });

    document.getElementById('discount').addEventListener('input', recalc);
    document.getElementById('tax').addEventListener('input', recalc);

    // Initial calculation for EDIT page
    recalc();
});
</script>

</section>

@endsection
