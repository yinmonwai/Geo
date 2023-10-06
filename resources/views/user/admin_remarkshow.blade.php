<div id="remarkinfo_modal" tabindex="-1" class="fixed hidden inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-[2]">
    <div class="relative top-40 mx-auto p-5 w-full max-w-md max-h-full">
        <div class="relative bg-white rounded-lg shadow-l">
            <button type="button" id="remarkinfo_no_icon" class="absolute top-3 right-2.5 bg-transparent hover:bg-gray-200 hover:text-gray-700 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center">
                <svg aria-hidden="true" class="w-5 h-5" fill="gray" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                <span class="sr-only">Close modal</span>
            </button>
            <div class="p-6">
                <h2 class="mb-4 text-lg font-arial text-gray-500">{{__('buttons.remark')}}</h2>
                <h3 class="mb-5 text-sm font-arial text-red-500">{{auth()->user()->profile->admin_remark}}</h3>
                <button id="remarkinfo_no_btn" type="button" class="text-gray-500 font-arial bg-white hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-gray-200 rounded-lg border border-gray-400 text-sm px-5 py-2.5 hover:text-gray-700 focus:z-10">{{__('buttons.close')}}</button>
            </div>
        </div>
    </div>
</div>
