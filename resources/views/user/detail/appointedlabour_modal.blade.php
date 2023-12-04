<!-- Main modal -->
<div id="appointedlabour-modal" aria-hidden="true"
    class="fixed hidden inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full">
    <div class="relative top-20 mx-auto p-5 border w-11/12 shadow-lg rounded-md bg-white">
        <!-- Modal header -->
        <div class="flex items-start justify-between p-4 border-b rounded-t border-gray-200">
            <h3 class="text-xl font-semibold text-gray-700 font-arial">
                {{__('detail.appointed')}}
            </h3>
            <button type="button" id="appointedlabour_close"
                class="bg-transparent rounded-lg text-sm p-1.5 ml-auto inline-flex items-center hover:bg-gray-300 hover:text-white">
                <svg class="w-5 h-5" fill="gray" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd"
                        d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                        clip-rule="evenodd"></path>
                </svg>
            </button>
        </div>
        <!-- Modal body -->
        <form enctype="multipart/form-data" class="appointedlabour_form" id="appointedlabour_form_id">
            <div class="mt-2" id="appointedlabour_message">
            </div>
            <div class="mt-2" id="appointedlabour_error">
            </div>
            <div class="m-auto w-11/12">
                <div class="flex flex-wrap -mx-2 mt-2">
                    <div class="w-full mb-4 flex flex-col items-center">
                        <label for="image_info" class="text-gray-700 uppercase font-arial font-semibold text-sm">{{__('detail.image_preview')}}</label>
                        <img class="w-40 h-40 labour_image rounded-full ring-1 mt-3 ring-gray-300" alt="">
                    </div>
                    <div class="w-full md:w-1/2 px-2 mt-2">
                        <x-input-label for="image" :value="__('detail.image')" />
                        <input accept=".jpg, .jpeg, .png" id="image" name="image" type="file"
                            class="block w-full text-sm border rounded-lg cursor-pointer text-gray-700 font-arial focus:outline-none bg-white border-gray-300 placeholder-gray-900 mt-1"
                            required autofocus/>
                        <x-input-error class="mt-2" :messages="$errors->get('image')" />
                    </div>
                    <div class="w-full md:w-1/2 px-2 mt-2">
                        <x-input-label for="formc" :value="__('detail.formc')" />
                        <div class="flex items-center">
                            <input id="formc" name="formc" type="file"
                                class="block w-full text-sm border rounded-lg cursor-pointer text-gray-700 font-arial focus:outline-none bg-white border-gray-300 placeholder-gray-900 mt-1"
                                required autofocus accept="application/pdf" />
                            <a href="" class="hidden ml-2 bg-[#2112ff] hover:bg-blue-600 text-white px-3 py-2 rounded-full text-sm transition duration-300 ease-in-out" id="formc_attach">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" />
                                </svg>
                            </a>
                        </div>
                        <x-input-error class="mt-2" :messages="$errors->get('formc')" />
                    </div>
                    <div class="w-full md:w-1/3 px-2 mt-2">
                        <input type="hidden" name="appointedlabour_id" id="appointedlabour_id">
                        <x-input-label for="labourtype_id" :value="__('detail.labourtype')" />
                        <select name="labourtype_id" id="appointedlabour_labourtype_id" class="mt-1 p-2 text-sm block w-full font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm" required>
                            <option value="" selected>Select an Option</option>
                            @foreach ($labourtypes as $labourtype)
                                <option value="{{$labourtype?->id}}">{{$labourtype->name}}</option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('labourtype_id')" />
                    </div>
                    <div class="w-full md:w-1/3 px-2 mt-2">
                        <x-input-label for="honorific" :value="__('detail.honorific')" />
                        <select name="honorific_id" id="appointedlabour_honorific_id" class="mt-1 p-2 text-sm block w-full font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm" required>
                            <option value="" selected>Select an Option</option>
                            @foreach ($honorifics as $honorific)
                                <option value="{{$honorific?->id}}">{{$honorific->name}}</option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('honorific_id')" />
                    </div>
                    <div class="w-full md:w-1/3 px-2 mt-2">
                        <x-input-label for="name" :value="__('companyprofile.name')" />
                        <x-text-input name="name" type="text" id="appointedlabour_name" class="w-full validated_input" required autofocus />
                        <x-input-error class="mt-2" :messages="$errors->get('name')" />
                    </div>
                    <div class="w-full md:w-1/3 px-2 mt-2">
                        <x-input-label for="gender" :value="__('detail.gender')" />
                        <select name="gender" id="appointedlabour_gender" class="mt-1 p-2 text-sm block w-full font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm">
                            <option value="" selected>Select</option>
                            <option value="0">Male</option>
                            <option value="1">Female</option>
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('gender')" />
                    </div>
                    <div class="w-full md:w-1/3 px-2 mt-2">
                        <x-input-label for="rank" :value="__('detail.rank')" />
                        <x-text-input name="rank" type="text" id="appointedlabour_rank" class="w-full validated_input" required autofocus />
                        <x-input-error class="mt-2" :messages="$errors->get('rank')" />
                    </div>
                    <div class="w-full md:w-1/3 px-2 mt-2">
                        <x-input-label for="qualification" :value="__('detail.qualification')" />
                        <x-text-input name="qualification" type="text" id="appointedlabour_qualification" class="w-full validated_input" required autofocus />
                        <x-input-error class="mt-2" :messages="$errors->get('qualification')" />
                    </div>
                    <div class="w-full md:w-1/3 px-2 mt-2">
                        <x-input-label for="passport" :value="__('detail.passport')" />
                        <x-text-input name="passport" type="text" id="appointedlabour_passport" class="w-full validated_input" required autofocus />
                        <x-input-error class="mt-2" :messages="$errors->get('passport')" />
                    </div>
                    <div class="w-full md:w-1/3 px-2 mt-2">
                        <x-input-label for="phone" :value="__('companyprofile.ph_no')" />
                        <x-text-input name="phone" type="text" id="appointedlabour_phone" class="w-full validated_input" required autofocus />
                        <x-input-error class="mt-2" :messages="$errors->get('phone')" />
                    </div>
                    <div class="w-full md:w-1/3 px-2 mt-2">
                        <x-input-label for="dateofbirth" :value="__('detail.dateofbirth')" />
                        <x-text-input name="dateofbirth" type="date" id="appointedlabour_dateofbirth" class="w-full validated_input" required autofocus />
                        <x-input-error class="mt-2" :messages="$errors->get('dateofbirth')" />
                    </div>
                    <div class="w-full md:w-1/3 px-2 mt-2">
                        <x-input-label for="formcaddress" :value="__('detail.formcaddress')" />
                        <textarea name="formcaddress" type="text" id="appointedlabour_formcaddress" class="mt-1 text-sm block w-full font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm" required autofocus></textarea>
                        <x-input-error class="mt-2" :messages="$errors->get('formcaddress')" />
                    </div>
                    <div class="w-full md:w-1/3 px-2 mt-2">
                        <x-input-label for="permanent_address" :value="__('detail.permanent_address')" />
                        <textarea name="permanent_address" type="text" id="appointedlabour_permanent_address" class="mt-1 text-sm block w-full font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm" required autofocus></textarea>
                        <x-input-error class="mt-2" :messages="$errors->get('permanent_address')" />
                    </div>
                    <div class="w-full md:w-1/3 px-2 mt-2 dependent_only hidden">
                        <x-input-label for="relation" :value="__('detail.relation')" />
                        <textarea name="relation" type="text" id="appointedlabour_relation" class="mt-1 text-sm block w-full font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm" required autofocus></textarea>
                        <x-input-error class="mt-2" :messages="$errors->get('relation')" />
                    </div>
                    <div class="w-full md:w-1/3 px-2 mt-2 foreigntech_only hidden">
                        <x-input-label for="mic_approve_letter" :value="__('detail.mic_approve_letter')" />
                        <div class="flex items-center">
                            <input id="mic_approve_letter" name="mic_approve_letter" type="file"
                                class="block w-full text-sm border rounded-lg cursor-pointer text-gray-700 font-arial focus:outline-none bg-white border-gray-300 placeholder-gray-900 mt-1"
                                required autofocus accept="application/pdf" />
                            <a href="" id="mic_approve_letter_attach" class="hidden ml-2 bg-[#2112ff] hover:bg-blue-600 text-white px-3 py-2 rounded-full text-sm transition duration-300 ease-in-out">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" />
                                </svg>
                            </a>
                        </div>
                        <x-input-error class="mt-2" :messages="$errors->get('mic_approve_letter')" />
                    </div>
                    <div class="w-full md:w-1/3 px-2 mt-2 director_only hidden">
                        <x-input-label for="extract_form" :value="__('detail.extract_form')" />
                        <div class="flex items-center">
                            <input id="extract_form" name="extract_form" type="file"
                                class="block w-full text-sm border rounded-lg cursor-pointer text-gray-700 font-arial focus:outline-none bg-white border-gray-300 placeholder-gray-900 mt-1"
                                required autofocus accept="application/pdf" />
                            <a href="" id="extract_form_attach" class="hidden ml-2 bg-[#2112ff] hover:bg-blue-600 text-white px-3 py-2 rounded-full text-sm transition duration-300 ease-in-out">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" />
                                </svg>
                            </a>
                        </div>
                        <x-input-error class="mt-2" :messages="$errors->get('extract_form')" />
                    </div>
                    <div class="w-full md:w-1/3 px-2 mt-2 foreigntech_director hidden">
                        <x-input-label for="labour_card" :value="__('detail.labourcard')" />
                        <div class="flex items-center">
                            <input id="labour_card" name="labour_card" type="file"
                                class="block w-full text-sm border rounded-lg cursor-pointer text-gray-700 font-arial focus:outline-none bg-white border-gray-300 placeholder-gray-900 mt-1"
                                required autofocus accept="application/pdf" />
                            <a href="" class="hidden ml-2 bg-[#2112ff] hover:bg-blue-600 text-white px-3 py-2 rounded-full text-sm transition duration-300 ease-in-out" id="labour_card_attach">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" />
                                </svg>
                            </a>
                        </div>
                        <x-input-error class="mt-2" :messages="$errors->get('labour_card')" />
                    </div>
                    <div class="w-full md:w-1/3 px-2 mt-2 director_only hidden">
                        <x-input-label for="meeting_number" :value="__('companyprofile.meeting_no')" />
                        <span class="text-red-600 text-xs">({{ __('alerts.eg') }})</span>
                        <x-text-input name="meeting_number" type="text" id="appointedlabour_meeting_number" class="w-full validated_input" required autofocus />
                        <x-input-error class="mt-2" :messages="$errors->get('meeting_number')" />
                    </div>
                    <div class="w-full md:w-1/3 px-2 mt-2 director_only hidden">
                        <x-input-label for="meeting_date" :value="__('companyprofile.meeting_date')" />
                        <x-text-input name="meeting_date" type="date" id="appointedlabour_meeting_date" class="w-full validated_input" required autofocus />
                        <x-input-error class="mt-2" :messages="$errors->get('meeting_date')" />
                    </div>
                </div>
            </div>
            <!-- Modal footer -->
            <div class="flex mt-4 items-center p-6 space-x-2 border-t rounded-b border-gray-200">
                <button type="button" id="appointedlabour_save"
                    class="hidden inline-flex items-center focus:ring-4 focus:outline-none font-medium rounded-md text-sm px-4 py-2 bg-greenprimary hover:bg-green-700 focus:ring-green-800 font-arial text-white">{{__('buttons.save') }}</button>
                <button type="button" id="appointedlabour_update"
                class="hidden inline-flex items-center focus:ring-4 focus:outline-none font-medium rounded-md text-sm px-4 py-2 bg-greenprimary hover:bg-green-700 focus:ring-green-800 font-arial text-white">{{__('buttons.update')}}</button>
                <button type="button" id="appointedlabour-close-btn"
                    class="inline-flex items-center focus:ring-4 focus:outline-none font-medium rounded-md text-sm px-4 py-2 bg-red-600 hover:bg-red-700 focus:ring-red-800 font-arial text-white">{{__('buttons.cancel') }}</button>
            </div>
        </form>
    </div>
</div>
