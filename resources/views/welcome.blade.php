<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>PaySplit - Receive, Allocate, Track</title>

    <link rel="icon" type="image/png"
          href="{{ asset('images/paysplit-icon.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-gray-50 text-gray-800">

    <!-- Header -->
    <header class="bg-white border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">

                <!-- Header Logo -->
                <a href="{{ url('/') }}">
                    <img src="{{ asset('images/paysplit-logo.png') }}"
                        alt="PaySplit"
                        class="h-20 w-auto max-w-[150px] object-contain">
                </a>

                <!-- Header Navigation -->
                <div class="flex items-center gap-3">

                    @auth
                        <a href="{{ auth()->user()->isAdmin()
                            ? route('admin.dashboard')
                            : route('dashboard') }}"
                           class="px-5 py-2 rounded-lg bg-blue-700 text-white
                                  hover:bg-blue-800 text-sm font-medium">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="px-5 py-2 text-gray-700 hover:text-blue-700
                                  font-medium text-sm">
                            Login
                        </a>

                        <a href="{{ route('register') }}"
                           class="px-5 py-2 rounded-lg bg-blue-700 text-white
                                  hover:bg-blue-800 font-medium text-sm">
                            Register
                        </a>
                    @endauth

                </div>
            </div>
        </div>
    </header>


    <!-- Introduction Section -->
    <main>
        <section class="min-h-[75vh] flex items-center justify-center px-6 py-16">

            <div class="max-w-3xl mx-auto text-center">

                <!-- Main Logo -->
                <div class="flex justify-center mb-8">
                    <img src="{{ asset('images/paysplit-logo.png') }}"
                        alt="PaySplit Logo"
                        class="w-[260px] h-auto max-h-[110px] object-contain mx-auto">
                </div>

                <!-- Introduction -->
                <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-5">
                    Manage Your Salary. Organise Your Financial Goals.
                </h1>

                <p class="text-gray-600 text-lg leading-relaxed max-w-2xl mx-auto mb-8">
                    PaySplit helps you organise how your salary is allocated
                    among your wallets and beneficiaries. Set your allocation
                    rules, assign priorities and keep track of your financial
                    activities from one convenient platform.
                </p>

                <!-- Action Buttons -->
                @guest
                    <div class="flex flex-col sm:flex-row justify-center gap-4">

                        <a href="{{ route('register') }}"
                           class="px-8 py-3 rounded-lg bg-blue-700 text-white
                                  font-semibold hover:bg-blue-800 transition">
                            Get Started
                        </a>

                        <a href="{{ route('login') }}"
                           class="px-8 py-3 rounded-lg border border-blue-700
                                  text-blue-700 font-semibold hover:bg-blue-50
                                  transition">
                            Login to Your Account
                        </a>

                    </div>
                @endguest

            </div>

        </section>
    </main>


    <!-- Footer -->
    <footer class="bg-white border-t border-gray-100">
        <div class="max-w-7xl mx-auto px-6 py-6 text-center">
            <p class="text-sm text-gray-500">
                &copy; {{ date('Y') }} PaySplit. All rights reserved.
            </p>
        </div>
    </footer>

</body>
</html>
