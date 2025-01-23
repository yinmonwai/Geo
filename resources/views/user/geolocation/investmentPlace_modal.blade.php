<!-- Main modal -->
<div id="investment_place_modal" aria-hidden="true"
    class="fixed hidden inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full">
    <div class="relative top-20 mx-auto p-5 border w-4/5 shadow-lg rounded-md bg-white">
        <!-- Modal header -->
        <div class="flex items-start justify-between p-4 border-b rounded-t border-gray-200">
            <h3 class="text-xl font-semibold text-gray-700 font-arial">
                {{__('investorlocation.place_of_investment')}}
            </h3>
            <button type="button" id="investment_location_close_btn"
                class="bg-transparent rounded-lg text-sm p-1.5 ml-auto inline-flex items-center hover:bg-gray-300 hover:text-white">
                <svg class="w-5 h-5" fill="gray" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd"
                        d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                        clip-rule="evenodd"></path>
                </svg>
            </button>
        </div>
        <!-- Modal body -->
        <form enctype="multipart/form-data" class="investment_location_form" id="investment_location_form">
        @csrf
            <div class="mt-2" id="investment_location_message">
            </div>
            <div class="mt-2" id="investment_location_error">
            </div>
            <div class="m-auto w-3/4">
                <div class="flex flex-wrap -mx-2 mt-2">
                    <input type="hidden" name="investmentPlaceId" id="investmentPlaceId">

                    <div class="w-full md:w-1/3  px-2 mt-2">
                        <x-input-label for="status_id" :value="__('companyprofile.status')" />
                        <select name="status_id" id="status_id" class="mt-1 p-2 text-sm block w-full font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm" required>
                            <option value="" selected>Select an Option</option>
                            @foreach ($statuses as $status)
                                <option value="{{$status?->id}}">{{$status->name}}</option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('status_id')" />
                    </div>
                    <div id="investment_street_number_div" class="w-full md:w-1/3 px-2 mt-2">
                        <x-input-label for="investment_street_no" :value="__('investorlocation.s_no')" />
                        <span class="text-red-600 text-xs">({{ __('investorlocation.fill_myanmar') }})</span>
                        <x-text-input id="investment_street_no" name="investment_street_no" type="text" class="mt-1 validated_input" required autofocus autocomplete="investment_street_no" />
                        <x-input-error class="mt-1" :messages="$errors->get('investment_street_no')" />
                    </div>
                    <div id="investment_street_name_div" class="w-full md:w-1/3 px-2 mt-2">
                        <x-input-label for="investment_street_name" :value="__('investorlocation.s_name')" />
                        <span class="text-red-600 text-xs">({{ __('investorlocation.fill_myanmar') }})</span>
                        <x-text-input id="investment_street_name" name="investment_street_name" type="text" class="mt-1 validated_input" required autofocus autocomplete="investment_street_name" />
                        <x-input-error class="mt-1" :messages="$errors->get('investment_street_name')" />
                    </div>
                    <div id="investment_plot_number_div" class="w-full md:w-1/2 px-2 mt-2">
                        <x-input-label for="investment_plot_number" :value="__('investorlocation.l_plotno')" />
                        <span class="text-red-600 text-xs">({{ __('investorlocation.fill_myanmar') }})</span>
                        <x-text-input id="investment_plot_number" name="investment_plot_number" type="text" class="w-full validated_input" required autofocus autocomplete="investment_plot_number" />
                        <x-input-error class="mt-2" :messages="$errors->get('investment_plot_number')" />
                    </div>

                    <div id="myay_tai_number_div" class="w-full md:w-1/2 px-2 mt-2">
                        <x-input-label for="myay_tai_number" :value="__('investorlocation.l_plotmno')" />
                        <span class="text-red-600 text-xs">({{ __('investorlocation.fill_myanmar') }})</span>
                        <x-text-input id="myay_tai_number" name="myay_tai_number" type="text" class="w-full validated_input" required autofocus autocomplete="myay_tai_number" />
                        <x-input-error class="mt-2" :messages="$errors->get('myay_tai_number')" />
                    </div>

                    <div class="w-full md:w-1/4 px-2 mt-2">
                        <x-input-label for="regionId" :value="__('investorlocation.RG')" />
                        <select name="region_id" id="regionId" class="mt-1 p-2 text-sm block w-full font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm" required>
                            @foreach ($regions as $region)
                                <option value="{{$region?->id}}" readonly>{{$region->name_mm}}</option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('region_id')" />
                    </div>

                    <div class="w-full md:w-1/4 px-2 mt-2">
                        <x-input-label for="districtId" :value="__('investorlocation.DT')" />
                        <select name="district_id" id="districtId" class="mt-1 p-2 text-sm block w-full font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm" required>
                            @foreach ($districts as $district)
                                <option value="{{$district?->id}}">{{$district->name_mm }}</option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('district_id')" />
                    </div>

                    <div class="township_div w-full md:w-1/4 px-2 mt-2">
                        <x-input-label for="townshipId" :value="__('investorlocation.TS')" />
                        <select name="township_id" id="townshipId" class="mt-1 p-2 text-sm block w-full font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm" required>
                            @foreach ($townships as $township)
                                <option value="{{$township?->id}}">{{$township->name}}</option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('township_id')" />
                    </div>

                    <div class="w-full md:w-1/4 px-2 mt-2">
                        <x-input-label for="village" :value="__('investorlocation.village')" />
                        <span class="text-red-600 text-xs">({{ __('investorlocation.fill_myanmar') }})</span>
                        <x-text-input id="village_input" name="village" type="text" class="w-full validated_input" required autofocus autocomplete="village" />
                        <x-input-error class="mt-2" :messages="$errors->get('village')" />
                    </div>

                    <div class="w-1/3 px-2 mt-2">
                        <x-input-label for="industrial_zone_id" :value="__('investorlocation.industrial_zone')" />
                        <select name="industrial_zone_id" id="industrialZonId" class="mt-1 p-2 text-sm block w-full font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm" required>
                            <option value="" selected>Select an Option</option>
                            @foreach ($businesszones as $businesszone)
                                <option value="{{$businesszone?->id}}">{{$businesszone->name}}</option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('industrial_zone_id')" />
                    </div>
                    {{-- <div class="hidden other_zone_wrap w-1/3 px-2 mt-2">
                        <x-input-label for="other_zone" :value="__('investorlocation.other_bz')" />
                        <x-text-input id="other_zone" name="other_zone" type="text" class="mt-1 validated_input" autofocus autocomplete="other_zone" />
                        <x-input-error class="mt-1" :messages="$errors->get('other_zone')" />
                    </div> --}}
                    <div class="w-full md:w-1/3 px-2 mt-2">
                        <x-input-label for="ivplace_meeting_number" :value="__('companyprofile.meeting_no')" />
                        <span class="text-red-600 text-xs">({{ __('alerts.eg') }})</span>
                        <x-text-input id="ivplace_meeting_number" name="meeting_number" type="text" class="w-full validated_input" required autofocus autocomplete="meeting_number" />
                        <x-input-error class="mt-2" :messages="$errors->get('meeting_number')" />
                    </div>

                    <div class="w-full md:w-1/3 px-2 mt-2">
                        <x-input-label for="ivplace_meeting_date" :value="__('companyprofile.meeting_date')" />
                        <x-text-input id="ivplace_meeting_date" name="meeting_date" type="date" class="w-full validated_input" required autofocus autocomplete="meeting_date" />
                        <x-input-error class="mt-2" :messages="$errors->get('meeting_date')" />
                    </div>
                </div>
            </div>
            <!-- Modal footer -->
            <div class="flex mt-4 items-center p-3 space-x-2 border-t rounded-b border-gray-200">
                <button type="button" id="investment_location_save"
                    class="inline-flex items-center focus:ring-4 focus:outline-none font-medium rounded-md text-sm px-4 py-2 bg-greenprimary hover:bg-green-700 focus:ring-green-800 font-arial text-white">{{__('buttons.save')}}</button>
                <button type="button" id="investment_location_update"
                    class="inline-flex items-center focus:ring-4 focus:outline-none font-medium rounded-md text-sm px-4 py-2 bg-greenprimary hover:bg-green-700 focus:ring-green-800 font-arial text-white">{{__('buttons.update')}}</button>
                <button type="button" id="investment_location_close"
                    class="inline-flex items-center focus:ring-4 focus:outline-none font-medium rounded-md text-sm px-4 py-2 bg-red-600 hover:bg-red-700 focus:ring-red-800 font-arial text-white">{{__('buttons.cancel')}}</button>
            </div>
        </form>
    </div>
</div>
