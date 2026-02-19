@extends('layouts.master')
@section('title', 'Search')
@section('content')
    <section
        class="bg-glassLight dark:bg-glassDark
           backdrop-blur-2xl
           border border-white/30 dark:border-white/15
           p-6 rounded-[2.5rem]
           shadow-neuLight dark:shadow-neuDark">

        <!-- ===== SEARCH INTRO ===== -->
        <div class="text-center mb-10">

            <!-- ICON -->
            <div class="flex justify-center mb-6">
                <div
                    class="p-6 rounded-full shadow-lg
                   bg-gradient-to-br
                   from-[#0f172a]
                   via-[#334155]
                   to-[#64748b]
                   text-white
                   backdrop-blur-md">

                    <!-- SEARCH ICON -->
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="w-10 h-10">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35m1.85-5.65a7.5 7.5 0 1 1-15 0
                                               7.5 7.5 0 0 1 15 0Z" />
                    </svg>
                </div>
            </div>

            <!-- TITLE -->
            <h1 class="text-4xl font-extrabold tracking-tight mb-4">
                Search Results
            </h1>

            <!-- DESCRIPTION -->
            <p class="text-gray-700 dark:text-gray-300 max-w-2xl mx-auto leading-relaxed">
                Explore invoices and purchase records that match your search query.
                Easily track items, quantities, prices, and totals with precise results.
            </p>

            <p class="text-gray-600 dark:text-gray-400 mt-2 max-w-2xl mx-auto">
                Supports advanced filtering by
                <span class="font-semibold">date range</span>,
                invoice details, and item names — all within a modern glass interface.
            </p>

        </div>



        <h1 class="text-2xl font-bold mb-6">
            Search Results for:
            <span class="opacity-70">"{{ $query }}"</span>
        </h1>

        @if ($items->isEmpty())
            <p class="text-gray-600 dark:text-gray-400">
                No items found.
            </p>
        @else
            <!-- ===== DATE RANGE FILTER ===== -->
            <form method="GET" class="mb-8 flex flex-wrap items-end gap-4">

                <!-- KEEP SEARCH QUERY -->
                <input type="hidden" name="q" value="{{ $query }}">

                <!-- START DATE -->
                <div>
                    <label class="block text-xs mb-1 opacity-70">From</label>
                    <input type="date" name="start_date" value="{{ request('start_date') }}"
                        class="grey-glass
                        px-4 py-2 rounded-full
                   {{-- bg-white/30 dark:bg-black/40
                   backdrop-blur-md
                   border border-white/40 --}}
                   text-sm">
                </div>

                <!-- END DATE -->
                <div>
                    <label class="block text-xs mb-1 opacity-70">To</label>
                    <input type="date" name="end_date" value="{{ request('end_date') }}"
                        class="grey-glass
                        px-4 py-2 rounded-full
                   {{-- bg-white/30 dark:bg-black/40 --}}
                   {{-- backdrop-blur-md --}}
                   {{-- border border-white/40 --}}
                   text-sm">
                </div>

                <!-- APPLY -->
                <button type="submit"
                    class="px-6 py-2 rounded-full
               bg-black text-white
               dark:bg-white dark:text-black
               font-medium hover:scale-105 transition">
                    Apply
                </button>

                <!-- RESET -->
                <a href="{{ route('items.search', ['q' => $query]) }}"
                    class="grey-glass
                    px-6 py-2 rounded-full
               {{-- bg-white/30 dark:bg-black/40
               border border-white/40
               backdrop-blur-md --}}
               text-sm hover:scale-105 transition">
                    Reset
                </a>

            </form>

            <div
                class="overflow-x-auto rounded-2xl
               bg-white/30 dark:bg-black/40
               backdrop-blur-md
               border border-white/30">

                <table class="min-w-full text-sm border-collapse">
                    <thead>
                        <tr class="border-b border-white/30 dark:border-white/15">
                            <th class="px-4 py-3 text-left">Invoice #</th>
                            <th class="px-4 py-3 text-left">Customer</th>
                            <th class="px-4 py-3 text-left">Date</th>
                            <th class="px-4 py-3 text-left">Item</th>
                            <th class="px-4 py-3 text-center">Qty</th>
                            <th class="px-4 py-3 text-right">Price</th>
                            <th class="px-4 py-3 text-right">Line Total</th>
                            <th class="px-4 py-3 text-right">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($items as $item)
                            <tr
                                class="border-b border-white/20 dark:border-white/10
                           hover:bg-white/20 dark:hover:bg-white/5
                           transition">
                                <td class="px-4 py-3">
                                    {{ $item->invoice->invoice_number ?? '-' }}
                                </td>
                                <td class="px-4 py-3">
                                    @if (stripos($item->invoice->customer_name, $query) !== false)
                                        <span class="font-semibold text-blue-600">
                                            {{ $item->invoice->customer_name }}
                                        </span>
                                    @else
                                        {{ $item->invoice->customer_name ?? '-' }}
                                    @endif

                                </td>
                                <td class="px-4 py-3">
                                    {{ $item->invoice->date }}
                                </td>
                                <td class="px-4 py-3">


                                    @if (stripos($item->item, $query) !== false)
                                        <span class="font-semibold text-blue-600">
                                            {{ $item->item }}
                                        </span>
                                    @else
                                        {{ $item->item }}
                                    @endif
                                </td>

                                <td class="px-4 py-3 text-center">
                                    {{ $item->quantity }}
                                </td>
                                <td class="px-4 py-3 text-right">
                                    ₹{{ number_format($item->price, 2) }}
                                </td>
                                <td class="px-4 py-3 text-right font-semibold">
                                    ₹{{ number_format($item->line_total, 2) }}
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('invoices.show', $item->invoice->invoice_id) }}"
                                        class="underline text-green-500 opacity-70 hover:opacity-100">
                                        View
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div
                class="grey-glass
                mt-6 text-right text-lg font-bold
               {{-- bg-white/30 dark:bg-black/40
               backdrop-blur-md
               border border-white/30 --}}
               rounded-xl px-6 py-3">
                Total Amount:
                <span class="ml-2">
                    ₹{{ number_format($totalAmount, 2) }}
                </span>
            </div>
        @endif

    </section>

@endsection
