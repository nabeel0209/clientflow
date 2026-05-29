<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>ClientFlow</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50 text-gray-900 min-h-screen">

    <!-- Navbar -->
    <header class="border-b border-gray-200 bg-white">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">

            <div>
                <h1 class="text-2xl font-bold tracking-tight">
                    ClientFlow
                </h1>
            </div>

            <div class="flex items-center gap-3">

                @guest
                    <a href="{{ route('login') }}"
                       class="px-5 py-2 rounded-xl border border-gray-300 hover:bg-gray-100 transition">
                        Login
                    </a>

                    <a href="{{ route('register') }}"
                       class="px-5 py-2 rounded-xl bg-black text-white hover:bg-gray-800 transition">
                        Sign Up
                    </a>
                @else
                    <a href="{{ url('/dashboard') }}"
                       class="px-5 py-2 rounded-xl bg-black text-white hover:bg-gray-800 transition">
                        Dashboard
                    </a>
                @endguest

            </div>

        </div>
    </header>

    <!-- Hero -->
    <section class="max-w-7xl mx-auto px-6 py-24">

        <div class="grid lg:grid-cols-2 gap-16 items-center">

            <!-- Left -->
            <div>

                <div class="inline-flex items-center px-4 py-2 rounded-full bg-gray-100 text-sm text-gray-600 mb-6">
                    Modern CRM & ERP Platform
                </div>

                <h1 class="text-5xl lg:text-6xl font-bold leading-tight tracking-tight mb-6">
                    Welcome to
                    <span class="text-gray-500">ClientFlow</span>
                </h1>

                <p class="text-lg text-gray-600 leading-relaxed mb-10 max-w-xl">
                    Manage clients, track leads, organize tasks, and streamline your workflow with a modern business dashboard.
                </p>

                <div class="flex flex-wrap gap-4">

                    @guest
                        <a href="{{ route('register') }}"
                           class="px-6 py-3 rounded-2xl bg-black text-white hover:bg-gray-800 transition font-medium">
                            Get Started
                        </a>

                        <a href="{{ route('login') }}"
                           class="px-6 py-3 rounded-2xl border border-gray-300 hover:bg-gray-100 transition font-medium">
                            Login
                        </a>
                    @else
                        <a href="{{ url('/dashboard') }}"
                           class="px-6 py-3 rounded-2xl bg-black text-white hover:bg-gray-800 transition font-medium">
                            Open Dashboard
                        </a>
                    @endguest

                </div>

            </div>

            <!-- Right -->
            <div>

                <div class="bg-white border border-gray-200 rounded-3xl p-8 shadow-sm">

                    <div class="flex items-center justify-between mb-8">
                        <div>
                            <h2 class="text-2xl font-semibold">
                                Dashboard Preview
                            </h2>

                            <p class="text-gray-500 mt-1">
                                Clean. Fast. Productive.
                            </p>
                        </div>

                        <div class="w-12 h-12 rounded-2xl bg-gray-100 flex items-center justify-center">
                            📊
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-6">

                        <div class="border border-gray-200 rounded-2xl p-5">
                            <p class="text-sm text-gray-500 mb-2">
                                Customers
                            </p>

                            <h3 class="text-3xl font-bold">
                                1,248
                            </h3>
                        </div>

                        <div class="border border-gray-200 rounded-2xl p-5">
                            <p class="text-sm text-gray-500 mb-2">
                                Leads
                            </p>

                            <h3 class="text-3xl font-bold">
                                892
                            </h3>
                        </div>

                    </div>

                    <div class="space-y-4">

                        <div class="border border-gray-200 rounded-2xl p-4 flex items-center justify-between">
                            <div>
                                <p class="font-medium">
                                    Follow up with client
                                </p>

                                <p class="text-sm text-gray-500">
                                    Due today
                                </p>
                            </div>

                            <span class="px-3 py-1 rounded-full bg-yellow-100 text-yellow-700 text-sm">
                                Pending
                            </span>
                        </div>

                        <div class="border border-gray-200 rounded-2xl p-4 flex items-center justify-between">
                            <div>
                                <p class="font-medium">
                                    Sales Meeting
                                </p>

                                <p class="text-sm text-gray-500">
                                    Tomorrow 10:00 AM
                                </p>
                            </div>

                            <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-sm">
                                Scheduled
                            </span>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

</body>
</html>