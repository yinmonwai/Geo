<!-- Main modal -->
<div id="endorsement_validity_modal" aria-hidden="true"
    class="fixed hidden inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full">
    <div class="relative top-20 mx-auto p-5 border w-1/2 shadow-lg rounded-md bg-white">
        <!-- Modal header -->
        <div class="flex items-start justify-between p-4 border-b rounded-t border-gray-200">
            <h3 class="text-xl font-semibold text-gray-700 font-arial">
                {{__('companyprofile.endorsement_validity')}}
            </h3>
            <button type="button" id="endorsement_validity_close"
                class="bg-transparent rounded-lg text-sm p-1.5 ml-auto inline-flex items-center hover:bg-gray-300 hover:text-white">
                <svg class="w-5 h-5" fill="gray" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd"
                        d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                        clip-rule="evenodd"></path>
                </svg>
            </button>
        </div>
        <!-- Modal body -->
        <form enctype="multipart/form-data" class="endorsement_validity_form" id="endorsement_validity_form">
            <div class="mt-2" id="endorsement_validity_message">
            </div>
            <div class="mt-2" id="endorsement_validity_error">
            </div>
            <div class="m-auto w-3/4">
                <div class="flex flex-wrap -mx-2 mt-2">
                    <input type="hidden" name="endorsementId" id="endorsementId">
                    <div class="w-full md:w-1/3  px-2 mt-2">
                        <x-input-label for="information" :value="__('companyprofile.status')" />
                        <select name="status_id" id="endorsement_name_status_id" class="mt-1 p-2 text-sm block w-full font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm" required>
                            <option value="" selected>Select an Option</option>
                            @foreach ($status_states as $status)
                                <option value="{{$status?->id}}">{{$status->name}}</option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('statusId')" />
                    </div>
                    <div class="w-full md:w-1/3 px-2 mt-2">
                        <x-input-label for="endorsement_start" :value="__('companyprofile.endorsement_start_date')" />
                        <x-text-input id="endorsement_start" name="endorsement_start" type="date" class="w-full validated_input" required autofocus autocomplete="endorsement_start" />
                        <x-input-error class="mt-2" :messages="$errors->get('endorsement_start')" />
                    </div>

                    <div class="w-full md:w-1/3 px-2 mt-2">
                        <x-input-label for="endorsement_end" :value="__('companyprofile.endorsement_end_date')" />
                        <x-text-input id="endorsement_end" name="endorsement_end" type="date" class="w-full validated_input bg-gray-100 cursor-not-allowed" readonly autofocus autocomplete="endorsement_end"/>
                        <x-input-error class="mt-2" :messages="$errors->get('endorsement_end')" />
                    </div>

                    <div class="w-full md:w-1/3 px-2 mt-2">
                        <x-input-label for="endorsement_year" :value="__('companyprofile.year')" />
                        <x-text-input id="endorsement_year" name="endorsement_year" type="number" class="w-full validated_input" required autofocus autocomplete="endorsement_year" />
                        <x-input-error class="mt-2" :messages="$errors->get('endorsement_year')" />
                    </div>

                    <div class="w-full md:w-1/3 px-2 mt-2">
                        <x-input-label for="endorsement_day" :value="__('companyprofile.day')" />
                        <x-text-input id="endorsement_day" name="endorsement_day" type="number" class="w-full validated_input" required autofocus autocomplete="endorsement_day" min="1" max="30" />
                        <x-input-error class="mt-2" :messages="$errors->get('endorsement_day')" />
                    </div>

                    <div class="w-full md:w-1/3 px-2 mt-2">
                        <x-input-label for="endorsement_month" :value="__('companyprofile.month')" />
                        <x-text-input id="endorsement_month" name="endorsement_month" type="number" class="w-full validated_input" required autofocus autocomplete="endorsement_month" min="1" max="12" />
                        <x-input-error class="mt-2" :messages="$errors->get('endorsement_month')" />
                    </div>

                    <div class="w-full md:w-1/2 px-2 mt-2">
                        <x-input-label for="meetingNumber" :value="__('companyprofile.meeting_no')" />
                        <span class="text-red-600 text-xs">({{ __('alerts.eg') }})</span>
                        <x-text-input id="meetingNumber" name="meeting_number" type="text" class="w-full validated_input" required autofocus autocomplete="meetingNumber" />
                        <x-input-error class="mt-2" :messages="$errors->get('meetingNumber')" />
                    </div>

                    <div class="w-full md:w-1/2 px-2 mt-2">
                        <x-input-label for="meetingDate" :value="__('companyprofile.meeting_date')" />
                        <x-text-input id="meetingDate" name="meeting_date" type="date" class="w-full validated_input" required autofocus autocomplete="meetingDate" />
                        <x-input-error class="mt-2" :messages="$errors->get('meetingDate')" />
                    </div>
                </div>
            </div>
            <!-- Modal footer -->
            <div class="flex mt-4 items-center p-3 space-x-2 border-t rounded-b border-gray-200">
                <button type="button" id="endorsement_save"
                    class="inline-flex items-center focus:ring-4 focus:outline-none font-medium rounded-md text-sm px-4 py-2 bg-greenprimary hover:bg-green-700 focus:ring-green-800 font-arial text-white">{{__('buttons.save')}}</button>
                <button type="button" id="endorsement_update"
                    class="inline-flex items-center focus:ring-4 focus:outline-none font-medium rounded-md text-sm px-4 py-2 bg-greenprimary hover:bg-green-700 focus:ring-green-800 font-arial text-white">{{__('buttons.update')}}</button>
                <button type="button" id="endorsement-close-btn"
                    class="inline-flex items-center focus:ring-4 focus:outline-none font-medium rounded-md text-sm px-4 py-2 bg-red-600 hover:bg-red-700 focus:ring-red-800 font-arial text-white">{{__('buttons.cancel')}}</button>
            </div>
        </form>
    </div>
</div>
