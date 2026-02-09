<div class="min-h-screen flex items-center justify-center bg-[var(--spectrum-gray-50)]">
    <div class="spectrum-card max-w-md w-full p-8 spectrum-animate-in">
        <!-- Logo -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-xl bg-[var(--spectrum-blue-500)] mb-4">
                <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-[var(--spectrum-gray-900)]">El Dalil Admin</h1>
            <p class="text-[var(--spectrum-gray-600)] mt-2">{{ __('auth.sign_in_message') }}</p>
        </div>

        <form wire:submit="login" class="space-y-5">
            <!-- Email -->
            <div>
                <label for="email" class="spectrum-label">
                    {{ __('auth.email') }}
                </label>
                <input 
                    type="email" 
                    id="email" 
                    wire:model="email"
                    class="spectrum-input"
                    placeholder="admin@eldalil.com"
                    required
                >
                @error('email')
                    <p class="mt-2 text-sm text-[var(--spectrum-red-400)]">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="spectrum-label">
                    {{ __('auth.password_field') }}
                </label>
                <input 
                    type="password" 
                    id="password" 
                    wire:model="password"
                    class="spectrum-input"
                    placeholder="••••••••"
                    required
                >
                @error('password')
                    <p class="mt-2 text-sm text-[var(--spectrum-red-400)]">{{ $message }}</p>
                @enderror
            </div>

            <!-- Remember Me -->
            <div class="flex items-center">
                <input 
                    type="checkbox" 
                    id="remember"
                    wire:model="remember"
                    class="w-4 h-4 rounded border-[var(--spectrum-gray-400)] bg-[var(--spectrum-gray-200)] text-[var(--spectrum-blue-500)] focus:ring-[var(--spectrum-blue-500)]"
                >
                <label for="remember" class="ms-2 text-sm text-[var(--spectrum-gray-700)]">
                    {{ __('auth.remember_me') }}
                </label>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="spectrum-btn-primary w-full">
                {{ __('auth.login_button') }}
            </button>
        </form>

        <!-- Language Switcher -->
        <div class="mt-6 flex justify-center gap-3">
            <a href="{{ route('language.switch', 'ar') }}" 
               class="spectrum-lang-btn {{ app()->getLocale() == 'ar' ? 'active' : '' }}">
                عربي
            </a>
            <a href="{{ route('language.switch', 'en') }}" 
               class="spectrum-lang-btn {{ app()->getLocale() == 'en' ? 'active' : '' }}">
                English
            </a>
        </div>
    </div>
</div>
