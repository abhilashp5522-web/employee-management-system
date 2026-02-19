@extends('layouts.master')
@section('title', 'Dashboard')
@section('content')
    <section
        class="
           border border-white/30 dark:border-white/15
           rounded-[2.5rem] p-10
           shadow-neuLight dark:shadow-neuDark
           transition-all duration-500">

        <div class="max-w-6xl mx-auto">

            <!-- ===== HEADER ===== -->
            <div class="mb-14 text-center">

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
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="w-10 h-10">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12h6m-6 4h6m-3-12h.01M9 4h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H9a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2z" />
                        </svg>
                    </div>
                </div>

                <!-- TITLE -->
                <h1 class="text-4xl font-extrabold tracking-tight mb-4">
                    Daily Invoices Overview
                </h1>

                <!-- DESCRIPTION -->
                <p class="text-gray-700 dark:text-gray-300 max-w-2xl mx-auto leading-relaxed">
                    View and manage your daily purchase invoices in a clean and organized format.
                    Quickly review totals, item counts, and customer details — all inside a modern
                    glass interface.
                </p>

                <p class="text-gray-600 dark:text-gray-400 mt-2 max-w-2xl mx-auto">
                    Designed to support advanced features like
                    <span class="font-semibold">monthly filtering</span>
                    and detailed purchase summaries.
                </p>

                <!-- CTA -->
                <div class="mt-8">
                    <a href="{{ route('invoices.create') }}"
                        class="px-8 py-4 rounded-full
                          bg-black text-white
                          dark:bg-white dark:text-black
                          font-medium 
                          hover:scale-105 transition">
                        Create New Invoice
                    </a>
                </div>
            </div>

            <!-- ===== FILTERS ===== -->
            <form method="GET" class="mb-12 flex flex-wrap justify-center gap-4">

                <!-- YEAR -->
                <select name="year"
                    class="grey-glass
                    px-4 py-2 rounded-full
               {{-- bg-white/30 dark:bg-black/40
               backdrop-blur-md
               border border-white/40 --}}
               text-sm">
                    <option value="">Year</option>
                    @for ($y = now()->year; $y >= now()->year - 5; $y--)
                        <option value="{{ $y }}" {{ ($year ?? '') == $y ? 'selected' : '' }}>
                            {{ $y }}
                        </option>
                    @endfor
                </select>

                <!-- MONTH -->
                <select name="month"
                    class="grey-glass
                    px-4 py-2 rounded-full
               {{-- bg-white/30 dark:bg-black/40
               backdrop-blur-md
               border border-white/40 --}}
               text-sm">
                    <option value="">Month</option>
                    @foreach (range(1, 12) as $m)
                        <option value="{{ sprintf('%02d', $m) }}"
                            {{ ($month ?? '') == sprintf('%02d', $m) ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::create()->month($m)->format('F') }}
                        </option>
                    @endforeach
                </select>

                <!-- DAY -->
                <select name="day"
                    class="grey-glass
                    px-4 py-2 rounded-full
               {{-- bg-white/30 dark:bg-black/40
               backdrop-blur-md
               border border-white/40 --}}
               text-sm">
                    <option value="">Day</option>
                    @foreach (range(1, 31) as $d)
                        <option value="{{ sprintf('%02d', $d) }}"
                            {{ ($day ?? '') == sprintf('%02d', $d) ? 'selected' : '' }}>
                            {{ $d }}
                        </option>
                    @endforeach
                </select>

                <!-- APPLY -->
                <button type="submit"
                    class="px-6 py-2 rounded-full
               bg-black text-white
               dark:bg-white dark:text-black
               font-medium hover:scale-105 transition">
                    Apply
                </button>

                <!-- RESET -->
                <a href="{{ route('invoices.index') }}"
                    class="grey-glass
                    px-6 py-2 rounded-full
              {{-- bg-white/30 dark:bg-black/40
              border border-white/40
              backdrop-blur-md --}}
              text-sm hover:scale-105 transition">
                    Reset
                </a>

            </form>


            <!-- ===== TOTAL AMOUNT CARD ===== -->
            <div id="totals" class="mb-12 flex justify-center">
                <div
                    class="px-10 py-6 rounded-3xl
                       grey-glass
                       shadow-neuLight dark:shadow-neuDark
                       text-center">
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        Total Purchase Amount
                    </p>

                    <p class="text-4xl font-extrabold mt-2">
                        ₹{{ number_format($grandTotal, 2) }}
                    </p>

                    @if ($year || $month || $day)
                        <p class="text-xs text-gray-500 mt-2">
                            Filtered by
                            {{ $year ?? 'Any Year' }}
                            {{ $month ? \Carbon\Carbon::create()->month($month)->format('F') : '' }}
                            {{ $day ? 'Day ' . $day : '' }}
                        </p>
                    @endif

                </div>
            </div>

            <!-- ===== DATE SORT FILTER ===== -->
            <div class="mb-10 flex justify-center gap-4">

                <!-- ASCENDING -->
                <a href="{{ route('invoices.index', array_merge(request()->query(), ['sort' => 'asc'])) }}#totals"
                    class="grey-glass
               px-6 py-2 rounded-full
               text-sm hover:scale-105 transition
               {{ ($sort ?? 'desc') === 'asc' ? 'font-semibold ring-2 ring-black/40 dark:ring-white/40' : '' }}">
                    Date ↑ Ascending
                </a>

                <!-- DESCENDING -->
                <a href="{{ route('invoices.index', array_merge(request()->query(), ['sort' => 'desc'])) }}#totals"
                    class="grey-glass
               px-6 py-2 rounded-full
               text-sm hover:scale-105 transition
               {{ ($sort ?? 'desc') === 'desc' ? 'font-semibold ring-2 ring-black/40 dark:ring-white/40' : '' }}">
                    Date ↓ Descending
                </a>

            </div>



            @if ($invoices->isEmpty())
                <div class="mt-16 flex justify-center">
                    <div
                        class="px-40 py-8 rounded-3xl
                   grey-glass
                   shadow-neuLight dark:shadow-neuDark
                   text-center max-w-md">

                        <!-- ICON -->
                        <div class="flex justify-center mb-4">
                            <div
                                class="p-4 rounded-full
                           bg-white/40 dark:bg-black/50
                           border border-white/40">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="w-8 h-8 opacity-70">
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
                            <a href="{{ route('invoices.index') }}"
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


            <!-- ===== INVOICE GROUPS ===== -->
            @foreach ($invoices as $date => $group)
                <h2 class="mt-12 mb-4 text-lg font-semibold">
                    Date: {{ \Carbon\Carbon::parse($date)->format('d-m-Y') }}
                </h2>

                <div
                    class="overflow-x-auto rounded-2xl
                       bg-white/30 dark:bg-black/40
                       backdrop-blur-md
                       border border-white/30
                       shadow-lg mb-10">

                    <table class="grey-glass min-w-full text-sm border-collapse">
                        <thead>
                            <tr class="border-b border-white/30 dark:border-white/15 text-left">
                                <th class="px-5 py-4">Invoice #</th>
                                <th class="px-5 py-4">Customer</th>
                                <th class="px-5 py-4 text-center">Items</th>
                                <th class="px-5 py-4 text-right">Total</th>
                                <th class="px-5 py-4 text-center">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($group as $inv)
                                <tr
                                    class="border-b border-white/20 dark:border-white/10
                                       hover:bg-white/20 dark:hover:bg-white/5 transition">

                                    <td class="px-5 py-4 font-medium">
                                        {{ $inv->invoice_number }}
                                    </td>

                                    <td class="px-5 py-4">
                                        {{ $inv->customer_name }}
                                    </td>

                                    <td class="px-5 py-4 text-center">
                                        {{ $inv->items_count }}
                                    </td>

                                    <td class="px-5 py-4 text-right font-semibold">
                                        ₹{{ number_format($inv->total, 2) }}
                                    </td>

                                    <td class="px-5 py-4 text-center">
                                        <div class="flex justify-center gap-4 text-xs">
                                            <a href="{{ route('invoices.show', $inv) }}"
                                                class="underline text-green-500 opacity-100 hover:opacity-100">
                                                View
                                            </a>

                                            <a href="{{ route('invoices.edit', $inv) }}"
                                                class="underline text-yellow-500 opacity-100 hover:opacity-100">
                                                Edit
                                            </a>

                                            <form action="{{ route('invoices.destroy', $inv) }}" method="POST"
                                                onsubmit="return confirm('Delete this invoice?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="underline text-red-500 opacity-100 hover:opacity-100">
                                                    Delete
                                                </button>
                                            </form>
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
