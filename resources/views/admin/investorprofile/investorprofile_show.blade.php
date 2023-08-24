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
    </x-slot>
    {{-- floating action menu button --}}
    <div class="fixed top-16 left-10 w-10 mt-1 rounded-full">
        <button class="menuBtn bg-[#2112ff] rounded-md w-full h-full align-middle hover:shadow-lg hover:scale-110">
            <i class="fa-solid fa-bars text-sm -translate-y-1/4" id="popoverButton"></i>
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
        <span class="px-2 flex items-center"><i
               class="fa-solid fa-xmark text-sm text-white px-2 rounded-full cursor-pointer hover:bg-[#594dff] hover:!text-white"
               id="closepopovermenu"></i></span>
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
                                <button class="text-white font-arial bg-red-600 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 rounded-lg text-sm items-center px-5 py-2.5 text-center mr-2"
                                        id="terminate_trigger" type="button"
                                        value="{{ $profile->id }}">{{ __('buttons.terminate') }}</button>
                                <a class="text-white font-arial bg-greenprimary hover:bg-green-800 focus:ring-4 focus:outline-none focus:ring-green-300 rounded-lg text-sm inline-flex items-center px-5 py-2.5 text-center mr-2"
                                   href="{{ route('investorprofile') }}">{{ __('buttons.back') }}</a>
                            </div>
                        </header>
                        <div class="{{ $profile->terminate == 0 ? 'hidden' : '' }}" id="terminate_wrapper">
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
                        </div>
                        <div class="max-w-full mx-auto">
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
                                    <x-input-label for="permit_no" :value="__('companyprofile.p_no')" />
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
                                    <x-text-input class="w-full" type="text" readonly :value="old('local_invest', $profile?->local_invest)" />
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="foreign_invest" :value="__('companyprofile.f_invest')" />
                                    <x-text-input class="w-full" type="text" readonly :value="old('foreign_invest', $profile?->foreign_invest)" />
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
                                <x-input-label for="country_id" :value="__('investorlocation.country')" />
                                <select class="w-full text-sm mt-1 p-2 block font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm pointer-events-none"
                                        id="country_id" name="country_id">
                                    <option value="" @if (!$profile->country_id) selected @endif>Select an
                                        Option</option>
                                    @foreach ($countries as $country)
                                        <option value="{{ $country->id }}"
                                                @if ($profile->country_id == $country->id) selected @endif>{{ $country->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <x-input-error class="mt-1" :messages="$errors->get('country_id')" />
                            </div>
                            <div class="w-full md:w-1/2">
                                <x-input-label for="type" :value="__('investorlocation.i_type')" />
                                <select class="w-full text-sm mt-1 p-2 block font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm pointer-events-none"
                                        id="type" name="type">
                                    <option value="0" @if ($profile->type == 0) selected @endif>Local
                                    </option>
                                    <option value="1" @if ($profile->type == 1) selected @endif>Foreign
                                    </option>
                                </select>
                                <x-input-error class="mt-1" :messages="$errors->get('type')" />
                            </div>
                        </div>

                        <div class="flex flex-col mt-2 space-y-2 md:flex-row md:space-x-2 md:space-y-0">
                            <div class="w-full md:w-1/2">
                                <x-input-label for="land_area" :value="__('investorlocation.l_area')" />
                                <x-text-input class="mt-1 validated_input" id="land_area" id="default_size"
                                              name="land_area" type="text" :value="old('land_area', $profile->land_area)" readonly />
                                <x-input-error class="mt-1" :messages="$errors->get('land_area')" />
                            </div>
                            <div class="w-full md:w-1/2">
                                <x-input-label for="geolocation" :value="__('investorlocation.geo_latlng')" />
                                <x-text-input class="mt-1 validated_input" id="geolocation" id="default_size"
                                              name="geolocation" type="text" :value="old('geolocation', implode(',', $profile->geolocation ?? []))" readonly />
                                <x-input-error class="mt-1" :messages="$errors->get('geolocation')" />
                            </div>
                        </div>

                        <div class="flex flex-col mt-2 space-y-2 md:flex-row md:space-x-2 md:space-y-0">
                            <div class="w-full md:w-1/2">
                                <x-input-label for="land_plot_no" :value="__('investorlocation.l_plotno')" />
                                <span class="text-red-600 text-xs">({{ __('investorlocation.fill_myanmar') }})</span>
                                <x-text-input class="mt-1 validated_input" id="land_plot_no" id="default_size"
                                              name="land_plot_no" type="text" :value="old('land_plot_no', $profile->land_plot_no)" readonly />
                                <x-input-error class="mt-1" :messages="$errors->get('land_plot_no')" />
                            </div>
                            <div class="w-full md:w-1/2">
                                <x-input-label for="land_measure_no" :value="__('investorlocation.l_plotmno')" />
                                <span class="text-red-600 text-xs">({{ __('investorlocation.fill_myanmar') }})</span>
                                <x-text-input class="mt-1 validated_input" id="land_measure_no" id="default_size"
                                              name="land_measure_no" type="text" :value="old('land_measure_no', $profile->land_measure_no)" readonly />
                                <x-input-error class="mt-1" :messages="$errors->get('land_measure_no')" />
                            </div>
                        </div>
                        <div class="flex flex-col mt-2 space-y-2 md:flex-row md:space-x-2 md:space-y-0">
                            <div class="w-full md:w-1/2">
                                <x-input-label for="street_no" :value="__('investorlocation.s_no')" />
                                <span class="text-red-600 text-xs">({{ __('investorlocation.fill_myanmar') }})</span>
                                <x-text-input class="mt-1 validated_input" id="street_no" id="default_size"
                                              name="street_no" type="text" :value="old('street_no', $profile->street_no)" readonly />
                                <x-input-error class="mt-1" :messages="$errors->get('street_no')" />
                            </div>
                            <div class="w-full md:w-1/2">
                                <x-input-label for="street_name" :value="__('investorlocation.s_name')" />
                                <span class="text-red-600 text-xs">({{ __('investorlocation.fill_myanmar') }})</span>
                                <x-text-input class="mt-1 validated_input" id="street_name" id="default_size"
                                              name="street_name" type="text" :value="old('street_name', $profile->street_name)" readonly />
                                <x-input-error class="mt-1" :messages="$errors->get('street_name')" />
                            </div>
                        </div>
                        <div class="flex flex-col mt-2 space-y-2 md:flex-row md:space-x-2 md:space-y-0">
                            <div class="w-full md:w-1/2">
                                <x-input-label for="region_id" :value="__('investorlocation.RG')" />
                                <select class="w-full text-sm mt-1 p-2 block font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm pointer-events-none"
                                        id="region_id" name="region_id">
                                    @foreach ($regions as $region)
                                        <option value="{{ $region->id }}"
                                                @if ($profile->region_id == $region->id) selected @endif readonly>
                                            {{ $region->name_mm }}</option>
                                    @endforeach
                                </select>
                                <x-input-error class="mt-1" :messages="$errors->get('region_id')" />
                            </div>

                            <div class="w-full md:w-1/2">
                                <x-input-label for="district_id" :value="__('investorlocation.DT')" />
                                <select class="w-full text-sm mt-1 p-2 block font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm pointer-events-none"
                                        id="district_id" name="district_id">
                                    @foreach ($districts as $district)
                                        <option value="{{ $district->id }}"
                                                @if ($profile->district_id == $district->id) selected @endif readonly>
                                            {{ $district->name_mm }}
                                    @endforeach
                                </select>
                                <x-input-error class="mt-1" :messages="$errors->get('district_id')" />
                            </div>
                            <div class="w-full md:w-1/2">
                                <x-input-label for="township_id" :value="__('investorlocation.TS')" />
                                <select class="w-full text-sm mt-1 p-2 block font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm pointer-events-none"
                                        id="township_id" name="township_id">
                                    @foreach ($townships as $township)
                                        <option value="{{ $township->id }}"
                                                @if ($profile->township_id == $township->id) selected @endif readonly>
                                            {{ $township->name_mm }}</option>
                                    @endforeach
                                </select>
                                <x-input-error class="mt-1" :messages="$errors->get('township_id')" />
                            </div>
                            <div class="w-full md:w-1/2">
                                <x-input-label for="village" :value="__('investorlocation.village')" />
                                <span class="text-red-600 text-xs">({{ __('investorlocation.fill_myanmar') }})</span>
                                <x-text-input class="mt-1 validated_input" id="village" id="default_size"
                                              name="village" type="text" :value="old('village', $profile->village)" readonly />
                                <x-input-error class="mt-1" :messages="$errors->get('village')" />
                            </div>
                        </div>
                        <div class="flex flex-col mt-2 space-y-2 md:flex-row md:space-x-2 md:space-y-0">
                            <div class="w-full md:w-1/2">
                                <x-input-label for="businesszone_id" :value="__('investorlocation.BZ')" />
                                <select class="w-full text-sm mt-1 p-2 block font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm pointer-events-none"
                                        id="businesszone_id" name="businesszone_id">
                                    @foreach ($businessZones as $businesszone)
                                        <option value="" @if ($profile->businesszone_id == $businesszone->id) selected @endif>
                                            {{ $businesszone->name_mm }}</option>
                                    @endforeach
                                </select>
                                <x-input-error class="mt-1" :messages="$errors->get('businesszone_id')" />
                            </div>
                            <div class="w-full md:w-1/2">
                                <x-input-label for="sector_id" :value="__('investorlocation.sec')" />
                                <select class="w-full text-sm mt-1 p-2 block font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm pointer-events-none"
                                        id="sector_id" name="sector_id">
                                    <option value="" @if (!$profile->sector_id) selected @endif>Select an
                                        Option</option>
                                    @foreach ($sectors as $sector)
                                        <option value="{{ $sector->id }}"
                                                @if ($profile->sector_id == $sector->id) selected @endif>{{ $sector->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <x-input-error class="mt-1" :messages="$errors->get('sector_id')" />
                            </div>
                        </div>
                        <div class="flex flex-col mt-2 space-y-2 md:flex-row md:space-x-2 md:space-y-0">
                            <div class="w-full md:w-1/2">
                                <x-input-label for="land_lease_contract_stamp" :value="__('investorlocation.LLCS')" />
                                <select class="w-full text-sm mt-1 p-2 block font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm pointer-events-none"
                                        id="land_lease_contract_stamp" name="land_lease_contract_stamp">
                                    <option value="0" @if ($profile->land_lease_contract_stamp == 0) selected @endif>No
                                    </option>
                                    <option value="1" @if ($profile->land_lease_contract_stamp == 1) selected @endif>Yes
                                    </option>
                                </select>
                                <x-input-error class="mt-1" :messages="$errors->get('land_lease_contract_stamp')" />
                            </div>
                            <div class="w-full md:w-1/2">
                                <x-input-label for="land_lease_contract_register" :value="__('investorlocation.LLCR')" />
                                <select class="w-full text-sm mt-1 p-2 block font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm pointer-events-none"
                                        id="land_lease_contract_register" name="land_lease_contract_register">
                                    <option value="0" @if ($profile->land_lease_contract_register == 0) selected @endif>No
                                    </option>
                                    <option value="1" @if ($profile->land_lease_contract_register == 1) selected @endif>Yes
                                    </option>
                                </select>
                                <x-input-error class="mt-1" :messages="$errors->get('land_lease_contract_register')" />
                            </div>
                        </div>
                        <div class="flex flex-col mt-2 space-y-2 md:flex-row md:space-x-2 md:space-y-0">
                            <div class="w-full md:w-1/2">
                                <x-input-label for="landtype_id" :value="__('investorlocation.l_type')" />
                                <select class="w-full text-sm mt-1 p-2 block font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm pointer-events-none"
                                        id="landtype_id" name="landtype_id">
                                    <option value="" @if (!$profile->landtype_id) selected @endif>Select
                                        an
                                        Option</option>
                                    @foreach ($landTypes as $landtype)
                                        <option value="{{ $landtype->id }}"
                                                @if ($profile->landtype_id == $landtype->id) selected @endif>
                                            {{ $landtype->name }}</option>
                                    @endforeach
                                    <option class="otherlandtype" value="">Other</option>
                                </select>
                                <x-input-error class="mt-1" :messages="$errors->get('landtype_id')" />
                            </div>
                            @if ($profile->landtype)
                                <div class="w-full md:w-1/2" id="otherLandType">
                                    <x-input-label for="other_land_type" :value="__('investorlocation.other_l_type')" />

                                    <x-text-input class="mt-1 other_land_type validated_input" id="village"
                                                  id="default_size" name="other_land_type" type="text"
                                                  :value="old('other_land_type', $profile->landtype->name)" readonly />
                                    <x-input-error class="mt-1" :messages="$errors->get('other_land_type')" />
                                </div>
                            @endif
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
                                <select class="w-full text-sm mt-1 p-2 block font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm pointer-events-none"
                                        id="environment_management_plan" name="environment_management_plan">
                                    <option value="IEE" @if ($profile->environment_management_plan == 'IEE') selected @endif>IEE
                                    </option>
                                    <option value="EMP" @if ($profile->environment_management_plan == 'EMP') selected @endif>EMP
                                    </option>
                                    <option value="EIA" @if ($profile->environment_management_plan == 'EIA') selected @endif>EIA
                                    </option>
                                </select>
                                <x-input-error class="mt-1" :messages="$errors->get('environment_management_plan')" />
                            </div>

                            <div class="w-full md:w-1/2 px-2 mt-2">
                                <x-input-label for="environment_plan" :value="__('detail.completion')" />
                                <select class="w-full text-sm mt-1 p-2 block font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm pointer-events-none"
                                        id="environment_plan" name="environment_plan">
                                    <option value="0" @if ($profile->environment_plan == 0) selected @endif>No
                                    </option>
                                    <option value="1" @if ($profile->environment_plan == 1) selected @endif>Yes
                                    </option>
                                </select>
                                <x-input-error class="mt-1" :messages="$errors->get('environment_plan')" />
                            </div>

                            @if ($profile->environment_letterNo)
                                <div class="w-full md:w-1/3 px-2 mt-2 enplan_letterno">
                                    <x-input-label for="environment_letterNo" :value="__('detail.letter_no')" />
                                    <x-text-input class="w-full validated_input" id="environment_letterNo"
                                                  name="environment_letterNo" type="text" :value="old(
                                                      'environment_letterNo',
                                                      $profile?->environment_letterNo,
                                                  )"
                                                  readonly />
                                    <x-input-error class="mt-2" :messages="$errors->get('environment_letterNo')" />
                                </div>
                            @endif

                            @if ($profile->environment_plan_date)
                                <div class="w-full md:w-1/3 px-2 mt-2 hidden enplan_date">
                                    <x-input-label for="environment_plan_date" :value="__('detail.e_plan_date')" />
                                    <x-text-input class="w-full" id="environment_plan_date"
                                                  name="environment_plan_date" type="date" :value="old(
                                                      'environment_plan_date',
                                                      $profile?->environment_plan_date,
                                                  )"
                                                  readonly />
                                    <x-input-error class="mt-2" :messages="$errors->get('environment_plan_date')" />
                                </div>
                            @endif

                            <div class="px-2 w-full md:w-1/3 mt-2" id="enviromental_manage_plan_div">
                                {{-- <x-input-label for="enviromental_manage_plan_attach" :value="__('detail.attachment')" /> --}}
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
                                <x-input-error class="mt-2" :messages="$errors->get('enviromental_manage_plan_attach')" />
                            </div>

                            <div class="w-full md:w-full px-2 mt-5">
                                <h4 class="text-sm italic uppercase font-semibold text-green-600 font-arial">
                                    {{ __('detail.indus_reg') }}
                                </h4>
                            </div>

                            @if ($profile->industry_reg_no)
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="industry_reg" :value="__('detail.indus_reg_label')" />
                                    <select class="w-full text-sm mt-1 p-2 block font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm pointer-events-none"
                                            id="industry_reg" name="industry_reg">
                                        <option value="0" @if ($profile->industry_reg == 0) selected @endif>No
                                        </option>
                                        <option value="1" @if ($profile->industry_reg == 1) selected @endif>Yes
                                        </option>
                                    </select>
                                    <x-input-error class="mt-1" :messages="$errors->get('industry_reg')" />
                                </div>
                            @endif

                            <div class="w-full md:w-1/2 px-2 mt-2" id="industry_reg_attach_div">
                                {{-- <x-input-label for="indusry_reg_attach" :value="__('detail.attachment')" /> --}}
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
                                <x-input-error class="mt-2" :messages="$errors->get('indusry_reg_attach')" />
                            </div>

                            @if ($profile->industry_reg_no)
                                <div class="w-full md:w-1/2 px-2 mt-2 hidden ind_reg_no">
                                    <x-input-label for="industry_reg_no" :value="__('detail.indus_reg_no')" />
                                    <x-text-input class="w-full validated_input" id="industry_reg_no"
                                                  name="industry_reg_no" type="text" :value="old('industry_reg_no', $profile?->industry_reg_no)" readonly />
                                    <x-input-error class="mt-2" :messages="$errors->get('industry_reg_no')" />
                                </div>
                            @endif

                            @if ($profile->industry_reg_date)
                                <div class="w-full md:w-1/2 px-2 mt-2 hidden ind_reg_date">
                                    <x-input-label for="industry_reg_date" :value="__('detail.indus_reg_date')" />
                                    <x-text-input class="w-full" id="industry_reg_date" name="industry_reg_date"
                                                  type="date" :value="old('industry_reg_date', $profile?->industry_reg_date)" readonly />
                                    <x-input-error class="mt-2" :messages="$errors->get('industry_reg_date')" />
                                </div>
                            @endif

                            <div class="w-full md:w-full px-2 mt-5">
                                <h4 class="text-sm italic uppercase font-semibold text-green-600 font-arial">
                                    {{ __('detail.cons_permit_bcc') }}
                                </h4>
                            </div>

                            <div class="w-full md:w-1/2 px-2 mt-2">
                                <x-input-label for="construct_BBC" :value="__('detail.cons_permit_bcc_label')" />
                                <select class="w-full text-sm mt-1 p-2 block font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm pointer-events-none"
                                        id="construct_BBC" name="construct_BBC">
                                    <option value="0" @if ($profile->construct_BBC == 0) selected @endif>No
                                    </option>
                                    <option value="1" @if ($profile->construct_BBC == 1) selected @endif>Yes
                                    </option>
                                </select>
                                <x-input-error class="mt-1" :messages="$errors->get('construct_BBC')" />
                            </div>

                            <div class="w-full md:w-1/2 px-2 mt-2" id="construct_attach_div">
                                {{-- <x-input-label for="construct_attach" :value="__('detail.attachment')" /> --}}
                                <br>
                                <div class="flex items-center">
                                    <input class="hidden w-full text-sm border rounded-lg cursor-pointer text-gray-700 focus:outline-none bg-white border-gray-300 placeholder-gray-400 mt-1 font-arial"
                                           id="construct_attach" name="construct_attach" type="file">
                                    @if ($profile->construct_attach)
                                        <a class="ml-2 bg-[#2112ff] hover:bg-blue-600 text-white px-3 py-2 rounded-full text-sm transition duration-300 ease-in-out"
                                           href="{{ asset('/storage/' . $profile->construct_attach) }}">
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
                                <select class="w-full text-sm mt-1 p-2 block font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm pointer-events-none"
                                        id="fire_insurance" name="fire_insurance">
                                    <option value="0" @if ($profile->fire_insurance == 0) selected @endif>No
                                    </option>
                                    <option value="1" @if ($profile->fire_insurance == 1) selected @endif>Yes
                                    </option>
                                </select>
                                <x-input-error class="mt-1" :messages="$errors->get('fire_insurance')" />
                            </div>

                            <div class="w-full md:w-1/2 px-2 mt-2" id="fire_insu_attach_div">
                                {{-- <x-input-label for="fire_insu_attach" :value="__('detail.attachment')" /> --}}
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
                                <x-input-error class="mt-2" :messages="$errors->get('fire_insu_attach')" />
                            </div>
                            <div class="w-full md:w-1/2 px-2 mt-2 hidden fire_ins">
                                <x-input-label for="fire_insurance_com" :value="__('detail.fire_ins_com')" />
                                <x-text-input class="mt-1 validated_input" id="fire_insurance_com"
                                              name="fire_insurance_com" type="text" :value="old('fire_insurance_com', $profile?->fire_insurance_com)" readonly />
                                <x-input-error class="mt-1" :messages="$errors->get('fire_insurance_com')" />
                            </div>
                            <div class="w-full md:w-full px-2 mt-5">
                                <h4 class="text-sm italic uppercase font-semibold text-green-600 font-arial">
                                    {{ __('detail.muni_license') }}
                                </h4>
                            </div>
                            <div class="w-full md:w-1/2 px-2 mt-2">
                                <x-input-label for="municipal_business_license" :value="__('detail.muni_license_label')" />
                                <select class="w-full text-sm mt-1 p-2 block font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm pointer-events-none"
                                        id="municipal_business_license" name="municipal_business_license">
                                    <option value="0" @if ($profile->municipal_business_license == 0) selected @endif>No
                                    </option>
                                    <option value="1" @if ($profile->municipal_business_license == 1) selected @endif>Yes
                                    </option>
                                </select>
                                <x-input-error class="mt-1" :messages="$errors->get('municipal_business_license')" />
                            </div>

                            <div class="w-full md:w-1/2 px-2 mt-2" id="municipal_attach_div">
                                {{-- <x-input-label for="municipal_attach" :value="__('detail.attachment')" /> --}}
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
                                <x-input-error class="mt-1" :messages="$errors->get('municipal_attach')" />
                            </div>

                            <div class="w-full md:w-full px-2 mt-5">
                                <h4 class="text-sm italic uppercase font-semibold text-green-600 font-arial">
                                    {{ __('detail.ex/im_license') }}
                                </h4>
                            </div>

                            <div class="w-full md:w-1/2 px-2 mt-2">
                                <x-input-label for="export_import_license" :value="__('detail.ex/im_license_label')" />
                                <select class="w-full text-sm mt-1 p-2 block font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm pointer-events-none"
                                        id="export_import_license" name="export_import_license">
                                    <option value="0" @if ($profile->export_import_license == 0) selected @endif>No
                                    </option>
                                    <option value="1" @if ($profile->export_import_license == 1) selected @endif>Yes
                                    </option>
                                </select>
                                <x-input-error class="mt-1" :messages="$errors->get('export_import_license')" />
                            </div>

                            <div class="export_inport_attach_div w-full md:w-1/2 px-2 mt-2"
                                 id="export_inport_attach_div">
                                {{-- <x-input-label for="export_inport_attach" :value="__('detail.attachment')" /> --}}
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
                                <x-input-error class="mt-1" :messages="$errors->get('export_inport_attach')" />
                            </div>

                            <div class="w-full md:w-full px-2 mt-5">
                                <h4 class="text-sm italic uppercase font-semibold text-green-600 font-arial">
                                    {{ __('detail.fire_rec') }}
                                </h4>
                            </div>
                            <div class="w-full md:w-1/2 px-2 mt-2">
                                <x-input-label for="fire_recommendation" :value="__('detail.fire_s_rec')" />
                                <select class="w-full text-sm mt-1 p-2 block font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm pointer-events-none"
                                        id="fire_recommendation" name="fire_recommendation">
                                    <option value="0" @if ($profile->fire_recommendation == 0) selected @endif>No
                                    </option>
                                    <option value="1" @if ($profile->fire_recommendation == 1) selected @endif>Yes
                                    </option>
                                </select>
                                <x-input-error class="mt-1" :messages="$errors->get('fire_recommendation')" />
                            </div>

                            <div class="w-full md:w-1/2 px-2 mt-2" id="recommendation_attach_div">
                                {{-- <x-input-label for="recommendation_attach" :value="__('detail.attachment')" /> --}}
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
                                <x-input-error class="mt-1" :messages="$errors->get('recommendation_attach')" />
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
                                                  name="commercial_last_date" type="date" :value="old(
                                                      'commercial_last_date',
                                                      $profile?->commercial_last_date,
                                                  )"
                                                  required autocomplete="commercial_last_date" />
                                    <x-input-error class="mt-2" :messages="$errors->get('commercial_last_date')" />
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="export_price" :value="__('detail.e_price')" />
                                    <x-text-input class="w-full validated_input" id="export_price"
                                                  name="export_price" type="number" :value="old('export_price', $profile?->export_price)" required
                                                  autocomplete="export_price" />
                                    <x-input-error class="mt-2" :messages="$errors->get('export_price')" />
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="import_price" :value="__('detail.i_price')" />
                                    <x-text-input class="w-full validated_input" id="import_price"
                                                  name="import_price" type="number" :value="old('import_price', $profile?->import_price)" required
                                                  autocomplete="import_price" />
                                    <x-input-error class="mt-2" :messages="$errors->get('import_price')" />
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="currency_id" :value="__('detail.currency')" />
                                    <select class="w-full text-sm mt-1 p-2 block font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm pointer-events-none"
                                            id="currency_id" name="currency_id">
                                        <option value="">Select Currency</option>
                                        @foreach ($currencies as $currency)
                                            <option value="{{ $currency->id }}"
                                                    @if ($profile->currency_id == $currency->id) selected @endif>
                                                {{ $currency->name }}</option>
                                        @endforeach
                                    </select>
                                    <x-input-error class="mt-1" :messages="$errors->get('currency_id')" />
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="business_system_type" :value="__('detail.bs_type')" />
                                    <select class="w-full text-sm mt-1 p-2 block font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm pointer-events-none"
                                            id="business_system_type" name="business_system_type">
                                        <option value="0" @if ($profile->business_system_type == 0) selected @endif>
                                            Direct</option>
                                        <option value="1" @if ($profile->business_system_type == 1) selected @endif>
                                            Sub-Contract</option>
                                    </select>
                                    <x-input-error class="mt-1" :messages="$errors->get('business_system_type')" />
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="export_type" :value="__('detail.product_type')" />
                                    <x-text-input class="w-full validated_input" id="export_type" name="export_type"
                                                  type="text" :value="old('export_type', $profile?->export_type)" required
                                                  autocomplete="export_type" />
                                    <x-input-error class="mt-2" :messages="$errors->get('export_type')" />
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="received_letter_brandname" :value="__('detail.brand')" />
                                    <x-text-input class="w-full validated_input" id="received_letter_brandname"
                                                  name="received_letter_brandname" type="text" :value="old(
                                                      'received_letter_brandname',
                                                      $profile?->received_letter_brandname,
                                                  )"
                                                  required autocomplete="received_letter_brandname" />
                                    <x-input-error class="mt-2" :messages="$errors->get('received_letter_brandname')" />
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="commercial_company_name" :value="__('detail.buyer_com_name')" />
                                    <x-text-input class="w-full validated_input" id="commercial_company_name"
                                                  name="commercial_company_name" type="text" :value="old(
                                                      'commercial_company_name',
                                                      $profile?->commercial_company_name,
                                                  )"
                                                  required autocomplete="commercial_company_name" />
                                    <x-input-error class="mt-2" :messages="$errors->get('commercial_company_name')" />
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="commercial_country_id" :value="__('detail.buyer_coun_name')" />
                                    <select class="w-full text-sm mt-1 p-2 block font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm pointer-events-none"
                                            id="commercial_country_id" name="commercial_country_id">
                                        <option value="">Select your Country</option>
                                        @foreach ($countries as $country)
                                            <option value="{{ $country->id }}"
                                                    @if ($profile->commercial_country_id == $country->id) selected @endif>
                                                {{ $country->name }}</option>
                                        @endforeach
                                    </select>
                                    <x-input-error class="mt-1" :messages="$errors->get('commercial_country_id')" />
                                </div>
                            </div>
                        @endif
                        {{-- <p class="mt-5 font-arial mb-4 font-semibold text-sm text-greenprimary">
                                {{ __("detail.l_f_labour") }}
                            </p> --}}
                        {{-- <div class="flex flex-wrap -mx-2">
                                <div class="w-full md:w-full px-2 mt-2">
                                    <h4 class="text-sm italic uppercase font-semibold text-green-600 font-arial">
                                        {{__('detail.l_labour')}}
                                    </h4>
                                </div>
                                <div class="w-full md:w-1/3 px-2 mt-1">
                                    <x-input-label for="local_labour_male" :value="__('detail.male')" />
                                    <x-text-input name="local_labour_male" type="number" id="local_labour_male" class="w-full validated_input" :value="old('name', $profile?->local_labour_male)" required autocomplete="local_labour_male" />
                                    <x-input-error class="mt-2" :messages="$errors->get('local_labour_male')" />
                                </div>
                                <div class="w-full md:w-1/3 px-2 mt-1">
                                    <x-input-label for="local_labour_female" :value="__('detail.female')" />
                                    <x-text-input name="local_labour_female" type="number" id="local_labour_female" class="w-full validated_input" :value="old('local_labour_female', $profile?->local_labour_female)" required autocomplete="local_labour_female" />
                                    <x-input-error class="mt-2" :messages="$errors->get('local_labour_female')" />
                                </div>
                                <div class="w-full md:w-1/3 px-2 mt-1">
                                    <x-input-label for="local_labour_total" :value="__('detail.total')" />
                                    <x-text-input type="text" id="local_labour_total" class="w-full bg-gray-300 validated_input" :value="old('local_labour_total', $profile?->local_labour_female + $profile?->local_labour_male)" disabled autocomplete="local_labour_total" />
                                    <x-input-error class="mt-2" :messages="$errors->get('local_labour_total')" />
                                </div>
                                <div class="w-full md:w-full px-2 mt-5">
                                    <h4 class="text-sm italic uppercase font-semibold text-green-600 font-arial">
                                       {{__('detail.fd_labour')}}
                                    </h4>
                                </div>
                                <div class="w-full md:w-1/3 px-2 mt-1">
                                    <x-input-label for="foreign_director_male" :value="__('detail.male')" />
                                    <x-text-input name="foreign_director_male" type="number" id="foreign_director_male" class="w-full validated_input" :value="old('name', $profile?->foreign_director_male)" required autocomplete="foreign_director_male" />
                                    <x-input-error class="mt-2" :messages="$errors->get('foreign_director_male')" />
                                </div>
                                <div class="w-full md:w-1/3 px-2 mt-1">
                                    <x-input-label for="foreign_director_female" :value="__('detail.female')" />
                                    <x-text-input name="foreign_director_female" type="number" id="foreign_director_female" class="w-full validated_input" :value="old('foreign_director_female', $profile?->foreign_director_female)" required autocomplete="foreign_director_female" />
                                    <x-input-error class="mt-2" :messages="$errors->get('foreign_director_female')" />
                                </div>
                                <div class="w-full md:w-1/3 px-2 mt-1">
                                    <x-input-label for="foreign_director_total" :value="__('detail.total')" />
                                    <x-text-input type="text" id="foreign_director_total" class="w-full bg-gray-300 validated_input" :value="old('foreign_director_total', $profile?->foreign_director_female + $profile?->foreign_director_male)" disabled autocomplete="foreign_director_total" />
                                    <x-input-error class="mt-2" :messages="$errors->get('foreign_director_total')" />
                                </div>
                                <div class="w-full md:w-full px-2 mt-5">
                                    <h4 class="text-sm italic uppercase font-semibold text-green-600 font-arial">
                                       {{__('detail.ft_labour')}}
                                    </h4>
                                </div>
                                <div class="w-full md:w-1/3 px-2 mt-1">
                                    <x-input-label for="foreign_technician_male" :value="__('detail.male')" />
                                    <x-text-input name="foreign_technician_male" type="number" id="foreign_technician_male" class="w-full validated_input" :value="old('name', $profile?->foreign_technician_male)" required autocomplete="foreign_technician_male" />
                                    <x-input-error class="mt-2" :messages="$errors->get('foreign_technician_male')" />
                                </div>
                                <div class="w-full md:w-1/3 px-2 mt-1">
                                    <x-input-label for="foreign_technician_female" :value="__('detail.female')" />
                                    <x-text-input name="foreign_technician_female" type="number" id="foreign_technician_female" class="w-full validated_input" :value="old('foreign_technician_female', $profile?->foreign_technician_female)" required autocomplete="foreign_technician_female" />
                                    <x-input-error class="mt-2" :messages="$errors->get('foreign_technician_female')" />
                                </div>
                                <div class="w-full md:w-1/3 px-2 mt-1">
                                    <x-input-label for="foreign_technician_total" :value="__('detail.total')" />
                                    <x-text-input type="text" id="foreign_technician_total" class="w-full bg-gray-300 validated_input" :value="old('foreign_technician_total', $profile?->foreign_technician_female + $profile?->foreign_technician_male)" disabled autocomplete="foreign_technician_total" />
                                    <x-input-error class="mt-2" :messages="$errors->get('foreign_technician_total')" />
                                </div>
                                <div class="w-full md:w-full px-2 mt-5">
                                    <h4 class="text-sm italic uppercase font-semibold text-green-600 font-arial">
                                        {{__('detail.fde_labour')}}
                                    </h4>
                                </div>
                                <div class="w-full md:w-1/3 px-2 mt-1">
                                    <x-input-label for="foreign_dependent_male" :value="__('detail.male')" />
                                    <x-text-input name="foreign_dependent_male" type="number" id="foreign_dependent_male" class="w-full validated_input" :value="old('name', $profile?->foreign_dependent_male)" required autocomplete="foreign_dependent_male" />
                                    <x-input-error class="mt-2" :messages="$errors->get('foreign_dependent_male')" />
                                </div>
                                <div class="w-full md:w-1/3 px-2 mt-1">
                                    <x-input-label for="foreign_dependent_female" :value="__('detail.female')" />
                                    <x-text-input name="foreign_dependent_female" type="number" id="foreign_dependent_female" class="w-full validated_input" :value="old('foreign_dependent_female', $profile?->foreign_dependent_female)" required autocomplete="foreign_dependent_female" />
                                    <x-input-error class="mt-2" :messages="$errors->get('foreign_dependent_female')" />
                                </div>
                                <div class="w-full md:w-1/3 px-2 mt-1">
                                    <x-input-label for="foreign_dependent_total" :value="__('detail.total')" />
                                    <x-text-input type="text" id="foreign_dependent_total" class="w-full bg-gray-300 validated_input" :value="old('foreign_dependent_total', $profile?->foreign_dependent_female + $profile?->foreign_dependent_male)" disabled autocomplete="foreign_dependent_total" />
                                    <x-input-error class="mt-2" :messages="$errors->get('foreign_dependent_total')" />
                                </div>
                            </div> --}}
                        <div class="flex mt-5">
                            <x-primary-button>{{ __('buttons.save') }}</x-primary-button>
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
    @push('adminmodal')
        @include('rejectmodal.investorprofile_reject', [
            'message' => __('reject_approvemodal.user_terminate'),
        ])
    @endpush
    {{-- Contribution --}}
</x-app-layout>
<style>
    .menuBtn {
        /* position: fixed; */
        /* top: 80px;
        left: 20px; */
        z-index: 3;
        /* padding: 10px; */
        /* border: 1px solid blue; */
        /* background-color: #0ab20d; */
        color: #fff;
        font-size: 25px;
        cursor: pointer;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
        transition: opacity 0.3s, transform 0.3s;
    }
</style>
