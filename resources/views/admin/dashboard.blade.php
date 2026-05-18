<x-admin-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-white">
            Dashboard
        </h2>
    </x-slot>

    <!-- Welcome Section -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white mb-2">
            Welcome back, {{ Auth::guard('admin')->user()->name }}! 👋
        </h1>
        <p class="text-white/50">Here's an overview of your application.</p>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Users -->
        <div class="stat-card rounded-2xl p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-blue-500/20 to-blue-600/20 flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                </div>
                <span class="text-xs text-green-400 font-medium px-2 py-1 bg-green-400/10 rounded-full">Active</span>
            </div>
            <h3 class="text-3xl font-bold text-white">{{ $totalUsers }}</h3>
            <p class="text-sm text-white/40 mt-1">Total Users</p>
        </div>

        <!-- Total Admins -->
        <div class="stat-card rounded-2xl p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-violet-500/20 to-purple-600/20 flex items-center justify-center">
                    <svg class="w-6 h-6 text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                    </svg>
                </div>
                <span class="text-xs text-violet-400 font-medium px-2 py-1 bg-violet-400/10 rounded-full">Admin</span>
            </div>
            <h3 class="text-3xl font-bold text-white">{{ $totalAdmins }}</h3>
            <p class="text-sm text-white/40 mt-1">Total Admins</p>
        </div>

        <!-- Status -->
        <div class="stat-card rounded-2xl p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-500/20 to-green-600/20 flex items-center justify-center">
                    <svg class="w-6 h-6 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01"></path>
                    </svg>
                </div>
                <span class="pulse-dot w-3 h-3 rounded-full bg-emerald-400"></span>
            </div>
            <h3 class="text-3xl font-bold text-white">Online</h3>
            <p class="text-sm text-white/40 mt-1">System Status</p>
        </div>

        <!-- Laravel Version -->
        <div class="stat-card rounded-2xl p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-rose-500/20 to-pink-600/20 flex items-center justify-center">
                    <svg class="w-6 h-6 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path>
                    </svg>
                </div>
            </div>
            <h3 class="text-3xl font-bold text-white">v{{ app()->version() }}</h3>
            <p class="text-sm text-white/40 mt-1">Laravel Version</p>
        </div>
    </div>

    <!-- Quick Info -->
    <div class="glass-card rounded-2xl p-6">
        <h3 class="text-lg font-semibold text-white mb-4">Quick Information</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="flex items-center gap-3 p-4 rounded-xl bg-white/5">
                <div class="w-10 h-10 rounded-lg bg-violet-500/20 flex items-center justify-center">
                    <svg class="w-5 h-5 text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-white/40">Logged in as</p>
                    <p class="text-sm font-medium text-white">{{ Auth::guard('admin')->user()->email }}</p>
                </div>
            </div>
            <div class="flex items-center gap-3 p-4 rounded-xl bg-white/5">
                <div class="w-10 h-10 rounded-lg bg-blue-500/20 flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-white/40">PHP Version</p>
                    <p class="text-sm font-medium text-white">{{ phpversion() }}</p>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
