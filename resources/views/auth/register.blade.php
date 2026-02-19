<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>Glass Register – Mono</title>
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

    <!-- ================= REGISTER CARD ================= -->
    <div id="registerCard"
        class="w-full max-w-md p-12
            bg-glass backdrop-blur-2xl
            border border-white/30
            rounded-[2.75rem]
            shadow-[0_20px_60px_rgba(0,0,0,0.15)]
            opacity-0 scale-95">

        <!-- Header -->
        <div class="text-center mb-6    ">
            <h1 class="text-4xl font-bold mb-2">Create Account</h1>
            <p class="text-gray-600">Sign up to get started</p>
        </div>

        <!-- Form -->
        <form method="POST" action="{{ route('register.submit') }}" id="registerForm" class="space-y-4">
            @csrf
            <!-- Name -->
            <input type="text" name="name" id="name" placeholder="Full Name" required
                class="w-full px-5 py-4 rounded-xl 
                grey-glass
                {{-- bg-white/40 backdrop-blur-md
             border border-white/50  --}}
             {{-- focus:ring-2 focus:ring-black --}}
              outline-none">

            <!-- Email -->
            <input type="email" name="email" id="email" placeholder="Email" required
                class="w-full px-5 py-4 rounded-xl 
                grey-glass
                {{-- bg-white/40 backdrop-blur-md
             border border-white/50  --}}
             {{-- focus:ring-2 focus:ring-black --}}
              outline-none">

            <!-- Password -->
            <div class="relative">
                <input type="password" name="password" id="password" placeholder="Password" required
                    class="w-full px-5 py-4 rounded-xl 
                grey-glass
                {{-- bg-white/40 backdrop-blur-md
             border border-white/50  --}}
             {{-- focus:ring-2 focus:ring-black --}}
              outline-none">
                <button type="button" id="togglePassword"
                    class="absolute right-4 top-1/2 -translate-y-1/2 text-sm opacity-60">
                </button>
            </div>

            <!-- Strength Meter -->
            <div class="h-2 w-full bg-gray-200 rounded-full overflow-hidden">
                <div id="strengthBar" class="h-full w-0 bg-black transition-all"></div>
            </div>
            <p id="strengthText" class="text-xs text-gray-600"></p>

            <!-- Confirm Password -->
            <input type="password" name="password_confirmation" id="confirmPassword" placeholder="Confirm Password"
                required
                class="w-full px-5 py-4 rounded-xl 
                grey-glass
                {{-- bg-white/40 backdrop-blur-md
             border border-white/50  --}}
             {{-- focus:ring-2 focus:ring-black --}}
              outline-none">

            <!-- Submit -->
            <button type="submit"
                class="w-full py-4 rounded-full bg-black text-white font-medium
             hover:bg-gray-900 hover:scale-[1.02] transition">
                Create Account
            </button>

        </form>

        <p class="text-center text-sm text-gray-600 mt-5">
            Already have an account?
            <a href="{{ route('login') }}" class="font-medium text-black underline">Sign in</a>
        </p>
    </div>

    <!-- ================= GSAP + LOGIC ================= -->
    <script>
        /* Entrance animation */
        gsap.to("#registerCard", {
            opacity: 1,
            scale: 1,
            duration: 1.2,
            ease: "power3.out"
        });

        /* Show / Hide Password */
        const toggle = document.getElementById("togglePassword");
        const password = document.getElementById("password");

        toggle.onclick = () => {
            const type = password.type === "password" ? "text" : "password";
            password.type = type;
            toggle.textContent = type === "password" ? "Show" : "Hide";
        };

        /* Password Strength */
        const strengthBar = document.getElementById("strengthBar");
        const strengthText = document.getElementById("strengthText");

        password.addEventListener("input", () => {
            const val = password.value;
            let strength = 0;

            if (val.length >= 6) strength++;
            if (/[A-Z]/.test(val)) strength++;
            if (/[0-9]/.test(val)) strength++;
            if (/[^A-Za-z0-9]/.test(val)) strength++;

            const percent = (strength / 4) * 100;
            strengthBar.style.width = percent + "%";

            strengthText.textContent =
                strength <= 1 ? "Weak" :
                strength === 2 ? "Medium" :
                strength === 3 ? "Strong" : "Very Strong";
        });

        /* Form Validation + Shake */
        document.getElementById("registerForm").addEventListener("submit", e => {
            // e.preventDefault();

            const confirm = document.getElementById("confirmPassword").value;

            if (password.value !== confirm || strengthBar.style.width === "25%") {
                gsap.fromTo("#registerCard", {
                    x: -10
                }, {
                    x: 10,
                    duration: 0.1,
                    repeat: 5,
                    yoyo: true
                });
                return;
            }

            alert("Registration successful!");
            e.target.reset();
            strengthBar.style.width = "0%";
            strengthText.textContent = "";
        });
    </script>

</body>

</html>
