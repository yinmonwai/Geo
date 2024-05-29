<x-app-layout>
    <x-slot name="header">
        {{-- <h2 class="textanime font-semibold text-xl text-gray-200 leading-tight">
            {{ __('Company Information') }}
        </h2> --}}
        <div>
            @vite('resources/js/user/investorlocation/investorlocation.js')
        </div>
        @if (session('message'))
        <div id="invloc-msg" class="flex p-4 rounded-lg bg-green-50 text-green-800" role="alert">
            <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
            <span class="sr-only">Info</span>
            <div class="ml-3 text-sm font-arial">
                {{session('message')}}
            </div>
            <button type="button" id="invloc-close" class="ml-auto -mx-1.5 -my-1.5 rounded-lg focus:ring-2 p-1.5 inline-flex h-8 w-8 bg-green-50 text-green-500 hover:bg-green-200" data-dismiss-target="#dash-msg" aria-label="Close">
                <span class="sr-only">Close</span>
                <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
            </button>
          </div>
        @endif
    </x-slot>

    <div class="mb-4">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg border-2 border-neutral-300">
                <div class="p-6 text-gray-100">
                    <section>
                        <header>
                            <h2 class="text-lg font-arial font-semibold text-gray-700 mb-1">
                                {{ __('investorlocation.geo') }}
                            </h2>
                            <p class="mb-4 font-arial font-semibold text-sm text-greenprimary">
                                {{ __("investorlocation.fill_info") }}
                            </p>
                        </header>
                        @if ($profile->terminate == 1)
                            <div class="flex p-2 rounded-lg bg-yellow-400 text-white w-1/6" role="alert">
                                <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                                <span class="sr-only">Info</span>
                                <div class="ml-1 text-sm font-arial font-semibold">
                                    <p>{{__('investorprofile.already_terminate')}}</p>
                                </div>
                            </div>
                        @endif
                        <form method="post" action="{{ route('geolocation.update') }}" class="mt-6 space-y-6" enctype="multipart/form-data">
                            @csrf
                            @method('patch')
                            <div id="investor_profile" class="hidden">{{ json_encode($profile) }}</div>>

                            <div class="container mx-auto max-w-full">
                                <div class="flex justify-evenly">
                                    <div class="flex-col ml-20">
                                        <x-input-label for="cover" :value="__('investorlocation.preview')" />
                                        @if ($profile->cover)
                                            <div class="w-48 h-44 rounded-2xl shadow-lg mt-3">
                                                <img class="w-48 h-44 rounded-2xl preview_cover" src="{{asset("/storage/$profile->cover")}}" alt="">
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
                                                <img class="w-48 h-44 rounded-2xl frontview_cover" src="{{asset("/storage/$profile->frontcover")}}" alt="">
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
                                                <img class="w-48 h-44 rounded-2xl insideview_cover" src="{{asset("/storage/$profile->insidecover")}}" alt="">
                                            </div>
                                        @else
                                            <div class="w-48 h-44 rounded-2xl shadow-lg mt-3">
                                                <img class="w-48 h-44 rounded-2xl insideview_cover opacity-0" alt="">
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="flex mt-3 w-full justify-center">
                                    <div class="">
                                        <x-input-label for="cover" :value="__('investorlocation.cv')" />
                                        <input accept=".jpg, .jpeg, .png" id="cover" name="cover" type="file" class="block w-11/12 text-sm border rounded-lg cursor-pointer text-gray-700 focus:outline-none bg-white border-gray-300 placeholder-gray-400 mt-1 font-arial" :value="old('cover', $profiles->cover)" autofocus autocomplete="cover"/>
                                        <x-input-error class="mt-1" :messages="$errors->get('cover')" />
                                    </div>
                                    <div class="">
                                        <x-input-label for="frontcover" :value="__('investorlocation.fc')" />
                                        <input accept=".jpg, .jpeg, .png" id="frontcover" name="frontcover" type="file" class="block w-11/12 text-sm border rounded-lg cursor-pointer text-gray-700 focus:outline-none bg-white border-gray-300 placeholder-gray-400 mt-1 font-arial" :value="old('frontcover', $profiles->frontcover)" autofocus autocomplete="frontcover"/>
                                        <x-input-error class="mt-1" :messages="$errors->get('frontcover')" />
                                    </div>
                                    <div class="">
                                        <x-input-label for="insidecover" :value="__('investorlocation.bc')" />
                                        <input accept=".jpg, .jpeg, .png" id="insidecover" name="insidecover" type="file" class="block w-11/12 text-sm border rounded-lg cursor-pointer text-gray-700 focus:outline-none bg-white border-gray-300 placeholder-gray-400 mt-1 font-arial" :value="old('insidecover', $profiles->insidecover)" autofocus autocomplete="insidecover"/>
                                        <x-input-error class="mt-1" :messages="$errors->get('insidecover')" />
                                    </div>
                                </div>
                                <div class="flex flex-col mt-2 space-y-2 md:flex-row md:space-x-2 md:space-y-0">
                                    {{-- <div class="w-1/2">
                                        <x-input-label for="country_id" :value="__('investorlocation.country')" />
                                        <select id="country_id" name="country_id" class="w-full text-sm mt-1 p-2 block font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm" required>
                                            <option value="" @if (!$profile->country_id) selected @endif>Select an Option</option>
                                            @foreach ($countries as $country)
                                                <option value="{{$country->id}}" @if ($profile->country_id == $country->id) selected @endif>{{$country->name}}</option>
                                            @endforeach
                                        </select>
                                        <x-input-error class="mt-1" :messages="$errors->get('country_id')" />
                                    </div> --}}
                                    <div class="w-1/2">
                                        <x-input-label for="landtype_id" :value="__('investorlocation.l_type')" />
                                        <select id="landtype_id" name="landtype_id" class="w-full text-sm mt-1 p-2 block font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm" required>
                                            <option value="" @if (!$profile->landtype_id) selected @endif>Select an Option</option>
                                            @foreach ($landtypes as $landtype)
                                                <option value="{{$landtype->id}}" @if ($profile->landtype_id == $landtype->id) selected @endif>{{$landtype->name}}</option>
                                            @endforeach
                                            <option value="" class="otherlandtype">Other</option>
                                        </select>
                                        <x-input-error class="mt-1" :messages="$errors->get('landtype_id')" />
                                    </div>
                                    <div class="w-1/2 hidden" id="otherLandType">
                                        <x-input-label for="other_land_type" :value="__('investorlocation.other_l_type')" />
                                        <x-text-input type="text" class="mt-1 other_land_type validated_input" name="other_land_type" autofocus autocomplete="other_land_type" />
                                        <x-input-error class="mt-1" :messages="$errors->get('other_land_type')" />
                                    </div>
                                </div>
                                <div class="flex flex-col mt-2 space-y-2 md:flex-row md:space-x-2 md:space-y-0">
                                    <div class="w-full">
                                        <x-input-label for="geolocation" :value="__('investorlocation.geo_latlng')" />
                                        <span class="text-red-600 text-xs">
                                            <a href="https://www.gps-coordinates.net/gps-coordinates-converter"
                                               class="text-blue-500 hover:underline transition duration-300 font-arial">
                                                ({{ __('investorlocation.gps_coordinate_converter') }})
                                            </a>
                                        </span>
                                        <div class="rounded-lg border-2 border-solid border-blue-500 p-2 flex flex-column mt-1">
                                            <div class="w-1/2 mr-2">
                                                <x-input-label for="latitude" :value="__('investorlocation.geo_lat')" />
                                                <div class="marquee-placeholder-latitude text-yellow-600 text-xs font-arial">
                                                    <x-text-input id="latitude" name="latitude" type="text" class="mt-1 validated_input" :value="old('latitude', $profile->geolocation ? strval($profile?->geolocation[1]) : '')" required autofocus autocomplete="latitude" />
                                                </div>
                                            </div>
                                            <div class="w-1/2">
                                                <x-input-label for="longitude" :value="__('investorlocation.geo_lng')" />
                                                <div class="marquee-placeholder-longitude text-yellow-600 text-xs font-arial">
                                                    <x-text-input id="longitude" name="longitude" type="text" class="mt-1 validated_input" :value="old('longitude', $profile->geolocation ? strval($profile?->geolocation[0]) : '')" required autofocus autocomplete="longitude" />
                                                </div>
                                            </div>
                                        </div>
                                        <x-input-error class="mt-1" :messages="$errors->get('geolocation')" />
                                    </div>
                                </div>
                                <div class="flex flex-col mt-2 space-y-2 md:flex-row md:space-x-2 md:space-y-0">
                                    <div class="w-1/3">
                                        <x-input-label for="land_area" :value="__('investorlocation.l_area')" />
                                        <span class="text-red-600 text-xs font-arial">({{ __('investorlocation.fill_area') }})</span>
                                        <x-text-input id="land_area" name="land_area" type="text" class="mt-1 validated_input" :value="old('land_area', $profile->land_area)" required autofocus autocomplete="land_area" />
                                        <x-input-error class="mt-1" :messages="$errors->get('land_area')" />
                                    </div>
                                    <div class="w-1/3">
                                        <x-input-label for="land_plot_no" :value="__('investorlocation.l_plotno')" />
                                        <span class="text-red-600 text-xs font-arial">({{ __('investorlocation.fill_myanmar') }})</span>
                                        <x-text-input id="land_plot_no" name="land_plot_no" type="text" class="mt-1 validated_input" :value="old('land_plot_no', $profile->land_plot_no)" required autofocus autocomplete="land_plot_no" />
                                        <x-input-error class="mt-1" :messages="$errors->get('land_plot_no')" />
                                    </div>
                                    <div class="w-1/3">
                                        <x-input-label for="land_measure_no" :value="__('investorlocation.l_plotmno')" />
                                        <span class="text-red-600 text-xs font-arial">({{ __('investorlocation.fill_myanmar') }})</span>
                                        <x-text-input id="land_measure_no" name="land_measure_no" type="text" class="mt-1 validated_input" :value="old('land_measure_no', $profile->land_measure_no)" required autofocus autocomplete="land_measure_no" />
                                        <x-input-error class="mt-1" :messages="$errors->get('land_measure_no')" />
                                    </div>
                                </div>
                                <div class="flex flex-col mt-2 space-y-2 md:flex-row md:space-x-2 md:space-y-0">
                                    <div class="w-1/2">
                                        <x-input-label for="street_no" :value="__('investorlocation.s_no')" />
                                        <span class="text-red-600 text-xs font-arial">({{ __('investorlocation.fill_myanmar') }})</span>
                                        <x-text-input id="street_no" name="street_no" type="text" class="mt-1 validated_input" :value="old('street_no', $profile->street_no)" required autofocus autocomplete="street_no" />
                                        <x-input-error class="mt-1" :messages="$errors->get('street_no')" />
                                    </div>
                                    <div class="w-1/2">
                                        <x-input-label for="street_name" :value="__('investorlocation.s_name')" />
                                        <span class="text-red-600 text-xs font-arial">({{ __('investorlocation.fill_myanmar') }})</span>
                                        <x-text-input id="street_name" name="street_name" type="text" class="mt-1 validated_input" :value="old('street_name', $profile->street_name)" required autofocus autocomplete="street_name" />
                                        <x-input-error class="mt-1" :messages="$errors->get('street_name')" />
                                    </div>
                                </div>
                                <div class="flex flex-col mt-2 space-y-2 md:flex-row md:space-x-2 md:space-y-0">
                                    <div class="w-1/2">
                                        <x-input-label for="region_id" :value="__('investorlocation.RG')" />
                                        <select id="region_id" name="region_id" class="w-full text-sm mt-1 p-2 block font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm" readonly>
                                            @foreach ($regions as $region)
                                                <option value="{{$region->id}}" @if ($profile->region_id == $region->id) selected @endif selected>{{$region->name_mm}}</option>
                                            @endforeach
                                        </select>
                                        <x-input-error class="mt-1" :messages="$errors->get('region_id')" />
                                    </div>
                                    <div class="w-1/2">
                                        <x-input-label for="district_id" :value="__('investorlocation.DT')" />
                                        <select id="district_id" name="district_id" class="w-full text-sm mt-1 p-2 block font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm" required>
                                            <option value="" @if (!$profile->district_id) selected @endif>Select a District</option>
                                        </select>
                                        <x-input-error class="mt-1" :messages="$errors->get('district_id')" />
                                    </div>
                                    <div class="w-1/2">
                                        <x-input-label for="township_id" :value="__('investorlocation.TS')" />
                                        <select id="township_id" name="township_id" class="w-full text-sm mt-1 p-2 block font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm" required>
                                            <option value="" @if (!$profile->township_id) selected @endif>Select a Township</option>
                                        </select>
                                        <x-input-error class="mt-1" :messages="$errors->get('township_id')" />
                                    </div>
                                    <div class="w-1/2">
                                        <x-input-label for="village" :value="__('investorlocation.village')" />
                                        <span class="text-red-600 text-xs font-arial">({{ __('investorlocation.fill_myanmar') }})</span>
                                        <x-text-input id="village" name="village" type="text" class="mt-1 validated_input" :value="old('village', $profile->village)" required autofocus autocomplete="village" />
                                        <x-input-error class="mt-1" :messages="$errors->get('village')" />
                                    </div>
                                </div>
                                <div class="flex flex-col mt-2 space-y-2 md:flex-row md:space-x-2 md:space-y-0">
                                    <div class="w-1/2 bz">
                                        <x-input-label for="businesszone_id" :value="__('investorlocation.BZ')" />
                                        <select id="businesszone_id" name="businesszone_id" class="w-full text-sm mt-1 p-2 block font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm">
                                            <option value="" @if (!$profile->businesszone_id) selected @endif>Select a Business Zone</option>
                                        </select>
                                        <x-input-error class="mt-1" :messages="$errors->get('businesszone_id')" />
                                    </div>
                                    {{-- <div class="hidden other_bz_wrap w-1/3">
                                        <x-input-label for="other_bz" :value="__('investorlocation.other_bz')" />
                                        <x-text-input id="other_bz" name="other_businesszone" type="text" class="mt-1 validated_input" :value="old('other_businesszone', $profile->other_businesszone)" autofocus autocomplete="other_businesszone" />
                                        <x-input-error class="mt-1" :messages="$errors->get('other_businesszone')" />
                                    </div> --}}
                                    <div class="w-1/2 sec">
                                        <x-input-label for="sector_id" :value="__('investorlocation.sec')" />
                                        <select id="sector_id" name="sector_id" class="w-full text-sm mt-1 p-2 block font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm" required>
                                            <option value="" @if (!$profile->sector_id) selected @endif>Select an Option</option>
                                            @foreach ($sectors as $sector)
                                                <option value="{{$sector->id}}" @if ($profile->sector_id == $sector->id) selected @endif>{{$sector->name}}</option>
                                            @endforeach
                                        </select>
                                        <x-input-error class="mt-1" :messages="$errors->get('sector_id')" />
                                    </div>
                                </div>
                                <div class="flex flex-col mt-2 space-y-2 md:flex-row md:space-x-2 md:space-y-0">
                                    <div class="w-1/2">
                                        <x-input-label for="quarterly_report" :value="__('investorlocation.quarterly_report')" />
                                        <div class="flex items-center">
                                            <input accept=".pdf" id="quarterly_report" name="quarterly_report" type="file" class="block w-full text-sm border rounded-lg cursor-pointer text-gray-700 focus:outline-none bg-white border-gray-300 placeholder-gray-400 mt-1 font-arial" :value="old('quarterly_report', $profile->quarterly_report)" autofocus autocomplete="quarterly_report"/>
                                            @if ($profile->quarterly_report)
                                                <a href="{{asset('/storage/'.$profile->quarterly_report)}}" class="ml-2 bg-[#2112ff] hover:bg-blue-600 text-white px-3 py-2 rounded-full text-sm transition duration-300 ease-in-out" target="_blank">
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-6">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" />
                                                    </svg>
                                                </a>
                                            @endif
                                        </div>
                                        <x-input-error class="mt-1" :messages="$errors->get('quarterly_report')" />
                                    </div>
                                    <div class="w-1/2">
                                        <x-input-label for="annual_report" :value="__('investorlocation.annual_report')" />
                                        <div class="flex items-center">
                                            <input accept=".pdf" id="annual_report" name="annual_report" type="file" class="block w-full text-sm border rounded-lg cursor-pointer text-gray-700 focus:outline-none bg-white border-gray-300 placeholder-gray-400 mt-1 font-arial" :value="old('annual_report', $profile->annual_report)" autofocus autocomplete="annual_report"/>
                                            @if ($profile->annual_report)
                                                <a href="{{asset('/storage/'.$profile->annual_report)}}" class="ml-2 bg-[#2112ff] hover:bg-blue-600 text-white px-3 py-2 rounded-full text-sm transition duration-300 ease-in-out" target="_blank">
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-6">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" />
                                                    </svg>
                                                </a>
                                            @endif
                                        </div>
                                        <x-input-error class="mt-1" :messages="$errors->get('annual_report')" />
                                    </div>
                                </div>
                                <div class="flex flex-col mt-2 space-y-2 md:flex-row md:space-x-2 md:space-y-0">
                                    <div class="w-1/2 flex flex-row gap-2">
                                        <div class="w-1/2" id="stamp_select_div">
                                            <x-input-label for="land_lease_contract_stamp" :value="__('investorlocation.LLCS')" />
                                            <select id="land_lease_contract_stamp" name="land_lease_contract_stamp" class="w-full text-sm mt-1 p-2 block font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm" required>
                                                <option value="0"  @if ($profile->land_lease_contract_stamp == 0) selected @endif>No</option>
                                                <option value="1"  @if ($profile->land_lease_contract_stamp == 1) selected @endif>Yes</option>
                                            </select>
                                            <x-input-error class="mt-1" :messages="$errors->get('land_lease_contract_stamp')" />
                                        </div>
                                        <div class="w-1/2" id="land_lease_stamp_attach_div">
                                            <x-input-label for="land_lease_contract_stamp_attach" :value="__('detail.attachment')" />
                                            <div class="flex items-center">
                                                <input accept=".pdf" id="land_lease_contract_stamp_attach" name="land_lease_contract_stamp_attach" type="file" class="block w-full text-sm border rounded-lg cursor-pointer text-gray-700 focus:outline-none bg-white border-gray-300 placeholder-gray-400 mt-1 font-arial" :value="old('land_lease_contract_stamp_attach', $profile->land_lease_contract_stamp_attach)" autofocus autocomplete="land_lease_contract_stamp_attach"/>
                                                @if ($profile->land_lease_contract_stamp_attach)
                                                    <a href="{{asset('/storage/'.$profile->land_lease_contract_stamp_attach)}}" class="ml-2 bg-[#2112ff] hover:bg-blue-600 text-white px-3 py-2 rounded-full text-sm transition duration-300 ease-in-out" target="_blank">
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-6">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" />
                                                        </svg>
                                                    </a>
                                                @endif
                                            </div>
                                            <x-input-error class="mt-1" :messages="$errors->get('land_lease_contract_stamp_attach')" />
                                        </div>
                                    </div>
                                    <div class="w-1/2 flex flex-row gap-2">
                                        <div class="w-1/2" id="register_select_div">
                                            <x-input-label for="land_lease_contract_register" :value="__('investorlocation.LLCR')" />
                                            <select id="land_lease_contract_register" name="land_lease_contract_register" class="w-full text-sm mt-1 p-2 block font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm" required>
                                                <option value="0"  @if ($profile->land_lease_contract_register == 0) selected @endif>No</option>
                                                <option value="1"  @if ($profile->land_lease_contract_register == 1) selected @endif>Yes</option>
                                            </select>
                                            <x-input-error class="mt-1" :messages="$errors->get('land_lease_contract_register')" />
                                        </div>
                                        <div class="w-1/2" id="land_lease_register_attach_div">
                                            <x-input-label for="land_lease_contract_register_attach" :value="__('detail.attachment')" />
                                            <div class="flex items-center">
                                                <input accept=".pdf" id="land_lease_contract_register_attach" name="land_lease_contract_register_attach" type="file" class="block w-full text-sm border rounded-lg cursor-pointer text-gray-700 focus:outline-none bg-white border-gray-300 placeholder-gray-400 mt-1 font-arial" :value="old('annual_report', $profile->annual_report)" autofocus autocomplete="annual_report"/>
                                                @if ($profile->land_lease_contract_register_attach)
                                                    <a href="{{asset('/storage/'.$profile->land_lease_contract_register_attach)}}" class="ml-2 bg-[#2112ff] hover:bg-blue-600 text-white px-3 py-2 rounded-full text-sm transition duration-300 ease-in-out" target="_blank">
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-6">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" />
                                                        </svg>
                                                    </a>
                                                @endif
                                            </div>
                                            <x-input-error class="mt-1" :messages="$errors->get('land_lease_contract_register_attach')" />
                                        </div>
                                    </div>
                                </div>
                                <div class="flex mt-5">
                                    <x-primary-button>{{ __('buttons.save') }}</x-primary-button>
                                </div>
                            </div>
                        </form>
                    </section>
                </div>
            </div>
        </div>
    </div>
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6 mt-4">
        <div id="landArea-del-msg" class="flex p-4 rounded-lg bg-green-50 text-green-800" style="display: none;" role="alert">
            <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
            <span class="sr-only">Info</span>
            <div class="ml-3 text-sm font-arial landArea_del_alert">
            </div>
            <button type="button" id="landArea-del-close" class="ml-auto -mx-1.5 -my-1.5 rounded-lg focus:ring-2 p-1.5 inline-flex h-8 w-8 bg-green-50 text-green-500 hover:bg-green-200" data-dismiss-target="#dash-msg" aria-label="Close">
                <span class="sr-only">Close</span>
                <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
            </button>
        </div>
    </div>
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 p-4">
        <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg border-2 border-neutral-300">
            <div class="p-6 text-gray-100">
                <section>
                    <header>
                        <h2 class="text-lg font-semibold font-arial text-gray-700 mb-1">
                            {{ __('investorlocation.land-info') }}
                        </h2>
                        <p class="mb-4 font-arial font-semibold text-sm text-greenprimary">
                            {{ __("investorlocation.land_fill_info") }}
                        </p>
                    </header>
                    <div class="relative w-72">
                        <form>
                            <input type="search" name="landAreaInput" id="landAreaInput" class="validated_input block p-2.5 w-full font-arial z-20 text-sm rounded-lg border bg-white border-gray-300 placeholder-gray-900 text-gray-700 focus:border-greenprimary" placeholder="{{__('buttons.search')}}">
                            <button type="submit" id="landAreaSearch" class="absolute top-0 right-0 p-2.5 text-sm font-medium rounded-r-lg border focus:ring-1 focus:outline-none bg-greenprimary hover:bg-green-700 focus:ring-green-700">
                                <svg aria-hidden="true" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                <span class="sr-only">Search</span>
                            </button>
                        </form>
                    </div>
                    @include('user.geolocation.landarea_table')
                    @push('modal')
                        @include('user.geolocation.landarea_modal')
                        @include('rejectmodal.landarea', [
                            'message' => __('reject_approvemodal.dash_del'),
                        ]);
                    @endpush
                </section>
            </div>
        </div>
    </div>

    {{-- Place of Investment Project --}}
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        <div id="investment_place_del_msg" class="flex p-4 rounded-lg bg-green-50 text-green-800" style="display: none;" role="alert">
            <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
            <span class="sr-only">Info</span>
            <div class="ml-3 text-sm font-arial investment_place_del_alert">
            </div>
            <button type="button" id="investment_place_del_close" class="ml-auto -mx-1.5 -my-1.5 rounded-lg focus:ring-2 p-1.5 inline-flex h-8 w-8 bg-green-50 text-green-500 hover:bg-green-200" data-dismiss-target="#dash-msg" aria-label="Close"> <span class="sr-only">Close</span>
                <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
            </button>
        </div>
    </div>
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 p-4">
        <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg border-2 border-neutral-300">
            <div class="p-6 text-gray-100">
                <section>
                    <header>
                        <h2 class="text-lg font-semibold font-arial text-gray-700 mb-1">
                            {{ __('investorlocation.place_of_investment') }}
                        </h2>
                        <p class="mb-4 font-arial font-semibold text-sm text-greenprimary">
                            {{ __('investorlocation.place_investment_info') }}
                        </p>
                    </header>
                    <div class="relative w-72">
                        <form>
                            <input type="search" name="investment_place_search" id="investment_place_input" class="validated_input block p-2.5 w-full font-arial z-20 text-sm rounded-lg border bg-white border-gray-300 placeholder-gray-900 text-gray-700 focus:border-greenprimary" placeholder="{{__('buttons.search')}}">
                            <button type="submit" id="investment_place_search" class="absolute top-0 right-0 p-2.5 text-sm font-medium rounded-r-lg border focus:ring-1 focus:outline-none bg-greenprimary hover:bg-green-700 focus:ring-green-700">
                                <svg aria-hidden="true" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                <span class="sr-only">Search</span>
                            </button>
                        </form>
                    </div>

                    @include('user.geolocation.investmentPlace_table')
                    @push('modal')
                        @include('user.geolocation.investmentPlace_modal')
                        @include('rejectmodal.investmentPlace', [
                            'message' => __('reject_approvemodal.dash_del')
                        ])
                    @endpush
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
