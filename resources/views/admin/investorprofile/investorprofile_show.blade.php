<x-app-layout>
    <x-slot name="header">
        @vite('resources/js/admin/investorprofile/investorprofile.js')
    </x-slot>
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
                            <a href="{{route('investorprofile')}}" class="text-white font-arial bg-greenprimary hover:bg-green-800 focus:ring-4 focus:outline-none focus:ring-green-300 rounded-lg text-sm inline-flex items-center px-5 py-2.5 text-center mr-2">{{__('buttons.back')}}</a>
                        </div>
                    </header>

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
                            <div class="w-full md:w-1/2 px-2 mt-2">
                                <x-input-label for="businesstype_detail" :value="__('companyprofile.business_detail')" />
                                <x-text-input readonly type="text" class="mt-1" :value="old('businesstype_detail', $profile?->businesstype_detail)" />
                            </div>
                            <div class="w-full md:w-1/2 px-2 mt-2">
                                <x-input-label for="investor_name" :value="__('companyprofile.i_name')" />
                                <x-text-input readonly type="text" class="mt-1" :value="old('investor_name', $profile?->investor_name)" />
                            </div>
                            <div class="w-full md:w-1/2 px-2 mt-2">
                                <x-input-label for="investor_phone" :value="__('companyprofile.ph_no')" />
                                <x-text-input readonly type="text" class="mt-1" :value="old('investor_phone', $profile?->investor_phone)" />
                            </div>
                            <div class="w-full md:w-1/2 px-2 mt-2">
                                <x-input-label for="investor_email" :value="__('companyprofile.email')" />
                                <x-text-input readonly type="text" class="mt-1" :value="old('investor_email', $profile?->investor_email)" />
                            </div>
                            <div class="w-full md:w-1/2 px-2 mt-2">
                                <x-input-label for="hr_name" :value="__('companyprofile.hr_name')" />
                                <x-text-input readonly type="text" class="mt-1" :value="old('hr_name', $profile?->hr_name)" />
                            </div>
                            <div class="w-full md:w-1/2 px-2 mt-2">
                                <x-input-label for="hr_phone" :value="__('companyprofile.hr_ph_no')" />
                                <x-text-input readonly type="text" class="mt-1" :value="old('hr_phone', $profile?->hr_phone)" />
                            </div>
                            <div class="w-full md:w-1/2 px-2 mt-2">
                                <x-input-label for="form_of_invest_id" :value="__('companyprofile.foi')" />
                                <x-text-input readonly type="text" class="w-full" :value="old('form_of_invest_id', $profile?->form_of_invest?->name)" />
                            </div>
                            <div class="w-full md:w-1/2 px-2 mt-2">
                                <x-input-label for="local_invest" :value="__('Local Investment')" />
                                <x-text-input readonly type="text" class="w-full" :value="old('local_invest', $profile?->local_invest)" />
                            </div>
                            <div class="w-full md:w-1/2 px-2 mt-2">
                                <x-input-label for="foreign_invest" :value="__('Foreign Investment')" />
                                <x-text-input readonly type="text" class="w-full" :value="old('foreign_invest', $profile?->foreign_invest)" />
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 p-4">
        <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg border-2 border-neutral-300">
            <div class="p-6 text-gray-100">
                <section>
                    <header>
                        <h2 class="text-lg font-semibold font-arial text-gray-700 mb-1">
                            {{ __('Director Information') }}
                        </h2>
                        <p class="mb-4 font-arial font-semibold text-sm text-greenprimary">
                            {{ __('Detail information of directors') }}
                        </p>
                    </header>
                    <div class="relative w-72">
                        <form>
                            <input type="search" name="admindirectorInput" id="admindirectorInput"
                                class="block p-2.5 w-full font-arial z-20 text-sm rounded-lg border bg-white border-gray-300 placeholder-gray-900 text-gray-700 focus:border-greenprimary"
                                placeholder="Search...">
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
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 p-4">
        <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg border-2 border-neutral-300">
            <div class="p-6 text-gray-100">
                <section>
                    <header>
                        <h2 class="text-lg font-semibold font-arial text-gray-700 mb-1">
                            {{ __('Shareholder Information') }}
                        </h2>
                        <p class="mb-4 font-arial font-semibold text-sm text-greenprimary">
                            {{ __("Fill shareholders' informations") }}
                        </p>
                    </header>
                    <div class="relative w-72">
                        <form>
                            <input type="search" name="adminshareholderInput" id="adminshareholderInput"
                                class="block p-2.5 w-full font-arial z-20 text-sm rounded-lg border bg-white border-gray-300 placeholder-gray-900 text-gray-700 focus:border-greenprimary"
                                placeholder="Search...">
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
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg border-2 border-neutral-300">
            <div class="p-6 text-gray-100">
                <section>
                    <header>
                        <h2 class="text-lg font-arial font-semibold text-gray-700 mb-1">
                            {{ __('Geolocation') }}
                        </h2>
                        <p class="mb-4 font-arial font-semibold text-sm text-greenprimary">
                            {{ __('Geolocation detail informatin') }}
                        </p>
                    </header>
                    <div class="container mx-auto max-w-full">
                        <x-input-label for="cover" :value="__('Preview')" />
                        @if ($profile->cover)
                            <div class="w-40 h-40 rounded-lg shadow-lg mt-3">
                                <img class="w-40 h-40 rounded-lg preview_cover" src="{{ "/storage/$profile->cover" }}"
                                    alt="">
                            </div>
                        @else
                            <div class="w-40 h-40 rounded-lg shadow-lg mt-3">
                                <img class="w-40 h-40 preview_cover opacity-0" alt="">
                            </div>
                        @endif
                        <div class="flex flex-col mt-2 space-y-2 md:flex-row md:space-x-2 md:space-y-0">
                            <div class="w-full md:w-1/2">
                                <x-input-label for="country_id" :value="__('Country')" />
                                <x-text-input readonly type="text" class="mt-1" :value="old('country_id', $profile?->country?->name)" />
                            </div>
                            <div class="w-full md:w-1/2">
                                <x-input-label for="type" :value="__('Investment Type')" />
                                <x-text-input readonly type="text" class="mt-1" :value="old('type', $profile->type == 0 ? 'Local' : 'Foreign')" />
                            </div>
                        </div>
                        <div class="flex flex-col mt-2 space-y-2 md:flex-row md:space-x-2 md:space-y-0">
                            <div class="w-full md:w-1/2">
                                <x-input-label for="land_area" :value="__('Land Area')" />
                                <x-text-input readonly type="text" class="mt-1" :value="old('land_area', $profile?->land_area)" />
                            </div>
                            <div class="w-full md:w-1/2">
                                <x-input-label for="geolocation" :value="__('Geolocation')" />
                                <x-text-input readonly type="text" class="mt-1" :value="old('geolocation', $profile?->geolocation)" />
                            </div>
                        </div>
                        <div class="flex flex-col mt-2 space-y-2 md:flex-row md:space-x-2 md:space-y-0">
                            <div class="w-full md:w-1/2">
                                <x-input-label for="land_plot_no" :value="__('Land Plot No.')" />
                                <x-text-input readonly type="text" class="mt-1" :value="old('land_plot_no', $profile?->land_plot_no)" />
                            </div>
                            <div class="w-full md:w-1/2">
                                <x-input-label for="land_measure_no" :value="__('Land Plot Measurement No.')" />
                                <x-text-input readonly type="text" class="mt-1" :value="old('land_measure_no', $profile?->land_measure_no)" />
                            </div>
                        </div>
                        <div class="flex flex-col mt-2 space-y-2 md:flex-row md:space-x-2 md:space-y-0">
                            <div class="w-full md:w-1/2">
                                <x-input-label for="street_no" :value="__('Street No.')" />
                                <x-text-input readonly type="text" class="mt-1" :value="old('street_no', $profile?->street_no)" />
                            </div>
                            <div class="w-full md:w-1/2">
                                <x-input-label for="street_name" :value="__('Street Name')" />
                                <x-text-input readonly type="text" class="mt-1" :value="old('street_name', $profile?->street_name)" />
                            </div>
                        </div>
                        <div class="flex flex-col mt-2 space-y-2 md:flex-row md:space-x-2 md:space-y-0">
                            <div class="w-full md:w-1/2">
                                <x-input-label for="region_id" :value="__('Region')" />
                                <x-text-input readonly type="text" class="mt-1" :value="old('region_id', $profile?->region?->name)" />
                            </div>
                            <div class="w-full md:w-1/2">
                                <x-input-label for="district_id" :value="__('District')" />
                                <x-text-input readonly type="text" class="mt-1" :value="old('district_id', $profile?->districts?->name)" />
                            </div>
                            <div class="w-full md:w-1/2">
                                <x-input-label for="township_id" :value="__('Township')" />
                                <x-text-input readonly type="text" class="mt-1" :value="old('township_id', $profile?->townships?->name)" />
                            </div>
                        </div>
                        <div class="flex flex-col mt-2 space-y-2 md:flex-row md:space-x-2 md:space-y-0">
                            <div class="w-full md:w-1/2">
                                <x-input-label for="businesszone_id" :value="__('Business Zone')" />
                                <x-text-input readonly type="text" class="mt-1" :value="old('businesszone_id', $profile?->businesszone?->name)" />
                            </div>
                            <div class="w-full md:w-1/2">
                                <x-input-label for="sector_id" :value="__('Sector')" />
                                <x-text-input readonly type="text" class="mt-1" :value="old('sector_id', $profile?->sector?->name)" />
                            </div>
                        </div>
                        <div class="flex flex-col mt-2 space-y-2 md:flex-row md:space-x-2 md:space-y-0">
                            <div class="w-full md:w-1/2">
                                <x-input-label for="land_lease_contract_stamp" :value="__('Land Lease Contract Stamp (Yes/No)')" />
                                <x-text-input readonly type="text" class="mt-1" :value="old(
                                    'land_lease_contract_stamp',
                                    $profile->land_lease_contract_stamp == 0 ? 'No' : 'Yes',
                                )" />
                            </div>
                            <div class="w-full md:w-1/2">
                                <x-input-label for="land_lease_contract_register" :value="__('Land Lease Contract Register (Yes/No)')" />
                                <x-text-input readonly type="text" class="mt-1" :value="old(
                                    'land_lease_contract_register',
                                    $profile->land_lease_contract_register == 0 ? 'No' : 'Yes',
                                )" />
                            </div>
                        </div>
                        <div class="flex flex-col mt-2 space-y-2 md:flex-row md:space-x-2 md:space-y-0">
                            <div class="w-full md:w-1/2">
                                <x-input-label for="landtype_id" :value="__('Land Type')" />
                                <x-text-input readonly type="text" class="mt-1" :value="old('landtype_id', $profile?->landtype?->name)" />
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg border-2 border-neutral-300">
            <div class="p-6 text-gray-100">
                <section>
                    <header>
                        <h2 class="text-lg font-semibold font-arial text-gray-700 mb-1">
                            {{ __('Investment Data') }}
                        </h2>
                        <p class="mb-4 font-arial font-semibold text-sm text-greenprimary">
                            {{ __('Fill your investment data') }}
                        </p>
                    </header>
                    <div class="max-w-full mx-auto">
                        <div class="flex flex-wrap -mx-2">
                            <div class="w-full md:w-full px-2 mt-5">
                                <h4 class="text-sm font-semibold text-gray-700 font-arial">
                                    Environmental Management Plan
                                </h4>
                            </div>
                            <div class="w-full md:w-1/2 px-2 mt-2">
                                <x-input-label for="environment_plan" :value="__('Environmental Management Plan (IEE/EMP/EIA)')" />
                                <x-text-input readonly readonly type="text" class="mt-1" :value="old(
                                    'environment_plan',
                                    $profile->environment_plan == 0 ? 'No' : 'Yes',
                                )" />
                            </div>
                            <div class="w-full md:w-1/2 px-2 mt-2">
                                <x-input-label for="environment_plan_date" :value="__('Last date to create for Environmental Management plan')" />
                                <x-text-input readonly type="date" class="w-full" :value="old('environment_plan_date', $profile?->environment_plan_date)" />
                            </div>
                            <div class="w-full md:w-full px-2 mt-5">
                                <h4 class="text-sm font-semibold text-gray-700 font-arial">
                                    Industry Registration
                                </h4>
                            </div>
                            <div class="w-full md:w-1/2 px-2 mt-2">
                                <x-input-label for="industry_reg" :value="__('Industry Registered')" />
                                <x-text-input readonly readonly type="text" class="mt-1" :value="old(
                                    'industry_reg',
                                    $profile->industry_reg == 0 ? 'No' : 'Yes',
                                )" />
                            </div>
                            <div class="w-full md:w-1/2 px-2 mt-2 ind_reg_no">
                                <x-input-label for="industry_reg_no" :value="__('Industry Registration No.')" />
                                <x-text-input readonly type="text" class="w-full" :value="old('industry_reg_no', $profile?->industry_reg_no)" />
                            </div>
                            <div class="w-full md:w-1/2 px-2 mt-2 ind_reg_date">
                                <x-input-label for="industry_reg_date" :value="__('Industry Registration Date')" />
                                <x-text-input readonly type="date" class="w-full" :value="old('industry_reg_date', $profile?->industry_reg_date)" />
                            </div>
                            <div class="w-full md:w-full px-2 mt-5">
                                <h4 class="text-sm font-semibold text-gray-700 font-arial">
                                    Construction Permit and BCC
                                </h4>
                            </div>
                            <div class="w-full md:w-1/2 px-2 mt-2">
                                <x-input-label for="construct_BBC" :value="__('Construction Permit and BCC')" />
                                <x-text-input readonly type="text" class="mt-1" :value="old(
                                    'construct_BBC',
                                    $profile->construct_BBC == 0 ? 'No' : 'Yes',
                                )" />
                            </div>
                            <div class="w-full md:w-full px-2 mt-5">
                                <h4 class="text-sm font-semibold text-gray-700 font-arial">
                                    Fire Insurance
                                </h4>
                            </div>
                            <div class="w-full md:w-1/2 px-2 mt-2">
                                <x-input-label for="fire_insurance" :value="__('Fire Insurance')" />
                                <x-text-input readonly type="text" class="mt-1" :value="old(
                                    'fire_insurance',
                                    $profile->fire_insurance == 0 ? 'No' : 'Yes',
                                )" />
                            </div>
                            <div class="w-full md:w-1/2 px-2 mt-2 fire_ins">
                                <x-input-label for="fire_insurance_com" :value="__('Fire Insurance CompanyName')" />
                                <x-text-input readonly type="text" class="mt-1" :value="old('fire_insurance_com', $profile?->fire_insurance_com)" />
                            </div>
                            <div class="w-full md:w-full px-2 mt-5">
                                <h4 class="text-sm font-semibold text-gray-700 font-arial">
                                    Municipal Business License
                                </h4>
                            </div>
                            <div class="w-full md:w-1/2 px-2 mt-2">
                                <x-input-label for="municipal_business_license" :value="__('Municipal Business License')" />
                                <x-text-input readonly type="text" class="mt-1" :value="old(
                                    'municipal_business_license',
                                    $profile->municipal_business_license == 0 ? 'No' : 'Yes',
                                )" />
                            </div>
                            <div class="w-full md:w-full px-2 mt-5">
                                <h4 class="text-sm font-semibold text-gray-700 font-arial">
                                    Export/Import License
                                </h4>
                            </div>
                            <div class="w-full md:w-1/2 px-2 mt-2">
                                <x-input-label for="export_import_license" :value="__('Export/Import License')" />
                                <x-text-input readonly type="text" class="mt-1" :value="old(
                                    'export_import_license',
                                    $profile->export_import_license == 0 ? 'No' : 'Yes',
                                )" />
                            </div>
                            <div class="w-full md:w-full px-2 mt-5">
                                <h4 class="text-sm font-semibold text-gray-700 font-arial">
                                    Fire Recommandation
                                </h4>
                            </div>
                            <div class="w-full md:w-1/2 px-2 mt-2">
                                <x-input-label for="fire_recommendation" :value="__('Fire-station Recommendation')" />
                                <x-text-input readonly type="text" class="mt-1" :value="old(
                                    'fire_recommendation',
                                    $profile->fire_recommendation == 0 ? 'No' : 'Yes',
                                )" />
                            </div>
                        </div>
                        @if ($profile->commercial_date)
                            <p class=" mt-4 font-arial font-semibold text-sm text-greenprimary">
                                {{ __('Information after filling the commercial date.') }}
                            </p>
                            <div class="flex flex-wrap -mx-2">
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="commercial_last_date" :value="__('Last Commercial Date for record')" />
                                    <x-text-input readonly type="date" class="w-full" :value="old('commercial_last_date', $profile?->commercial_last_date)" />
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="export_price" :value="__('Export Price')" />
                                    <x-text-input readonly type="text" class="w-full" :value="old('export_price', $profile?->export_price)" />
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="import_price" :value="__('Import Price')" />
                                    <x-text-input readonly type="text" class="w-full" :value="old('import_price', $profile?->import_price)" />
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="currency_id" :value="__('Currency Type')" />
                                    <x-text-input readonly type="text" class="mt-1" :value="old(
                                        'currency_id',$profile?->currency?->name)" />
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="business_system_type" :value="__('Business System Type')" />
                                    <x-text-input readonly type="text" class="mt-1" :value="old(
                                        'business_system_type',
                                        $profile->business_system_type == 0 ? 'Direct' : 'Sub-Contract',
                                    )" />
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="export_type" :value="__('Product Type')" />
                                    <x-text-input readonly type="text" class="w-full" :value="old('export_type', $profile?->export_type)"
                                        required />
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="received_letter_brandname" :value="__('Brand Name')" />
                                    <x-text-input readonly type="text" class="w-full" :value="old('received_letter_brandname', $profile?->received_letter_brandname)" />
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="commercial_company_name" :value="__('Buyer Company Name')" />
                                    <x-text-input readonly type="text" class="w-full" :value="old('commercial_company_name', $profile?->commercial_company_name)" />
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="commercial_country_id" :value="__('Buyer Country Name')" />
                                    <x-text-input readonly type="text" class="w-full" :value="old('commercial_country_id', $profile?->commercial_country?->name)" />
                                </div>
                            </div>
                        @endif
                        <p class=" mt-5 font-arial font-semibold text-sm text-greenprimary">
                            {{ __('Local/Foreign Appointed Labours') }}
                        </p>
                        <div class="flex flex-wrap -mx-2">
                            <div class="w-full md:w-full px-2 mt-2">
                                <h4 class="text-sm font-semibold text-gray-700 font-arial">
                                    Local Appointed Labours
                                </h4>
                            </div>
                            <div class="w-full md:w-1/3 px-2 mt-1">
                                <x-input-label for="local_labour_male" :value="__('Male')" />
                                <x-text-input readonly type="text" class="w-full" :value="old('name', $profile?->local_labour_male)" />
                            </div>
                            <div class="w-full md:w-1/3 px-2 mt-1">
                                <x-input-label for="local_labour_female" :value="__('Female')" />
                                <x-text-input readonly type="text" class="w-full" :value="old('local_labour_female', $profile?->local_labour_female)" />
                            </div>
                            <div class="w-full md:w-1/3 px-2 mt-1">
                                <x-input-label for="local_labour_total" :value="__('Total')" />
                                <x-text-input readonly type="text" class="w-full bg-gray-300"
                                    :value="old(
                                        'local_labour_total',
                                        $profile?->local_labour_female + $profile?->local_labour_male,
                                    )" />
                            </div>
                            <div class="w-full md:w-full px-2 mt-5">
                                <h4 class="text-sm font-semibold text-gray-700 font-arial">
                                    Foreign Director Appointed Labours
                                </h4>
                            </div>
                            <div class="w-full md:w-1/3 px-2 mt-1">
                                <x-input-label for="foreign_director_male" :value="__('Male')" />
                                <x-text-input readonly type="text" class="w-full" :value="old('name', $profile?->foreign_director_male)" />
                            </div>
                            <div class="w-full md:w-1/3 px-2 mt-1">
                                <x-input-label for="foreign_director_female" :value="__('Female')" />
                                <x-text-input readonly type="text" class="w-full" :value="old('foreign_director_female', $profile?->foreign_director_female)" />
                            </div>
                            <div class="w-full md:w-1/3 px-2 mt-1">
                                <x-input-label for="foreign_director_total" :value="__('Total')" />
                                <x-text-input readonly type="text" class="w-full bg-gray-300"
                                    :value="old(
                                        'foreign_director_total',
                                        $profile?->foreign_director_female + $profile?->foreign_director_male,
                                    )" />
                            </div>
                            <div class="w-full md:w-full px-2 mt-5">
                                <h4 class="text-sm font-semibold text-gray-700 font-arial">
                                    Foreign Technician Appointed Labours
                                </h4>
                            </div>
                            <div class="w-full md:w-1/3 px-2 mt-1">
                                <x-input-label for="foreign_technician_male" :value="__('Male')" />
                                <x-text-input readonly type="text" class="w-full" :value="old('name', $profile?->foreign_technician_male)" />
                            </div>
                            <div class="w-full md:w-1/3 px-2 mt-1">
                                <x-input-label for="foreign_technician_female" :value="__('Female')" />
                                <x-text-input readonly type="text" class="w-full" :value="old('foreign_technician_female', $profile?->foreign_technician_female)" required />
                            </div>
                            <div class="w-full md:w-1/3 px-2 mt-1">
                                <x-input-label for="foreign_technician_total" :value="__('Total')" />
                                <x-text-input readonly type="text" class="w-full bg-gray-300"
                                    :value="old(
                                        'foreign_technician_total',
                                        $profile?->foreign_technician_female + $profile?->foreign_technician_male,
                                    )" />
                            </div>
                            <div class="w-full md:w-full px-2 mt-5">
                                <h4 class="text-sm font-semibold text-gray-700 font-arial">
                                    Foreign Dependent Appointed Labours
                                </h4>
                            </div>
                            <div class="w-full md:w-1/3 px-2 mt-1">
                                <x-input-label for="foreign_dependent_male" :value="__('Male')" />
                                <x-text-input readonly type="text" class="w-full" :value="old('name', $profile?->foreign_dependent_male)" />
                            </div>
                            <div class="w-full md:w-1/3 px-2 mt-1">
                                <x-input-label for="foreign_dependent_female" :value="__('Female')" />
                                <x-text-input readonly type="text" class="w-full" :value="old('foreign_dependent_female', $profile?->foreign_dependent_female)" required />
                            </div>
                            <div class="w-full md:w-1/3 px-2 mt-1">
                                <x-input-label for="foreign_dependent_total" :value="__('Total')" />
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
</x-app-layout>
