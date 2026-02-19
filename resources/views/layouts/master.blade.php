<!DOCTYPE html>
<html lang="en" class="transition-colors duration-500">

<head>
    <meta charset="UTF-8" />
    <title>@yield('title') | Daily Buying & IMS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- GSAP -->
    {{--
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script> --}}

    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        glassLight: 'rgba(255,255,255,0.12)',
                        /* soft frosted */
                        glassDark: 'rgba(0,0,0,0.35)' /* dark frosted */
                    },
                    boxShadow: {
                        neuLight: '8px 8px 20px #cbd5e1, -8px -8px 20px #ffffff',
                        neuDark: '8px 8px 20px #020617, -8px -8px 20px #1e293b'
                    }
                }
            }
        }
    </script>

    <script>
        if (localStorage.getItem('sidebar-collapsed') === 'true') {
            document.documentElement.classList.add('sidebar-collapsed');
        }
    </script>


    <style>
        /* MONO GLASS BACKGROUND */
        body {
            background:
                radial-gradient(circle at top left, #e5e7eb, transparent 45%),
                radial-gradient(circle at bottom right, #9ca3af, transparent 45%),
                linear-gradient(120deg, #f9fafb, #e5e7eb);
        }

        /* OPTIONAL DARK MODE VERSION */
        .dark body {
            background:
                radial-gradient(circle at top left, #1f2937, transparent 45%),
                radial-gradient(circle at bottom right, #111827, transparent 45%),
                linear-gradient(120deg, #020617, #020617);
        }



        .sidebar-collapsed #sidebar {
            width: 5rem !important;
            /* w-20 */
            padding-left: 1rem;
            padding-right: 1rem;
        }

        .sidebar-collapsed .nav-text {
            display: none;
        }

        .sidebar-collapsed .nav-item {
            justify-content: center;
            padding-left: 0;
            padding-right: 0;
            gap: 0;
        }

        .sidebar-collapsed .profile-text {
            display: none;
        }

        /* Sidebar width control */
        :root {
            --sidebar-width: 18rem;
            /* w-72 */
        }

        .sidebar-collapsed {
            --sidebar-width: 5rem;
            /* w-20 */
        }

        /* Mobile: sidebar overlays */
        @media (max-width: 768px) {
            :root {
                --sidebar-width: 0rem;
            }
        }

        #floatingHeader {
            backdrop-filter: blur(18px);
        }

        #floatingHeader.opacity-100 {
            backdrop-filter: blur(24px);
        }

        /* CLEAR GLASS EFFECT */
        .clear-glass {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(14px) saturate(140%);
            -webkit-backdrop-filter: blur(14px) saturate(140%);
            border: 1px solid rgba(255, 255, 255, 0.18);
            box-shadow:
                inset 0 1px 0 rgba(255, 255, 255, 0.35),
                0 10px 30px rgba(0, 0, 0, 0.12);
        }

        .dark .clear-glass {
            background: rgba(0, 0, 0, 0.28);
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow:
                inset 0 1px 0 rgba(255, 255, 255, 0.15),
                0 10px 30px rgba(0, 0, 0, 0.4);
        }

        :root {
            --sidebar-expanded: 18rem;
            /* w-72 */
            --sidebar-collapsed: 5rem;
            /* icon-only */
            --sidebar-width: var(--sidebar-expanded);
        }

        html.sidebar-collapsed {
            --sidebar-width: var(--sidebar-collapsed);
        }

        <style>@media (max-width: 768px) {
            #floatingHeader {
                left: 50% !important;
                width: 90% !important;
            }
        }

        /* ===== GREY GLASS FOR FLOATING HEADER ===== */
        #floatingHeader {
            background: rgba(78, 94, 113, 0.25) !important;
            /* grey-400 */
            backdrop-filter: blur(18px) saturate(120%);
            -webkit-backdrop-filter: blur(18px) saturate(120%);
            border: 1px solid rgba(78, 94, 113, 0.25);
        }

        /* ===== DARK MODE GREY GLASS ===== */
        .dark #floatingHeader {
            background: rgba(55, 65, 81, 0.55) !important;
            /* slate-700 */
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        /* ===== GREY GLASS (SAME AS FLOATING HEADER) ===== */
        .grey-glass {
            background: rgba(78, 94, 113, 0.25);
            backdrop-filter: blur(18px) saturate(120%);
            -webkit-backdrop-filter: blur(18px) saturate(120%);
            border: 1px solid rgba(78, 94, 113, 0.25);
            box-shadow:
                inset 0 1px 0 rgba(255, 255, 255, 0.18),
                0 8px 25px rgba(0, 0, 0, 0.15);
        }

        /* Dark mode refinement */
        .dark .grey-glass {
            background: rgba(55, 65, 81, 0.55);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
    </style>




</head>

<body class="min-h-screen text-gray-900 dark:text-gray-100 overflow-hidden">

    <!-- ================= LAYOUT ================= -->
    <div class="flex h-screen">

        <!-- ===== SIDEBAR ===== -->
        <aside id="sidebar" class="w-72 min-h-screen p-8
           bg-glassLight dark:bg-glassDark
           backdrop-blur-2xl
           border-r border-white/30 dark:border-white/15
           shadow-neuLight dark:shadow-neuDark
           transition-all duration-500
           relative">


            <!-- USER -->
            <div class="mb-12 text-center">

                <a href="{{ route('show.update.profile') }}" class="block mb-12 text-center
                    hover:scale-[1.05]
                    transition-transform duration-300">

                    <div class="flex justify-center mb-4">
                        <div class="p-4 rounded-full grey-glass shadow-lg
                   hover:shadow-xl
                   transition">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" class="w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0
                         3.75 3.75 0 017.5 0z
                         M4.5 20.25a7.5 7.5 0 0115 0" />
                            </svg>
                        </div>
                    </div>

                    <div class="profile-text">
                        <h1 class="text-xl font-extrabold tracking-tight">
                            {{ auth()->user()->name }}
                        </h1>

                        <p class="text-xs text-gray-600 dark:text-gray-400 mt-1">
                            View / Edit Profile
                        </p>
                    </div>

                </a>

            </div>


            <!-- TOGGLE BUTTON (CENTERED BETWEEN PROFILE & NAV) -->
            <div class="flex justify-center mb-10">
                <button id="toggleSidebar" class="p-2 rounded-full grey-glass hover:scale-110 transition
                   hover:scale-110
                   transition">

                    <span id="toggleIcon">⬅️</span>
                </button>
            </div>

            <!-- NAV -->
            <nav class="space-y-4 text-sm">

                <!-- HOME -->
                <a href="{{ route('employee.home') }}" class="nav-item flex items-center gap-3 px-5 py-3 rounded-xl
          backdrop-blur-md border font-medium transition
          justify-start
          {{ request()->routeIs('home.page')
    ? 'grey-glass shadow-lg scale-[1.03]'
    : 'grey-glass hover:shadow-lg hover:scale-[1.03]' }}">

                    <span class="nav-icon text-xl">🏠</span>
                    <span class="nav-text whitespace-nowrap">Home</span>
                </a>


                <!-- LEAVE MANAGEMENT -->
                <a href="{{ route('employee.show.leave.index') }}" class="nav-item flex items-center gap-3 px-5 py-3 rounded-xl
          backdrop-blur-md border transition
          {{ request()->routeIs('employee.show.leave.*')
    ? 'grey-glass shadow-lg scale-[1.03]'
    : 'grey-glass hover:shadow-lg hover:scale-[1.03]' }}">

                    <span class="nav-icon text-xl">📅</span>
                    <span class="nav-text whitespace-nowrap">Leave Management</span>
                </a>


                <!-- ATTENDANCE -->
                @if(auth()->check() && auth()->user()->role == 'employee')
                            <a href="{{ route('attendance.index') }}" class="nav-item flex items-center gap-3 px-5 py-3 rounded-xl
                                                                    backdrop-blur-md border transition
                                                                    {{ request()->routeIs('attendance.*')
                    ? 'grey-glass shadow-lg scale-[1.03]'
                    : 'grey-glass hover:shadow-lg hover:scale-[1.03]' }}">
                                <span class="text-xl">🕒</span>
                                <span class="nav-text">Attendance</span>
                            </a>
                @endif

                <!-- PROJECTS -->
                <a href="#" class="nav-item flex items-center gap-3 px-5 py-3 rounded-xl
       backdrop-blur-md border transition
       {{ request()->is('projects*')
    ? 'grey-glass shadow-lg scale-[1.03]'
    : 'grey-glass hover:shadow-lg hover:scale-[1.03]' }}">
                    <span class="text-xl">📁</span>
                    <span class="nav-text">Projects</span>
                </a>

                <!-- SETTINGS -->
                <a href="#" class="nav-item flex items-center gap-3 px-5 py-3 rounded-xl
       backdrop-blur-md border transition
       {{ request()->is('settings*')
    ? 'grey-glass shadow-lg scale-[1.03]'
    : 'grey-glass hover:shadow-lg hover:scale-[1.03]' }}">
                    <span class="text-xl">⚙️</span>
                    <span class="nav-text">Settings</span>
                </a>

            </nav>


        </aside>

        <script>
            const toggleBtn = document.getElementById('toggleSidebar');
            const toggleIcon = document.getElementById('toggleIcon');
            const root = document.documentElement;

            toggleBtn.addEventListener('click', () => {
                const collapsed = root.classList.toggle('sidebar-collapsed');

                localStorage.setItem('sidebar-collapsed', collapsed);
                toggleIcon.textContent = collapsed ? '➡️' : '⬅️';

                root.style.setProperty(
                    '--sidebar-width',
                    collapsed ? 'var(--sidebar-collapsed)' : 'var(--sidebar-expanded)'
                );
            });

            // Restore state
            if (localStorage.getItem('sidebar-collapsed') === 'true') {
                root.classList.add('sidebar-collapsed');
                toggleIcon.textContent = '➡️';
                root.style.setProperty('--sidebar-width', 'var(--sidebar-collapsed)');
            }
        </script>








        <!-- ===== MAIN ===== -->
        <main class="flex-1 p-10 overflow-y-auto">

            <!-- Top Bar -->
            <div class="flex items-center justify-between mb-10 gap-6">

                <!-- LEFT : TITLE -->
                <h2 class="text-3xl font-bold tracking-tight">
                    Dashboard
                </h2>

                <!-- CENTER : SEARCH -->
                <div class="relative hidden sm:block w-64">
                    <form action="#" method="GET" class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 opacity-60">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-4.35-4.35m1.35-5.65a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </span>

                        <input type="text" id="search-input" name="q" autocomplete="off" placeholder="Search items..."
                            class="pl-9 pr-3 py-2 w-full rounded-xl text-sm
                            grey-glass
                   backdrop-blur-md
                   rounded-[2.5rem] p-10

                   outline-none">
                    </form>

                    <!-- Suggestions dropdown -->
                    <ul id="suggestions" class="absolute z-[9999] w-full mt-2
           bg-gray-200/80 dark:bg-gray-900/80

           backdrop-blur-xl
           border border-white/30
           rounded-xl shadow-lg
           max-h-64 overflow-y-auto hidden">
                    </ul>

                </div>

                <!-- RIGHT : ACTIONS -->
                <div class="flex items-center gap-4">

                    <a href="{{ route('logout') }}" class="inline-flex items-center gap-2
          px-4 py-2 rounded-full text-sm font-medium
          text-red-500
          grey-glass
          shadow-lg
          
          hover:scale-105 transition
          whitespace-nowrap">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6A2.25 2.25 0 0 0 5.25 5.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0-3-3m3 3-3 3" />
                        </svg>
                        Logout
                    </a>


                    <button id="themeToggle" class="w-10 h-10 flex items-center justify-center
                   rounded-full
                   grey-glass
                   hover:scale-110 transition">
                        🌙
                    </button>

                </div>
            </div>


            {{-- <!-- FLOATING SEARCH HEADER -->
            <div id="floatingHeader" class="fixed top-6 z-50
           w-[90%] max-w-4xl
           px-6 py-4
           rounded-2xl
           bg-white/30 dark:bg-black/40
           backdrop-blur-2xl
           border border-white/30 dark:border-white/15
           shadow-2xl
           transition-all duration-500 ease-out
           opacity-0 -translate-y-4 pointer-events-none" style="
        left: calc(50% + (var(--sidebar-width) / 2));
        transform: translateX(-50%);
    "> --}}

                {{-- <div id="floatingHeader" class="fixed top-6 z-50
           w-[90%] max-w-4xl
           px-6 py-4
           rounded-2xl
           clear-glass
           transition-all duration-500 ease-out
           opacity-0 -translate-y-4 pointer-events-none" style="
        left: calc(50% + (var(--sidebar-width) / 2));
        transform: translateX(-50%);
    "> --}}

                    <div id="floatingHeader" class="fixed top-6 z-50 
                h-12 
                {{-- w-[320px] sm:w-[420px] --}}
                px-4 py-2 
                rounded-full grey-glass 
                flex items-center justify-between gap-4 
                transition-[width,height,border-radius,transform,opacity,box-shadow] 
                duration-500 ease-[cubic-bezier(.32,.72,0,1)] opacity-0 scale-95 -translate-y-3 pointer-events-none"
                        style=" left: calc(50% + (var(--sidebar-width) / 2)); 
                transform: translateX(-50%); ">





                        <div class="flex items-center justify-between gap-6">

                            <h3 id="scrollToTop"
                                class="text-lg font-semibold tracking-tight cursor-pointer select-none hover:opacity-80 transition">
                                Dashboard
                            </h3>


                            <!-- SEARCH -->
                            <form action="#" method="GET" class="relative w-72 hidden sm:block">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3 opacity-60">
                                    🔍
                                </span>
                                <input type="text" name="q" placeholder="Search items..." class="pl-9 pr-4 py-2 w-full rounded-full text-sm
                       bg-white/40 dark:bg-black/40
                       border border-white/40
                       grey-glass
                       backdrop-blur-md
                       ">
                            </form>

                            <!-- ACTIONS -->
                            <div class="flex items-center gap-3">

                                <a href="{{ route('logout') }}" class="inline-flex items-center gap-2
          px-4 py-2 rounded-full text-sm font-medium
          text-red-500
          bg-white/30 dark:bg-black/40
          backdrop-blur-md
          border border-white/40
          shadow-lg
          hover:bg-white/40 dark:hover:bg-black/50
          hover:scale-105 transition
          whitespace-nowrap">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6A2.25 2.25 0 0 0 5.25 5.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0-3-3m3 3-3 3" />
                                    </svg>
                                    Logout
                                </a>


                                {{-- <button id="themeToggle" class="w-10 h-10 flex items-center justify-center
                   rounded-full
                   bg-white/30 dark:bg-black/40
                   backdrop-blur-md
                   border border-white/40
                   hover:scale-110 transition">
                                    🌙
                                </button> --}}
                            </div>
                        </div>
                    </div>


                    <script>
                        const main = document.querySelector('main');
                        const floatingHeader = document.getElementById('floatingHeader');
                        const scrollToTopBtn = document.getElementById('scrollToTop');

                        let lastScrollTop = 0;
                        const SHOW_AFTER = 120;

                        main.addEventListener('scroll', () => {
                            const currentScroll = main.scrollTop;

                            // Show
                            if (currentScroll > SHOW_AFTER && currentScroll > lastScrollTop) {
                                floatingHeader.classList.remove(
                                    'opacity-0',
                                    '-translate-y-4',
                                    'pointer-events-none'
                                );
                                floatingHeader.classList.add(
                                    'opacity-100',
                                    'translate-y-0',
                                    'pointer-events-auto'
                                );
                            }

                            // Hide
                            if (currentScroll < SHOW_AFTER || currentScroll < lastScrollTop) {
                                floatingHeader.classList.add(
                                    'opacity-0',
                                    '-translate-y-4',
                                    'pointer-events-none'
                                );
                                floatingHeader.classList.remove(
                                    'opacity-100',
                                    'translate-y-0',
                                    'pointer-events-auto'
                                );
                            }

                            lastScrollTop = currentScroll;
                        });

                        // 👇 Scroll to top when Dashboard clicked
                        scrollToTopBtn.addEventListener('click', () => {
                            main.scrollTo({
                                top: 0,
                                behavior: 'smooth'
                            });
                        });
                    </script>



                    <!-- ===== STATS ===== -->
                    {{-- <section class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">

                        <div class="card bg-glassLight dark:bg-glassDark backdrop-blur-xl
                  rounded-3xl p-8 shadow-neuLight dark:shadow-neuDark opacity-0">
                            <h3 class="text-sm text-gray-500 dark:text-gray-400">Revenue</h3>
                            <p class="text-3xl font-bold mt-4">$24,560</p>
                        </div>

                        <div class="card bg-glassLight dark:bg-glassDark backdrop-blur-xl
                  rounded-3xl p-8 shadow-neuLight dark:shadow-neuDark opacity-0">
                            <h3 class="text-sm text-gray-500 dark:text-gray-400">Users</h3>
                            <p class="text-3xl font-bold mt-4">1,248</p>
                        </div>

                        <div class="card bg-glassLight dark:bg-glassDark backdrop-blur-xl
                  rounded-3xl p-8 shadow-neuLight dark:shadow-neuDark opacity-0">
                            <h3 class="text-sm text-gray-500 dark:text-gray-400">Growth</h3>
                            <p class="text-3xl font-bold mt-4">+18%</p>
                        </div>

                    </section> --}}

                    <!-- ===== ACTIVITY ===== -->
                    <section>

                        @yield('content')

                    </section>

                    {{-- <br>
                    <section id="activity" class="bg-glassLight dark:bg-glassDark backdrop-blur-2xl
         border border-white/30 dark:border-white/15
         shadow-[0_20px_60px_rgba(0,0,0,0.15)]
         rounded-[2.5rem] p-10 opacity-0">

                        <h3 class="text-xl font-semibold mb-6">Add Activity</h3>

                        <!-- ===== FORM ===== -->
                        <!-- ===== FORM ===== -->
                        <form id="activityForm" class="space-y-6 mb-10">

                            <!-- Activity Title -->
                            <div>
                                <label class="block text-sm mb-2 text-gray-600 dark:text-gray-400">
                                    Activity Title
                                </label>
                                <input type="text" id="activityTitle" placeholder="e.g. User registered" required class="w-full px-5 py-4 rounded-xl
             bg-white/40 dark:bg-black/40
             backdrop-blur-md
             border border-white/50
             focus:outline-none
             focus:ring-2 focus:ring-black dark:focus:ring-white
             transition">
                            </div>

                            <!-- Activity Type -->
                            <div>
                                <label class="block text-sm mb-2 text-gray-600 dark:text-gray-400">
                                    Activity Type
                                </label>
                                <select id="activityType" class="w-full px-5 py-4 rounded-xl
             bg-white/40 dark:bg-black/40
             backdrop-blur-md
             border border-white/50
             focus:outline-none
             focus:ring-2 focus:ring-black dark:focus:ring-white
             transition">
                                    <option>User</option>
                                    <option>Payment</option>
                                    <option>Project</option>
                                    <option>System</option>
                                </select>
                            </div>

                            <!-- Notes -->
                            <div>
                                <label class="block text-sm mb-2 text-gray-600 dark:text-gray-400">
                                    Notes
                                </label>
                                <textarea id="activityNotes" rows="3" placeholder="Additional details (optional)" class="w-full px-5 py-4 rounded-xl
             bg-white/40 dark:bg-black/40
             backdrop-blur-md
             border border-white/50
             focus:outline-none
             focus:ring-2 focus:ring-black dark:focus:ring-white
             transition"></textarea>
                            </div>

                            <!-- Submit -->
                            <button type="submit" class="w-full py-4 rounded-full
           bg-black text-white
           dark:bg-white dark:text-black
           font-medium
           hover:scale-[1.02] transition">
                                Add Activity
                            </button>

                        </form>


                        <!-- ===== ACTIVITY LIST ===== -->
                        <h4 class="text-sm font-semibold mb-4 text-gray-600 dark:text-gray-400">
                            Recent Activity
                        </h4>

                        <ul id="activityList" class="space-y-4 text-sm">

                            <li class="flex justify-between">
                                <span>User signed up</span>
                                <span class="opacity-60">2h ago</span>
                            </li>

                            <li class="flex justify-between">
                                <span>Payment received</span>
                                <span class="opacity-60">5h ago</span>
                            </li>

                        </ul>

                    </section>

                    <br>

                    <section id="activity" class="bg-glassLight dark:bg-glassDark backdrop-blur-2xl
         border border-white/30 dark:border-white/15
         shadow-[0_20px_60px_rgba(0,0,0,0.15)]
         rounded-[2.5rem] p-10 opacity-0">

                        <h3 class="text-2xl font-semibold mb-8">User Management</h3>

                        <!-- ===== TABLE ===== -->
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm border-collapse">
                                <thead>
                                    <tr class="border-b border-white/30 dark:border-white/15">
                                        <th class="text-left py-4">Name</th>
                                        <th class="text-left py-4">Email</th>
                                        <th class="text-left py-4">Role</th>
                                        <th class="text-right py-4">Action</th>
                                    </tr>
                                </thead>

                                <tbody id="userTable">
                                    <tr class="border-b border-white/20 dark:border-white/10">
                                        <td class="py-4">John Doe</td>
                                        <td class="py-4">john@example.com</td>
                                        <td class="py-4">Admin</td>
                                        <td class="py-4 text-right">
                                            <button class="text-xs underline opacity-70">Remove</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                    </section> --}}



        </main>
    </div>

    <!-- ================= GSAP ================= -->
    <script>
        // Dark mode toggle
        const toggle = document.getElementById("themeToggle");
        const html = document.documentElement;

        if (localStorage.theme === "dark") {
            html.classList.add("dark");
            toggle.textContent = "☀️";
        }

        toggle.onclick = () => {
            html.classList.toggle("dark");
            const dark = html.classList.contains("dark");
            toggle.textContent = dark ? "☀️" : "🌙";
            localStorage.theme = dark ? "dark" : "light";
        };
    </script>

    <script>
        const input = document.getElementById('search-input');
        const suggestionsBox = document.getElementById('suggestions');

        let controller;
        let activeIndex = -1;

        function clearActive(items) {
            items.forEach(item =>
                item.classList.remove('bg-indigo-100', 'text-indigo-800')
            );
        }

        function setActive(items, index) {
            clearActive(items);
            if (items[index]) {
                items[index].classList.add('bg-indigo-100', 'text-indigo-800');
                items[index].scrollIntoView({
                    block: 'nearest'
                });
            }
        }

        input?.addEventListener('input', async function () {
            const query = this.value.trim();
            activeIndex = -1;

            if (query.length < 1) {
                suggestionsBox.classList.add('hidden');
                return;
            }

            if (controller) controller.abort();
            controller = new AbortController();

            try {
                const response = await fetch(
                    `#?q=${encodeURIComponent(query)}`, {
                    signal: controller.signal
                }
                );

                const items = await response.json();
                suggestionsBox.innerHTML = '';

                if (items.length === 0) {
                    suggestionsBox.classList.add('hidden');
                    return;
                }

                items.forEach(item => {
                    const li = document.createElement('li');
                    li.textContent = item;
                    li.className =
                        'px-3 py-2 cursor-pointer hover:bg-indigo-50 text-sm';

                    li.onclick = () => {
                        input.value = item;
                        suggestionsBox.classList.add('hidden');
                    };

                    suggestionsBox.appendChild(li);
                });

                suggestionsBox.classList.remove('hidden');

            } catch (e) { }
        });

        // 🔹 KEYBOARD NAVIGATION
        input?.addEventListener('keydown', function (e) {
            const items = suggestionsBox.querySelectorAll('li');

            if (suggestionsBox.classList.contains('hidden') || items.length === 0)
                return;

            if (e.key === 'ArrowDown') {
                e.preventDefault();
                activeIndex = (activeIndex + 1) % items.length;
                setActive(items, activeIndex);
            }

            if (e.key === 'ArrowUp') {
                e.preventDefault();
                activeIndex = (activeIndex - 1 + items.length) % items.length;
                setActive(items, activeIndex);
            }

            if (e.key === 'Enter' && activeIndex >= 0) {
                e.preventDefault();
                input.value = items[activeIndex].textContent;
                suggestionsBox.classList.add('hidden');
                input.closest('form').submit();
            }

            if (e.key === 'Escape') {
                suggestionsBox.classList.add('hidden');
            }
        });

        // Hide suggestions on outside click
        document.addEventListener('click', (e) => {
            if (!e.target.closest('.relative')) {
                suggestionsBox?.classList.add('hidden');
            }
        });
    </script>

</body>

</html>