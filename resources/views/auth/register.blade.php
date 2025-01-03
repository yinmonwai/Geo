<x-guest-layout>
    <div class="min-h-screen bg-gray-900  flex justify-center items-center py-6"
        style="background-image: url('img/login.jpg'); background-size: cover;">
        <div class="absolute top-0 left-0 m-4">
            @include('components.localization')
        </div>
        <div class="flex">
            <div class="relative px-4 py-10 bg-gray-900 shadow-lg sm:rounded-l-3xl sm:p-10 animated-border border-r-0 border-y-2 border-l-2 flex flex-col justify-center">
                <img class="w-50 h-40 rounded-lg" src="{{ asset('img/logos/logo.png') }}" alt="">
                <h3 class="text-white text-lg font-arial text-center mt-10 mb-10">{{__('register.geolocation')}}</h3>
                <img class="w-50 h-40 rounded-full" src="{{ asset('img/logos/dicayangon.jpg') }}" alt="">
            </div>
            <div class="relative px-4 py-10 bg-gray-100 shadow-lg sm:rounded-r-3xl sm:p-10 animated-border border-l-0 border-y-2 border-r-2 flex flex-col justify-center">
                <a href="/">
                    <h3 class="text-gray-700 text-lg font-arial hover:text-blue-600">{{__('register.r_form')}}</h3>
                </a>
                <form method="POST" action="{{ route('register') }}" class="mt-3">
                    @csrf
                    <!-- Name -->
                    <div class="mb-4 sm:flex">
                        <div class="mr-1 w-full sm:w-1/2">
                            <x-input-label for="name" :value="__('companyprofile.account_user_name')" />
                            <div class="relative">
                                <x-text-input class="validated_input" id="name" type="text" name="name" :value="old('name')" required />
                                <x-input-error :messages="$errors->get('name')" class="mt-1" />
                            </div>
                        </div>
                        <!-- Email Address -->
                        <div class="mt-4 sm:mt-0 sm:ml-2 w-full sm:w-1/2">
                            <x-input-label for="email" :value="__('companyprofile.c_email')" />
                            <div class="relative">
                                <x-text-input class="validated_input" id="email" type="email" name="email" :value="old('email')" required />
                                <x-input-error :messages="$errors->get('email')" class="mt-1" />
                            </div>
                        </div>
                    </div>
                    {{-- Company Informations --}}
                    <div class="mb-4 sm:flex">
                        <div class="mr-1 w-full sm:w-1/2">
                            <x-input-label for="company_name" :value="__('companyprofile.c_name')" />
                            <div class="relative">
                                <x-text-input class="validated_input" id="company_name" type="text" name="company_name" :value="old('company_name')" required/>
                                <x-input-error :messages="$errors->get('company_name')" class="mt-1" />
                            </div>
                        </div>
                        <div class="mt-4 sm:mt-0 sm:ml-2 w-full sm:w-1/2">
                            <x-input-label for="company_reg_no" :value="__('companyprofile.c_reg_no')" />
                            <div class="relative">
                                <x-text-input class="validated_input" id="company_reg_no" type="text" name="company_reg_no" :value="old('company_reg_no')" required/>
                                <x-input-error :messages="$errors->get('company_reg_no')" class="mt-1" />
                            </div>
                        </div>
                    </div>
                    <div class="mb-4 sm:flex">
                        <div class="mr-1 w-full sm:w-1/2">
                            <x-input-label for="contact_person_name" :value="__('companyprofile.contact_person_name')" />
                            <div class="relative">
                                <x-text-input class="validated_input" id="contact_person_name" type="text" name="contact_person_name" :value="old('contact_person_name')" required autofocus/>
                                <x-input-error :messages="$errors->get('contact_person_name')" class="mt-1" />
                            </div>
                        </div>
                        <div class="mt-4 sm:mt-0 sm:ml-2 w-full sm:w-1/2">
                            <x-input-label for="contact_person_phone" :value="__('companyprofile.contact_person_phone')" />
                            <div class="relative">
                                <x-text-input class="validated_input" id="contact_person_phone" type="text" name="contact_person_phone" :value="old('contact_person_phone')" required autofocus/>
                                <x-input-error :messages="$errors->get('contact_person_phone')" class="mt-1" />
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 w-full mb-4">
                        <x-input-label for="permit_type_id" :value="__('companyprofile.p_type')" />
                            <select id="permit_type_id" name="permit_type_id"
                                class="mt-1 p-2 text-sm block w-full font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm"
                                required>
                                <option value="" selected>Select an Option
                                </option>
                                @foreach ($permit_types as $permit_type)
                                    <option value="{{ $permit_type?->id }}">{{ $permit_type?->name }}</option>
                                @endforeach
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('permit_type_id')" />
                    </div>

                    <div class="mb-4 sm:flex">
                        <div class="w-full sm:w-1/3">
                            <x-input-label for="permit_no" :value="__('companyprofile.p_no')" />
                            <span class="text-red-600 text-xs">({{ __('investorlocation.fill_myanmar') }})</span>
                            <div class="relative">
                                <div class="text-yellow-600 text-xs">
                                    <x-text-input readonly class="validated_input" id="permit_short_type" type="text" name="permit_short_type" :value="old('permit_short_type')" placeholder="Permit (Auto Fill)" />
                                </div>
                                <x-input-error :messages="$errors->get('permit_no')" class="mt-1" />
                            </div>
                        </div>
                        <div class="mx-1 w-full sm:w-1/3">
                            <br>
                            <div class="relative">
                                <div class="marquee-placeholder text-yellow-600 text-xs">
                                    <x-text-input class="validated_input" id="permit_no" type="text" name="permit_no" :value="old('permit_no')" required />
                                </div>
                            </div>
                        </div>
                        <div class="w-full sm:w-1/3">
                            <br>
                            <div class="relative">
                                <div class="marquee_permit_year text-yellow-600 text-xs">
                                    <x-text-input class="validated_input" id="permit_year" type="text" name="permit_year" :value="old('permit_year')" required />
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mb-4 sm:flex">
                        <div class="w-full sm:w-1/3">
                            <x-input-label for="permit_date" :value="__('companyprofile.p_date')" />
                            <div class="relative">
                                <x-text-input id="permit_date" type="date" name="permit_date" :value="old('permit_date')" required/>
                                <x-input-error :messages="$errors->get('permit_date')" class="mt-1" />
                            </div>
                        </div>
                        <!-- Password -->
                        <div class="mx-1 w-full sm:w-1/3">
                            <x-input-label for="password" :value="__('register.pwd')" />
                            <div class="relative">
                                <x-text-input class="validated_input" id="password" type="password" name="password" required/>
                                <x-input-error :messages="$errors->get('password')" class="mt-1" />
                            </div>
                        </div>
                        <div class="mt-4 sm:mt-0 w-full sm:w-1/3">
                            <!-- Confirm Password -->
                            <x-input-label for="password_confirmation" :value="__('register.c_pwd')" />
                            <div class="relative">
                                <x-text-input class="validated_input" id="password_confirmation" type="password" name="password_confirmation"/>
                                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
                            </div>
                        </div>
                    </div>
                    <div class="mt-4 w-full mb-4">
                        <div class="flex items-center captcha">
                            <div class="mr-2">
                                <span>{!! captcha_img() !!}</span>
                            </div>
                            <button type="button" class="bg-red-500 hover:bg-red-700 py-2 px-3 rounded" id="reload">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="white" class="w-5 h-5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="mb-4">
                        <x-text-input id="captcha" type="text" placeholder="Enter Captcha" name="captcha" required />
                        <x-input-error :messages="$errors->get('captcha')" class="mt-1" />
                    </div>

                    <div class="flex flex-col sm:flex-row items-center justify-center mt-4">
                        <a class="underline text-sm text-gray-700 hover:text-blue-600 dark:hover:text-blue-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800"
                            href="{{ route('login') }}">
                            {{ __('register.a_reg') }}
                        </a>
                        <div class="mt-4 sm:mt-0">
                            <x-primary-button class="ml-0 sm:ml-4">
                                {{ __('register.r_btn') }}
                            </x-primary-button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>
