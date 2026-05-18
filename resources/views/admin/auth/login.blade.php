<x-admin-guest-layout>
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
        <!-- Logo / Brand -->
        <div class="mb-8 text-center">
            <div class="w-16 h-16 mx-auto rounded-2xl bg-gradient-to-br from-violet-500 to-purple-600 flex items-center justify-center mb-4 glow-border">
                <svg class="w-9 h-9 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                </svg>
            </div>
            <h2 class="text-2xl font-bold text-white">Admin Portal</h2>
            <p class="text-sm text-white/40 mt-1">Sign in to your admin account</p>
        </div>

        <div class="w-full sm:max-w-md px-8 py-8 glass-card rounded-2xl glow-border">
            <!-- Session Status -->
            @if (session('status'))
                <div class="mb-4 text-sm text-green-400">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login') }}">
                @csrf

                <!-- Email Address -->
                <div>
                    <label for="admin-email" class="block text-sm font-medium admin-label mb-2">Email Address</label>
                    <input id="admin-email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                           class="admin-input w-full rounded-lg px-4 py-3 text-sm"
                           placeholder="admin@example.com">
                    @error('email')
                        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div class="mt-5">
                    <label for="admin-password" class="block text-sm font-medium admin-label mb-2">Password</label>
                    <input id="admin-password" type="password" name="password" required autocomplete="current-password"
                           class="admin-input w-full rounded-lg px-4 py-3 text-sm"
                           placeholder="••••••••">
                    @error('password')
                        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Remember Me -->
                <div class="mt-5 flex items-center">
                    <input id="admin-remember" type="checkbox" name="remember"
                           class="rounded border-white/20 bg-white/10 text-violet-500 focus:ring-violet-500/30 focus:ring-offset-0">
                    <label for="admin-remember" class="ms-2 text-sm text-white/60">Remember me</label>
                </div>

                <!-- Submit -->
                <div class="mt-6">
                    <button type="submit" class="admin-btn w-full text-white text-sm py-3 px-4 rounded-lg font-semibold tracking-wide">
                        Sign In to Admin Panel
                    </button>
                </div>

                <!-- Register Link -->
                <div class="mt-6 text-center">
                    <p class="text-sm text-white/40">
                        Need an admin account?
                        <a href="{{ route('admin.register') }}" class="admin-link font-medium">Register here</a>
                    </p>
                </div>

                <!-- Back to User Login -->
                <div class="mt-3 text-center">
                    <a href="{{ route('login') }}" class="text-sm text-white/30 hover:text-white/50 transition-colors">
                        ← Back to User Login
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-admin-guest-layout>
