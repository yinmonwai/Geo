<x-app-layout>
    <x-slot name="header">
        @vite('resources/js/admin/investorprofile/investorprofile.js')
        <div class="flex p-4 rounded-lg bg-green-50 text-green-800" id="terminate-msg" role="alert"
             style="display: none;">
            <svg class="flex-shrink-0 w-5 h-5" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20"
                 xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd"
                      d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                      clip-rule="evenodd"></path>
            </svg>
            <span class="sr-only">Info</span>
            <div class="ml-3 text-sm font-arial" id="terminate_success_alert">
            </div>
            <button class="ml-auto -mx-1.5 -my-1.5 rounded-lg focus:ring-2 p-1.5 inline-flex h-8 w-8 bg-green-50 text-green-500 hover:bg-green-200"
                    id="terminate-close" data-dismiss-target="#dash-msg" type="button" aria-label="Close">
                <span class="sr-only">Close</span>
                <svg class="w-5 h-5" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20"
                     xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd"
                          d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                          clip-rule="evenodd"></path>
                </svg>
            </button>
        </div>
        @if (session('success'))
            <div id="remarkdelsuccess-msg" class="flex p-4 rounded-lg bg-green-50 text-green-800" role="alert">
                <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                <span class="sr-only">Info</span>
                <div class="ml-3 text-sm font-arial">
                    {{session('success')}}
                </div>
                <button type="button" id="remarkdelsuccess-close" class="ml-auto -mx-1.5 -my-1.5 rounded-lg focus:ring-2 focus:ring-green-400 p-1.5 inline-flex h-8 w-8 bg-green-50 text-green-500 hover:bg-green-200" data-dismiss-target="#dash-msg" aria-label="Close">
                    <span class="sr-only">Close</span>
                    <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                </button>
            </div>
        @endif
    </x-slot>
    {{-- floating action menu button --}}
    <div class="fixed top-16 left-10 w-10 mt-1 rounded-full z-30">
        <button class="menuBtn bg-[#2112ff] rounded-md w-full h-full align-middle hover:shadow-lg hover:scale-110" data-hide="hideBtn">
            <i class="fa-solid fa-bars text-sm -translate-y-1/4" id="popoverButton" data-hide="hideBtn"></i>
        </button>
    </div>
    <nav class="fixed ms-2 top-16 mt-1 popover-menu bg-[#2112ff] w-fit shadow-lg z-50 flex opacity-1 rounded-md pop-menu-animation"
         id="popoverMenu">
        <a class="block px-4 py-2.5 text-white text-sm font-semibold hover:bg-[#594dff] hover:!text-white font-arial"
           href="#companyinfo">Company
            Information</a>
        <a class="block px-4 py-2.5 text-white text-sm font-semibold hover:bg-[#594dff] hover:!text-white font-arial"
           href="#geolocation">Geolocation</a>
        <a class="block px-4 py-2.5 text-white text-sm font-semibold hover:bg-[#594dff] hover:!text-white font-arial"
           href="#investmentdata">Investment
            Data</a>
        <a class="block px-4 py-2.5 text-white text-sm font-semibold hover:bg-[#594dff] hover:!text-white font-arial"
           href="#contribution">Contribution</a>
        {{-- <span class="px-2 flex items-center"><i
               class="fa-solid fa-xmark text-sm text-white px-2 rounded-full cursor-pointer hover:bg-[#594dff] hover:!text-white"
               id="closepopovermenu"></i></span> --}}
    </nav>

    {{-- Investor Profile --}}
    <div id="companyinfo">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="hidden" id="profile_info">{{ json_encode($profile) }}</div>
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg border-2 border-neutral-300">
                <div class="p-6 text-gray-100">
                    <section>
                        <header class="flex justify-between items-center">
                            <div>
                                <h2 class="text-lg font-semibold font-arial text-gray-700 mb-1 investorprofile_header">
                                    {{ $profile->company_name }}
                                </h2>
                                <p class="mb-4 font-arial font-semibold text-sm text-greenprimary">
                                    {{ __('investorprofile.detail_info_com') }}
                                </p>
                            </div>
                            <div>
                                <button class="text-white font-arial bg-yellow-400 hover:bg-yellow-500 focus:ring-4 focus:outline-none focus:ring-yellow-300 rounded-lg text-sm items-center px-5 py-2.5 text-center mr-2 {{ !$profile->admin_remark ? 'hidden' : '' }}"
                                    id="admin_remark_trigger" type="button"
                                    value="{{ $profile->id }}">{{ __('buttons.remark') }}</button>
                                <button class="text-white font-arial bg-red-600 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 rounded-lg text-sm items-center px-5 py-2.5 text-center mr-2 {{ $profile->terminate == 1 ? 'hidden' : '' }}"
                                        id="terminate_trigger" type="button"
                                        value="{{ $profile->id }}">{{ __('buttons.terminate') }}</button>
                                <button class="text-white font-arial bg-blue-600 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 rounded-lg text-sm items-center px-5 py-2.5 text-center mr-2 {{ $profile->terminate == 0 ? 'hidden' : '' }}"
                                    id="reactivate_trigger" type="button" value="{{ $profile->id }}">{{ __('buttons.reactivate') }}</button>
                                <a class="text-white font-arial bg-greenprimary hover:bg-green-800 focus:ring-4 focus:outline-none focus:ring-green-300 rounded-lg text-sm inline-flex items-center px-5 py-2.5 text-center mr-2"
                                   href="javascript:history.back()">{{ __('buttons.back') }}</a>
                            </div>
                            @push('adminmodal')
                                @include('admin.investorprofile.investorprofile_terminatelistmodal')
                                @include('admin.investorprofile.investorprofile_remark_modal', [
                                    'message' => __('investorprofile.remove_remark')
                                ]);
                            @endpush
                        </header>
                        <div class="{{ $profile->terminate == 0 ? 'hidden' : '' }}" id="terminate_wrapper">
                            <div class="flex">
                                <div class="flex p-2 rounded-lg bg-yellow-400 text-white w-1/6" role="alert">
                                    <svg class="flex-shrink-0 w-5 h-5" aria-hidden="true" fill="currentColor"
                                         viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd"
                                              d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                                              clip-rule="evenodd"></path>
                                    </svg>
                                    <span class="sr-only">Info</span>
                                    <div class="ml-1 text-sm font-arial font-semibold">
                                        <p>{{ __('investorprofile.already_terminate') }}</p>
                                    </div>
                                </div>
                                <div class="p-2 mx-3 rounded-lg bg-red-600 text-white font-arial text-sm">
                                    <span class="font-bold">Meeting Number</span> -
                                    <span id="terminate_meeting_number_span">
                                        {{$terminateList?->terminate_meeting_number}}
                                    </span>
                                </div>
                                <div class="p-2 rounded-lg bg-red-600 text-white font-arial text-sm">
                                    <i class="fa-solid fa-calendar-days"></i>
                                    <span class="font-bold"> Meeting Date </span> -
                                    <span id="terminate_meeting_date_span">
                                        {{$terminateList?->terminate_meeting_date}}
                                    </span>
                                </div>
                            </div>

                        </div>
                        <div class="max-w-full mx-auto">
                            <div class="mt-2 text-red-500" id="reactivate_msg">
                            </div>
                            <div class="mt-2" id="reactivate_error">
                            </div>
                            <div class="flex flex-wrap -mx-2">
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="company_name" :value="__('companyprofile.c_name')" />
                                    <x-text-input class="w-full" type="text" readonly :value="old('company_name', $profile?->company_name)" />
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="company_reg_no" :value="__('companyprofile.c_reg_no')" />
                                    <x-text-input class="w-full" type="text" readonly :value="old('company_reg_no', $profile?->company_reg_no)" />
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="company_reg_date" :value="__('companyprofile.c_reg_date')" />
                                    <x-text-input class="w-full" type="date" readonly :value="old('company_reg_date', $profile?->company_reg_date)" />
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="company_certificate" :value="__('companyprofile.c_certificate')" />
                                    <div class="flex items-center">
                                        @if ($profile->company_certificate)
                                            <a href="{{asset('/storage/'.$profile->company_certificate)}}" class="ml-2 bg-[#2112ff] hover:bg-blue-600 text-white px-3 py-2 rounded-full text-sm transition duration-300 ease-in-out">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-6">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" />
                                                </svg>
                                            </a>
                                        @else
                                            <p class="mt-1 font-arial text-red-600 text-sm">{{__('issue.no_attach')}}</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="permit_no" :value="__('companyprofile.p_no')" />
                                    <span class="text-red-600 text-xs font-arial">({{ __('investorlocation.fill_myanmar') }})</span>
                                    <x-text-input class="w-full" type="text" readonly :value="old('permit_no', $profile?->permit_no)" />
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="permit_date" :value="__('companyprofile.p_date')" />
                                    <x-text-input class="w-full" type="date" readonly :value="old('permit_date', $profile?->permit_date)" />
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="permit_type_id" :value="__('companyprofile.p_type')" />
                                    <x-text-input class="w-full" type="text" readonly :value="old('permit_type_id', $profile?->permit_type?->name)" />
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="permit_extract" :value="__('companyprofile.permit_extract')" />
                                    <div class="flex items-center">
                                        @if ($profile->extract_form)
                                            <a href="{{asset('/storage/'.$profile->extract_form)}}" class="ml-2 bg-[#2112ff] hover:bg-blue-600 text-white px-3 py-2 rounded-full text-sm transition duration-300 ease-in-out">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-6">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" />
                                                </svg>
                                            </a>
                                        @else
                                            <p class="mt-1 font-arial text-red-600 text-sm">{{__('issue.no_attach')}}</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="commercial_date" :value="__('companyprofile.commercial')" />
                                    <x-text-input class="w-full" type="date" readonly :value="old('commercial_date', $profile?->commercial_date)" />
                                </div>
                                {{-- <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="businesstype_detail" :value="__('companyprofile.business_detail')" />
                                    <x-text-input readonly type="text" class="mt-1" :value="old('businesstype_detail', $profile?->businesstype_detail)" />
                                </div> --}}
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="investor_name" :value="__('companyprofile.i_name')" />
                                    <x-text-input class="mt-1" type="text" readonly :value="old('investor_name', $profile?->investor_name)" />
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="form_of_invest_id" :value="__('companyprofile.foi')" />
                                    <x-text-input class="w-full" type="text" readonly :value="old('form_of_invest_id', $profile?->form_of_invest?->name)" />
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="local_invest" :value="__('companyprofile.l_invest')" />
                                    {{-- <x-text-input class="w-full" type="text" readonly :value="old('local_invest', $profile?->local_invest)" /> --}}
                                    <div class="flex mt-1">
                                        <span class="inline-flex items-center px-3 text-sm bg-gray-900  border border-gray-300 rounded-l-lg focus:border-greenprimary focus:ring-lime-600 shadow-sm">
                                            <p class="text-white font-bold">
                                                %
                                            </p>
                                            </span>
                                            <input type="number" class="text-sm block w-full font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 shadow-sm rounded-r-md" value={{old('local_invest', $profile?->local_invest)}}>
                                    </div>
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="foreign_invest" :value="__('companyprofile.f_invest')" />
                                    {{-- <x-text-input class="w-full" type="text" readonly :value="old('foreign_invest', $profile?->foreign_invest)" /> --}}
                                    <div class="flex mt-1">
                                        <span class="inline-flex items-center px-3 text-sm bg-gray-900  border border-gray-300 rounded-l-lg focus:border-greenprimary focus:ring-lime-600 shadow-sm">
                                            <p class="text-white font-bold">
                                                %
                                            </p>
                                            </span>
                                            <input type="number" class="text-sm block w-full font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 shadow-sm rounded-r-md" value={{old('foreign_invest', $profile?->foreign_invest)}}>
                                    </div>
                                </div>

                                <div class="w-full md:w-1/2 px-2 mt-2 " id="contact_person_name_div">
                                    <x-input-label for="contact_person_name" :value="__('companyprofile.contact_person_name')" />
                                    <x-text-input class="w-full validated_input" id="contact_person_name"
                                                  name="contact_person_name" type="text" :value="old('contact_person_name', $profile?->contact_person_name)"
                                                  readonly />
                                    <x-input-error class="mt-2" :messages="$errors->get('contact_person_name')" />
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2 " id="contact_person_phone_div">
                                    <x-input-label for="contact_person_phone" :value="__('companyprofile.contact_person_phone')" />
                                    <x-text-input class="w-full validated_input" id="contact_person_phone"
                                                  name="contact_person_phone" type="text" :value="old(
                                                      'contact_person_phone',
                                                      $profile?->contact_person_phone,
                                                  )"
                                                  readonly />
                                    <x-input-error class="mt-2" :messages="$errors->get('contact_person_phone')" />
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2 " id="contact_person_email_div">
                                    <x-input-label for="contact_person_email" :value="__('companyprofile.contact_person_email')" />
                                    <x-text-input class="w-full validated_input" id="contact_person_email"
                                                  name="contact_person_email" type="text" :value="old(
                                                      'contact_person_email',
                                                      $profile?->contact_person_email,
                                                  )"
                                                  readonly />
                                    <x-input-error class="mt-2" :messages="$errors->get('contact_person_email')" />
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2 " id="bank_acc_no">
                                    <x-input-label for="bank_account_number" :value="__('companyprofile.bank_no')" />
                                    <x-text-input class="w-full validated_input" id="bank_account_number"
                                                  name="bank_account_number" type="text" :value="old('bank_account_number', $profile?->bank_account_number)"
                                                  readonly />
                                    <x-input-error class="mt-2" :messages="$errors->get('bank_account_number')" />
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2 " id="bank_name">
                                    <x-input-label for="bank_name" :value="__('companyprofile.bank_name')" />
                                    <x-text-input class="w-full validated_input" id="bank_name" name="bank_name"
                                                  type="text" :value="old('bank_name', $profile?->bank_name)" readonly />
                                    <x-input-error class="mt-2" :messages="$errors->get('bank_name')" />
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="country_id" :value="__('investorlocation.country')" />
                                    <x-text-input class="mt-1" type="text" :value="$profile->country?->name" readonly />
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </div>
        {{-- Investor --}}
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 p-4" id="investor">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg border-2 border-neutral-300">
                <div class="p-6 text-gray-100">
                    <section>
                        <header>
                            <h2 class="text-lg font-semibold font-arial text-gray-700 mb-1">
                                {{ __('companyprofile.i_info') }}
                            </h2>
                            <p class="mb-4 font-arial font-semibold text-sm text-greenprimary">
                                {{ __('investorprofile.investor_detail') }}
                            </p>
                        </header>

                        <div class="flex">
                            <div class="w-1/2">
                                <div class="relative w-72">
                                    <form>
                                            <input class="validated_input block p-2.5 w-full font-arial z-20 text-sm rounded-lg border bg-white border-gray-300 placeholder-gray-900 text-gray-700 focus:border-greenprimary"
                                                id="admininvestorInput" name="admininvestorInput" type="search"
                                                placeholder="{{ __('buttons.search') }}">
                                            <button class="absolute top-0 right-0 p-2.5 text-sm font-medium rounded-r-lg border focus:ring-1 focus:outline-none bg-greenprimary hover:bg-green-700 focus:ring-green-700"
                                                    id="admininvestorSearch" type="submit">
                                                <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                                </svg>
                                                <span class="sr-only">Search</span>
                                            </button>
                                    </form>
                                </div>
                            </div>
                            {{-- <div class="w-1/2 flex justify-end">
                                <div>
                                    <button type="button" class="focus:outline-none text-white bg-greenprimary hover:bg-green-800 focus:ring-4 focus:ring-green-300 font-medium rounded-lg text-sm px-5 py-2.5 mr-2 mb-2 dark:bg-green-600 dark:hover:bg-green-700 dark:focus:ring-green-800">
                                        Detail Info
                                    </button>
                                </div>
                            </div> --}}
                        </div>
                        @include('admin.investorprofile.investorprofile_investortable')
                    </section>
                </div>
            </div>
        </div>
        {{-- Type of Business --}}
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 p-4" id="business">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg border-2 border-neutral-300">
                <div class="p-6 text-gray-100">
                    <section>
                        <header>
                            <h2 class="text-lg font-semibold font-arial text-gray-700 mb-1">
                                {{ __('companyprofile.business_detail') }}
                            </h2>
                            <p class="mb-4 font-arial font-semibold text-sm text-greenprimary">
                                {{ __('investorprofile.business_detail') }}
                            </p>
                        </header>
                        <div class="relative w-72">
                            <form>
                                <input class="validated_input block p-2.5 w-full font-arial z-20 text-sm rounded-lg border bg-white border-gray-300 placeholder-gray-900 text-gray-700 focus:border-greenprimary"
                                       id="adminbusinessInput" name="adminbusinessInput" type="search"
                                       placeholder="{{ __('buttons.search') }}">
                                <button class="absolute top-0 right-0 p-2.5 text-sm font-medium rounded-r-lg border focus:ring-1 focus:outline-none bg-greenprimary hover:bg-green-700 focus:ring-green-700"
                                        id="adminbusinessSearch" type="submit">
                                    <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor"
                                         viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                    <span class="sr-only">Search</span>
                                </button>
                            </form>
                        </div>
                        @include('admin.investorprofile.investorprofile_businesstable')
                    </section>
                </div>
            </div>
        </div>
        {{-- Company Name --}}
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 p-4" id="company">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg border-2 border-neutral-300">
                <div class="p-6 text-gray-100">
                    <section>
                        <header>
                            <h2 class="text-lg font-semibold font-arial text-gray-700 mb-1">
                                {{ __('companyprofile.c_name') }}
                            </h2>
                            <p class="mb-4 font-arial font-semibold text-sm text-greenprimary">
                                {{ __('investorprofile.c_name_detail') }}
                            </p>
                        </header>
                        <div class="relative w-72">
                            <form>
                                <input class="validated_input block p-2.5 w-full font-arial z-20 text-sm rounded-lg border bg-white border-gray-300 placeholder-gray-900 text-gray-700 focus:border-greenprimary"
                                       id="admincompanyNameInput" name="admincompanyNameInput" type="search"
                                       placeholder="{{ __('buttons.search') }}">
                                <button class="absolute top-0 right-0 p-2.5 text-sm font-medium rounded-r-lg border focus:ring-1 focus:outline-none bg-greenprimary hover:bg-green-700 focus:ring-green-700"
                                        id="admincompanyNameSearch" type="submit">
                                    <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor"
                                         viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                    <span class="sr-only">Search</span>
                                </button>
                            </form>
                        </div>
                        @include('admin.investorprofile.investorprofile_companyNametable')
                    </section>
                </div>
            </div>
        </div>

        {{-- HR Manager --}}
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 p-4" id="hr">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg border-2 border-neutral-300">
                <div class="p-6 text-gray-100">
                    <section>
                        <header>
                            <h2 class="text-lg font-semibold font-arial text-gray-700 mb-1">
                                {{ __('companyprofile.hr_name') }}
                            </h2>
                            <p class="mb-4 font-arial font-semibold text-sm text-greenprimary">
                                {{ __('investorprofile.hr_name_detail') }}
                            </p>
                        </header>
                        <div class="relative w-72">
                            <form>
                                <input class="validated_input block p-2.5 w-full font-arial z-20 text-sm rounded-lg border bg-white border-gray-300 placeholder-gray-900 text-gray-700 focus:border-greenprimary"
                                       id="adminhrmanagerInput" name="adminhrmanagerInput" type="search"
                                       placeholder="{{ __('buttons.search') }}">
                                <button class="absolute top-0 right-0 p-2.5 text-sm font-medium rounded-r-lg border focus:ring-1 focus:outline-none bg-greenprimary hover:bg-green-700 focus:ring-green-700"
                                        id="adminhrmanagerSearch" type="submit">
                                    <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor"
                                         viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                    <span class="sr-only">Search</span>
                                </button>
                            </form>
                        </div>
                        @include('admin.investorprofile.investorprofile_hrmanagertable')
                    </section>
                </div>
            </div>
        </div>
        {{-- Director --}}
        {{-- <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 p-4" id="director">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg border-2 border-neutral-300">
                <div class="p-6 text-gray-100">
                    <section>
                        <header>
                            <h2 class="text-lg font-semibold font-arial text-gray-700 mb-1">
                                {{ __('companyprofile.dir_info') }}
                            </h2>
                            <p class="mb-4 font-arial font-semibold text-sm text-greenprimary">
                                {{ __('investorprofile.dir_detail') }}
                            </p>
                        </header>
                        <div class="relative w-72">
                            <form>
                                <input class="validated_input block p-2.5 w-full font-arial z-20 text-sm rounded-lg border bg-white border-gray-300 placeholder-gray-900 text-gray-700 focus:border-greenprimary"
                                       id="admindirectorInput" name="admindirectorInput" type="search"
                                       placeholder="{{ __('buttons.search') }}">
                                <button class="absolute top-0 right-0 p-2.5 text-sm font-medium rounded-r-lg border focus:ring-1 focus:outline-none bg-greenprimary hover:bg-green-700 focus:ring-green-700"
                                        id="admindirectorSearch" type="submit">
                                    <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor"
                                         viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                    <span class="sr-only">Search</span>
                                </button>
                            </form>
                        </div>
                        @include('admin.investorprofile.investorprofile_directortable')
                    </section>
                </div>
            </div>
        </div> --}}

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="flex p-4 rounded-lg bg-green-50 text-green-800" id="shareholder-del-msg" role="alert"
                 style="display: none;">
                <svg class="flex-shrink-0 w-5 h-5" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20"
                     xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd"
                          d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                          clip-rule="evenodd"></path>
                </svg>
                <span class="sr-only">Info</span>
                <div class="ml-3 text-sm font-arial shareholder_del_alert">
                </div>
                <button class="ml-auto -mx-1.5 -my-1.5 rounded-lg focus:ring-2 p-1.5 inline-flex h-8 w-8 bg-green-50 text-green-500 hover:bg-green-200"
                        id="shareholder-del-close" data-dismiss-target="#dash-msg" type="button"
                        aria-label="Close">
                    <span class="sr-only">Close</span>
                    <svg class="w-5 h-5" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20"
                         xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd"
                              d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                              clip-rule="evenodd"></path>
                    </svg>
                </button>
            </div>
        </div>
        {{-- Shareholder --}}
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 p-4" id="shareholder">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg border-2 border-neutral-300">
                <div class="p-6 text-gray-100">
                    <section>
                        <header>
                            <h2 class="text-lg font-semibold font-arial text-gray-700 mb-1">
                                {{ __('companyprofile.share_info') }}
                            </h2>
                            <p class="mb-4 font-arial font-semibold text-sm text-greenprimary">
                                {{ __('investorprofile.share_detail') }}
                            </p>
                        </header>
                        <div class="relative w-72">
                            <form>
                                <input class="validated_input block p-2.5 w-full font-arial z-20 text-sm rounded-lg border bg-white border-gray-300 placeholder-gray-900 text-gray-700 focus:border-greenprimary"
                                       id="adminshareholderInput" name="adminshareholderInput" type="search"
                                       placeholder="{{ __('buttons.search') }}">
                                <button class="absolute top-0 right-0 p-2.5 text-sm font-medium rounded-r-lg border focus:ring-1 focus:outline-none bg-greenprimary hover:bg-green-700 focus:ring-green-700"
                                        id="adminshareholderSearch" type="submit">
                                    <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor"
                                         viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                    <span class="sr-only">Search</span>
                                </button>
                            </form>
                        </div>
                        @include('admin.investorprofile.investorprofile_shareholdertable')
                        @push('adminmodal')
                            @include('admin.investorprofile.investorprofile_shareholdermodal')
                        @endpush
                    </section>
                </div>
            </div>
        </div>

        {{-- Endorsement Validity --}}
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 p-4" id="endorsement">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg border-2 border-neutral-300">
                <div class="p-6 text-gray-100">
                    <section>
                        <header>
                            <h2 class="text-lg font-semibold font-arial text-gray-700 mb-1">
                                {{ __('companyprofile.endorsement_validity') }}
                            </h2>
                            <p class="mb-4 font-arial font-semibold text-sm text-greenprimary">
                                {{ __('investorprofile.endorsement_detail') }}
                            </p>
                        </header>
                        <div class="relative w-72">
                            <form>
                                <input class="validated_input block p-2.5 w-full font-arial z-20 text-sm rounded-lg border bg-white border-gray-300 placeholder-gray-900 text-gray-700 focus:border-greenprimary"
                                       id="adminendorsementInput" name="adminendorsementInput" type="search"
                                       placeholder="{{ __('buttons.search') }}">
                                <button class="absolute top-0 right-0 p-2.5 text-sm font-medium rounded-r-lg border focus:ring-1 focus:outline-none bg-greenprimary hover:bg-green-700 focus:ring-green-700"
                                        id="adminendorsementSearch" type="submit">
                                    <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor"
                                         viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                    <span class="sr-only">Search</span>
                                </button>
                            </form>
                        </div>
                        @include('admin.investorprofile.investorprofile_endorsementtable')
                    </section>
                </div>
            </div>
        </div>

        {{-- Construction Period --}}
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 p-4" id="construction">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg border-2 border-neutral-300">
                <div class="p-6 text-gray-100">
                    <section>
                        <header>
                            <h2 class="text-lg font-semibold font-arial text-gray-700 mb-1">
                                {{ __('companyprofile.construction_period') }}
                            </h2>
                            <p class="mb-4 font-arial font-semibold text-sm text-greenprimary">
                                {{ __('investorprofile.construction_detail') }}
                            </p>
                        </header>
                        <div class="relative w-72">
                            <form>
                                <input class="validated_input block p-2.5 w-full font-arial z-20 text-sm rounded-lg border bg-white border-gray-300 placeholder-gray-900 text-gray-700 focus:border-greenprimary"
                                       id="adminconstructionInput" name="adminconstructionInput" type="search"
                                       placeholder="{{ __('buttons.search') }}">
                                <button class="absolute top-0 right-0 p-2.5 text-sm font-medium rounded-r-lg border focus:ring-1 focus:outline-none bg-greenprimary hover:bg-green-700 focus:ring-green-700"
                                        id="adminconstructionSearch" type="submit">
                                    <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor"
                                         viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                    <span class="sr-only">Search</span>
                                </button>
                            </form>
                        </div>
                        @include('admin.investorprofile.investorprofile_constructiontable')
                    </section>
                </div>
            </div>
        </div>

        {{-- Investment Form --}}
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 p-4" id="construction">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg border-2 border-neutral-300">
                <div class="p-6 text-gray-100">
                    <section>
                        <header>
                            <h2 class="text-lg font-semibold font-arial text-gray-700 mb-1">
                                {{ __('companyprofile.investment_name') }}
                            </h2>
                            <p class="mb-4 font-arial font-semibold text-sm text-greenprimary">
                                {{ __('investorprofile.i_form_detail') }}
                            </p>
                        </header>
                        <div class="relative w-72">
                            <form>
                                <input class="validated_input block p-2.5 w-full font-arial z-20 text-sm rounded-lg border bg-white border-gray-300 placeholder-gray-900 text-gray-700 focus:border-greenprimary"
                                       id="adminInvestmentFormInput" name="adminInvestmentFormInput" type="search"
                                       placeholder="{{ __('buttons.search') }}">
                                <button class="absolute top-0 right-0 p-2.5 text-sm font-medium rounded-r-lg border focus:ring-1 focus:outline-none bg-greenprimary hover:bg-green-700 focus:ring-green-700"
                                        id="adminInvestmentSearch" type="submit">
                                    <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor"
                                         viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                    <span class="sr-only">Search</span>
                                </button>
                            </form>
                        </div>
                        @include('admin.investorprofile.investorprofile_investmentformtable')
                    </section>
                </div>
            </div>
        </div>
    </div>

    {{-- Geolocation --}}
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 p-4" id="geolocation">
        <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg border-2 border-neutral-300">
            <div class="p-6 text-gray-100">
                <section>
                    <header>
                        <h2 class="text-lg font-arial font-semibold text-gray-700 mb-1">
                            {{ __('investorlocation.geo') }}
                        </h2>
                        <p class="mb-4 font-arial font-semibold text-sm text-greenprimary">
                            {{ __('investorprofile.geo_detail') }}
                        </p>
                    </header>
                    <div class="container mx-auto max-w-full">
                        <div class="flex justify-evenly">
                            <div class="flex-col ml-20">
                                <x-input-label for="cover" :value="__('investorlocation.preview')" />
                                @if ($profile->cover)
                                    <div class="w-48 h-44 rounded-2xl shadow-lg mt-3">
                                        <img class="w-48 h-44 rounded-2xl preview_cover"
                                             src="{{ asset("/storage/$profile->cover") }}" alt="">
                                    </div>
                                @else
                                    <div class="w-48 h-44 rounded-2xl shadow-lg mt-3">
                                        <img class="w-48 h-44 rounded-2xl preview_cover opacity-0" alt="">
                                    </div>
                                @endif
                            </div>
                            <div class="flex-col">
                                <x-input-label for="cover" :value="__('investorlocation.frontview')" />
                                @if ($profile->frontcover)
                                    <div class="w-48 h-44 rounded-2xl shadow-lg mt-3">
                                        <img class="w-48 h-44 rounded-2xl frontview_cover"
                                             src="{{ asset("/storage/$profile->frontcover") }}" alt="">
                                    </div>
                                @else
                                    <div class="w-48 h-44 rounded-2xl shadow-lg mt-3">
                                        <img class="w-48 h-44 rounded-2xl frontview_cover opacity-0" alt="">
                                    </div>
                                @endif
                            </div>
                            <div class="flex-col mr-24">
                                <x-input-label for="cover" :value="__('investorlocation.backview')" />
                                @if ($profile->insidecover)
                                    <div class="w-48 h-44 rounded-2xl shadow-lg mt-3">
                                        <img class="w-48 h-44 rounded-2xl insideview_cover"
                                             src="{{ asset("/storage/$profile->insidecover") }}" alt="">
                                    </div>
                                @else
                                    <div class="w-48 h-44 rounded-2xl shadow-lg mt-3">
                                        <img class="w-48 h-44 rounded-2xl insideview_cover opacity-0" alt="">
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="flex flex-col mt-6 space-y-2 md:flex-row md:space-x-2 md:space-y-0">
                            <div class="w-full md:w-1/2">
                                <x-input-label for="type" :value="__('investorlocation.l_type')" />
                                <x-text-input class="mt-1" type="text" :value="$profile->landtype?->name" readonly />
                            </div>
                        </div>
                        <div class="flex flex-col mt-2 space-y-2 md:flex-row md:space-x-2 md:space-y-0">
                            <div class="w-full">
                                <x-input-label for="geolocation" :value="__('investorlocation.geo_latlng')" />
                                <div class="rounded-lg border-2 border-solid border-blue-500 p-2 flex flex-column mt-1">
                                    <div class="w-1/2 mr-2">
                                        <x-input-label for="latitude" :value="__('investorlocation.geo_lat')" />
                                        <div class="text-yellow-600 text-xs font-arial">
                                            <x-text-input id="latitude" type="text" class="mt-1 validated_input" :value="$profile->geolocation ? strval($profile?->geolocation[1]) : '' " required autocomplete="latitude" readonly/>
                                        </div>
                                    </div>
                                    <div class="w-1/2">
                                        <x-input-label for="longitude" :value="__('investorlocation.geo_lng')" />
                                        <div class="text-yellow-600 text-xs font-arial">
                                            <x-text-input id="longitude" type="text" class="mt-1 validated_input" :value="$profile->geolocation ? strval($profile?->geolocation[0]) : '' " required autocomplete="longitude" readonly/>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-col mt-2 space-y-2 md:flex-row md:space-x-2 md:space-y-0">
                            <div class="w-full md:w-1/3">
                                <x-input-label for="land_area" :value="__('investorlocation.l_area')" />
                                <span class="text-red-600 text-xs font-arial">({{ __('investorlocation.fill_area') }})</span>
                                <x-text-input class="mt-1" type="text" :value="$profile->land_area" readonly />
                            </div>
                            <div class="w-full md:w-1/3">
                                <x-input-label for="land_plot_no" :value="__('investorlocation.l_plotno')" />
                                <span class="text-red-600 text-xs font-arial">({{ __('investorlocation.fill_myanmar') }})</span>
                                <x-text-input class="mt-1" id="land_plot_no" id="default_size"
                                              name="land_plot_no" type="text" :value="$profile->land_plot_no" readonly />
                            </div>
                            <div class="w-full md:w-1/3">
                                <x-input-label for="land_measure_no" :value="__('investorlocation.l_plotmno')" />
                                <span class="text-red-600 text-xs font-arial">({{ __('investorlocation.fill_myanmar') }})</span>
                                <x-text-input class="mt-1" id="land_measure_no" id="default_size"
                                              name="land_measure_no" type="text" :value="$profile->land_measure_no" readonly />
                            </div>
                        </div>
                        <div class="flex flex-col mt-2 space-y-2 md:flex-row md:space-x-2 md:space-y-0">
                            <div class="w-full md:w-1/2">
                                <x-input-label for="street_no" :value="__('investorlocation.s_no')" />
                                <span class="text-red-600 text-xs font-arial">({{ __('investorlocation.fill_myanmar') }})</span>
                                <x-text-input class="mt-1" id="street_no" id="default_size"
                                              name="street_no" type="text" :value="$profile->street_no" readonly />
                            </div>
                            <div class="w-full md:w-1/2">
                                <x-input-label for="street_name" :value="__('investorlocation.s_name')" />
                                <span class="text-red-600 text-xs font-arial">({{ __('investorlocation.fill_myanmar') }})</span>
                                <x-text-input class="mt-1" id="street_name" id="default_size"
                                              name="street_name" type="text" :value="$profile->street_name" readonly />
                            </div>
                        </div>
                        <div class="flex flex-col mt-2 space-y-2 md:flex-row md:space-x-2 md:space-y-0">
                                <div class="w-full md:w-1/2">
                                    <x-input-label for="region_id" :value="__('investorlocation.RG')" />
                                    <x-text-input class="mt-1" type="text" :value="$profile->region?->name_mm" readonly />
                                </div>

                            <div class="w-full md:w-1/2">
                                <x-input-label for="district_id" :value="__('investorlocation.DT')" />
                                <x-text-input class="mt-1" type="text" :value="$profile->districts?->name_mm" readonly />
                            </div>

                            <div class="w-full md:w-1/2">
                                <x-input-label for="township_id" :value="__('investorlocation.TS')" />
                                <x-text-input class="mt-1" type="text" :value="$profile->townships?->name_mm" readonly />
                            </div>
                            <div class="w-full md:w-1/2">
                                <x-input-label for="village" :value="__('investorlocation.village')" />
                                <span class="text-red-600 text-xs font-arial">({{ __('investorlocation.fill_myanmar') }})</span>
                                <x-text-input class="mt-1" type="text" :value="$profile->village" readonly />
                            </div>
                        </div>
                        <div class="flex flex-col mt-2 space-y-2 md:flex-row md:space-x-2 md:space-y-0">
                            <div class="w-full md:w-1/2">
                                <x-input-label for="businesszone_id" :value="__('investorlocation.BZ')" />
                                <x-text-input class="mt-1" type="text" :value="$profile->businesszone?->name_mm" readonly />
                            </div>
                            {{-- <div class="w-full md:w-1/3">
                                <x-input-label for="other_businesszone" :value="__('investorlocation.other_bz')" />
                                <x-text-input class="mt-1" type="text" :value="$profile->other_businesszone ? $profile->other_businesszone : '-'" readonly />
                            </div> --}}
                            <div class="w-full md:w-1/2">
                                <x-input-label for="sector_id" :value="__('investorlocation.sec')" />
                                <x-text-input class="mt-1" type="text" :value="$profile->sector?->name" readonly />
                            </div>
                        </div>
                        <div class="flex flex-row mt-2">
                            <div class="w-1/2">
                                <x-input-label for="quarterly_report" :value="__('investorlocation.quarterly_report')" />
                                <div class="flex items-center">
                                    @if ($profile->quarterly_report)
                                        <a href="{{asset('/storage/'.$profile->quarterly_report)}}" class="ml-2 bg-[#2112ff] hover:bg-blue-600 text-white px-3 py-2 rounded-full text-sm transition duration-300 ease-in-out">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-6">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" />
                                            </svg>
                                        </a>
                                    @else
                                        <p class="mt-1 font-arial text-red-600 text-sm">{{__('issue.no_attach')}}</p>
                                    @endif
                                </div>
                            </div>
                            <div class="w-1/2">
                                <x-input-label for="annual_report" :value="__('investorlocation.annual_report')" />
                                <div class="flex items-center">
                                    @if ($profile->annual_report)
                                        <a href="{{asset('/storage/'.$profile->annual_report)}}" class="ml-2 bg-[#2112ff] hover:bg-blue-600 text-white px-3 py-2 rounded-full text-sm transition duration-300 ease-in-out">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-6">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" />
                                            </svg>
                                        </a>
                                    @else
                                        <p class="mt-1 font-arial text-red-600 text-sm">{{__('issue.no_attach')}}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="flex flex-col mt-2 space-y-2 md:flex-row md:space-x-2 md:space-y-0">
                            <div class="w-full md:w-1/2">
                                <x-input-label for="land_lease_contract_stamp" :value="__('investorlocation.LLCS')" />
                                <div class="flex items-center gap-2">
                                    <x-text-input class="mt-1" type="text" :value="$profile->land_lease_contract_stamp == 0 ? 'No' : 'Yes'" readonly />
                                    <div class="flex items-center">
                                        @if ($profile->land_lease_contract_stamp_attach)
                                            <a href="{{asset('/storage/'.$profile->land_lease_contract_stamp_attach)}}" class="ml-2 bg-[#2112ff] hover:bg-blue-600 text-white px-3 py-2 rounded-full text-sm transition duration-300 ease-in-out">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-6">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" />
                                                </svg>
                                            </a>
                                        @else
                                            <p class="mt-1 font-arial text-red-600 text-sm">{{__('issue.no_attach')}}</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="w-full md:w-1/2">
                                <x-input-label for="land_lease_contract_register" :value="__('investorlocation.LLCR')" />
                                <div class="flex items-center gap-2">
                                    <x-text-input class="mt-1" type="text" :value="$profile->land_lease_contract_register == 0 ? 'No' : 'Yes'" readonly />
                                    <div class="flex items-center">
                                        @if ($profile->land_lease_contract_register_attach)
                                            <a href="{{asset('/storage/'.$profile->land_lease_contract_register_attach)}}" class="ml-2 bg-[#2112ff] hover:bg-blue-600 text-white px-3 py-2 rounded-full text-sm transition duration-300 ease-in-out">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-6">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" />
                                                </svg>
                                            </a>
                                        @else
                                            <p class="mt-1 font-arial text-red-600 text-sm">{{__('issue.no_attach')}}</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>

    {{-- Land Area --}}
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 p-4" id="construction">
        <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg border-2 border-neutral-300">
            <div class="p-6 text-gray-100">
                <section>
                    <header>
                        <h2 class="text-lg font-semibold font-arial text-gray-700 mb-1">
                            {{ __('investorlocation.l_area') }}
                        </h2>
                        <p class="mb-4 font-arial font-semibold text-sm text-greenprimary">
                            {{ __('investorprofile.l_detail') }}
                        </p>
                    </header>
                    <div class="relative w-72">
                        <form>
                            <input class="validated_input block p-2.5 w-full font-arial z-20 text-sm rounded-lg border bg-white border-gray-300 placeholder-gray-900 text-gray-700 focus:border-greenprimary"
                                   id="adminLandAreaInput" name="adminLandAreaInput" type="search"
                                   placeholder="{{ __('buttons.search') }}">
                            <button class="absolute top-0 right-0 p-2.5 text-sm font-medium rounded-r-lg border focus:ring-1 focus:outline-none bg-greenprimary hover:bg-green-700 focus:ring-green-700"
                                    id="adminLandAreaSearch" type="submit">
                                <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor"
                                     viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                                <span class="sr-only">Search</span>
                            </button>
                        </form>
                    </div>
                    @include('admin.investorprofile.investorprofile_landareatable')
                </section>
            </div>
        </div>
    </div>

    {{-- investment place  --}}
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 p-4" id="construction">
        <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg border-2 border-neutral-300">
            <div class="p-6 text-gray-100">
                <section>
                    <header>
                        <h2 class="text-lg font-semibold font-arial text-gray-700 mb-1">
                            {{ __('investorlocation.place_of_investment') }}
                        </h2>
                        <p class="mb-4 font-arial font-semibold text-sm text-greenprimary">
                            {{ __('investorprofile.place_of_i_detail') }}
                        </p>
                    </header>
                    <div class="relative w-72">
                        <form>
                            <input class="validated_input block p-2.5 w-full font-arial z-20 text-sm rounded-lg border bg-white border-gray-300 placeholder-gray-900 text-gray-700 focus:border-greenprimary"
                                   id="adminInvestmentPlaceInput" name="adminInvestmentPlaceInput" type="search"
                                   placeholder="{{ __('buttons.search') }}">
                            <button class="absolute top-0 right-0 p-2.5 text-sm font-medium rounded-r-lg border focus:ring-1 focus:outline-none bg-greenprimary hover:bg-green-700 focus:ring-green-700"
                                    id="adminInvestmentPlaceSearch" type="submit">
                                <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor"
                                     viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                                <span class="sr-only">Search</span>
                            </button>
                        </form>
                    </div>
                    @include('admin.investorprofile.investorprofile_investmentplacetable')
                    @push('adminmodal')
                        @include('admin.investorprofile.investorprofile_investmentplacemodal')
                    @endpush
                </section>
            </div>
        </div>
    </div>

    {{-- Investment data --}}
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 p-4" id="investmentdata">
        <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg border-2 border-neutral-300">
            <div class="p-6 text-gray-100">
                <section>
                    <header>
                        <h2 class="text-lg font-semibold font-arial text-gray-700 mb-1">
                            {{ __('detail.invest_data') }}
                        </h2>
                        <p class="mb-4 font-arial font-semibold text-sm text-greenprimary">
                            {{ __('investorprofile.i_data_detail') }}
                        </p>
                    </header>
                    <div class="max-w-full mx-auto">
                        <div class="flex flex-wrap -mx-2">
                            <div class="w-full md:w-full px-2 mt-5">
                                <h4 class="text-sm italic uppercase font-semibold text-green-600 font-arial">
                                    {{ __('detail.e_plan') }}
                                </h4>
                            </div>
                            <div class="w-full md:w-1/2 px-2 mt-2">
                                <x-input-label for="environment_management_plan" :value="__('detail.e_plan_label')" />
                                <x-text-input class="mt-1" type="text" :value="$profile->environment_management_plan" readonly />
                            </div>

                            <div class="w-full md:w-1/2 px-2 mt-2">
                                <x-input-label for="environment_plan" :value="__('detail.completion')" />
                                <x-text-input class="mt-1" type="text" :value="$profile->environment_plan == 0 ? 'No' : 'Yes'" readonly />
                            </div>

                            @if ($profile->environment_letterNo)
                                <div class="w-full md:w-1/3 px-2 mt-2 enplan_letterno">
                                    <x-input-label for="environment_letterNo" :value="__('detail.letter_no')" />
                                    <x-text-input class="w-full" id="environment_letterNo"
                                                  name="environment_letterNo" type="text" :value="$profile?->environment_letterNo"
                                                  readonly />
                                </div>
                            @endif

                            @if ($profile->environment_plan_date)
                                <div class="w-full md:w-1/3 px-2 mt-2 hidden enplan_date">
                                    <x-input-label for="environment_plan_date" :value="__('detail.e_plan_date')" />
                                    <x-text-input class="w-full" id="environment_plan_date"
                                                  name="environment_plan_date" type="date" :value="$profile?->environment_plan_date"
                                                  readonly />
                                </div>
                            @endif

                            <div class="px-2 w-full md:w-1/3 mt-2" id="enviromental_manage_plan_div">
                                <br>
                                <div class="flex items-center">
                                    <input class="w-full hidden text-sm border rounded-lg cursor-pointer text-gray-700 focus:outline-none bg-white border-gray-300 placeholder-gray-400 mt-1 font-arial"
                                           id="enviromental_manage_plan_attach" name="enviromental_manage_plan_attach"
                                           type="file">
                                    @if ($profile->enviromental_manage_plan_attach)
                                        <a class="ml-2 bg-[#2112ff] hover:bg-blue-600 text-white px-3 py-2 rounded-full text-sm transition duration-300 ease-in-out"
                                           href="{{ asset('/storage/' . $profile->enviromental_manage_plan_attach) }}">
                                            <svg class="w-5 h-6" xmlns="http://www.w3.org/2000/svg" fill="none"
                                                 viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" />
                                            </svg>
                                        </a>
                                    @endif
                                </div>
                            </div>

                            <div class="w-full md:w-full px-2 mt-5">
                                <h4 class="text-sm italic uppercase font-semibold text-green-600 font-arial">
                                    {{ __('detail.indus_reg') }}
                                </h4>
                            </div>

                            <div class="w-full md:w-1/2 px-2 mt-2">
                                <x-input-label for="industry_reg" :value="__('detail.indus_reg_label')" />
                                <x-text-input class="mt-1" type="text" :value="$profile->industry_reg == 0 ? 'No' : 'Yes'" readonly />
                            </div>

                            <div class="w-full md:w-1/2 px-2 mt-2" id="industry_reg_attach_div">
                                <br>
                                <div class="flex items-center">
                                    <input class="hidden w-full text-sm border rounded-lg cursor-pointer text-gray-700 focus:outline-none bg-white border-gray-300 placeholder-gray-400 mt-1 font-arial"
                                           id="indusry_reg_attach" name="indusry_reg_attach" type="file">
                                    @if ($profile->indusry_reg_attach)
                                        <a class="ml-2 bg-[#2112ff] hover:bg-blue-600 text-white px-3 py-2 rounded-full text-sm transition duration-300 ease-in-out"
                                           href="{{ asset('/storage/' . $profile->indusry_reg_attach) }}">
                                            <svg class="w-5 h-6" xmlns="http://www.w3.org/2000/svg" fill="none"
                                                 viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" />
                                            </svg>
                                        </a>
                                    @endif
                                </div>
                            </div>

                            @if ($profile->industry_reg_no)
                                <div class="w-full md:w-1/2 px-2 mt-2 hidden ind_reg_no">
                                    <x-input-label for="industry_reg_no" :value="__('detail.indus_reg_no')" />
                                    <x-text-input class="w-full validated_input" id="industry_reg_no"
                                                  name="industry_reg_no" type="text" :value="$profile?->industry_reg_no" readonly />
                                </div>
                            @endif

                            @if ($profile->industry_reg_date)
                                <div class="w-full md:w-1/2 px-2 mt-2 hidden ind_reg_date">
                                    <x-input-label for="industry_reg_date" :value="__('detail.indus_reg_date')" />
                                    <x-text-input class="w-full" id="industry_reg_date" name="industry_reg_date"
                                                  type="date" :value="$profile?->industry_reg_date" readonly />
                                </div>
                            @endif

                            <div class="w-full md:w-full px-2 mt-5">
                                <h4 class="text-sm italic uppercase font-semibold text-green-600 font-arial">
                                    {{ __('detail.cons_permit') }}
                                </h4>
                            </div>
                            <div class="w-full md:w-1/2 px-2 mt-2">
                                <x-input-label for="construct_permit" :value="__('detail.cons_permit')" />
                                <x-text-input class="mt-1" type="text" :value="$profile->construct_permit == 0 ? 'No' : 'Yes'" readonly />
                            </div>

                            <div class="w-full md:w-1/2 px-2 mt-2" id="construct_attach_div">
                                <br>
                                <div class="flex items-center">
                                    <input class="hidden w-full text-sm border rounded-lg cursor-pointer text-gray-700 focus:outline-none bg-white border-gray-300 placeholder-gray-400 mt-1 font-arial"
                                           id="construct_attach" name="construct_attach" type="file">
                                    @if ($profile->construct_permit_attach)
                                        <a class="ml-2 bg-[#2112ff] hover:bg-blue-600 text-white px-3 py-2 rounded-full text-sm transition duration-300 ease-in-out"
                                           href="{{ asset('/storage/' . $profile->construct_permit_attach) }}">
                                            <svg class="w-5 h-6" xmlns="http://www.w3.org/2000/svg" fill="none"
                                                 viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" />
                                            </svg>
                                        </a>
                                    @endif
                                </div>
                            </div>

                            <div class="w-full md:w-full px-2 mt-5">
                                <h4 class="text-sm italic uppercase font-semibold text-green-600 font-arial">
                                    {{ __('detail.cons_bcc') }}
                                </h4>
                            </div>

                            <div class="w-full md:w-1/2 px-2 mt-2">
                                <x-input-label for="construct_bcc" :value="__('detail.cons_permit')" />
                                <x-text-input class="mt-1" type="text" :value="$profile->construct_BCC == 0 ? 'No' : 'Yes'" readonly />
                            </div>

                            <div class="w-full md:w-1/2 px-2 mt-2" id="construct_attach_div">
                                <br>
                                <div class="flex items-center">
                                    <input class="hidden w-full text-sm border rounded-lg cursor-pointer text-gray-700 focus:outline-none bg-white border-gray-300 placeholder-gray-400 mt-1 font-arial"
                                           id="construct_attach" name="construct_attach" type="file">
                                    @if ($profile->construct_bcc_attach)
                                        <a class="ml-2 bg-[#2112ff] hover:bg-blue-600 text-white px-3 py-2 rounded-full text-sm transition duration-300 ease-in-out"
                                           href="{{ asset('/storage/' . $profile->construct_bcc_attach) }}">
                                            <svg class="w-5 h-6" xmlns="http://www.w3.org/2000/svg" fill="none"
                                                 viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" />
                                            </svg>
                                        </a>
                                    @endif
                                </div>
                            </div>

                            <div class="w-full md:w-full px-2 mt-5">
                                <h4 class="text-sm italic uppercase font-semibold text-green-600 font-arial">
                                    {{ __('detail.fire_ins') }}
                                </h4>
                            </div>

                            <div class="w-full md:w-1/2 px-2 mt-2">
                                <x-input-label for="fire_insurance" :value="__('detail.fire_ins_label')" />
                                <x-text-input class="mt-1" type="text" :value="$profile->fire_insurance == 0 ? 'No' : 'Yes'" readonly />
                            </div>

                            <div class="w-full md:w-1/2 px-2 mt-2" id="fire_insu_attach_div">
                                <br>
                                <div class="flex items-center">
                                    <input class="hidden w-full text-sm border rounded-lg cursor-pointer text-gray-700 focus:outline-none bg-white border-gray-300 placeholder-gray-400 mt-1 font-arial"
                                           id="fire_insu_attach" name="fire_insu_attach" type="file">
                                    @if ($profile->fire_insu_attach)
                                        <a class="ml-2 bg-[#2112ff] hover:bg-blue-600 text-white px-3 py-2 rounded-full text-sm transition duration-300 ease-in-out"
                                           href="{{ asset('/storage/' . $profile->fire_insu_attach) }}">
                                            <svg class="w-5 h-6" xmlns="http://www.w3.org/2000/svg" fill="none"
                                                 viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" />
                                            </svg>
                                        </a>
                                    @endif
                                </div>
                            </div>
                            <div class="w-full md:w-1/2 px-2 mt-2 hidden fire_ins">
                                <x-input-label for="fire_insurance_com" :value="__('detail.fire_ins_com')" />
                                <x-text-input class="mt-1 validated_input" id="fire_insurance_com"
                                              name="fire_insurance_com" type="text" :value="$profile?->fire_insurance_com" readonly />
                            </div>
                            <div class="w-full md:w-full px-2 mt-5">
                                <h4 class="text-sm italic uppercase font-semibold text-green-600 font-arial">
                                    {{ __('detail.muni_license') }}
                                </h4>
                            </div>
                            <div class="w-full md:w-1/2 px-2 mt-2">
                                <x-input-label for="municipal_business_license" :value="__('detail.muni_license_label')" />
                                <x-text-input class="mt-1" type="text" :value="$profile->municipal_business_license == 0 ? 'No' : 'Yes'" readonly />
                            </div>

                            <div class="w-full md:w-1/2 px-2 mt-2" id="municipal_attach_div">
                                <br>
                                <div class="flex items-center">
                                    <input class="hidden w-full text-sm border rounded-lg cursor-pointer text-gray-700 focus:outline-none bg-white border-gray-300 placeholder-gray-400 mt-1 font-arial"
                                           id="municipal_attach" name="municipal_attach" type="file">
                                    @if ($profile->municipal_attach)
                                        <a class="ml-2 bg-[#2112ff] hover:bg-blue-600 text-white px-3 py-2 rounded-full text-sm transition duration-300 ease-in-out"
                                           href="{{ asset('/storage/' . $profile->municipal_attach) }}">
                                            <svg class="w-5 h-6" xmlns="http://www.w3.org/2000/svg" fill="none"
                                                 viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" />
                                            </svg>
                                        </a>
                                    @endif
                                </div>
                            </div>

                            <div class="w-full md:w-full px-2 mt-5">
                                <h4 class="text-sm italic uppercase font-semibold text-green-600 font-arial">
                                    {{ __('detail.ex/im_license') }}
                                </h4>
                            </div>

                            <div class="w-full md:w-1/2 px-2 mt-2">
                                <x-input-label for="export_import_license" :value="__('detail.ex/im_license_label')" />
                                <x-text-input class="mt-1" type="text" :value="$profile->export_import_license == 0 ? 'No' : 'Yes'" readonly />
                            </div>

                            <div class="export_inport_attach_div w-full md:w-1/2 px-2 mt-2"
                                 id="export_inport_attach_div">
                                <br>
                                <div class="flex items-center">
                                    <input class="hidden w-full text-sm border rounded-lg cursor-pointer text-gray-700 focus:outline-none bg-white border-gray-300 placeholder-gray-400 mt-1 font-arial"
                                           id="export_inport_attach" name="export_inport_attach" type="file">
                                    @if ($profile->export_inport_attach)
                                        <a class="ml-2 bg-[#2112ff] hover:bg-blue-600 text-white px-3 py-2 rounded-full text-sm transition duration-300 ease-in-out"
                                           href="{{ asset('/storage/' . $profile->export_inport_attach) }}">
                                            <svg class="w-5 h-6" xmlns="http://www.w3.org/2000/svg" fill="none"
                                                 viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" />
                                            </svg>
                                        </a>
                                    @endif
                                </div>
                            </div>

                            <div class="w-full md:w-full px-2 mt-5">
                                <h4 class="text-sm italic uppercase font-semibold text-green-600 font-arial">
                                    {{ __('detail.fire_rec') }}
                                </h4>
                            </div>
                            <div class="w-full md:w-1/2 px-2 mt-2">
                                <x-input-label for="fire_recommendation" :value="__('detail.fire_s_rec')" />
                                <x-text-input class="mt-1" type="text" :value="$profile->fire_recommendation == 0 ? 'No' : 'Yes'" readonly />
                            </div>

                            <div class="w-full md:w-1/2 px-2 mt-2" id="recommendation_attach_div">
                                <br>
                                <div class="flex items-center">
                                    <input class="hidden w-full text-sm border rounded-lg cursor-pointer text-gray-700 focus:outline-none bg-white border-gray-300 placeholder-gray-400 mt-1 font-arial"
                                           id="recommendation_attach" name="recommendation_attach" type="file">
                                    @if ($profile->recommendation_attach)
                                        <a class="ml-2 bg-[#2112ff] hover:bg-blue-600 text-white px-3 py-2 rounded-full text-sm transition duration-300 ease-in-out"
                                           href="{{ asset('/storage/' . $profile->recommendation_attach) }}">
                                            <svg class="w-5 h-6" xmlns="http://www.w3.org/2000/svg" fill="none"
                                                 viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" />
                                            </svg>
                                        </a>
                                    @endif
                                </div>
                            </div>

                            <div class="w-full md:w-full px-2 mt-5">
                                <h4 class="text-sm italic uppercase font-semibold text-green-600 font-arial">
                                    {{ __('detail.hotel_license') }}
                                </h4>
                            </div>
                            <div class="w-full md:w-1/2 px-2 mt-2">
                                <x-input-label for="hotel_license_complete" :value="__('detail.hotel_license_rec')" />
                                <x-text-input class="mt-1" type="text" :value="$profile->hotel_license_complete == 0 ? 'No' : 'Yes'" readonly />
                            </div>

                            <div class="w-full md:w-1/2 px-2 mt-2" id="hotel_license_attach_div">
                                <br>
                                <div class="flex items-center">
                                    @if ($profile->hotel_license_attach)
                                        <a class="ml-2 bg-[#2112ff] hover:bg-blue-600 text-white px-3 py-2 rounded-full text-sm transition duration-300 ease-in-out"
                                           href="{{ asset('/storage/' . $profile->hotel_license_attach) }}">
                                            <svg class="w-5 h-6" xmlns="http://www.w3.org/2000/svg" fill="none"
                                                 viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" />
                                            </svg>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>

                        @if ($profile->commercial_date)
                            <p class=" mt-4 font-arial font-semibold text-sm text-greenprimary">
                                {{ __('detail.c_date_title') }}
                            </p>
                            <div class="flex flex-wrap -mx-2">
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="commercial_last_date" :value="__('detail.l_c_date')" />
                                        <x-text-input class="w-full" id="commercial_last_date"
                                                    name="commercial_last_date" type="date" :value="$profile?->commercial_last_date"
                                                    readonly />
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2 flex">
                                    <div class="w-2/5">
                                        <x-input-label for="export_times" :value="__('detail.e_times')" />
                                        <x-text-input id="export_times" name="export_times" type="number" class="w-full validated_input" :value="old('export_times', $profile?->export_times)" required autocomplete="export_times" readonly/>
                                    </div>
                                    <div class="w-3/5 ml-1.5">
                                        <x-input-label for="export_price" :value="__('detail.e_amount')" />
                                        <div class="flex mt-1">
                                            <input type="number"  id="export_price" name="export_price" min='0' max='100' class="text-sm block w-full font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 shadow-sm rounded-l-md validated_input" required autocomplete="export_price" value="{{old('export_price', $profile?->export_price)}}" readonly>
                                            {{-- <x-text-input id="export_price" name="export_price" type="number" class="w-full validated_input" :value="old('export_price', $profile?->export_price)" required autocomplete="export_price" /> --}}
                                            <span class="inline-flex items-center px-3 text-sm bg-gray-900 border border-gray-300 rounded-r-lg focus:border-greenprimary focus:ring-lime-600 shadow-sm">
                                                <p class="text-white font-arial">
                                                    USD
                                                </p>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2 flex">
                                    <div class="w-2/5">
                                        <x-input-label for="import_times" :value="__('detail.i_times')" />
                                        <x-text-input id="import_times" name="import_times" type="number" class="w-full validated_input" :value="old('import_times', $profile?->import_times)" required autocomplete="import_times" readonly/>
                                    </div>
                                    <div class="w-3/5 ml-1.5">
                                        <x-input-label for="import_price" :value="__('detail.i_amount')" />
                                        <div class="flex mt-1">
                                            <input type="number"  id="import_price" name="import_price" min='0' max='100' class="text-sm block w-full font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 shadow-sm rounded-l-md validated_input" required autocomplete="import_price" value="{{old('import_price', $profile?->import_price)}}" readonly>
                                            {{-- <x-text-input id="import_price" name="import_price" type="number" class="w-full validated_input" :value="old('import_price', $profile?->import_price)" required autocomplete="import_price" /> --}}
                                            <span class="inline-flex items-center px-3 text-sm bg-gray-900 border border-gray-300 rounded-r-lg focus:border-greenprimary focus:ring-lime-600 shadow-sm">
                                                <p class="text-white font-arial">
                                                    USD
                                                </p>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                {{-- <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="currency_id" :value="__('detail.currency')" />
                                    <x-text-input class="mt-1" type="text" :value="$profile->currency?->name" readonly />
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="business_system_type" :value="__('detail.bs_type')" />
                                    <x-text-input class="mt-1" type="text" :value="$profile?->business_system_type == 0 ? 'Direct' : 'Contract'" readonly />
                                </div> --}}
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="export_type" :value="__('detail.product_type')" />
                                    <span class="text-red-600 text-xs">({{ __('detail.fill_p_type') }})</span>
                                    <x-text-input class="w-full" id="export_type" name="export_type"
                                                  type="text" :value="$profile?->export_type" readonly />
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="received_letter_brandname" :value="__('detail.brand')" />
                                    <x-text-input class="w-full" id="received_letter_brandname"
                                                  name="received_letter_brandname" type="text" :value="$profile?->received_letter_brandname"
                                                   readonly />
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="commercial_company_name" :value="__('detail.buyer_com_name')" />
                                    <x-text-input class="w-full" id="commercial_company_name"
                                                  name="commercial_company_name" type="text" :value="$profile?->commercial_company_name"
                                                readonly />
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="commercial_country_id" :value="__('detail.buyer_coun_name')" />
                                    <x-text-input class="mt-1" type="text" :value="$profile->commercial_country?->name" readonly />
                                </div>
                            </div>
                        @endif

                        <div class="flex flex-wrap -mx-2 mt-2">
                            <div class="w-full md:w-full px-2 mt-2">
                                <h4 class="text-sm italic uppercase font-semibold text-green-600 font-arial">
                                    {{__('detail.number_local')}}
                                </h4>
                            </div>
                            <div class="w-full md:w-1/6 px-2 mt-1">
                                <x-input-label for="proposal_local" :value="__('detail.proposal')" />
                                <x-text-input name="proposal_local" type="text" id="proposal_local" class="w-full" :value="old('name', $profile?->proposal_local)" readonly />
                            </div>
                            <div class="w-full md:w-1/6 px-2 mt-1">
                                <x-input-label for="local_increased" :value="__('detail.increase')" />
                                <x-text-input name="local_increased" type="text" id="local_increased" class="w-full" :value="old('local_increased', $profile?->local_increased)" readonly />
                            </div>
                            <div class="w-full md:w-1/6 px-2 mt-1">
                                <x-input-label for="proposal_total" :value="__('detail.total')" />
                                <x-text-input name="proposal_total" type="text" id="proposal_total" disabled class="w-full" :value="old('proposal_total', $profile?->proposal_local + $profile?->local_increased)" readonly />
                            </div>
                            <div class="w-full md:w-1/6 px-2 mt-1">
                                <x-input-label for="local_appointed_male" :value="__('detail.a_male')" />
                                <x-text-input name="local_appointed_male" type="text" id="local_appointed_male" class="w-full" :value="old('name', $profile?->local_appointed_male)" readonly/>
                            </div>
                            <div class="w-full md:w-1/6 px-2 mt-1">
                                <x-input-label for="local_appointed_female" :value="__('detail.a_female')" />
                                <x-text-input name="local_appointed_female" type="text" id="local_appointed_female" class="w-full" :value="old('local_appointed_female', $profile?->local_appointed_female)" readonly />
                            </div>
                            <div class="w-full md:w-1/6 px-2 mt-1">
                                <x-input-label for="local_appointed_total" :value="__('detail.a_total')" />
                                <x-text-input type="text" id="local_appointed_total" class="w-full bg-gray-300" :value="old('local_appointed_total', $profile?->local_appointed_male + $profile?->local_appointed_female)" readonly />
                            </div>
                            <div class="w-full md:w-full px-2 mt-5">
                                <h4 class="text-sm italic uppercase font-semibold text-green-600 font-arial">
                                    {{__('detail.number_foreign')}}
                                </h4>
                            </div>
                            <div class="w-full md:w-1/6 px-2 mt-1">
                                <x-input-label for="proposal_foreign" :value="__('detail.proposal')" />
                                <x-text-input name="proposal_foreign" type="text" id="proposal_foreign" class="w-full" :value="old('name', $profile?->proposal_foreign)" readonly />
                            </div>
                            <div class="w-full md:w-1/6 px-2 mt-1">
                                <x-input-label for="foreign_increased" :value="__('detail.increase')" />
                                <x-text-input name="foreign_increased" type="text" id="foreign_increased" class="w-full" :value="old('foreign_increased', $profile?->foreign_increased)" readonly />
                            </div>
                            <div class="w-full md:w-1/6 px-2 mt-1">
                                <x-input-label for="foreign_proposal_total" :value="__('detail.total')" />
                                <x-text-input name="foreign_proposal_total" type="text" id="foreign_proposal_total" disabled class="w-full" :value="old('foreign_proposal_total', $profile?->proposal_foreign + $profile?->foreign_increased)" readonly />
                            </div>
                            <div class="w-full md:w-1/6 px-2 mt-1">
                                <x-input-label for="foreign_appointed_male" :value="__('detail.a_male')" />
                                <x-text-input name="foreign_appointed_male" type="text" id="foreign_appointed_male" class="w-full" :value="old('name', $profile?->foreign_appointed_male)" readonly />
                            </div>
                            <div class="w-full md:w-1/6 px-2 mt-1">
                                <x-input-label for="foreign_appointed_female" :value="__('detail.a_female')" />
                                <x-text-input name="foreign_appointed_female" type="text" id="foreign_appointed_female" class="w-full" :value="old('foreign_appointed_female', $profile?->foreign_appointed_female)" readonly />
                            </div>
                            <div class="w-full md:w-1/6 px-2 mt-1">
                                <x-input-label for="foreign_appointed_total" :value="__('detail.a_total')" />
                                <x-text-input type="text" id="foreign_appointed_total" class="w-full bg-gray-300" :value="old('foreign_appointed_total', $profile?->foreign_appointed_male + $profile?->foreign_appointed_female)" readonly />
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>

    {{-- Appointed Labour --}}
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 p-4" id="construction">
        <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg border-2 border-neutral-300">
            <div class="p-6 text-gray-100">
                <section>
                    <header>
                        <h2 class="text-lg font-semibold font-arial text-gray-700 mb-1">
                            {{ __('detail.appointed') }}
                        </h2>
                        <p class="mb-4 font-arial font-semibold text-sm text-greenprimary">
                            {{ __('investorprofile.a_l_detail') }}
                        </p>
                    </header>
                    <div class="relative w-72">
                        <form>
                            <input class="validated_input block p-2.5 w-full font-arial z-20 text-sm rounded-lg border bg-white border-gray-300 placeholder-gray-900 text-gray-700 focus:border-greenprimary"
                                   id="adminAppointedLabourInput" name="adminAppointedLabourInput" type="search"
                                   placeholder="{{ __('buttons.search') }}">
                            <button class="absolute top-0 right-0 p-2.5 text-sm font-medium rounded-r-lg border focus:ring-1 focus:outline-none bg-greenprimary hover:bg-green-700 focus:ring-green-700"
                                    id="adminAppointedLabourSearch" type="submit">
                                <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor"
                                     viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                                <span class="sr-only">Search</span>
                            </button>
                        </form>
                    </div>
                    @include('admin.investorprofile.investorprofile_appointedlabourtable')
                    @push('adminmodal')
                        @include('admin.investorprofile.investorprofile_appointedlabourmodal')
                    @endpush
                </section>
            </div>
        </div>
    </div>

    {{-- General Amend --}}
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 p-4" id="construction">
        <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg border-2 border-neutral-300">
            <div class="p-6 text-gray-100">
                <section>
                    <header>
                        <h2 class="text-lg font-semibold font-arial text-gray-700 mb-1">
                            {{ __('detail.g_amend') }}
                        </h2>
                        <p class="mb-4 font-arial font-semibold text-sm text-greenprimary">
                            {{ __('investorprofile.g_amend') }}
                        </p>
                    </header>
                    <div class="relative w-72">
                        <form>
                            <input class="validated_input block p-2.5 w-full font-arial z-20 text-sm rounded-lg border bg-white border-gray-300 placeholder-gray-900 text-gray-700 focus:border-greenprimary"
                                   id="adminGeneralAmendInput" name="adminGeneralAmendInput" type="search"
                                   placeholder="{{ __('buttons.search') }}">
                            <button class="absolute top-0 right-0 p-2.5 text-sm font-medium rounded-r-lg border focus:ring-1 focus:outline-none bg-greenprimary hover:bg-green-700 focus:ring-green-700"
                                    id="adminGeneralAmendSearch" type="submit">
                                <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor"
                                     viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                                <span class="sr-only">Search</span>
                            </button>
                        </form>
                    </div>
                    @include('admin.investorprofile.investorprofile_generalamend')
                </section>
            </div>
        </div>
    </div>

    {{-- Raw Material List --}}
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 p-4">
        <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg border-2 border-neutral-300">
            <div class="p-6 text-gray-100">
                <section>
                    <header>
                        <h2 class="text-lg font-semibold font-arial text-gray-700 mb-1">
                            {{ __('detail.raw') }}
                        </h2>
                        <p class="mb-4 font-arial font-semibold text-sm text-greenprimary">
                            {{ __("detail.raw_info") }}
                        </p>
                    </header>
                    <div class="relative w-72">
                        <form>
                            <input type="search" name="raw" id="admin_raw_Input" class="validated_input block p-2.5 w-full font-arial z-20 text-sm rounded-lg border bg-white border-gray-300 placeholder-gray-900 text-gray-700 focus:border-greenprimary" placeholder="{{__('buttons.search')}}">
                            <button type="submit" id="admin_raw_Search" class="absolute top-0 right-0 p-2.5 text-sm font-medium rounded-r-lg border focus:ring-1 focus:outline-none bg-greenprimary hover:bg-green-700 focus:ring-green-700">
                                <svg aria-hidden="true" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                <span class="sr-only">Search</span>
                            </button>
                        </form>
                    </div>
                    @include('admin.investorprofile.investorprofile_raw')
                </section>
            </div>
        </div>
    </div>

    {{-- Product List --}}
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 p-4">
        <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg border-2 border-neutral-300">
            <div class="p-6 text-gray-100">
                <section>
                    <header>
                        <h2 class="text-lg font-semibold font-arial text-gray-700 mb-1">
                            {{ __('detail.product') }}
                        </h2>
                        <p class="mb-4 font-arial font-semibold text-sm text-greenprimary">
                            {{ __("detail.product_info") }}
                        </p>
                    </header>
                    <div class="relative w-72">
                        <form>
                            <input type="search" name="product" id="admin_product_Input" class="validated_input block p-2.5 w-full font-arial z-20 text-sm rounded-lg border bg-white border-gray-300 placeholder-gray-900 text-gray-700 focus:border-greenprimary" placeholder="{{__('buttons.search')}}">
                            <button type="submit" id="admin_product_Search" class="absolute top-0 right-0 p-2.5 text-sm font-medium rounded-r-lg border focus:ring-1 focus:outline-none bg-greenprimary hover:bg-green-700 focus:ring-green-700">
                                <svg aria-hidden="true" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                <span class="sr-only">Search</span>
                            </button>
                        </form>
                    </div>
                    @include('admin.investorprofile.investorprofile_product')
                </section>
            </div>
        </div>
    </div>

    @push('adminmodal')
        @include('rejectmodal.investorprofile_reject', [
            'message' => __('reject_approvemodal.user_terminate'),
        ])
    @endpush

    {{-- Contribution --}}
    <div id="contribution" class="max-w-7xl mx-auto sm:px-6 lg:px-8 p-4">
        <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg border-2 border-neutral-300">
            <div class="p-6 text-gray-100">
                <section>
                    <header>
                        <h2 class="text-lg font-semibold font-arial text-gray-700 mb-1">
                            {{ __('contribution.contributions') }}
                        </h2>
                        <p class="mb-4 font-arial font-semibold text-sm text-greenprimary">
                            {{ __('contribution.con_detail') }}
                        </p>
                    </header>
                    @include('admin.investorprofile.investorprofile_contribution')
                </section>
            </div>
        </div>
    </div>
    <div class="mx-auto max-w-7xl p-4 sm:px-6 lg:px-8">
        <div class="border-neutral-300 border-2 bg-white p-4 shadow sm:rounded-lg sm:p-8">
            <div class="p-6 text-gray-700">
                <section>
                    <div class="flex flex-row items-center justify-between mb-3">
                        <header>
                            <h2 class="mb-1 font-arial text-lg font-semibold text-gray-700">
                                {{ __('contribution.con_attach') }}
                            </h2>
                        </header>
                        {{-- <button type="button" id="refresh_contribution_attach" class="text-green-700 border border-green-700 hover:bg-green-700 hover:text-white focus:ring-4 focus:outline-none focus:ring-green-300 font-arial rounded-full text-sm p-2.5 text-center inline-flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99" />
                            </svg>
                        </button> --}}
                    </div>
                    <div>
                        @include('admin.investorprofile.investorprofile_attachment_form')
                    </div>
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
<style>
    .menuBtn {
        color: #fff;
        font-size: 25px;
        cursor: pointer;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
        transition: opacity 0.3s, transform 0.3s;
    }
</style>
