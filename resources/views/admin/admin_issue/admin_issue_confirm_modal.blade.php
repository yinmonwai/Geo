<div id="issue_confirm_modal" tabindex="-1" class="fixed hidden inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full">
    <div class="relative top-36 mx-auto p-5 w-full max-w-md max-h-full">
        <div class="relative bg-white rounded-lg shadow-l">
            <button type="button" id="issue_noIcon" class="absolute top-3 right-2.5 bg-transparent hover:bg-gray-200 hover:text-gray-700 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center">
                <svg aria-hidden="true" class="w-5 h-5" fill="gray" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                <span class="sr-only">Close modal</span>
            </button>
            <div class="p-6 text-center">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="mx-auto mb-4 text-gray-400 w-14 h-14">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <h3 class="text-lg font-arial text-gray-500" id="confirm_msg" data-submit="{{ __('issue.submit') }}" data-sendback="{{ __('issue.sendback') }}" data-approve="{{__('issue.accept')}}" data-reply="{{__('issue.reply')}}" data-assign="{{__('issue.assign')}}"></h3>
                <div class="flex flex-wrap -mx-2 mb-2">
                    <div class="w-full px-2 mt-1 case_officer_wrapper">
                        <x-input-label for="submit_admin_id" :value="__('buttons.submit')" />
                        <select id="submit_admin_id" name="submit_admin_id" class="mt-1 p-2 text-sm block w-full font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm" required>
                            <option value="">Select a Case Officer</option>
                            @foreach ($submit_officers as $officer)
                                <option value="{{$officer->id}}">{{$officer->name}}</option>
                            @endforeach
                        </select>
                        <p class="text-red-600 m-3" id="error_message_subit_admin_id"></p>
                    </div>
                    <input type="hidden" id="sentback_admin_id" name="sentback_admin_id" value="{{auth()->user()->id}}">
                    <div class="w-full px-2 mt-1">
                        <x-input-label for="ad_remark" :value="__('buttons.remark')" />
                        <textarea name="ad_remark" id="ad_remark" cols="30" rows="10" class="mt-1 text-sm block w-full font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm w-full" required autofocus></textarea>
                    </div>
                </div>
                <button id="issue_yes" type="button" data-condition="" class="text-white font-arial bg-greenprimary hover:bg-green-800 focus:ring-4 focus:outline-none focus:ring-green-300 rounded-lg text-sm inline-flex items-center px-5 py-2.5 text-center mr-2">
                    {{__('reject_approvemodal.confirm')}}
                </button>
                <button id="issue_no" type="button" class="text-gray-500 font-arial bg-white hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-gray-200 rounded-lg border border-gray-400 text-sm px-5 py-2.5 hover:text-gray-700 focus:z-10">{{__('reject_approvemodal.cancel')}}</button>
            </div>
        </div>
    </div>
</div>
