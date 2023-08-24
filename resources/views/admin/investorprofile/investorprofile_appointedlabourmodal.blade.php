<!-- Main modal -->
<div id="admin_appointed_labour_modal" aria-hidden="true"
    class="fixed hidden inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full">
    <div class="relative top-20 mx-auto p-5 border w-11/12 shadow-lg rounded-md bg-white">
        <!-- Modal header -->
        <div class="flex items-start justify-between p-4 border-b rounded-t border-gray-200">
            <h3 class="text-xl font-semibold text-gray-700 font-arial">
                {{__('detail.appointed')}}
            </h3>
            <button type="button" id="admin_appointed_labour_close"
                class="bg-transparent rounded-lg text-sm p-1.5 ml-auto inline-flex items-center hover:bg-gray-300 hover:text-white">
                <svg class="w-5 h-5" fill="gray" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd"
                        d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                        clip-rule="evenodd"></path>
                </svg>
            </button>
        </div>
        <!-- Modal body -->
        <form enctype="multipart/form-data" class="admin_appointed_labour_form" id="admin_appointed_labour_form">
            <div class="m-auto w-11/12">
                <div class="flex flex-wrap -mx-2 mt-2">
                    <div class="w-full mb-4 flex flex-col items-center">
                        <label for="image_info" class="text-gray-700 uppercase font-arial font-semibold text-sm">{{__('detail.image_preview')}}</label>
                        <img id="labour_image" class="w-40 h-40 labour_image rounded-full ring-1 mt-3 ring-gray-300" alt="">
                    </div>

                    {{-- Attachment Area --}}
                    <div class="w-full border-b border-gray-300 p-2 mb-3">
                        <h3 class="text-gray-600 text-md font-arial font-semibold mb-3">Attachment</h3>
                        <div class="w-full flex">
                            <div class="md:w-1/3 mb-4 flex justify-center">
                                <a href="#" id="form_c_attachment_view" class="text-gray-600 border border-[#2112ff] hover:text-white  hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 mr-2 my-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800 font-arial">Form C Attachment View</a>
                            </div>
                            <div class="md:w-1/3 mb-4 flex justify-center foreign_skill_labour">
                                {{-- will work foregin and skill labour choosen  --}}
                                <a href="#" id="labour_card_attachment_view" class="text-gray-600 border border-[#2112ff] hover:text-white hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 mr-2 my-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800 font-arial">Labour Card Attachment View</a>
                            </div>
                            <div class="md:w-1/3 mb-4 flex justify-center foreign_skill_labour">
                                {{-- will work foregin and skill labour choosen  --}}
                                <a href="#" id="mic_attachment_view" class="text-gray-600 border border-[#2112ff] hover:text-white hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 mr-2 my-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800 font-arial">MIC Approved Letter Attachment View</a>
                            </div>
                            <div class="md:w-1/3 mb-4 flex justify-center director_only">
                                {{-- will work director choosen  --}}
                                <a href="#" id="extract_attachment_view" class="text-gray-600 border border-[#2112ff] hover:text-white hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 mr-2 my-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800 font-arial">Extract Form Attachment View</a>
                            </div>
                        </div>
                    </div>

                    <div class="w-full md:w-1/3 px-2 mt-2">
                        <x-input-label for="labourtype_id" :value="__('detail.labourtype')" />
                        <x-text-input name="labourtype_id" type="text" id="appointedlabour_labourtype_id" class="w-full" readonly/>
                    </div>
                    {{-- Form C attach Link --}}
                    <div class="w-full md:w-1/3 px-2 mt-2">
                        <x-input-label for="honorific" :value="__('detail.honorific')" />
                        <x-text-input name="honorific_id" type="text" id="appointedlabour_honorific_id" class="w-full" readonly/>
                    </div>
                    <div class="w-full md:w-1/3 px-2 mt-2">
                        <x-input-label for="name" :value="__('companyprofile.name')" />
                        <x-text-input name="name" type="text" id="appointedlabour_name" class="w-full" readonly/>
                    </div>
                    <div class="w-full md:w-1/3 px-2 mt-2">
                        <x-input-label for="gender" :value="__('detail.gender')" />
                        <x-text-input name="gender" type="text" id="appointedlabour_gender" class="w-full" readonly/>
                    </div>
                    <div class="w-full md:w-1/3 px-2 mt-2">
                        <x-input-label for="rank" :value="__('detail.rank')" />
                        <x-text-input name="rank" type="text" id="appointedlabour_rank" class="w-full" readonly/>
                    </div>
                    <div class="w-full md:w-1/3 px-2 mt-2">
                        <x-input-label for="qualification" :value="__('detail.qualification')" />
                        <x-text-input name="qualification" type="text" id="appointedlabour_qualification" class="w-full" readonly/>
                    </div>
                    <div class="w-full md:w-1/3 px-2 mt-2">
                        <x-input-label for="passport" :value="__('detail.passport')" />
                        <x-text-input name="passport" type="text" id="appointedlabour_passport" class="w-full" readonly/>
                    </div>
                    <div class="w-full md:w-1/3 px-2 mt-2">
                        <x-input-label for="phone" :value="__('companyprofile.ph_no')" />
                        <x-text-input name="phone" type="text" id="appointedlabour_phone" class="w-full" readonly/>
                    </div>
                    <div class="w-full md:w-1/3 px-2 mt-2">
                        <x-input-label for="dateofbirth" :value="__('detail.dateofbirth')" />
                        <x-text-input name="dateofbirth" type="date" id="appointedlabour_dateofbirth" class="w-full" readonly/>
                    </div>
                    <div class="w-full md:w-1/3 px-2 mt-2">
                        <x-input-label for="formcaddress" :value="__('detail.formcaddress')" />
                        <textarea name="formcaddress" type="text" id="appointedlabour_formcaddress" class="mt-1 text-sm block w-full font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm" readonly></textarea>
                    </div>
                    <div class="w-full md:w-1/3 px-2 mt-2">
                        <x-input-label for="permanent_address" :value="__('detail.permanent_address')" />
                        <textarea name="permanent_address" type="text" id="appointedlabour_permanent_address" class="mt-1 text-sm block w-full font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm" readonly></textarea>
                    </div>
                    <div class="w-full md:w-1/3 px-2 mt-2 dependent_only">
                        {{-- will work dependent choosen --}}
                        <x-input-label for="relation" :value="__('detail.relation')" />
                        <textarea name="relation" type="text" id="appointedlabour_relation" class="mt-1 text-sm block w-full font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm" readonly></textarea></textarea>
                    </div>

                    <div class="w-full md:w-1/3 px-2 mt-2 director_only">
                        {{-- will work director choosen  --}}
                        <x-input-label for="meeting_number" :value="__('companyprofile.meeting_no')" />
                        <x-text-input name="meeting_number" type="text" id="appointedlabour_meeting_number" class="w-full" readonly/>
                    </div>
                    <div class="w-full md:w-1/3 px-2 mt-2 director_only">
                        {{-- will work director choosen --}}
                        <x-input-label for="meeting_date" :value="__('companyprofile.meeting_date')" />
                        <x-text-input name="meeting_date" type="date" id="appointedlabour_meeting_date" class="w-full" readonly/>
                    </div>
                </div>
            </div>
            <!-- Modal footer -->
            <div class="flex mt-4 items-center p-6 space-x-2 border-t rounded-b border-gray-200">
                <button type="button" id="appointed_labour_close_btn"
                    class="inline-flex items-center focus:ring-4 focus:outline-none font-medium rounded-md text-sm px-4 py-2 bg-red-600 hover:bg-red-700 focus:ring-red-800 font-arial text-white">{{__('buttons.cancel') }}</button>
            </div>
        </form>
    </div>
</div>
