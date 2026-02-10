<div class="min-h-screen flex items-center justify-center bg-gray-100">
    <div class="bg-white max-w-md w-full p-8 shadow-lg rounded-lg">
        <!-- Logo -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-xl bg-blue-600 mb-4 text-white">
                <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-gray-900">El Dalil Admin</h1>
            <p class="text-gray-600 mt-2">{{ __('auth.sign_in_message') }}</p>
        </div>

        <form wire:submit="login" class="space-y-5">
            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">
                    {{ __('auth.email') }}
                </label>
                <input 
                    type="email" 
                    id="email" 
                    wire:model="email"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                    placeholder="admin@eldalil.com"
                    required
                >
                @error('email')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700">
                    {{ __('auth.password_field') }}
                </label>
                <input 
                    type="password" 
                    id="password" 
                    wire:model="password"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                    placeholder="••••••••"
                    required
                >
                @error('password')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Remember Me -->
            <div class="flex items-center">
                <input 
                    type="checkbox" 
                    id="remember"
                    wire:model="remember"
                    class="w-4 h-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                >
                <label for="remember" class="ms-2 text-sm text-gray-700">
                    {{ __('auth.remember_me') }}
                </label>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                {{ __('auth.login_button') }}
            </button>
        </form>

        <!-- Language Switcher -->
        <div class="mt-6 flex justify-center gap-3 text-sm">
            <a href="{{ route('language.switch', 'ar') }}" 
               class="text-gray-500 hover:text-gray-900 {{ app()->getLocale() == 'ar' ? 'font-bold text-blue-600' : '' }}">
                عربي
            </a>
            <span class="text-gray-300">|</span>
            <a href="{{ route('language.switch', 'en') }}" 
               class="text-gray-500 hover:text-gray-900 {{ app()->getLocale() == 'en' ? 'font-bold text-blue-600' : '' }}">
                English
            </a>
        </div>
    </div>
</div>
