<x-admin-guest-layout>
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
        <!-- Logo / Brand -->
        <div class="mb-8 text-center">
            <div class="w-16 h-16 mx-auto rounded-2xl bg-gradient-to-br from-violet-500 to-purple-600 flex items-center justify-center mb-4 glow-border">
                <svg class="w-9 h-9 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                </svg>
            </div>
            <h2 class="text-2xl font-bold text-white">Create Admin Account</h2>
            <p class="text-sm text-white/40 mt-1">Register a new administrator</p>
        </div>

        <div class="w-full sm:max-w-md px-8 py-8 glass-card rounded-2xl glow-border">
            <form method="POST" action="{{ route('admin.register') }}">
                @csrf

                <!-- Name -->
                <div>
                    <label for="admin-name" class="block text-sm font-medium admin-label mb-2">Full Name</label>
                    <input id="admin-name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                           class="admin-input w-full rounded-lg px-4 py-3 text-sm"
                           placeholder="John Admin">
                    @error('name')
                        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email Address -->
                <div class="mt-5">
                    <label for="admin-reg-email" class="block text-sm font-medium admin-label mb-2">Email Address</label>
                    <input id="admin-reg-email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                           class="admin-input w-full rounded-lg px-4 py-3 text-sm"
                           placeholder="admin@example.com">
                    @error('email')
                        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div class="mt-5">
                    <label for="admin-reg-password" class="block text-sm font-medium admin-label mb-2">Password</label>
                    <input id="admin-reg-password" type="password" name="password" required autocomplete="new-password"
                           class="admin-input w-full rounded-lg px-4 py-3 text-sm"
                           placeholder="••••••••">
                    @error('password')
                        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div class="mt-5">
                    <label for="admin-reg-password-confirm" class="block text-sm font-medium admin-label mb-2">Confirm Password</label>
                    <input id="admin-reg-password-confirm" type="password" name="password_confirmation" required autocomplete="new-password"
                           class="admin-input w-full rounded-lg px-4 py-3 text-sm"
                           placeholder="••••••••">
                    @error('password_confirmation')
                        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Submit -->
                <div class="mt-6">
                    <button type="submit" class="admin-btn w-full text-white text-sm py-3 px-4 rounded-lg font-semibold tracking-wide">
                        Create Admin Account
                    </button>
                </div>

                <!-- Login Link -->
                <div class="mt-6 text-center">
                    <p class="text-sm text-white/40">
                        Already have an admin account?
                        <a href="{{ route('admin.login') }}" class="admin-link font-medium">Sign in</a>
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
