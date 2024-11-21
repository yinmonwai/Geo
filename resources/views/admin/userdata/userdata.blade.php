<x-app-layout>
    <x-slot name="header">
        {{-- <h2 class="textanime font-semibold text-xl text-gray-200 leading-tight">
            {{ __('Registered Companies') }}
        </h2> --}}
        <div>
            @vite('resources/js/admin/userdata/userdata.js')
            @if (session('message'))
                <div class="flex p-4 rounded-lg bg-green-50 text-green-800" id="userdata-msg" role="alert">
                    <svg class="flex-shrink-0 w-5 h-5" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20"
                         xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd"
                              d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                              clip-rule="evenodd"></path>
                    </svg>
                    <span class="sr-only">Info</span>
                    <div class="ml-3 text-sm font-arial">
                        {{ session('message') }}
                    </div>
                    <button class="ml-auto -mx-1.5 -my-1.5 rounded-lg focus:ring-2 p-1.5 inline-flex h-8 w-8 bg-green-50 text-green-500 hover:bg-green-200"
                            id="userdata-close" data-dismiss-target="#dash-msg" type="button" aria-label="Close">
                        <span class="sr-only">Close</span>
                        <svg class="w-5 h-5" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20"
                             xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd"
                                  d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                  clip-rule="evenodd"></path>
                        </svg>
                    </button>
                </div>
            @endif
            @if (session('error'))
                <div class="flex p-4 rounded-lg bg-red-50 text-red-800" id="userdatadel-msg" role="alert">
                    <svg class="flex-shrink-0 w-5 h-5" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20"
                         xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd"
                              d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                              clip-rule="evenodd"></path>
                    </svg>
                    <span class="sr-only">Info</span>
                    <div class="ml-3 text-sm font-arial">
                        {{ session('error') }}
                    </div>
                    <button class="ml-auto -mx-1.5 -my-1.5 rounded-lg focus:ring-2 p-1.5 inline-flex h-8 w-8 bg-red-50 text-red-500 hover:bg-red-200"
                            id="userdatadel-close" data-dismiss-target="#dash-msg" type="button" aria-label="Close">
                        <span class="sr-only">Close</span>
                        <svg class="w-5 h-5" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20"
                             xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd"
                                  d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                  clip-rule="evenodd"></path>
                        </svg>
                    </button>
                </div>
            @endif
        </div>
    </x-slot>

    {{-- Report --}}
    <div class="">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="p-4 sm:p-4 bg-white shadow sm:rounded-lg border-2 border-neutral-300">
                <div class="p-6 text-gray-100">
                    <section>
                        <header>
                            <h2 class="text-lg font-semibold text-gray-700 mb-1 font-arial">
                                {{ __('companyprofile.c_report') }}
                            </h2>
                             <p class="mb-4 font-semibold font-arial text-sm text-greenprimary">
                                {{ __('userdata.filter_info') }}
                            </p>
                        </header>

                        <div class="w-full mb-5">
                            <form class="report_form" id="report_form" action="{{ route('userdata.excelExport') }}" method="POST">
                                @csrf
                                <div class="inline-flex ms-3 rounded-md shadow-sm" role="group">
                                    <button class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-gray-600 border-t border-b border-gray-200 hover:bg-gray-900 focus:z-10 focus:ring-2 dark:bg-gray-700 dark:border-gray-600 dark:text-white dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-blue-500 dark:focus:text-white rounded-s-md"
                                            id="allDataButton" type="submit">
                                       <i class="fa-solid fa-arrows-rotate me-2"></i>
                                        Refresh</button>
                                    <button class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-greenprimary border-t border-b border-gray-200 hover:bg-green-700 focus:z-10 focus:ring-2 dark:bg-gray-700 dark:border-gray-600 dark:text-white dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-blue-500 dark:focus:text-white"
                                            id="filterButton" type="submit">
                                        <i class="fa-solid fa-magnifying-glass me-2"></i>
                                        Filter</button>
                                    <button type="submit" id="excelExport" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-[#2112ff] border-t border-b border-gray-200 hover:bg-blue-700 focus:z-10 focus:ring-2 dark:bg-gray-700 dark:border-gray-600 dark:text-white dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-blue-500 dark:focus:text-white rounded-e-md"
                                    >
                                        <i class="fa-solid fa-arrow-down me-2"></i>
                                        Excel</button>
                                </div>
                                <div class="flex">
                                    <div class="w-1/4 mt-4 flex justify-center">
                                        <input id="companyName" class="validated_input w-11/12 block p-2 font-arial z-20 text-sm rounded-lg border bg-white border-gray-300 placeholder-gray-400 text-gray-700 focus:border-greenprimary"
                                               name="companyName" type="text" placeholder="Search Company Name">
                                    </div>
                                    <div class="w-1/4 mt-4 flex justify-center">
                                        <select id="investmentForm" name="investmentForm" class="validated_input w-11/12 block p-2 font-arial z-20 text-sm rounded-lg border bg-white border-gray-300 placeholder-gray-400 text-gray-700 focus:border-greenprimary">
                                            <option value="">Choose Investment Form</option>
                                            @foreach ($investmentForm as $i_form)
                                                <option value="{{ $i_form->id }}">{{ $i_form->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="w-1/4 mt-4 flex justify-center">
                                        <input id="permitNo" class="validated_input w-11/12 block p-2 font-arial z-20 text-sm rounded-lg border bg-white border-gray-300 placeholder-gray-400 text-gray-700 focus:border-greenprimary"
                                               name="permitNo" type="text" placeholder="Search Permit Number">
                                    </div>
                                    <div class="w-1/4 mt-4 flex justify-center">
                                        <select id="permitType" name="permitType" id="" class="validated_input w-11/12 block p-2 font-arial z-20 text-sm rounded-lg border bg-white border-gray-300 placeholder-gray-400 text-gray-700 focus:border-greenprimary">
                                            <option value="">Choose Permit Type</option>
                                            @foreach ($permitTypes as $permitType)
                                                <option value="{{ $permitType->id }}">{{ $permitType->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="flex">
                                    <div class="w-1/2 mt-4 items-center relative flex justify-center gap-2">
                                        <label for="permitStartDate" class="text-gray-600 text-sm font-arial font-semibold">Permit Start Date</label>
                                        <input id="permitStartDate" class="validated_input w-9/12 block p-2 font-arial z-20 text-sm rounded-lg border bg-white border-gray-300 placeholder-gray-400 text-gray-700 focus:border-greenprimary" name="permitStartDate" type="date">
                                    </div>
                                    <div class="w-1/2 mt-4 flex justify-center relative items-center gap-2">
                                        <label for="permitEndDate" class="text-gray-600 text-sm font-arial font-semibold">Permit End Date</label>
                                        <input id="permitEndDate" class="validated_input w-9/12 block p-2 font-arial z-20 text-sm rounded-lg border bg-white border-gray-300 placeholder-gray-400 text-gray-700 focus:border-greenprimary" name="permitEndDate" type="date">
                                    </div>
                                </div>

                                <div class="flex">
                                    <div class="w-1/4 mt-4 flex justify-center">
                                        <input id="businessType" class="validated_input w-11/12 block p-2 font-arial z-20 text-sm rounded-lg border bg-white border-gray-300 placeholder-gray-400 text-gray-700 focus:border-greenprimary"
                                               name="businessType" type="text" placeholder="Search Business Type">
                                    </div>
                                    <div class="w-1/4 mt-4 hidden">
                                        <select id="regionId" class="validated_input w-11/12 block p-2 font-arial z-20 text-sm rounded-lg border bg-white border-gray-300 placeholder-gray-900 text-gray-700 focus:border-greenprimary"
                                                name="region">
                                            <option value="{{ $region->id }}" selected>{{ $region->name_mm }}</option>
                                        </select>
                                    </div>
                                    <div class="w-1/4 mt-4 flex justify-center">
                                        <select id="districtId" class="validated_input w-11/12 block p-2 font-arial z-20 text-sm rounded-lg border bg-white border-gray-300 placeholder-gray-900 text-gray-700 focus:border-greenprimary"
                                                name="district">
                                            <option value="">Choose district</option>
                                            @foreach ($districts as $district)
                                                <option value="{{ $district->id }}">{{ $district->name_mm }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="w-1/4 mt-4 flex justify-center">
                                        <select id="townshipId" class="validated_input w-11/12 block p-2 font-arial z-20 text-sm rounded-lg border bg-white border-gray-300 placeholder-gray-900 text-gray-700 focus:border-greenprimary"
                                                name="township">
                                            <option value="">Choose township</option>
                                            @foreach ($townships as $township)
                                                <option value="{{ $township->id }}">{{ $township->name_mm }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="w-1/4 mt-4 flex justify-center">
                                        <input id="village" class="validated_input w-11/12 block p-2 font-arial z-20 text-sm rounded-lg border bg-white border-gray-300 placeholder-gray-400 text-gray-700 focus:border-greenprimary"
                                               name="village" type="text" placeholder="Search Village">
                                    </div>
                                </div>
                                <div class="flex">
                                    <div class="w-1/4 mt-4 flex justify-center">
                                        <select id="industrialZone" class="validated_input w-11/12 block p-2 font-arial z-20 text-sm rounded-lg border bg-white border-gray-300 placeholder-gray-900 text-gray-700 focus:border-greenprimary"
                                                name="industrialZone">
                                            <option value="">Choose type industrial zone</option>
                                            @foreach ($businessZones as $businesszone)
                                                <option value="{{ $businesszone->id }}">{{ $businesszone->name_mm }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="w-1/4 mt-4 flex justify-center">
                                        <select id="terminate" class="validated_input w-11/12 block p-2 font-arial z-20 text-sm rounded-lg border bg-white border-gray-300 placeholder-gray-900 text-gray-700 focus:border-greenprimary"
                                                name="terminate">
                                            <option value="">Choose Terminate</option>
                                            <option value="1">Yes</option>
                                            <option value="0">No</option>
                                        </select>
                                    </div>
                                    <div class="w-1/4 mt-4 flex justify-center">
                                        <input id="received_letter_brandname" class="validated_input w-11/12 block p-2 font-arial z-20 text-sm rounded-lg border bg-white border-gray-300 placeholder-gray-400 text-gray-700 focus:border-greenprimary"
                                               name="received_letter_brandname" type="text" placeholder="Search Brand Name">
                                    </div>
                                    <div class="w-1/4 mt-4 flex justify-center items-center">
                                        <input id="is_no_location" type="checkbox" name="is_no_location" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                                        <label for="is_no_location" class="text-gray-600 text-sm font-arial font-semibold ms-2">Not has Location?</label>
                                    </div>
                                </div>
                                <div class="flex">
                                    <div class="w-1/4 mt-4 flex justify-center">
                                        <select id="investor_country" class="validated_input w-11/12 block p-2 font-arial z-20 text-sm rounded-lg border bg-white border-gray-300 placeholder-gray-900 text-gray-700 focus:border-greenprimary"
                                                name="investor_country">
                                            <option value="">Choose Investor country</option>
                                            @foreach ($countries as $country)
                                                <option value="{{ $country->id }}">{{ $country->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="w-1/4 mt-4 flex justify-center items-center">
                                        <input id="is_no_form_of_invest" type="checkbox" name="is_no_form_of_invest" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                                        <label for="is_no_form_of_invest" class="text-gray-600 text-sm font-arial font-semibold ms-2">Not has Investment Form?</label>
                                    </div>
                                </div>
                            </form>
                        </div>
                        @include('admin.userdata.reporttable')
                        {{-- @include('rejectmodal.userdata_reject', [
                            'message' => __('reject_approvemodal.dash_del'),
                        ]) --}}
                    </section>
                </div>
            </div>
        </div>
    </div>

    {{-- <div class="mt-5">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="p-4 sm:p-4 bg-white shadow sm:rounded-lg border-2 border-neutral-300">
                <div class="p-6 text-gray-100">
                    <section>
                        <header>
                            <h2 class="text-lg font-semibold text-gray-700 mb-1 font-arial">
                                {{ __('companyprofile.c_info') }}
                            </h2>
                            <p class="mb-4 font-semibold font-arial text-sm text-greenprimary">
                                {{ __('userdata.manage_data') }}
                            </p>
                        </header>
                        <div class="relative w-72">
                            <form>
                                <input class="validated_input block p-2.5 w-full font-arial z-20 text-sm rounded-lg border bg-white border-gray-300 placeholder-gray-900 text-gray-700 focus:border-greenprimary"
                                       id="searchInput" name="searchInput" type="search"
                                       placeholder="{{ __('buttons.search') }}">
                                <button class="absolute top-0 right-0 p-2.5 text-sm font-medium rounded-r-lg border focus:ring-1 focus:outline-none bg-greenprimary hover:bg-green-700 focus:ring-green-700"
                                        id="userDataSearch" type="submit">
                                    <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor"
                                         viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                    <span class="sr-only">Search</span>
                                </button>
                            </form>
                        </div>
                        @include('admin.userdata.companydatatable')
                        @include('rejectmodal.userdata_reject', [
                            'message' => __('reject_approvemodal.dash_del'),
                        ])
                    </section>
                </div>
            </div>
        </div>
    </div> --}}
</x-app-layout>
