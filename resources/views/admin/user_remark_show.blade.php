<div id="user_remarkinfo_modal" tabindex="-1" class="fixed hidden inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-[1001]">
    <div class="relative top-24 mx-auto p-5 w-full max-w-md max-h-full">
        <div class="relative bg-white rounded-lg shadow-l">
            <button type="button" id="user_remarkinfo_no_icon" class="absolute top-3 right-2.5 bg-transparent hover:bg-gray-200 hover:text-gray-700 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center">
                <svg aria-hidden="true" class="w-5 h-5" fill="gray" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                <span class="sr-only">Close modal</span>
            </button>
            <div class="p-6">
                <div class="relative w-72">
                    <form>
                        <input type="search" name="user_remark_search" id="user_remark_search_input" class="validated_input block p-2.5 w-full font-arial z-20 text-sm rounded-lg border bg-white border-gray-300 placeholder-gray-900 text-gray-700 focus:border-greenprimary" placeholder="{{__('buttons.search')}}">
                        <button type="submit" id="user_remark_search" class="absolute top-0 right-0 p-2.5 text-sm font-medium text-white rounded-r-lg border focus:ring-1 focus:outline-none bg-greenprimary hover:bg-green-700 focus:ring-green-700">
                            <svg aria-hidden="true" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            <span class="sr-only">Search</span>
                        </button>
                    </form>
                </div>
                @include('admin.user_remark_show_table')
                <div class="flex items-center mt-2">
                    <button id="user_remarkinfo_no_btn" type="button" class="inline-flex items-center focus:ring-4 focus:outline-none font-medium rounded-md text-sm px-4 py-2 bg-red-600 hover:bg-red-700 focus:ring-red-800 font-arial text-white">{{__('buttons.cancel')}}</button>
                </div>
            </div>
        </div>
    </div>
</div>
