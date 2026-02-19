<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>Glass Login - Mono</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- GSAP -->
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>

    <!-- Tailwind Config -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        glass: 'rgba(255,255,255,0.12)',
                        glassDark: 'rgba(0,0,0,0.35)'
                    }
                }
            }
        }
    </script>

    <!-- Background -->
    <style>
        body {
            background:
                radial-gradient(circle at top left, #e5e7eb, transparent 45%),
                radial-gradient(circle at bottom right, #9ca3af, transparent 45%),
                linear-gradient(120deg, #f9fafb, #e5e7eb);
        }

        .grey-glass {
            background: rgba(78, 94, 113, 0.25);
            backdrop-filter: blur(18px) saturate(120%);
            -webkit-backdrop-filter: blur(18px) saturate(120%);
            border: 1px solid rgba(78, 94, 113, 0.25);
            box-shadow:
                inset 0 1px 0 rgba(255, 255, 255, 0.18),
                0 8px 25px rgba(0, 0, 0, 0.15);
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center text-gray-900 overflow-hidden">

    <!-- ================= LOGIN CARD ================= -->
    <div id="loginCard"
        class="grey-glass
        w-full max-w-md p-12
            {{-- bg-glass backdrop-blur-2xl
            border border-white/30 --}}
            rounded-[2.75rem]
            shadow-[0_20px_60px_rgba(0,0,0,0.15)]
            opacity-0 scale-95">

        <!-- Header -->
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold tracking-tight mb-3">
                Sign in
            </h1>
            <p class="text-gray-600">
                Welcome back. Please enter your details.
            </p>
        </div>

        <!-- Form -->
        <form action="{{ route('login.submit') }}" method="post" class="space-y-7">
            @csrf

            <!-- Email -->
            <div>
                <label class="block text-sm mb-2 text-gray-700">
                    Email
                </label>
                <input type="email" name="email" placeholder="you@example.com"
                    class="w-full px-5 py-4 rounded-xl
                    {{-- grey-glass --}}
                    bg-white/40 backdrop-blur-md
                    border border-white/50
                    focus:outline-none
                    {{-- focus:ring-2 focus:ring-black --}}
                    transition">
            </div>

            <!-- Password -->
            <div>
                <label class="block text-sm mb-2 text-gray-700">
                    Password
                </label>
                <input type="password" name="password" placeholder="••••••••"
                    class="w-full px-5 py-4 rounded-xl
                    {{-- grey-glass --}}
                    bg-white/40 backdrop-blur-md
                    border border-white/50
                    focus:outline-none
                    {{-- focus:ring-2 focus:ring-black --}}
                    transition">
            </div>

            <!-- Options -->
            <div class="flex justify-between items-center text-sm text-gray-600">
                <label class="flex items-center gap-2">
                    <input type="checkbox" class="accent-black">
                    Remember me
                </label>
                <a href="#" class="hover:underline">
                    Forgot password?
                </a>
            </div>

            <!-- Button -->
            <button type="submit"
                class="w-full py-4 rounded-full
                   bg-black text-white font-medium
                   hover:bg-gray-900 hover:scale-[1.02]
                   transition">
                Continue
            </button>

        </form>

        <!-- Footer -->
        <p class="text-center text-sm text-gray-600 mt-10">
            Don’t have an account?
            <a href="{{ route('register') }}" class="font-medium text-black hover:underline">
                Create one
            </a>
        </p>

    </div>

    <!-- ================= GSAP ================= -->
    <script>
        gsap.to("#loginCard", {
            opacity: 1,
            scale: 1,
            duration: 1.2,
            ease: "power3.out"
        });
    </script>

</body>

</html>
