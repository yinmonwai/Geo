<!-- Main modal -->
<div id="issue_modal" aria-hidden="true"
    class="fixed hidden inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full">
    <div class="relative top-20 mx-auto p-5 border w-1/2 shadow-lg rounded-md bg-white">
        <!-- Modal header -->
        <div class="flex items-start justify-between p-4 border-b rounded-t border-gray-200">
            <h3 class="text-xl font-semibold text-gray-700 font-arial">
                {{__('issue.issue_data')}}
            </h3>
            <button type="button" id="issue_close"
                class="bg-transparent rounded-lg text-sm p-1.5 ml-auto inline-flex items-center hover:bg-gray-300 hover:text-white">
                <svg class="w-5 h-5" fill="gray" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd"
                        d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                        clip-rule="evenodd"></path>
                </svg>
            </button>
        </div>
        <div id="radio-tab">
            <ul class="items-center w-full text-sm font-medium text-gray-900 bg-white border border-gray-200 rounded-lg sm:flex mt-2">
                <li class="w-full border-b border-gray-200 sm:border-b-0 sm:border-r">
                    <div class="flex items-center ps-3">
                        <input checked id="radio_issue_data" type="radio" value="" name="radio_issue_tab" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 focus:ring-2">
                        <label for="radio_issue_data" class="w-full py-3 ms-2 text-sm font-arial text-gray-600 font-semibold">{{__('issue.data')}} </label>
                    </div>
                </li>
                <li class="w-full">
                    <div class="flex items-center ps-3">
                        <input id="radio_issue_remark" type="radio" value="" name="radio_issue_tab" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 focus:ring-2">
                        <label for="radio_issue_remark" class="w-full py-3 ms-2 text-sm font-arial text-gray-600 font-semibold">{{__('issue.remark')}}</label>
                    </div>
                </li>
            </ul>
        </div>
        <!-- Modal body -->
        <form enctype="multipart/form-data" class="issue_form" id="issue_form_id">
            <div class="mt-2" id="issue_message">
            </div>
            <div class="mt-2" id="issue_error">
            </div>
            <div class="m-auto w-3/4">
                <div class="flex flex-wrap -mx-2 mt-2" id="issue_data">
                    <input type="hidden" name="issue_id" id="issue_id">
                    {{-- <div class="w-full px-2 mt-2">
                        <x-input-label for="subject" :value="__('issue.subject')" />
                        <x-text-input name="subject" type="text" id="issue_subject" class="w-full validated_input" required autofocus />
                        <x-input-error class="mt-2" :messages="$errors->get('subject')" />
                    </div> --}}
                    <div class="w-full px-2 mt-2">
                        <x-input-label for="issue" :value="__('issue.issue')" />
                        <textarea name="issue" id="issue" cols="30" rows="10" class="mt-1 text-sm block w-full font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm w-full" required autofocus></textarea>
                        <x-input-error class="mt-2" :messages="$errors->get('issue')" />
                    </div>
                    <div class="w-full px-2 mt-2">
                        <x-input-label for="presented_letter" :value="__('issue.presented_letter')" />
                        <div class="flex items-center">
                            <input id="presented_letter" name="presented_letter" type="file" accept="application/pdf"
                                class="block w-full attaches text-sm border rounded-lg cursor-pointer text-gray-700 font-arial focus:outline-none bg-white border-gray-300 placeholder-gray-900 mt-1"
                                required autofocus/>
                            <a href="" id="presented_letter_attach" target="_blank" class="hidden ml-2 bg-[#2112ff] hover:bg-blue-600 text-white px-3 py-2 rounded-full text-sm transition duration-300 ease-in-out">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" />
                                </svg>
                            </a>
                            <button type="button" id="presented_letter_attach_del" class="hidden ml-2 bg-[#e72020] hover:bg-red-700 text-white px-3 py-2 rounded-full text-sm transition duration-300 ease-in-out">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-6">
                                    <path d="M3.375 3C2.339 3 1.5 3.84 1.5 4.875v.75c0 1.036.84 1.875 1.875 1.875h17.25c1.035 0 1.875-.84 1.875-1.875v-.75C22.5 3.839 21.66 3 20.625 3H3.375Z" />
                                    <path fill-rule="evenodd" d="m3.087 9 .54 9.176A3 3 0 0 0 6.62 21h10.757a3 3 0 0 0 2.995-2.824L20.913 9H3.087Zm6.133 2.845a.75.75 0 0 1 1.06 0l1.72 1.72 1.72-1.72a.75.75 0 1 1 1.06 1.06l-1.72 1.72 1.72 1.72a.75.75 0 1 1-1.06 1.06L12 15.685l-1.72 1.72a.75.75 0 1 1-1.06-1.06l1.72-1.72-1.72-1.72a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
                                </svg>
                            </button>
                            <p class="font-arial text-sm text-red-600 mt-1 hidden" id="presented_no_attach">{{__('issue.no_attach')}}</p>
                        </div>
                        <x-input-error class="mt-2" :messages="$errors->get('presented_letter')" />
                    </div>
                    <div class="w-full px-2 mt-2">
                        <x-input-label for="representative_letter" :value="__('issue.representative_letter')" />
                        <div class="flex items-center">
                            <input id="representative_letter" name="representative_letter" type="file" accept="application/pdf"
                                class="block w-full attaches text-sm border rounded-lg cursor-pointer text-gray-700 font-arial focus:outline-none bg-white border-gray-300 placeholder-gray-900 mt-1"
                                required autofocus/>
                            <a href="" id="representative_letter_attach" target="_blank" class="hidden ml-2 bg-[#2112ff] hover:bg-blue-600 text-white px-3 py-2 rounded-full text-sm transition duration-300 ease-in-out">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" />
                                </svg>
                            </a>
                            <button type="button" id="representative_letter_attach_del" class="hidden ml-2 bg-[#e72020] hover:bg-red-700 text-white px-3 py-2 rounded-full text-sm transition duration-300 ease-in-out">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-6">
                                    <path d="M3.375 3C2.339 3 1.5 3.84 1.5 4.875v.75c0 1.036.84 1.875 1.875 1.875h17.25c1.035 0 1.875-.84 1.875-1.875v-.75C22.5 3.839 21.66 3 20.625 3H3.375Z" />
                                    <path fill-rule="evenodd" d="m3.087 9 .54 9.176A3 3 0 0 0 6.62 21h10.757a3 3 0 0 0 2.995-2.824L20.913 9H3.087Zm6.133 2.845a.75.75 0 0 1 1.06 0l1.72 1.72 1.72-1.72a.75.75 0 1 1 1.06 1.06l-1.72 1.72 1.72 1.72a.75.75 0 1 1-1.06 1.06L12 15.685l-1.72 1.72a.75.75 0 1 1-1.06-1.06l1.72-1.72-1.72-1.72a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
                                </svg>
                            </button>
                            <p class="font-arial text-sm text-red-600 mt-1 hidden" id="representative_no_attach">{{__('issue.no_attach')}}</p>
                        </div>
                        <x-input-error class="mt-2" :messages="$errors->get('representative_letter')" />
                    </div>
                    <div class="w-full px-2 mt-2">
                        <x-input-label for="bod_resolution" :value="__('issue.bod_resolution')" />
                        <div class="flex items-center">
                            <input id="bod_resolution" name="bod_resolution" type="file" accept="application/pdf"
                                class="block w-full attaches text-sm border rounded-lg cursor-pointer text-gray-700 font-arial focus:outline-none bg-white border-gray-300 placeholder-gray-900 mt-1"
                                required autofocus/>
                            <a href="" id="bod_resolution_attach" target="_blank" class="hidden ml-2 bg-[#2112ff] hover:bg-blue-600 text-white px-3 py-2 rounded-full text-sm transition duration-300 ease-in-out">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" />
                                </svg>
                            </a>
                            <button type="button" id="bod_resolution_attach_del" class="hidden ml-2 bg-[#e72020] hover:bg-red-700 text-white px-3 py-2 rounded-full text-sm transition duration-300 ease-in-out">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-6">
                                    <path d="M3.375 3C2.339 3 1.5 3.84 1.5 4.875v.75c0 1.036.84 1.875 1.875 1.875h17.25c1.035 0 1.875-.84 1.875-1.875v-.75C22.5 3.839 21.66 3 20.625 3H3.375Z" />
                                    <path fill-rule="evenodd" d="m3.087 9 .54 9.176A3 3 0 0 0 6.62 21h10.757a3 3 0 0 0 2.995-2.824L20.913 9H3.087Zm6.133 2.845a.75.75 0 0 1 1.06 0l1.72 1.72 1.72-1.72a.75.75 0 1 1 1.06 1.06l-1.72 1.72 1.72 1.72a.75.75 0 1 1-1.06 1.06L12 15.685l-1.72 1.72a.75.75 0 1 1-1.06-1.06l1.72-1.72-1.72-1.72a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
                                </svg>
                            </button>
                            <p class="font-arial text-sm text-red-600 mt-1 hidden" id="bod_no_attach">{{__('issue.no_attach')}}</p>
                        </div>
                        <x-input-error class="mt-2" :messages="$errors->get('bod_resolution')" />
                    </div>
                    <div class="w-full px-2 mt-2">
                        <x-input-label for="cover_letter" :value="__('issue.cover_letter')" />
                        <div class="flex items-center">
                            <input id="cover_letter" name="cover_letter" type="file" accept="application/pdf"
                                class="block w-full attaches text-sm border rounded-lg cursor-pointer text-gray-700 font-arial focus:outline-none bg-white border-gray-300 placeholder-gray-900 mt-1"
                                required autofocus/>
                            <a href="" id="cover_letter_attach" target="_blank" class="hidden ml-2 bg-[#2112ff] hover:bg-blue-600 text-white px-3 py-2 rounded-full text-sm transition duration-300 ease-in-out">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" />
                                </svg>
                            </a>
                            <button type="button" id="cover_letter_attach_del" class="hidden ml-2 bg-[#e72020] hover:bg-red-700 text-white px-3 py-2 rounded-full text-sm transition duration-300 ease-in-out">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-6">
                                    <path d="M3.375 3C2.339 3 1.5 3.84 1.5 4.875v.75c0 1.036.84 1.875 1.875 1.875h17.25c1.035 0 1.875-.84 1.875-1.875v-.75C22.5 3.839 21.66 3 20.625 3H3.375Z" />
                                    <path fill-rule="evenodd" d="m3.087 9 .54 9.176A3 3 0 0 0 6.62 21h10.757a3 3 0 0 0 2.995-2.824L20.913 9H3.087Zm6.133 2.845a.75.75 0 0 1 1.06 0l1.72 1.72 1.72-1.72a.75.75 0 1 1 1.06 1.06l-1.72 1.72 1.72 1.72a.75.75 0 1 1-1.06 1.06L12 15.685l-1.72 1.72a.75.75 0 1 1-1.06-1.06l1.72-1.72-1.72-1.72a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
                                </svg>
                            </button>
                            <p class="font-arial text-sm text-red-600 mt-1 hidden" id="cover_letter_no_attach">{{__('issue.no_attach')}}</p>
                        </div>
                        <x-input-error class="mt-2" :messages="$errors->get('cover_letter')" />
                    </div>
                    <div class="w-full px-2 mt-2">
                        <x-input-label for="transfer_share_business" :value="__('issue.transfer_share_business')" />
                        <div class="flex items-center">
                            <input id="transfer_share_business" name="transfer_share_business" type="file" accept="application/pdf"
                                class="block w-full attaches text-sm border rounded-lg cursor-pointer text-gray-700 font-arial focus:outline-none bg-white border-gray-300 placeholder-gray-900 mt-1"
                                required autofocus/>
                            <a href="" id="transfer_share_business_attach" target="_blank" class="hidden ml-2 bg-[#2112ff] hover:bg-blue-600 text-white px-3 py-2 rounded-full text-sm transition duration-300 ease-in-out">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" />
                                </svg>
                            </a>
                            <button type="button" id="transfer_share_business_attach_del" class="hidden ml-2 bg-[#e72020] hover:bg-red-700 text-white px-3 py-2 rounded-full text-sm transition duration-300 ease-in-out">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-6">
                                    <path d="M3.375 3C2.339 3 1.5 3.84 1.5 4.875v.75c0 1.036.84 1.875 1.875 1.875h17.25c1.035 0 1.875-.84 1.875-1.875v-.75C22.5 3.839 21.66 3 20.625 3H3.375Z" />
                                    <path fill-rule="evenodd" d="m3.087 9 .54 9.176A3 3 0 0 0 6.62 21h10.757a3 3 0 0 0 2.995-2.824L20.913 9H3.087Zm6.133 2.845a.75.75 0 0 1 1.06 0l1.72 1.72 1.72-1.72a.75.75 0 1 1 1.06 1.06l-1.72 1.72 1.72 1.72a.75.75 0 1 1-1.06 1.06L12 15.685l-1.72 1.72a.75.75 0 1 1-1.06-1.06l1.72-1.72-1.72-1.72a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
                                </svg>
                            </button>
                            <p class="font-arial text-sm text-red-600 mt-1 hidden" id="transfer_share_business_no_attach">{{__('issue.no_attach')}}</p>
                        </div>
                        <x-input-error class="mt-2" :messages="$errors->get('transfer_share_business')" />
                    </div>
                    <div class="w-full px-2 mt-2">
                        <x-input-label for="other_attachments" :value="__('issue.other_issue_attachments')" />
                        <div class="flex items-center">
                            <input id="other_attachments" name="other_attachments" type="file" accept="application/pdf"
                                class="block w-full attaches text-sm border rounded-lg cursor-pointer text-gray-700 font-arial focus:outline-none bg-white border-gray-300 placeholder-gray-900 mt-1"
                                required autofocus/>
                            <a href="" id="other_attachments_attach" target="_blank" class="hidden ml-2 bg-[#2112ff] hover:bg-blue-600 text-white px-3 py-2 rounded-full text-sm transition duration-300 ease-in-out">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" />
                                </svg>
                            </a>
                            <button type="button" id="other_attachments_attach_del" class="hidden ml-2 bg-[#e72020] hover:bg-red-700 text-white px-3 py-2 rounded-full text-sm transition duration-300 ease-in-out">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-6">
                                    <path d="M3.375 3C2.339 3 1.5 3.84 1.5 4.875v.75c0 1.036.84 1.875 1.875 1.875h17.25c1.035 0 1.875-.84 1.875-1.875v-.75C22.5 3.839 21.66 3 20.625 3H3.375Z" />
                                    <path fill-rule="evenodd" d="m3.087 9 .54 9.176A3 3 0 0 0 6.62 21h10.757a3 3 0 0 0 2.995-2.824L20.913 9H3.087Zm6.133 2.845a.75.75 0 0 1 1.06 0l1.72 1.72 1.72-1.72a.75.75 0 1 1 1.06 1.06l-1.72 1.72 1.72 1.72a.75.75 0 1 1-1.06 1.06L12 15.685l-1.72 1.72a.75.75 0 1 1-1.06-1.06l1.72-1.72-1.72-1.72a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
                                </svg>
                            </button>
                            <p class="font-arial text-sm text-red-600 mt-1 hidden" id="other_attachments_no_attach">{{__('issue.no_attach')}}</p>
                        </div>
                        <x-input-error class="mt-2" :messages="$errors->get('other_attachments')" />
                    </div>
                </div>
                {{-- Modal Body Remark --}}
                <div id="remark_body" data-name="{{ __('companyprofile.name') }}" data-status="{{__('companyprofile.status')}}" data-remark="{{__('issue.remark')}}" data-created_at="{{__('issue.created_at')}}" class="hidden">
                </div>
            </div>
            <!-- Modal footer -->
            <div class="flex mt-4 items-center p-6 space-x-2 border-t rounded-b border-gray-200">
                <button type="button" id="issue_save"
                    class="hidden inline-flex items-center focus:ring-4 focus:outline-none font-medium rounded-md text-sm px-4 py-2 bg-greenprimary hover:bg-green-700 focus:ring-green-800 font-arial text-white">{{__('buttons.submit') }}</button>
                <button type="button" id="issue_update" data-condition=""
                    class="hidden inline-flex items-center focus:ring-4 focus:outline-none font-medium rounded-md text-sm px-4 py-2 bg-greenprimary hover:bg-green-700 focus:ring-green-800 font-arial text-white">{{__('buttons.update')}}</button>
                <button type="button" id="issue_delete"
                    class="hidden inline-flex items-center focus:ring-4 focus:outline-none font-medium rounded-md text-sm px-4 py-2 bg-blue-600 hover:bg-blue-700 focus:ring-blue-800 font-arial text-white">{{__('buttons.del')}}</button>
                <button type="button" id="issue_close_btn"
                    class="inline-flex items-center focus:ring-4 focus:outline-none font-medium rounded-md text-sm px-4 py-2 bg-red-600 hover:bg-red-700 focus:ring-red-800 font-arial text-white">{{__('buttons.cancel') }}</button>
            </div>
        </form>
    </div>
</div>
