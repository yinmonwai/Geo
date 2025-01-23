<!-- Main modal -->
<div id="admin_investment_place_modal" aria-hidden="true"
    class="fixed hidden inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full">
    <div class="relative top-20 mx-auto p-5 border w-4/5 shadow-lg rounded-md bg-white">
        <!-- Modal header -->
        <div class="flex items-start justify-between p-4 border-b rounded-t border-gray-200">
            <h3 class="text-xl font-semibold text-gray-700 font-arial">
                {{__('investorlocation.place_of_investment')}}
            </h3>
            <button type="button" id="admin_investment_place_close_btn"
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
            <div class="m-auto w-3/4">
                <div class="flex flex-wrap -mx-2 mt-2">
                    <div class="w-full md:w-1/3  px-2 mt-2">
                        <x-input-label for="status_id" :value="__('companyprofile.status')" />
                        <x-text-input id="status_id" name="status_id" type="text" class="mt-1" readonly/>
                    </div>
                    <div id="investment_street_number_div" class="w-full md:w-1/3 px-2 mt-2">
                        <x-input-label for="investment_street_no" :value="__('investorlocation.s_no')" />
                        <span class="text-red-600 text-xs">({{ __('investorlocation.fill_myanmar') }})</span>
                        <x-text-input id="investment_street_no" name="investment_street_no" type="text" class="mt-1" readonly/>
                    </div>
                    <div id="investment_street_name_div" class="w-full md:w-1/3 px-2 mt-2">
                        <x-input-label for="investment_street_name" :value="__('investorlocation.s_name')" />
                        <span class="text-red-600 text-xs">({{ __('investorlocation.fill_myanmar') }})</span>
                        <x-text-input id="investment_street_name" name="investment_street_name" type="text" class="mt-1" readonly/>
                    </div>
                    <div id="investment_plot_number_div" class="w-full md:w-1/2 px-2 mt-2">
                        <x-input-label for="investment_plot_number" :value="__('investorlocation.l_plotno')" />
                        <span class="text-red-600 text-xs">({{ __('investorlocation.fill_myanmar') }})</span>
                        <x-text-input id="investment_plot_number" name="investment_plot_number" type="text" class="w-full" readonly/>
                    </div>

                    <div id="myay_tai_number_div" class="w-full md:w-1/2 px-2 mt-2">
                        <x-input-label for="myay_tai_number" :value="__('investorlocation.l_plotmno')" />
                        <span class="text-red-600 text-xs">({{ __('investorlocation.fill_myanmar') }})</span>
                        <x-text-input id="myay_tai_number" name="myay_tai_number" type="text" class="w-full" readonly/>
                    </div>

                    <div class="w-full md:w-1/4 px-2 mt-2">
                        <x-input-label for="regionId" :value="__('investorlocation.RG')" />
                        <x-text-input id="regionId" name="region_id" type="text" class="w-full" readonly/>
                    </div>

                    <div class="w-full md:w-1/4 px-2 mt-2">
                        <x-input-label for="districtId" :value="__('investorlocation.DT')" />
                        <x-text-input id="districtId" name="district_id" type="text" class="w-full" readonly/>
                    </div>

                    <div class="township_div w-full md:w-1/4 px-2 mt-2">
                        <x-input-label for="townshipId" :value="__('investorlocation.TS')" />
                        <x-text-input id="townshipId" name="township_id" type="text" class="w-full" readonly/>
                    </div>

                    <div class="w-full md:w-1/4 px-2 mt-2">
                        <x-input-label for="village" :value="__('investorlocation.village')" />
                        <span class="text-red-600 text-xs">({{ __('investorlocation.fill_myanmar') }})</span>
                        <x-text-input id="village" name="village" type="text" class="w-full" readonly/>
                    </div>

                    <div class="w-full md:w-1/3 px-2 mt-2">
                        <x-input-label for="industrial_zone_id" :value="__('investorlocation.industrial_zone')" />
                        <x-text-input id="industrialZonId" name="industrial_zone_id" type="text" class="w-full" readonly/>
                    </div>

                    {{-- <div class="w-full md:w-1/3 px-2 mt-2 hidden other_zone_wrap">
                        <x-input-label for="other_zone" :value="__('investorlocation.other_bz')" />
                        <x-text-input id="other_zone" name="other_zone" type="text" class="w-full" readonly/>
                    </div> --}}

                    <div class="w-full md:w-1/3 px-2 mt-2">
                        <x-input-label for="ivplace_meeting_number" :value="__('companyprofile.meeting_no')" />
                        <x-text-input id="ivplace_meeting_number" name="meeting_number" type="text" class="w-full" readonly/>
                    </div>

                    <div class="w-full md:w-1/3 px-2 mt-2">
                        <x-input-label for="ivplace_meeting_date" :value="__('companyprofile.meeting_date')" />
                        <x-text-input id="ivplace_meeting_date" name="meeting_date" type="date" class="w-full" readonly/>
                    </div>
                </div>
            </div>
            <!-- Modal footer -->
            <div class="flex mt-4 items-center p-3 space-x-2 border-t rounded-b border-gray-200">
                <button type="button" id="investment_location_close"
                    class="inline-flex items-center focus:ring-4 focus:outline-none font-medium rounded-md text-sm px-4 py-2 bg-red-600 hover:bg-red-700 focus:ring-red-800 font-arial text-white">{{__('buttons.cancel')}}</button>
            </div>
        </form>
    </div>
</div>
