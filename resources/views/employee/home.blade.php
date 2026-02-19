@extends('layouts.master')
@section('title', 'Home Page')
@section('content')
    <section
        class="grey-glass
           rounded-[2.5rem] p-14
           shadow-neuLight dark:shadow-neuDark
           transition-all duration-500">

        <div class="max-w-4xl mx-auto text-center">

            <!-- ICON -->
            <div class="flex justify-center mb-4">
                <div
                    class="p-6 rounded-full shadow-lg
                bg-gradient-to-br
                from-[#d70015]
                via-[#ff2d55]
                to-[#ff453a]">

                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="w-10 h-10">

                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 12h6m-3-3v6m9-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>

                </div>
            </div>



            <!-- TITLE -->
            <h1 class="text-4xl md:text-5xl font-extrabold mb-6 tracking-tight">
                Employee Leave
                <span class="block text-gray-500 dark:text-gray-400 text-3xl md:text-4xl">
                    Management System
                </span>
            </h1>

            <!-- DESCRIPTION -->
            <p class="text-gray-700 dark:text-gray-300 text-lg leading-relaxed max-w-2xl mx-auto">
                A modern and efficient system designed to help employees
                <span class="font-semibold">apply, track, and manage</span>
                leave requests with ease.
                Submit leave applications, monitor approval status,
                and maintain clear records — all from one centralized dashboard.
            </p>


            <!-- CTA -->
            <div class="mt-10 flex justify-center gap-4 flex-wrap">
                <a href="{{ route('employee.show.leave.create') }}"
                    class="px-8 py-4 rounded-full
                      bg-black text-white
                      dark:bg-white dark:text-black
                      font-medium
                      hover:scale-105 transition">
                    Create New Invoice
                </a>

                <a href="#"
                    class="px-8 py-4 rounded-full
                      bg-white/30 dark:bg-black/40
                      backdrop-blur-md
                      border border-white/40
                      hover:scale-105 transition">
                    View Invoices
                </a>
            </div>

        </div>

    </section>
@endsection
