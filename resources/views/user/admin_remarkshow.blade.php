<div id="remarkinfo_modal" tabindex="-1" class="fixed hidden inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-[2]">
    <div class="relative top-24 mx-auto p-5 w-full max-w-md max-h-full">
        <div class="relative bg-white rounded-lg shadow-l">
            <button type="button" id="remarkinfo_no_icon" class="absolute top-3 right-2.5 bg-transparent hover:bg-gray-200 hover:text-gray-700 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center">
                <svg aria-hidden="true" class="w-5 h-5" fill="gray" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                <span class="sr-only">Close modal</span>
            </button>
            <div class="p-6 remark_div">
                <h2 class="mb-4 text-lg font-arial text-gray-500">{{__('buttons.remark')}}</h2>
                <div class="mt-2" id="remark_message">
                </div>
                <div class="mt-2" id="remark_error">
                </div>
                <h3 class="mb-4 text-sm font-arial text-red-500">{{auth()->user()->profile->admin_remark}}</h3>
                <h3 class="mb-4 text-lg font-arial text-gray-500">{{__('companyprofile.statusInstruction')}}</h3>
                <div class="w-full px-2 mt-2 flex gap-2 items-center mb-4">
                    <x-input-label for="remark_status" :value="__('companyprofile.status')" />
                    <select name="remark_status" id="remark_status" class="p-2 text-sm block w-full font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm" required>
                        <option value="0" @if (auth()->user()->profile->remark_status == '0') selected @endif>Not Yet</option>
                        <option value="1" @if (auth()->user()->profile->remark_status == '1') selected @endif>Finish</option>
                    </select>
                    <x-input-error class="mt-2" :messages="$errors->get('remark_status')" />
                </div>
                <div class="flex justify-center items-center gap-3">
                    <button id="remarkinfo_submit_btn" type="button" class="inline-flex items-center focus:ring-4 focus:outline-none font-medium rounded-md text-sm px-4 py-2 bg-greenprimary hover:bg-green-700 focus:ring-green-800 font-arial text-white">{{__('buttons.submit')}}</button>
                    <button id="remarkinfo_no_btn" type="button" class="inline-flex items-center focus:ring-4 focus:outline-none font-medium rounded-md text-sm px-4 py-2 bg-red-600 hover:bg-red-700 focus:ring-red-800 font-arial text-white">{{__('buttons.cancel')}}</button>
                </div>
            </div>
        </div>
    </div>
</div>
