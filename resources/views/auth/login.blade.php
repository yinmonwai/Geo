<x-guest-layout>
    <div class="min-h-screen bg-gray-900 flex flex-col justify-center" style="background-image: url('img/login.jpg'); background-size: cover;">
        <div class="absolute top-0 left-0 m-4">
            @include('components.localization')
        </div>
        <div class="relative py-3 sm:max-w-xl sm:mx-auto">
            <!-- Session Status -->
            <div class="absolute inset-0 shadow-lg transform -skew-y-6 sm:skew-y-0 sm:-rotate-6 sm:rounded-3xl animate-gradient"></div>

            <x-auth-session-status class="mb-4" :status="session('status')" />
            @isset($message)
                {{ $message }}
            @endisset
            <div class="relative px-4 py-10 bg-gray-100 shadow-lg sm:rounded-3xl sm:p-10">
                <div class="flex flex-row items-center justify-between">
                    <a href="/" class="mr-4">
                        <h3 class="text-gray-700 text-lg font-arial hover:text-blue-600">{{__('login.l_form')}}</h3>
                    </a>
                </div>
                <form method="POST" action="{{ route('login') }}" class="mt-3">
                    @csrf

                    <!-- Email Address -->
                    <div>
                        <x-input-label for="email" :value="__('companyprofile.email')" />
                        <x-text-input id="email" class="block mt-1 w-full validated_input" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                        <x-input-error :messages="$errors->get('email')" class="mt-1" />
                    </div>

                    <!-- Password -->
                    <div class="mt-4">
                        <x-input-label for="password" :value="__('login.pwd')" />

                        <x-text-input id="password" class="block mt-1 w-full validated_input"
                                        type="password"
                                        name="password"
                                        required autocomplete="current-password" />

                        <x-input-error :messages="$errors->get('password')" class="mt-1" />
                    </div>

                    <!-- Remember Me -->
                    <div class="block mt-4">
                        <label for="remember_me" class="inline-flex items-center">
                            <input id="remember_me" type="checkbox" class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800" name="remember">
                            <span class="ml-2 text-sm text-gray-700">{{ __('login.r_me') }}</span>
                        </label>
                    </div>

                    <div class="flex items-center justify-end mt-4 gap-3">
                        @if (Route::has('password.request'))
                            <a class="underline text-sm text-gray-700 hover:text-blue-600 dark:hover:text-blue-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800" href="{{ route('password.request') }}">
                                {{ __('login.f_pwd') }}
                            </a>
                        @endif
                        |
                        <a class="underline text-sm text-gray-700 hover:text-blue-600 dark:hover:text-blue-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800" href="{{ route('register') }}">
                            {{ __('login.sign_up') }}
                        </a>

                        <x-primary-button>
                            {{ __('login.l_btn') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>
