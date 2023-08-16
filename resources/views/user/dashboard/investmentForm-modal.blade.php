<!-- Main modal -->
<div id="investment-modal" aria-hidden="true"
    class="fixed hidden inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full">
    <div class="relative top-20 mx-auto p-5 border w-1/2 shadow-lg rounded-md bg-white">
        <!-- Modal header -->
        <div class="flex items-start justify-between p-4 border-b rounded-t border-gray-200">
            <h3 class="text-xl font-semibold text-gray-700 font-arial">
                {{__('companyprofile.investment_name')}}
            </h3>
            <button type="button" id="investment-close"
                class="bg-transparent rounded-lg text-sm p-1.5 ml-auto inline-flex items-center hover:bg-gray-300 hover:text-white">
                <svg class="w-5 h-5" fill="gray" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd"
                        d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                        clip-rule="evenodd"></path>
                </svg>
            </button>
        </div>
        <!-- Modal body -->
        <form enctype="multipart/form-data" class="investment-form" id="investment-form">
        @csrf
            <div class="mt-2" id="investment-message">
            </div>
            <div class="mt-2" id="investment-error">
            </div>
            <div class="m-auto w-3/4">
                <div class="flex flex-wrap -mx-2 mt-2">
                    <input type="hidden" name="investmentId" id="investmentId" />
                    {{-- <input type="hidden" name="myanmar_investment" id="myanmarOnlyInvestment" >
                    <input type="hidden" name="foreign_investment" id="foreignOnlyInvestment" > --}}

                    <div class="w-full md:w-1/2  px-2 mt-2">
                        <x-input-label for="status_id" :value="__('companyprofile.status')" />
                        <select name="status_id" id="status_id" class="mt-1 p-2 text-sm block w-full font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm" required>
                            <option value="" selected>Select an Option</option>
                            @foreach ($status_states as $status)
                                <option value="{{$status?->id}}">{{$status->name}}</option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('status_id')" />
                    </div>

                    <div class="w-full md:w-1/2  px-2 mt-2">
                        <x-input-label for="investmentForm" :value="__('companyprofile.investment_name')" />
                        <select name="investment_id" id="investment_id" class="mt-1 p-2 text-sm block w-full font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm" required>
                            <option value="" selected>Select an Option</option>
                            @foreach ($form_of_invests as $invest)
                                <option value="{{$invest?->id}}">{{$invest->name}}</option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('investment_id')" />
                    </div>

                    <div id="local-invest-div" class="w-full md:w-1/2 px-2 mt-2">
                        <x-input-label for="local_investment" :value="__('companyprofile.l_invest')" />
                        <x-text-input id="local_investment" value="0" name="local_investment" type="number" min="0" max="100" class="w-full validated_input" required autofocus autocomplete="local_investment" />
                        <x-input-error class="mt-2" :messages="$errors->get('local_investment')" />
                    </div>

                    <div id="foreign-invest-div" class="w-full md:w-1/2 px-2 mt-2">
                        <x-input-label for="foreign_investment" :value="__('companyprofile.f_invest')" />
                        <x-text-input id="foreign_investment" value="0" name="foreign_investment" type="number" min="0" max="100" class="w-full validated_input" required autofocus autocomplete="foreign_investment" />
                        <x-input-error class="mt-2" :messages="$errors->get('foreign_investment')" />
                    </div>

                    <div class="w-full md:w-1/2 px-2 mt-2">
                        <x-input-label for="meeting_number" :value="__('companyprofile.meeting_no')" />
                        <x-text-input id="meeting_number" name="meeting_number" type="text" class="w-full validated_input" required autofocus autocomplete="meeting_number" />
                        <x-input-error class="mt-2" :messages="$errors->get('meeting_number')" />
                    </div>

                    <div class="w-full md:w-1/2 px-2 mt-2">
                        <x-input-label for="meeting_date" :value="__('companyprofile.meeting_date')" />
                        <x-text-input id="meeting_date" name="meeting_date" type="date" class="w-full validated_input" required autofocus autocomplete="meeting_date" />
                        <x-input-error class="mt-2" :messages="$errors->get('meeting_date')" />
                    </div>

                    <div id="remark-div" class="w-full px-2 mt-2">
                        <x-input-label for="remark" :value="__('companyprofile.remark')" />
                        <textarea name="remark" id="remark" class="w-full validated_input mt-1 text-sm block font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm" cols="10" rows="5"></textarea>
                    </div>
                </div>
            </div>
            <!-- Modal footer -->
            <div class="flex mt-4 items-center p-3 space-x-2 border-t rounded-b border-gray-200">
                <button type="button" id="investment-save"
                    class="inline-flex items-center focus:ring-4 focus:outline-none font-medium rounded-md text-sm px-4 py-2 bg-greenprimary hover:bg-green-700 focus:ring-green-800 font-arial text-white">{{__('buttons.save')}}</button>
                <button type="button" id="investment-update"
                    class="inline-flex items-center focus:ring-4 focus:outline-none font-medium rounded-md text-sm px-4 py-2 bg-greenprimary hover:bg-green-700 focus:ring-green-800 font-arial text-white">{{__('buttons.update')}}</button>
                <button type="button" id="investment-close-btn"
                    class="inline-flex items-center focus:ring-4 focus:outline-none font-medium rounded-md text-sm px-4 py-2 bg-red-600 hover:bg-red-700 focus:ring-red-800 font-arial text-white">{{__('buttons.cancel')}}</button>
            </div>
        </form>
    </div>
</div>
