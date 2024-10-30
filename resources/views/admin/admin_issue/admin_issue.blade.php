<x-app-layout>
    <x-slot name="header">
        <div>
            @vite('resources/js/admin/admin_issue/admin_issue.js')
        </div>
        <div class="mt-2" id="issue_message">
        </div>
        <div class="mt-2" id="issue_error">
        </div>
    </x-slot>

    <div class="">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="p-4 sm:p-4 bg-white shadow sm:rounded-lg border-2 border-neutral-300">
                <div class="p-6">
                    <section>
                        <header>
                            <h2 class="text-lg font-semibold text-gray-700 mb-1 font-arial">
                                {{ __('issue.issue_data') }}
                            </h2>
                            <p class="mb-4 font-semibold font-arial text-sm text-greenprimary">
                                {{ __('issue.c_issue') }}
                            </p>
                        </header>
                        <div class="relative w-full">
                            <form id="admin_issue_filter_form">
                                <input type="hidden" value="{{auth()->user()->admin_type_id}}" id="admin_type_id" />
                                <div class="flex flex-row items-center gap-3">
                                    <div class="w-1/4 mb-2">
                                        <input type="search" name="admin_issue_SearchInput" id="admin_issue_SearchInput" class="validated_input block p-2.5 w-full font-arial z-20 text-sm rounded-lg border bg-white border-gray-300 placeholder-gray-900 text-gray-700 focus:border-greenprimary" placeholder="{{__('buttons.search')}}">
                                    </div>
                                    <div class="w-1/4 mb-2 hidden" id="assign_choice_div">
                                        <select id="assign_choice" name="assign_choice" class="w-11/12 block p-2 font-arial z-20 text-sm rounded-lg border bg-white border-gray-300 placeholder-gray-400 text-gray-700 focus:border-greenprimary">
                                            <option value="0" selected>Assign By</option>
                                            <option value="1">Assign To</option>
                                        </select>
                                    </div>
                                    <div class="w-1/4 mb-2 hidden" id="submit_choice_div">
                                        <select id="submit_choice" name="submit_choice" class="w-11/12 block p-2 font-arial z-20 text-sm rounded-lg border bg-white border-gray-300 placeholder-gray-400 text-gray-700 focus:border-greenprimary">
                                            <option value="0" selected>Submit By</option>
                                            <option value="1">Submit To</option>
                                        </select>
                                    </div>
                                    <div class="w-1/4 mb-2 hidden" id="sentback_choice_div">
                                        <select id="sentback_choice" name="sentback_choice" class="w-11/12 block p-2 font-arial z-20 text-sm rounded-lg border bg-white border-gray-300 placeholder-gray-400 text-gray-700 focus:border-greenprimary">
                                            <option value="0" selected>SendBack By</option>
                                            <option value="1">SendBack To</option>
                                        </select>
                                    </div>
                                </div>
                                <ul class="items-center w-full text-sm font-arial text-gray-900 bg-white border border-gray-200 rounded-lg sm:flex">
                                    <li class="w-full border-b border-gray-200 sm:border-b-0 sm:border-r">
                                        <div class="flex items-center ps-3">
                                            <input id="all" type="radio" name="issue_condition" value="all" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 focus:ring-2">
                                            <label for="all" class="w-full py-2 ms-2 text-sm font-arial text-gray-900 flex items-center">
                                                <span>{{__('issue.all')}}</span>
                                                <span id="all_count" class="bg-blue-100 text-blue-800 text-xs font-medium px-2 py-1 rounded-full ml-2">{{$all_issues}}</span>
                                            </label>
                                        </div>
                                    </li>
                                    <li class="w-full border-b border-gray-200 sm:border-b-0 sm:border-r">
                                        <div class="flex items-center ps-3">
                                            <input id="inprocess" type="radio" name="issue_condition" value="inprocess" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 focus:ring-2">
                                            <label for="inprocess" class="w-full py-2 ms-2 text-sm font-arial text-gray-900 flex items-center">
                                                <span>{{__('issue.applied')}}</span>
                                                <span id="inprocess_count" class="bg-blue-100 text-blue-800 text-xs font-medium px-2 py-1 rounded-full ml-2">{{$inprocess_issues}}</span>
                                            </label>
                                        </div>
                                    </li>
                                    <li class="w-full border-b border-gray-200 sm:border-b-0 sm:border-r">
                                        <div class="flex items-center ps-3">
                                            <input id="assign" type="radio" name="issue_condition" value="assign" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 focus:ring-2">
                                            <label for="assign" class="w-full py-2 ms-2 text-sm font-arial text-gray-900 flex items-center">
                                                <span>{{__('buttons.assign')}}</span>
                                                <span id="assign_count" class="bg-blue-100 text-blue-800 text-xs font-medium px-2 py-1 rounded-full ml-2">{{$assign_issues}}</span>
                                            </label>
                                        </div>
                                    </li>
                                    <li class="w-full border-b border-gray-200 sm:border-b-0 sm:border-r">
                                        <div class="flex items-center ps-3">
                                            <input id="submit" type="radio" name="issue_condition" value="submit" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 focus:ring-2">
                                            <label for="submit" class="w-full py-2 ms-2 text-sm font-arial text-gray-900 flex items-center">
                                                <span>{{__('issue.submitted')}}</span>
                                                <span id="submit_count" class="bg-blue-100 text-blue-800 text-xs font-medium px-2 py-1 rounded-full ml-2">{{$submitted_issues}}</span>
                                            </label>
                                        </div>
                                    </li>
                                    <li class="w-full border-b border-gray-200 sm:border-b-0 sm:border-r">
                                        <div class="flex items-center ps-3">
                                            <input id="sendback" type="radio" name="issue_condition" value="sendback" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 focus:ring-2">
                                            <label for="sendback" class="w-full py-2 ms-2 text-sm font-arial text-gray-900 flex items-center">
                                                <span>{{__('issue.sentback')}}</span>
                                                <span id="sendback_count" class="bg-blue-100 text-blue-800 text-xs font-medium px-2 py-1 rounded-full ml-2">{{$sentback_issues}}</span>
                                            </label>
                                        </div>
                                    </li>
                                    <li class="w-full border-b border-gray-200 sm:border-b-0 sm:border-r">
                                        <div class="flex items-center ps-3">
                                            <input id="approve" type="radio" name="issue_condition" value="approve" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 focus:ring-2">
                                            <label for="approve" class="w-full py-2 ms-2 text-sm font-arial text-gray-900 flex items-center">
                                                <span>{{__('issue.appr')}}</span>
                                                <span id="approve_count" class="bg-blue-100 text-blue-800 text-xs font-medium px-2 py-1 rounded-full ml-2">{{$approve_issues}}</span>
                                            </label>
                                        </div>
                                    </li>
                                    <li class="w-full border-b border-gray-200 sm:border-b-0 sm:border-r">
                                        <div class="flex items-center ps-3">
                                            <input id="delete" type="radio" name="issue_condition" value="delete" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 focus:ring-2">
                                            <label for="delete" class="w-full py-2 ms-2 text-sm font-arial text-gray-900 flex items-center">
                                                <span>{{__('issue.del')}}</span>
                                                <span id="delete_count" class="bg-blue-100 text-blue-800 text-xs font-medium px-2 py-1 rounded-full ml-2">{{$delete_issues}}</span>
                                            </label>
                                        </div>
                                    </li>
                                    <li class="w-full border-b border-gray-200 sm:border-b-0 sm:border-r">
                                        <div class="flex items-center ps-3">
                                            <input id="reply" type="radio" name="issue_condition" value="reply" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 focus:ring-2">
                                            <label for="reply" class="w-full py-2 ms-2 text-sm font-arial text-gray-900 flex items-center">
                                                <span>{{__('issue.Reply')}}</span>
                                                <span id="reply_count" class="bg-blue-100 text-blue-800 text-xs font-medium px-2 py-1 rounded-full ml-2">{{$reply_issues}}</span>
                                            </label>
                                        </div>
                                    </li>
                                    <li class="w-full">
                                        <div class="flex items-center ps-3">
                                            <input id="reapply" type="radio" name="issue_condition" value="reapply" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 focus:ring-2">
                                            <label for="reapply" class="w-full py-2 ms-2 text-sm font-arial text-gray-900 flex items-center">
                                                <span>{{__('issue.Reapply')}}</span>
                                                <span id="reapply_count" class="bg-blue-100 text-blue-800 text-xs font-medium px-2 py-1 rounded-full ml-2">{{$reapply_issues}}</span>
                                            </label>
                                        </div>
                                    </li>
                                </ul>
                            </form>
                        </div>
                        @include('admin.admin_issue.admin_issue_table')
                        @push('adminmodal')
                            @include('admin.admin_issue.admin_issue_modal')
                            @include('admin.admin_issue.admin_issue_confirm_modal')
                            @include('admin.admin_issue.admin_assign_issue_confirm_modal', [
                                'case_officers' => $case_officers,
                            ])
                            @include('rejectmodal.issue_reject', [
                                'message' => __('reject_approvemodal.dash_del'),
                            ])
                        @endpush
                    </section>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
