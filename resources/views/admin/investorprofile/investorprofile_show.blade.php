<x-app-layout>
    <x-slot name="header">
        @vite('resources/js/admin/investorprofile/investorprofile.js')
        <div id="terminate-msg" class="flex p-4 rounded-lg bg-green-50 text-green-800" style="display: none;" role="alert">
            <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
            <span class="sr-only">Info</span>
            <div class="ml-3 text-sm font-arial" id="terminate_success_alert">
            </div>
            <button type="button" id="terminate-close" class="ml-auto -mx-1.5 -my-1.5 rounded-lg focus:ring-2 p-1.5 inline-flex h-8 w-8 bg-green-50 text-green-500 hover:bg-green-200" data-dismiss-target="#dash-msg" aria-label="Close">
                <span class="sr-only">Close</span>
                <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
            </button>
        </div>
    </x-slot>
    {{-- floating action menu button --}}
    <div class="fixed top-20 left-10 w-10 rounded-full">
        <button class="menuBtn rounded-full w-full hover:shadow-lg">
            <i  id="popoverButton" class="fa-solid fa-bars"></i>
        </button>
    </div>
    <nav id="popoverMenu" class="fixed top-0 left-4 hidden popover-menu w-60 bg-white border rounded-lg shadow-lg z-50">
        <a href="#companyinfo" class="block px-4 py-2 text-gray-800 hover:bg-gray-200">Company Information</a>
        <a href="#geolocation" class="block px-4 py-2 text-gray-800 hover:bg-gray-200">Geolocation</a>
        <a href="#investmentdata" class="block px-4 py-2 text-gray-800 hover:bg-gray-200">Investment Data</a>
        <a href="#contribution" class="block px-4 py-2 text-gray-800 hover:bg-gray-200">Contribution</a>
    </nav>

    {{-- Investor Profile --}}
    <div id="companyinfo">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div id= "profile_info" class="hidden">{{ json_encode($profile) }}</div>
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
                                <button type="button" id="terminate_trigger" value="{{$profile->id}}" class="text-white font-arial bg-red-600 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 rounded-lg text-sm items-center px-5 py-2.5 text-center mr-2">{{__('buttons.terminate')}}</button>
                                <a href="{{route('investorprofile')}}" class="text-white font-arial bg-greenprimary hover:bg-green-800 focus:ring-4 focus:outline-none focus:ring-green-300 rounded-lg text-sm inline-flex items-center px-5 py-2.5 text-center mr-2">{{__('buttons.back')}}</a>
                            </div>
                        </header>
                        <div id="terminate_wrapper" class="{{$profile->terminate == 0 ? 'hidden' : ''}}">
                            <div class="flex p-2 rounded-lg bg-yellow-400 text-white w-1/6" role="alert">
                                <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                                <span class="sr-only">Info</span>
                                <div class="ml-1 text-sm font-arial font-semibold">
                                    <p>{{__('investorprofile.already_terminate')}}</p>
                                </div>
                            </div>
                        </div>
                        <div class="max-w-full mx-auto">
                            <div class="flex flex-wrap -mx-2">
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="company_name" :value="__('companyprofile.c_name')" />
                                    <x-text-input readonly type="text" class="w-full" :value="old('company_name', $profile?->company_name)" />
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="company_reg_no" :value="__('companyprofile.c_reg_no')" />
                                    <x-text-input readonly type="text" class="w-full" :value="old('company_reg_no', $profile?->company_reg_no)" />
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="company_reg_date" :value="__('companyprofile.c_reg_date')" />
                                    <x-text-input readonly type="date" class="w-full" :value="old('company_reg_date', $profile?->company_reg_date)" />
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="permit_no" :value="__('companyprofile.p_no')" />
                                    <x-text-input readonly type="text" class="w-full" :value="old('permit_no', $profile?->permit_no)" />
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="permit_date" :value="__('companyprofile.p_date')" />
                                    <x-text-input readonly type="date" class="w-full" :value="old('permit_date', $profile?->permit_date)" />
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="permit_type_id" :value="__('companyprofile.p_type')" />
                                    <x-text-input readonly type="text" class="w-full" :value="old('permit_type_id', $profile?->permit_type?->name)" />
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="commercial_date" :value="__('companyprofile.commercial')" />
                                    <x-text-input readonly type="date" class="w-full" :value="old('commercial_date', $profile?->commercial_date)" />
                                </div>
                                {{-- <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="businesstype_detail" :value="__('companyprofile.business_detail')" />
                                    <x-text-input readonly type="text" class="mt-1" :value="old('businesstype_detail', $profile?->businesstype_detail)" />
                                </div> --}}
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="investor_name" :value="__('companyprofile.i_name')" />
                                    <x-text-input readonly type="text" class="mt-1" :value="old('investor_name', $profile?->investor_name)" />
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="form_of_invest_id" :value="__('companyprofile.foi')" />
                                    <x-text-input readonly type="text" class="w-full" :value="old('form_of_invest_id', $profile?->form_of_invest?->name)" />
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="local_invest" :value="__('companyprofile.l_invest')" />
                                    <x-text-input readonly type="text" class="w-full" :value="old('local_invest', $profile?->local_invest)" />
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="foreign_invest" :value="__('companyprofile.f_invest')" />
                                    <x-text-input readonly type="text" class="w-full" :value="old('foreign_invest', $profile?->foreign_invest)" />
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </div>
        {{-- Investor --}}
        <div id="investor" class="max-w-7xl mx-auto sm:px-6 lg:px-8 p-4">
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
                        <div class="relative w-72">
                            <form>
                                <input type="search" name="admininvestorInput" id="admininvestorInput"
                                    class="validated_input block p-2.5 w-full font-arial z-20 text-sm rounded-lg border bg-white border-gray-300 placeholder-gray-900 text-gray-700 focus:border-greenprimary"
                                    placeholder="{{__('buttons.search')}}">
                                <button type="submit" id="admininvestorSearch"
                                    class="absolute top-0 right-0 p-2.5 text-sm font-medium rounded-r-lg border focus:ring-1 focus:outline-none bg-greenprimary hover:bg-green-700 focus:ring-green-700">
                                    <svg aria-hidden="true" class="w-5 h-5" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                    <span class="sr-only">Search</span>
                                </button>
                            </form>
                        </div>
                        @include('admin.investorprofile.investorprofile_investortable')
                    </section>
                </div>
            </div>
        </div>
        {{-- Type of Business --}}
        <div id="business" class="max-w-7xl mx-auto sm:px-6 lg:px-8 p-4">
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
                                <input type="search" name="adminbusinessInput" id="adminbusinessInput"
                                    class="validated_input block p-2.5 w-full font-arial z-20 text-sm rounded-lg border bg-white border-gray-300 placeholder-gray-900 text-gray-700 focus:border-greenprimary"
                                    placeholder="{{__('buttons.search')}}">
                                <button type="submit" id="adminbusinessSearch"
                                    class="absolute top-0 right-0 p-2.5 text-sm font-medium rounded-r-lg border focus:ring-1 focus:outline-none bg-greenprimary hover:bg-green-700 focus:ring-green-700">
                                    <svg aria-hidden="true" class="w-5 h-5" fill="none" stroke="currentColor"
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
        <div id="company" class="max-w-7xl mx-auto sm:px-6 lg:px-8 p-4">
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
                                <input type="search" name="admincompanyNameInput" id="admincompanyNameInput"
                                    class="validated_input block p-2.5 w-full font-arial z-20 text-sm rounded-lg border bg-white border-gray-300 placeholder-gray-900 text-gray-700 focus:border-greenprimary"
                                    placeholder="{{__('buttons.search')}}">
                                <button type="submit" id="admincompanyNameSearch"
                                    class="absolute top-0 right-0 p-2.5 text-sm font-medium rounded-r-lg border focus:ring-1 focus:outline-none bg-greenprimary hover:bg-green-700 focus:ring-green-700">
                                    <svg aria-hidden="true" class="w-5 h-5" fill="none" stroke="currentColor"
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
        <div id="hr" class="max-w-7xl mx-auto sm:px-6 lg:px-8 p-4">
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
                                <input type="search" name="adminhrmanagerInput" id="adminhrmanagerInput"
                                    class="validated_input block p-2.5 w-full font-arial z-20 text-sm rounded-lg border bg-white border-gray-300 placeholder-gray-900 text-gray-700 focus:border-greenprimary"
                                    placeholder="{{__('buttons.search')}}">
                                <button type="submit" id="adminhrmanagerSearch"
                                    class="absolute top-0 right-0 p-2.5 text-sm font-medium rounded-r-lg border focus:ring-1 focus:outline-none bg-greenprimary hover:bg-green-700 focus:ring-green-700">
                                    <svg aria-hidden="true" class="w-5 h-5" fill="none" stroke="currentColor"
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
        <div id="director" class="max-w-7xl mx-auto sm:px-6 lg:px-8 p-4">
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
                                <input type="search" name="admindirectorInput" id="admindirectorInput"
                                    class="validated_input block p-2.5 w-full font-arial z-20 text-sm rounded-lg border bg-white border-gray-300 placeholder-gray-900 text-gray-700 focus:border-greenprimary"
                                    placeholder="{{__('buttons.search')}}">
                                <button type="submit" id="admindirectorSearch"
                                    class="absolute top-0 right-0 p-2.5 text-sm font-medium rounded-r-lg border focus:ring-1 focus:outline-none bg-greenprimary hover:bg-green-700 focus:ring-green-700">
                                    <svg aria-hidden="true" class="w-5 h-5" fill="none" stroke="currentColor"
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
        </div>

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div id="shareholder-del-msg" class="flex p-4 rounded-lg bg-green-50 text-green-800" style="display: none;"
                role="alert">
                <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20"
                    xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd"
                        d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                        clip-rule="evenodd"></path>
                </svg>
                <span class="sr-only">Info</span>
                <div class="ml-3 text-sm font-arial shareholder_del_alert">
                </div>
                <button type="button" id="shareholder-del-close"
                    class="ml-auto -mx-1.5 -my-1.5 rounded-lg focus:ring-2 p-1.5 inline-flex h-8 w-8 bg-green-50 text-green-500 hover:bg-green-200"
                    data-dismiss-target="#dash-msg" aria-label="Close">
                    <span class="sr-only">Close</span>
                    <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"
                        xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd"
                            d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                            clip-rule="evenodd"></path>
                    </svg>
                </button>
            </div>
        </div>
        {{-- Shareholder --}}
        <div id="shareholder" class="max-w-7xl mx-auto sm:px-6 lg:px-8 p-4">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg border-2 border-neutral-300">
                <div class="p-6 text-gray-100">
                    <section>
                        <header>
                            <h2 class="text-lg font-semibold font-arial text-gray-700 mb-1">
                                {{ __('companyprofile.share_info') }}
                            </h2>
                            <p class="mb-4 font-arial font-semibold text-sm text-greenprimary">
                                {{ __("investorprofile.share_detail") }}
                            </p>
                        </header>
                        <div class="relative w-72">
                            <form>
                                <input type="search" name="adminshareholderInput" id="adminshareholderInput"
                                    class="validated_input block p-2.5 w-full font-arial z-20 text-sm rounded-lg border bg-white border-gray-300 placeholder-gray-900 text-gray-700 focus:border-greenprimary"
                                    placeholder="{{__('buttons.search')}}">
                                <button type="submit" id="adminshareholderSearch"
                                    class="absolute top-0 right-0 p-2.5 text-sm font-medium rounded-r-lg border focus:ring-1 focus:outline-none bg-greenprimary hover:bg-green-700 focus:ring-green-700">
                                    <svg aria-hidden="true" class="w-5 h-5" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                    <span class="sr-only">Search</span>
                                </button>
                            </form>
                        </div>
                        @include('admin.investorprofile.investorprofile_shareholdertable')
                    </section>
                </div>
            </div>
        </div>

        {{-- Construction Period --}}
        <div id="construction" class="max-w-7xl mx-auto sm:px-6 lg:px-8 p-4">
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
                                <input type="search" name="adminconstructionInput" id="adminconstructionInput"
                                    class="validated_input block p-2.5 w-full font-arial z-20 text-sm rounded-lg border bg-white border-gray-300 placeholder-gray-900 text-gray-700 focus:border-greenprimary"
                                    placeholder="{{__('buttons.search')}}">
                                <button type="submit" id="adminconstructionSearch"
                                    class="absolute top-0 right-0 p-2.5 text-sm font-medium rounded-r-lg border focus:ring-1 focus:outline-none bg-greenprimary hover:bg-green-700 focus:ring-green-700">
                                    <svg aria-hidden="true" class="w-5 h-5" fill="none" stroke="currentColor"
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
    </div>

    {{-- Geolocation --}}
    <div id="geolocation" class="max-w-7xl mx-auto sm:px-6 lg:px-8 p-4">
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
                        <x-input-label for="cover" :value="__('investorlocation.preview')" />
                        @if ($profile->cover)
                            <div class="w-40 h-40 rounded-lg shadow-lg mt-3">
                                <img class="w-40 h-40 rounded-lg preview_cover" src="{{asset("/storage/$profile->cover") }}"
                                    alt="">
                            </div>
                        @else
                            <div class="w-40 h-40 rounded-lg shadow-lg mt-3">
                                <img class="w-40 h-40 preview_cover opacity-0" alt="">
                            </div>
                        @endif
                        <div class="flex flex-col mt-2 space-y-2 md:flex-row md:space-x-2 md:space-y-0">
                            <div class="w-full md:w-1/2">
                                <x-input-label for="country_id" :value="__('investorlocation.country')" />
                                <x-text-input readonly type="text" class="mt-1" :value="old('country_id', $profile?->country?->name)" />
                            </div>
                            <div class="w-full md:w-1/2">
                                <x-input-label for="type" :value="__('investorlocation.i_type')" />
                                <x-text-input readonly type="text" class="mt-1" :value="old('type', $profile->type == 0 ? 'Local' : 'Foreign')" />
                            </div>
                        </div>
                        <div class="flex flex-col mt-2 space-y-2 md:flex-row md:space-x-2 md:space-y-0">
                            <div class="w-full md:w-1/2">
                                <x-input-label for="land_area" :value="__('investorlocation.l_area')" />
                                <x-text-input readonly type="text" class="mt-1" :value="old('land_area', $profile?->land_area)" />
                            </div>
                            <div class="w-full md:w-1/2">
                                <x-input-label for="geolocation" :value="__('investorlocation.geo_latlng')" />
                                <x-text-input readonly type="text" class="mt-1" :value="old('geolocation', implode(',', $profile->geolocation ?? []))" />
                            </div>
                        </div>
                        <div class="flex flex-col mt-2 space-y-2 md:flex-row md:space-x-2 md:space-y-0">
                            <div class="w-full md:w-1/2">
                                <x-input-label for="land_plot_no" :value="__('investorlocation.l_plotno')" />
                                <x-text-input readonly type="text" class="mt-1" :value="old('land_plot_no', $profile?->land_plot_no)" />
                            </div>
                            <div class="w-full md:w-1/2">
                                <x-input-label for="land_measure_no" :value="__('investorlocation.l_plotmno')" />
                                <x-text-input readonly type="text" class="mt-1" :value="old('land_measure_no', $profile?->land_measure_no)" />
                            </div>
                        </div>
                        <div class="flex flex-col mt-2 space-y-2 md:flex-row md:space-x-2 md:space-y-0">
                            <div class="w-full md:w-1/2">
                                <x-input-label for="street_no" :value="__('investorlocation.s_no')" />
                                <x-text-input readonly type="text" class="mt-1" :value="old('street_no', $profile?->street_no)" />
                            </div>
                            <div class="w-full md:w-1/2">
                                <x-input-label for="street_name" :value="__('investorlocation.s_name')" />
                                <x-text-input readonly type="text" class="mt-1" :value="old('street_name', $profile?->street_name)" />
                            </div>
                        </div>
                        <div class="flex flex-col mt-2 space-y-2 md:flex-row md:space-x-2 md:space-y-0">
                            <div class="w-full md:w-1/2">
                                <x-input-label for="region_id" :value="__('investorlocation.RG')" />
                                <x-text-input readonly type="text" class="mt-1" :value="old('region_id', $profile?->region?->name)" />
                            </div>
                            <div class="w-full md:w-1/2">
                                <x-input-label for="district_id" :value="__('investorlocation.DT')" />
                                <x-text-input readonly type="text" class="mt-1" :value="old('district_id', $profile?->districts?->name)" />
                            </div>
                            <div class="w-full md:w-1/2">
                                <x-input-label for="township_id" :value="__('investorlocation.TS')" />
                                <x-text-input readonly type="text" class="mt-1" :value="old('township_id', $profile?->townships?->name)" />
                            </div>
                        </div>
                        <div class="flex flex-col mt-2 space-y-2 md:flex-row md:space-x-2 md:space-y-0">
                            <div class="w-full md:w-1/2">
                                <x-input-label for="businesszone_id" :value="__('investorlocation.BZ')" />
                                <x-text-input readonly type="text" class="mt-1" :value="old('businesszone_id', $profile?->businesszone?->name)" />
                            </div>
                            <div class="w-full md:w-1/2">
                                <x-input-label for="sector_id" :value="__('investorlocation.sec')" />
                                <x-text-input readonly type="text" class="mt-1" :value="old('sector_id', $profile?->sector?->name)" />
                            </div>
                        </div>
                        <div class="flex flex-col mt-2 space-y-2 md:flex-row md:space-x-2 md:space-y-0">
                            <div class="w-full md:w-1/2">
                                <x-input-label for="land_lease_contract_stamp" :value="__('investorlocation.LLCS')" />
                                <x-text-input readonly type="text" class="mt-1" :value="old(
                                    'land_lease_contract_stamp',
                                    $profile->land_lease_contract_stamp == 0 ? 'No' : 'Yes',
                                )" />
                            </div>
                            <div class="w-full md:w-1/2">
                                <x-input-label for="land_lease_contract_register" :value="__('investorlocation.LLCR')" />
                                <x-text-input readonly type="text" class="mt-1" :value="old(
                                    'land_lease_contract_register',
                                    $profile->land_lease_contract_register == 0 ? 'No' : 'Yes',
                                )" />
                            </div>
                        </div>
                        <div class="flex flex-col mt-2 space-y-2 md:flex-row md:space-x-2 md:space-y-0">
                            <div class="w-full md:w-1/2">
                                <x-input-label for="landtype_id" :value="__('investorlocation.l_type')" />
                                <x-text-input readonly type="text" class="mt-1" :value="old('landtype_id', $profile?->landtype?->name)" />
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
    {{-- Investment data --}}
    <div id="investmentdata" class="max-w-7xl mx-auto sm:px-6 lg:px-8 p-4">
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
                                    {{__('detail.e_plan')}}
                                </h4>
                            </div>
                            <div class="w-full md:w-1/2 px-2 mt-2">
                                <x-input-label for="environment_plan" :value="__('detail.e_plan_label')" />
                                <x-text-input readonly readonly type="text" class="mt-1" :value="old(
                                    'environment_plan',
                                    $profile->environment_plan == 0 ? 'No' : 'Yes',
                                )" />
                            </div>
                            <div class="w-full md:w-1/2 px-2 mt-2">
                                <x-input-label for="environment_plan_date" :value="__('detail.e_plan_date')" />
                                <x-text-input readonly type="date" class="w-full" :value="old('environment_plan_date', $profile?->environment_plan_date)" />
                            </div>
                            <div class="w-full md:w-full px-2 mt-5">
                                <h4 class="text-sm italic uppercase font-semibold text-green-600 font-arial">
                                    {{__('detail.indus_reg')}}
                                </h4>
                            </div>
                            <div class="w-full md:w-1/2 px-2 mt-2">
                                <x-input-label for="industry_reg" :value="__('detail.indus_reg_label')" />
                                <x-text-input readonly readonly type="text" class="mt-1" :value="old(
                                    'industry_reg',
                                    $profile->industry_reg == 0 ? 'No' : 'Yes',
                                )" />
                            </div>
                            <div class="w-full md:w-1/2 px-2 mt-2 ind_reg_no">
                                <x-input-label for="industry_reg_no" :value="__('detail.indus_reg_no')" />
                                <x-text-input readonly type="text" class="w-full" :value="old('industry_reg_no', $profile?->industry_reg_no)" />
                            </div>
                            <div class="w-full md:w-1/2 px-2 mt-2 ind_reg_date">
                                <x-input-label for="industry_reg_date" :value="__('detail.indus_reg_date')" />
                                <x-text-input readonly type="date" class="w-full" :value="old('industry_reg_date', $profile?->industry_reg_date)" />
                            </div>
                            <div class="w-full md:w-full px-2 mt-5">
                                <h4 class="text-sm italic uppercase font-semibold text-green-600 font-arial">
                                    {{__('detail.cons_permit_bcc')}}
                                </h4>
                            </div>
                            <div class="w-full md:w-1/2 px-2 mt-2">
                                <x-input-label for="construct_BBC" :value="__('detail.cons_permit_bcc_label')" />
                                <x-text-input readonly type="text" class="mt-1" :value="old(
                                    'construct_BBC',
                                    $profile->construct_BBC == 0 ? 'No' : 'Yes',
                                )" />
                            </div>
                            <div class="w-full md:w-full px-2 mt-5">
                                <h4 class="text-sm italic uppercase font-semibold text-green-600 font-arial">
                                    {{__('detail.fire_ins')}}
                                </h4>
                            </div>
                            <div class="w-full md:w-1/2 px-2 mt-2">
                                <x-input-label for="fire_insurance" :value="__('detail.fire_ins_label')" />
                                <x-text-input readonly type="text" class="mt-1" :value="old(
                                    'fire_insurance',
                                    $profile->fire_insurance == 0 ? 'No' : 'Yes',
                                )" />
                            </div>
                            <div class="w-full md:w-1/2 px-2 mt-2 fire_ins">
                                <x-input-label for="fire_insurance_com" :value="__('detail.fire_ins_com')" />
                                <x-text-input readonly type="text" class="mt-1" :value="old('fire_insurance_com', $profile?->fire_insurance_com)" />
                            </div>
                            <div class="w-full md:w-full px-2 mt-5">
                                <h4 class="text-sm italic uppercase font-semibold text-green-600 font-arial">
                                   {{__('detail.muni_license')}}
                                </h4>
                            </div>
                            <div class="w-full md:w-1/2 px-2 mt-2">
                                <x-input-label for="municipal_business_license" :value="__('detail.muni_license_label')" />
                                <x-text-input readonly type="text" class="mt-1" :value="old(
                                    'municipal_business_license',
                                    $profile->municipal_business_license == 0 ? 'No' : 'Yes',
                                )" />
                            </div>
                            <div class="w-full md:w-full px-2 mt-5">
                                <h4 class="text-sm italic uppercase font-semibold text-green-600 font-arial">
                                    {{__('detail.ex/im_license')}}
                                </h4>
                            </div>
                            <div class="w-full md:w-1/2 px-2 mt-2">
                                <x-input-label for="export_import_license" :value="__('detail.ex/im_license_label')" />
                                <x-text-input readonly type="text" class="mt-1" :value="old(
                                    'export_import_license',
                                    $profile->export_import_license == 0 ? 'No' : 'Yes',
                                )" />
                            </div>
                            <div class="w-full md:w-full px-2 mt-5">
                                <h4 class="text-sm italic uppercase font-semibold text-green-600 font-arial">
                                    {{__('detail.fire_rec')}}
                                </h4>
                            </div>
                            <div class="w-full md:w-1/2 px-2 mt-2">
                                <x-input-label for="fire_recommendation" :value="__('detail.fire_s_rec')" />
                                <x-text-input readonly type="text" class="mt-1" :value="old(
                                    'fire_recommendation',
                                    $profile->fire_recommendation == 0 ? 'No' : 'Yes',
                                )" />
                            </div>
                        </div>
                        @if ($profile->commercial_date)
                            <p class=" mt-4 font-arial font-semibold text-sm text-greenprimary">
                                {{ __('investorprofile.after_c_date') }}
                            </p>
                            <div class="flex flex-wrap -mx-2">
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="commercial_last_date" :value="__('detail.l_c_date')" />
                                    <x-text-input readonly type="date" class="w-full" :value="old('commercial_last_date', $profile?->commercial_last_date)" />
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="export_price" :value="__('detail.e_price')" />
                                    <x-text-input readonly type="text" class="w-full" :value="old('export_price', $profile?->export_price)" />
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="import_price" :value="__('detail.i_price')" />
                                    <x-text-input readonly type="text" class="w-full" :value="old('import_price', $profile?->import_price)" />
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="currency_id" :value="__('detail.currency')" />
                                    <x-text-input readonly type="text" class="mt-1" :value="old(
                                        'currency_id',$profile?->currency?->name)" />
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="business_system_type" :value="__('detail.bs_type')" />
                                    <x-text-input readonly type="text" class="mt-1" :value="old(
                                        'business_system_type',
                                        $profile->business_system_type == 0 ? 'Direct' : 'Sub-Contract',
                                    )" />
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="export_type" :value="__('detail.product_type')" />
                                    <x-text-input readonly type="text" class="w-full" :value="old('export_type', $profile?->export_type)"
                                        required />
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="received_letter_brandname" :value="__('detail.brand')" />
                                    <x-text-input readonly type="text" class="w-full" :value="old('received_letter_brandname', $profile?->received_letter_brandname)" />
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="commercial_company_name" :value="__('detail.buyer_com_name')" />
                                    <x-text-input readonly type="text" class="w-full" :value="old('commercial_company_name', $profile?->commercial_company_name)" />
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="commercial_country_id" :value="__('detail.buyer_coun_name')" />
                                    <x-text-input readonly type="text" class="w-full" :value="old('commercial_country_id', $profile?->commercial_country?->name)" />
                                </div>
                            </div>
                        @endif
                        <p class=" mt-5 font-arial font-semibold text-sm text-greenprimary">
                            {{ __('detail.l_f_labour') }}
                        </p>
                        <div class="flex flex-wrap -mx-2">
                            <div class="w-full md:w-full px-2 mt-2">
                                <h4 class="text-sm italic uppercase font-semibold text-green-600 font-arial">
                                    {{__('detail.l_labour')}}
                                </h4>
                            </div>
                            <div class="w-full md:w-1/3 px-2 mt-1">
                                <x-input-label for="local_labour_male" :value="__('detail.male')" />
                                <x-text-input readonly type="text" class="w-full" :value="old('name', $profile?->local_labour_male)" />
                            </div>
                            <div class="w-full md:w-1/3 px-2 mt-1">
                                <x-input-label for="local_labour_female" :value="__('detail.female')" />
                                <x-text-input readonly type="text" class="w-full" :value="old('local_labour_female', $profile?->local_labour_female)" />
                            </div>
                            <div class="w-full md:w-1/3 px-2 mt-1">
                                <x-input-label for="local_labour_total" :value="__('detail.total')" />
                                <x-text-input readonly type="text" class="w-full bg-gray-300"
                                    :value="old(
                                        'local_labour_total',
                                        $profile?->local_labour_female + $profile?->local_labour_male,
                                    )" />
                            </div>
                            <div class="w-full md:w-full px-2 mt-5">
                                <h4 class="text-sm italic uppercase font-semibold text-green-600 font-arial">
                                    {{__('detail.fd_labour')}}
                                </h4>
                            </div>
                            <div class="w-full md:w-1/3 px-2 mt-1">
                                <x-input-label for="foreign_director_male" :value="__('detail.male')" />
                                <x-text-input readonly type="text" class="w-full" :value="old('name', $profile?->foreign_director_male)" />
                            </div>
                            <div class="w-full md:w-1/3 px-2 mt-1">
                                <x-input-label for="foreign_director_female" :value="__('detail.female')" />
                                <x-text-input readonly type="text" class="w-full" :value="old('foreign_director_female', $profile?->foreign_director_female)" />
                            </div>
                            <div class="w-full md:w-1/3 px-2 mt-1">
                                <x-input-label for="foreign_director_total" :value="__('detail.total')" />
                                <x-text-input readonly type="text" class="w-full bg-gray-300"
                                    :value="old(
                                        'foreign_director_total',
                                        $profile?->foreign_director_female + $profile?->foreign_director_male,
                                    )" />
                            </div>
                            <div class="w-full md:w-full px-2 mt-5">
                                <h4 class="text-sm italic uppercase font-semibold text-green-600 font-arial">
                                    {{__('detail.ft_labour')}}
                                </h4>
                            </div>
                            <div class="w-full md:w-1/3 px-2 mt-1">
                                <x-input-label for="foreign_technician_male" :value="__('detail.male')" />
                                <x-text-input readonly type="text" class="w-full" :value="old('name', $profile?->foreign_technician_male)" />
                            </div>
                            <div class="w-full md:w-1/3 px-2 mt-1">
                                <x-input-label for="foreign_technician_female" :value="__('detail.female')" />
                                <x-text-input readonly type="text" class="w-full" :value="old('foreign_technician_female', $profile?->foreign_technician_female)" required />
                            </div>
                            <div class="w-full md:w-1/3 px-2 mt-1">
                                <x-input-label for="foreign_technician_total" :value="__('detail.total')" />
                                <x-text-input readonly type="text" class="w-full bg-gray-300"
                                    :value="old(
                                        'foreign_technician_total',
                                        $profile?->foreign_technician_female + $profile?->foreign_technician_male,
                                    )" />
                            </div>
                            <div class="w-full md:w-full px-2 mt-5">
                                <h4 class="text-sm italic uppercase font-semibold text-green-600 font-arial">
                                    {{__('detail.fde_labour')}}
                                </h4>
                            </div>
                            <div class="w-full md:w-1/3 px-2 mt-1">
                                <x-input-label for="foreign_dependent_male" :value="__('detail.male')" />
                                <x-text-input readonly type="text" class="w-full" :value="old('name', $profile?->foreign_dependent_male)" />
                            </div>
                            <div class="w-full md:w-1/3 px-2 mt-1">
                                <x-input-label for="foreign_dependent_female" :value="__('detail.female')" />
                                <x-text-input readonly type="text" class="w-full" :value="old('foreign_dependent_female', $profile?->foreign_dependent_female)" required />
                            </div>
                            <div class="w-full md:w-1/3 px-2 mt-1">
                                <x-input-label for="foreign_dependent_total" :value="__('detail.total')" />
                                <x-text-input type="text" class="w-full bg-gray-300" :value="old(
                                    'foreign_dependent_total',
                                    $profile?->foreign_dependent_female + $profile?->foreign_dependent_male,
                                )" />
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
    @push('adminmodal')
        @include('rejectmodal.investorprofile_reject', [
            'message' => __('reject_approvemodal.user_terminate')
        ])
    @endpush
    {{-- Contribution --}}
</x-app-layout>
<style>
    .menuBtn{
        /* position: fixed; */
        /* top: 80px;
        left: 20px; */
        z-index: 3;
        /* padding: 10px; */
        /* border: 1px solid blue; */
        background-color: #0ab20d;
        color: #fff;
        font-size: 25px;
        cursor: pointer;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
        transition: opacity 0.3s, transform 0.3s;
    }
</style>
