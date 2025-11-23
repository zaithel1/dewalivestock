<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }} - Modern Livestock Marketplace</title>
    <link rel="shortcut icon" href="{{ asset('logocamel.png') }}" type="image/x-icon">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/alpinejs/3.12.0/cdn.min.js" defer></script>
    <link rel="manifest" href="/manifest.webmanifest">
    <meta name="theme-color" content="#ffffff">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .hero-gradient {
            background: linear-gradient(135deg, #0a6847 0%, #7aba78 100%);
        }

        .category-hover:hover {
            transform: translateY(-5px);
            transition: all 0.3s ease;
        }

        .animal-card {
            transition: all 0.3s ease;
        }

        .animal-card:hover {
            transform: scale(1.03);
        }

        .farmer-gradient {
            background: linear-gradient(135deg, #f8b500 0%, #fceabb 100%);
        }

        .buyer-gradient {
            background: linear-gradient(135deg, #4a90e2 0%, #8bb8ff 100%);
        }

        [x-cloak] {
            display: none !important;
        }
        
        /* Modal animations */
        .modal-overlay {
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .modal-overlay.show {
            opacity: 1;
        }
        
        .modal-content {
            transform: scale(0.9) translateY(-20px);
            opacity: 0;
            transition: all 0.3s ease;
        }
        
        .modal-content.show {
            transform: scale(1) translateY(0);
            opacity: 1;
        }
        
        .pwa-banner {
            transform: translateY(100%);
            transition: transform 0.3s ease;
        }
        
        .pwa-banner.show {
            transform: translateY(0);
        }
        
        /* Password field styling */
        .password-container {
            position: relative;
        }
        
        .password-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #6b7280;
            cursor: pointer;
            padding: 4px;
            border-radius: 4px;
            transition: color 0.2s ease;
        }
        
        .password-toggle:hover {
            color: #374151;
        }
        
        .password-field {
            padding-right: 45px;
        }
    </style>
</head>

<body class="bg-white" x-data="{ loginOpen: false, registerOpen: false }">
    <!-- Header/Navigation - Clean Centered Jiji Style -->
    <header class="sticky top-0 z-50 bg-white shadow-sm border-b">
        <div class="container mx-auto px-4 py-3 flex flex-col md:flex-row items-center justify-between gap-3">

            <!-- Left: Logo -->
            <div class="flex items-center justify-center md:justify-start space-x-3">
                <div class="w-9 h-9 rounded-full flex items-center justify-center overflow-hidden shadow-sm">
                    <img src="{{ asset('logocamel.png') }}" alt="Logo" class="w-full h-full object-cover">
                </div>
                <a href="/" class="text-xl font-bold text-gray-800 hover:text-green-600 transition-all duration-200">
                    {{ config('app.name') }}
                </a>
            </div>

            <!-- Center: Main Navigation -->
            <nav class="flex items-center justify-center space-x-6 text-base font-medium text-gray-700">

                @auth
                <a href="{{ route('dashboard') }}"
                    class="hover:text-green-600 transition duration-200">My Listings</a>
                @endauth
            </nav>

            <!-- Right: Actions -->
            <div class="flex items-center justify-center space-x-4">
                <!-- Sell Button -->
                @auth
                <a href="{{ route('admin.livestocks.create') }}"
                    class="bg-green-600 hover:bg-green-700 text-white px-4 py-2.5 rounded-xl font-medium transition duration-200 flex items-center shadow-sm">
                    <i class="fas fa-plus mr-2"></i> Sell
                </a>
                @else
                <button @click="registerOpen = true"
                    class="bg-green-600 hover:bg-green-700 text-white px-4 py-2.5 rounded-xl font-medium transition duration-200 flex items-center shadow-sm">
                    <i class="fas fa-plus mr-2"></i> Sell
                </button>
                @endauth

                <!-- User Dropdown -->
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open"
                        class="flex items-center justify-center space-x-2 text-gray-600 hover:text-green-600 transition duration-200">
                        @auth
                        <div class="w-9 h-9 bg-green-500 text-white rounded-full flex items-center justify-center text-sm font-semibold">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        @else
                        <div class="w-9 h-9 bg-gray-200 rounded-full flex items-center justify-center">
                            <i class="fas fa-user text-gray-500"></i>
                        </div>
                        @endauth
                    </button>

                    <!-- Dropdown Menu -->
                    <div x-show="open" x-cloak @click.outside="open = false" x-transition
                        class="absolute right-0 mt-2 w-52 bg-white rounded-xl shadow-lg border py-2 z-50">
                        @auth
                        <a href="{{ route('dashboard') }}"
                            class="block px-4 py-2 text-gray-700 hover:bg-gray-50 transition">
                            <i class="fas fa-user mr-2"></i> My Account
                        </a>
                        <a href="{{ route('admin.livestocks.create') }}"
                            class="block px-4 py-2 text-gray-700 hover:bg-gray-50 transition">
                            <i class="fas fa-plus mr-2"></i> Sell Livestock
                        </a>
                        <div class="border-t my-1"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-50 transition">
                                <i class="fas fa-sign-out-alt mr-2"></i> Logout
                            </button>
                        </form>
                        @else
                        <button @click="loginOpen = true; open = false"
                            class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-50 transition">
                            <i class="fas fa-sign-in-alt mr-2"></i> Sign In
                        </button>
                        <button @click="registerOpen = true; open = false"
                            class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-50 transition">
                            <i class="fas fa-user-plus mr-2"></i> Register
                        </button>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Login Modal -->
    <div x-show="loginOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center">
        <!-- Overlay -->
        <div class="modal-overlay fixed inset-0 bg-black bg-opacity-50" 
             :class="{'show': loginOpen}"
             @click="loginOpen = false"></div>
        
        <!-- Modal Content -->
        <div class="modal-content relative bg-white rounded-2xl shadow-xl w-full max-w-md mx-4 overflow-hidden"
             :class="{'show': loginOpen}">
            <!-- Header -->
            <div class="bg-gradient-to-r from-green-600 to-emerald-500 p-6 text-white">
                <div class="flex justify-between items-center">
                    <h2 class="text-2xl font-bold">Welcome Back</h2>
                    <button @click="loginOpen = false" class="text-white hover:text-gray-200 transition">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                <p class="mt-2 opacity-90">Sign in to your account</p>
            </div>
            
            <!-- Form -->
            <div class="p-6">
                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- Email -->
                    <div class="mb-4">
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                        <input id="email" type="email" name="email" :value="old('email')" required autofocus
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition">
                        @error('email')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="mb-4">
                        <label for="login-password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                        <div class="password-container">
                            <input id="login-password" type="password" name="password" required autocomplete="current-password"
                                class="password-field w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition">
                            <button type="button" class="password-toggle" onclick="togglePasswordVisibility('login-password', 'login-password-toggle')">
                                <i id="login-password-toggle" class="fas fa-eye"></i>
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center justify-between mb-6">
                        <label class="flex items-center">
                            <input type="checkbox" name="remember" class="rounded border-gray-300 text-green-600 focus:ring-green-500">
                            <span class="ml-2 text-sm text-gray-600">Remember me</span>
                        </label>
                        
                        @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-sm text-green-600 hover:text-green-800 transition">
                            Forgot password?
                        </a>
                        @endif
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" 
                            class="w-full bg-green-600 hover:bg-green-700 text-white py-3 px-4 rounded-lg font-medium transition duration-200 shadow-md">
                        Sign In
                    </button>
                    
                    <!-- Sign Up Link -->
                    <div class="mt-6 text-center">
                        <p class="text-gray-600">
                            Don't have an account? 
                            <button type="button" @click="loginOpen = false; registerOpen = true" 
                                    class="text-green-600 hover:text-green-800 font-medium transition">
                                Sign up
                            </button>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Register Modal -->
    <div x-show="registerOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center">
        <!-- Overlay -->
        <div class="modal-overlay fixed inset-0 bg-black bg-opacity-50" 
             :class="{'show': registerOpen}"
             @click="registerOpen = false"></div>
        
        <!-- Modal Content -->
        <div class="modal-content relative bg-white rounded-2xl shadow-xl w-full max-w-md mx-4 overflow-hidden"
             :class="{'show': registerOpen}">
            <!-- Header -->
            <div class="bg-gradient-to-r from-blue-600 to-indigo-500 p-6 text-white">
                <div class="flex justify-between items-center">
                    <h2 class="text-2xl font-bold">Join Us</h2>
                    <button @click="registerOpen = false" class="text-white hover:text-gray-200 transition">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                <p class="mt-2 opacity-90">Create your account in seconds</p>
            </div>
            
            <!-- Form -->
            <div class="p-6 max-h-[70vh] overflow-y-auto">
                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <!-- Name -->
                    <div class="mb-4">
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                        <input id="name" type="text" name="name" :value="old('name')" required autofocus
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Phone -->
                    <div class="mb-4">
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                        <input id="phone" type="text" name="phone" :value="old('phone')" required placeholder="07XXXXXXXX"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                        @error('phone')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email (Optional) -->
                    <div class="mb-4">
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email (Optional)</label>
                        <input id="email" type="email" name="email" :value="old('email')" placeholder="Optional"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                        @error('email')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Role -->
                    <div class="mb-4">
                        <label for="role_id" class="block text-sm font-medium text-gray-700 mb-1">I want to join as</label>
                        <select id="role_id" name="role_id" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                            @foreach($roles->whereIn('name', ['seller','buyer']) as $role)
                            <option value="{{ $role->id }}">
                                {{ ucfirst($role->name) }} - {{ $role->description }}
                            </option>
                            @endforeach
                        </select>
                        @error('role_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Location -->
                    <div class="mb-4">
                        <label for="location" class="block text-sm font-medium text-gray-700 mb-1">Location (Optional)</label>
                        <input id="location" type="text" name="location" :value="old('location')" placeholder="e.g. Nairobi"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                        @error('location')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="mb-4">
                        <label for="register-password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                        <div class="password-container">
                            <input id="register-password" type="password" name="password" required autocomplete="new-password"
                                class="password-field w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                            <button type="button" class="password-toggle" onclick="togglePasswordVisibility('register-password', 'register-password-toggle')">
                                <i id="register-password-toggle" class="fas fa-eye"></i>
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Confirm Password -->
                    <div class="mb-6">
                        <label for="confirm-password" class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
                        <div class="password-container">
                            <input id="confirm-password" type="password" name="password_confirmation" required autocomplete="new-password"
                                class="password-field w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                            <button type="button" class="password-toggle" onclick="togglePasswordVisibility('confirm-password', 'confirm-password-toggle')">
                                <i id="confirm-password-toggle" class="fas fa-eye"></i>
                            </button>
                        </div>
                        @error('password_confirmation')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" 
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 px-4 rounded-lg font-medium transition duration-200 shadow-md">
                        Create Account
                    </button>
                    
                    <!-- Sign In Link -->
                    <div class="mt-6 text-center">
                        <p class="text-gray-600">
                            Already have an account? 
                            <button type="button" @click="registerOpen = false; loginOpen = true" 
                                    class="text-blue-600 hover:text-blue-800 font-medium transition">
                                Sign in
                            </button>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @yield('content')

    <!-- Footer -->
    <footer class="relative bg-gray-900 text-white pt-16 pb-8 overflow-hidden">

        <!-- Rugged Top Edge -->
        <div class="absolute top-0 left-0 w-full overflow-hidden leading-[0] rotate-180">
            <svg viewBox="0 0 500 100" preserveAspectRatio="none" class="w-full h-16">
                <path d="M0,60 C150,120 350,0 500,60 L500,100 L0,100 Z" fill="#0a6847"></path>
            </svg>
        </div>

        <div class="container mx-auto px-6 relative z-10">
            <div class="flex flex-col md:flex-row justify-between items-center">

                <!-- Logo & Name -->
                <div class="flex items-center space-x-3 mb-6 md:mb-0">
                    <div class="w-10 h-10 rounded-full overflow-hidden bg-white p-1 shadow-md">
                        <img src="{{ asset('logocamel.png') }}" alt="Logo" class="w-full h-full object-contain">
                    </div>
                    <span class="font-bold text-lg text-green-400">{{ config('app.name') }}</span>
                </div>

                <!-- Navigation Links -->
                <div class="flex flex-wrap justify-center space-x-6 mb-6 md:mb-0 text-sm">
                    <a href="/" class="hover:text-green-400 transition">Home</a>
                    <a href="/about" class="hover:text-green-400 transition">About</a>
                    <a href="/contact" class="hover:text-green-400 transition">Contact</a>
                </div>

                <!-- Social Icons -->
                <div class="flex space-x-4">
                    <a href="#" class="hover:text-green-400 transition"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="hover:text-green-400 transition"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="hover:text-green-400 transition"><i class="fab fa-instagram"></i></a>
                </div>
            </div>

            <!-- Divider -->
            <div class="border-t border-gray-700 mt-8 pt-6 text-center text-sm text-gray-400">
                &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
            </div>
        </div>
    </footer>

    <!-- PWA Install Banner -->
    <div id="installBanner" class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 shadow-lg z-50 pwa-banner hidden">
        <div class="container mx-auto px-4 py-3">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <img src="/logocamel.png" alt="App Icon" class="w-10 h-10 rounded-lg shadow-sm" />
                    <div>
                        <h3 class="font-semibold text-gray-800">Install Livestock Market</h3>
                        <p class="text-sm text-gray-600">Get faster access and a native-like experience</p>
                    </div>
                </div>
                <div class="flex items-center space-x-2">
                    <button id="laterBannerBtn" class="px-4 py-2 text-sm text-gray-600 hover:text-gray-800 transition-colors">
                        Later
                    </button>
                    <button id="installBannerBtn" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors shadow-sm">
                        Install
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Password visibility toggle function
        function togglePasswordVisibility(passwordFieldId, toggleIconId) {
            const passwordField = document.getElementById(passwordFieldId);
            const toggleIcon = document.getElementById(toggleIconId);
            
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordField.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }

        let deferredPrompt;
        let bannerShown = localStorage.getItem('pwaBannerShown');

        // Show banner after a delay if not shown recently
        setTimeout(() => {
            if (!bannerShown) {
                showBanner();
            }
        }, 3000); // Show after 3 seconds

        function showBanner() {
            const banner = document.getElementById('installBanner');
            banner.classList.remove('hidden');
            setTimeout(() => {
                banner.classList.add('show');
            }, 100);

            // Mark as shown for 7 days
            localStorage.setItem('pwaBannerShown', 'true');
            setTimeout(() => {
                localStorage.removeItem('pwaBannerShown');
            }, 7 * 24 * 60 * 60 * 1000); // 7 days
        }

        window.addEventListener('beforeinstallprompt', (e) => {
            e.preventDefault();
            deferredPrompt = e;

            // Only show banner if not already shown recently
            if (!bannerShown) {
                showBanner();
            }
        });

        document.getElementById('installBannerBtn').addEventListener('click', async () => {
            if (deferredPrompt) {
                deferredPrompt.prompt();
                const {
                    outcome
                } = await deferredPrompt.userChoice;
                if (outcome === 'accepted') {
                    hideBanner();
                }
                deferredPrompt = null;
            }
        });

        document.getElementById('laterBannerBtn').addEventListener('click', () => {
            hideBanner();
        });

        function hideBanner() {
            const banner = document.getElementById('installBanner');
            banner.classList.remove('show');
            setTimeout(() => {
                banner.classList.add('hidden');
            }, 300);
        }

        // Hide banner if user scrolls significantly
        let lastScrollTop = 0;
        window.addEventListener('scroll', () => {
            const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
            if (Math.abs(scrollTop - lastScrollTop) > 100) {
                hideBanner();
            }
            lastScrollTop = scrollTop;
        });
    </script>

</body>

</html>