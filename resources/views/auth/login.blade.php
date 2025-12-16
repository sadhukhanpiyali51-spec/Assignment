<x-guest-layout>
    <div class="max-w-md mx-auto mt-10 sm:mt-16 px-4">
        <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6 sm:p-8">
            <div class="text-center mb-6">
                {{-- Logo slot if you use one --}}
                @if (View::exists('components.application-logo'))
                    <div class="mx-auto h-12 w-12 text-indigo-600">
                        <x-application-logo class="h-12 w-12" />
                    </div>
                @endif

                <h2 class="mt-4 text-lg font-semibold text-gray-900 dark:text-gray-100">
                    {{ __('Sign in to your account') }}
                </h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                    {{ __('Enter your email and password or continue with social login.') }}
                </p>
            </div>

            {{-- Session status --}}
            <x-auth-session-status class="mb-4" :status="session('status')" />

            {{-- Validation errors (top) --}}
            @if ($errors->any())
                <div class="mb-4 rounded-md bg-red-50 dark:bg-red-900/30 border border-red-100 dark:border-red-800 p-3 text-sm text-red-700 dark:text-red-200">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                {{-- Email --}}
                <div>
                    <x-input-label for="email" :value="__('Email')" />
                    <x-text-input id="email"
                                  class="block mt-1 w-full"
                                  type="email"
                                  name="email"
                                  :value="old('email')"
                                  required
                                  autofocus
                                  autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                {{-- Password --}}
                <div>
                    <x-input-label for="password" :value="__('Password')" />
                    <x-text-input id="password"
                                  class="block mt-1 w-full"
                                  type="password"
                                  name="password"
                                  required
                                  autocomplete="current-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                {{-- Remember / Forgot --}}
                <div class="flex items-center justify-between">
                    <label for="remember_me" class="inline-flex items-center text-sm text-gray-600 dark:text-gray-300">
                        <input id="remember_me"
                               name="remember"
                               type="checkbox"
                               class="h-4 w-4 rounded border-gray-300 dark:border-gray-600 text-indigo-600 focus:ring-indigo-500" />
                        <span class="ml-2">{{ __('Remember me') }}</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a class="text-sm text-indigo-600 hover:text-indigo-700 dark:text-indigo-400"
                           href="{{ route('password.request') }}">
                            {{ __('Forgot your password?') }}
                        </a>
                    @endif
                </div>

                {{-- Submit --}}
                <div>
                    <x-primary-button class="w-full flex justify-center items-center px-4 py-2">
                        {{ __('Log in') }}
                    </x-primary-button>
                </div>
            </form>

            {{-- Divider --}}
            <div class="mt-6 flex items-center">
                <div class="flex-1 border-t border-gray-200 dark:border-gray-700"></div>
                <span class="mx-3 text-sm text-gray-500 dark:text-gray-400">Or continue with</span>
                <div class="flex-1 border-t border-gray-200 dark:border-gray-700"></div>
            </div>

            {{-- Social Buttons --}}
            <div class="mt-6 grid grid-cols-1 gap-3">
                <a href="{{ route('login.provider', 'google') }}"
                   class="w-full inline-flex items-center justify-center gap-3 rounded-md border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-2 text-sm font-medium shadow-sm hover:bg-gray-50 dark:hover:bg-gray-800">
                    {{-- Google icon --}}
                    <svg class="h-5 w-5" viewBox="0 0 533.5 544.3" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path fill="#4285F4" d="M533.5 278.4c0-18.5-1.7-36.4-4.9-53.7H272v101.7h146.9c-6.3 34.1-25.3 62.9-54 82.3v68h87.1c51-46.9 80.5-116.2 80.5-198.3z"/>
                        <path fill="#34A853" d="M272 544.3c73.2 0 134.7-24.2 179.6-65.8l-87.1-68c-24.3 16.3-55 25.9-92.6 25.9-71 0-131.3-47.9-152.8-112.3H26.2v70.5C70.9 493 165.4 544.3 272 544.3z"/>
                        <path fill="#FBBC05" d="M119.2 322.1c-8.7-25.9-8.7-53.7 0-79.6V171.9H26.2c-33.8 66.7-33.8 146.8 0 213.5l93-63.3z"/>
                        <path fill="#EA4335" d="M272 107.6c38.8 0 73.8 13.4 101.3 39l75.9-75.9C402 24 343.5 0 272 0 165.4 0 70.9 51.3 26.2 127.4l93 63.3C140.7 155.5 201 107.6 272 107.6z"/>
                    </svg>
                    <span>Sign in with Google</span>
                </a>

                <a href="{{ route('login.provider', 'facebook') }}"
                   class="w-full inline-flex items-center justify-center gap-3 rounded-md border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-2 text-sm font-medium shadow-sm hover:bg-gray-50 dark:hover:bg-gray-800">
                    {{-- Facebook icon --}}
                    <svg class="h-5 w-5 text-blue-600" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" fill="currentColor">
                        <path d="M22 12.07C22 6.48 17.52 2 11.93 2S2 6.48 2 12.07C2 17.09 5.66 21.22 10.44 22v-7.04H7.9v-2.9h2.54V9.83c0-2.5 1.49-3.87 3.77-3.87 1.09 0 2.23.2 2.23.2v2.46h-1.25c-1.24 0-1.62.77-1.62 1.56v1.88h2.77l-.44 2.9h-2.33V22C18.34 21.22 22 17.09 22 12.07z"/>
                    </svg>
                    <span>Sign in with Facebook</span>
                </a>
            </div>

            <p class="mt-6 text-center text-sm text-gray-500 dark:text-gray-400">
                {{ __("Don't have an account?") }}
                <a href="{{ route('register') }}" class="text-indigo-600 hover:text-indigo-700 dark:text-indigo-400">{{ __('Register') }}</a>
            </p>
        </div>
    </div>
</x-guest-layout>