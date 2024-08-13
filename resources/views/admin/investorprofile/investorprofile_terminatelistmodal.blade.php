<!-- Main modal -->
<div id="terminate_modal" aria-hidden="true"
    class="fixed hidden inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full">
    <div class="relative top-20 mx-auto p-5 border w-3/4 shadow-lg rounded-md bg-white">
        <!-- Modal header -->
        <div class="flex items-start justify-between p-4 border-b rounded-t border-gray-200">
            <h3 class="text-xl font-semibold text-gray-700 font-arial">
                {{__('investorprofile.terminate')}}
            </h3>
            <button type="button" id="terminate_close_btn"
                class="bg-transparent rounded-lg text-sm p-1.5 ml-auto inline-flex items-center hover:bg-gray-300 hover:text-white">
                <svg class="w-5 h-5" fill="gray" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd"
                        d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                        clip-rule="evenodd"></path>
                </svg>
            </button>
        </div>
        <!-- Modal body -->
        <form enctype="multipart/form-data" class="terminate_company_form" id="terminate_company_form">
        @csrf
            <div class="mt-2" id="terminate_msg">
            </div>
            <div class="mt-2" id="terminate_error">
            </div>
            <div class="m-auto w-3/4">
                <div class="md:w-full flex">
                    <div class="flex flex-wrap  mt-2 w-1/2">
                        <input type="hidden" id="terminateListId">
                        <div id="investment_street_number_div" class="px-2 mt-2 w-full">
                            <label for="terminate_company_name" class="text-gray-600 text-sm font-arial font-semibold">Company Name</label>
                            <x-text-input id="terminate_company_name" name="terminate_company_name" :value="old('terminate_company_name', $profile?->company_name)" type="text" class="mt-1 validated_input" required autofocus autocomplete="terminate_company_name" readonly/>
                            <x-input-error class="mt-2" :messages="$errors->get('terminate_company_name')" />
                        </div>
                    </div>
                    <div class="flex flex-wrap  mt-2 w-1/2">
                        <div id="terminate_permit_number" class="px-2 mt-2 w-full">
                            <label for="terminate_permit_number" class="text-gray-600 text-sm font-arial font-semibold">Permit Number</label>
                            <x-text-input id="terminate_permit_number" name="terminate_permit_number" :value="old('terminate_permit_number', $profile?->permit_no)" type="text" class="mt-1 validated_input" required autofocus autocomplete="terminate_permit_number" readonly/>
                            <x-input-error class="mt-2" :messages="$errors->get('terminate_permit_number')" />
                        </div>
                    </div>
                </div>
            </div>
            <div class="m-auto w-3/4">
                <div class="md:w-full flex">
                    <div class="flex flex-wrap  mt-2 w-1/2">
                        <div id="terminate_business_type" class="px-2 mt-2 w-full">
                            <label for="terminate_business_type" class="text-gray-600 text-sm font-arial font-semibold">Business Type</label>
                            <x-text-input id="terminate_business_type" name="terminate_business_type" :value="old('terminate_business_type', $profile?->type_of_business)" type="text" class="mt-1 validated_input" required autofocus autocomplete="terminate_business_type" readonly/>
                            <x-input-error class="mt-2" :messages="$errors->get('terminate_business_type')" />
                        </div>
                    </div>
                    <div class="flex flex-wrap  mt-2 w-1/2">
                        <div id="terminate_location" class="px-2 mt-2 w-full">
                            <label for="terminate_location" class="text-gray-600 text-sm font-arial font-semibold">Location</label>
                            @php
                                $address = [
                                    $profile->businesszone?->name_mm,
                                    $profile->region?->name_mm,
                                    $profile->districts?->name_mm,
                                    $profile->townships?->name_mm,
                                    $profile->village
                                ];

                                // Remove empty or null values from the array
                                $address = array_filter($address);

                                // Use implode only if there are non-empty values
                                $location = implode('၊ ', $address) ?: '';
                            @endphp
                            <x-text-input id="terminate_location" name="terminate_location" :value="old('terminate_location', $location)" type="text" class="mt-1 validated_input" required autofocus autocomplete="terminate_location" readonly/>
                            <x-input-error class="mt-2" :messages="$errors->get('terminate_location')" />
                        </div>
                    </div>
                </div>
            </div>
            <div class="m-auto w-3/4">
                <div class="md:w-full flex">
                    <div class="flex flex-wrap  mt-2 w-1/2">
                        <div id="terminate_meeting_date_el" class="px-2 mt-2 w-full">
                            <x-input-label for="terminate_meeting_date" :value="__('companyprofile.meeting_date')" />
                            <x-text-input id="terminate_meeting_date" name="terminate_meeting_date" type="date" class="mt-1 validated_input" :value="old('terminate_meeting_date')" required autofocus autocomplete="terminate_meeting_date" />
                            <x-input-error class="mt-2" :messages="$errors->get('terminate_meeting_date')" />
                        </div>
                    </div>
                    <div class="flex flex-wrap  mt-2 w-1/2">
                        <div id="terminate_meeting_number_el" class="px-2 mt-2 w-full">
                            <x-input-label for="terminate_meeting_number" :value="__('companyprofile.meeting_no')" />
                            <x-text-input id="terminate_meeting_number" name="terminate_meeting_number" type="text" class="mt-1 validated_input" :value="old('terminate_meeting_number')" required autofocus autocomplete="terminate_meeting_number" />
                            <x-input-error class="mt-2" :messages="$errors->get('terminate_meeting_number')" />
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal footer -->
            <div class="flex mt-4 items-center p-3 space-x-2 border-t rounded-b border-gray-200">
                <button type="button" id="terminate_btn"
                    class="inline-flex items-center focus:ring-4 focus:outline-none font-medium rounded-md text-sm px-4 py-2 bg-greenprimary hover:bg-green-700 focus:ring-green-800 font-arial text-white">{{__('buttons.terminate')}}</button>

                <button type="button" id="terminate_delete"
                    class="inline-flex items-center focus:ring-4 focus:outline-none font-medium rounded-md text-sm px-4 py-2 bg-red-600 hover:bg-red-700 focus:ring-red-800 font-arial text-white">{{__('buttons.cancel')}}</button>
            </div>
        </form>
    </div>
</div>
