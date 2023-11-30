<x-app-layout>
    <x-slot name="header">
        <div>
            @vite('resources/js/user/issue/issue.js')
        </div>
        @if (session('message'))
            <div id="issue-msg" class="flex p-4 rounded-lg bg-green-50 text-green-800" role="alert">
                <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                <span class="sr-only">Info</span>
                <div class="ml-3 text-sm font-arial">
                    {{session('message')}}
                </div>
                <button type="button" id="issue-close" class="ml-auto -mx-1.5 -my-1.5 rounded-lg focus:ring-2 p-1.5 inline-flex h-8 w-8 bg-green-50 text-green-500 hover:bg-green-200" data-dismiss-target="#detail-msg" aria-label="Close">
                    <span class="sr-only">Close</span>
                    <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                </button>
            </div>
        @endif
    </x-slot>
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg border-2 border-neutral-300">
            <div class="p-6 text-gray-100">
                <section>
                    <header>
                        <h2 class="text-lg font-semibold font-arial text-gray-700 mb-1">
                            {{ __('issue.issue_data') }}
                        </h2>
                        <p class="mb-4 font-arial font-semibold text-sm text-greenprimary">
                            {{ __("issue.f_issue_data") }}
                        </p>
                    </header>
                    <div class="relative w-full">
                        <form id="issue_filter_form" class="flex flex-row items-center gap-3 w-full">
                            <div class="w-1/4">
                                <input type="search" name="issue_input" id="issue_input" class="validated_input block p-2.5 w-full font-arial z-20 text-sm rounded-lg border bg-white border-gray-300 placeholder-gray-900 text-gray-700 focus:border-greenprimary" placeholder="{{__('buttons.search')}}">
                            </div>
                            <ul class="items-center w-3/4 text-sm font-arial text-gray-900 bg-white border border-gray-200 rounded-lg sm:flex">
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
                                            <span>{{__('issue.inprocess')}}</span>
                                            <span id="inprocess_count" class="bg-blue-100 text-blue-800 text-xs font-medium px-2 py-1 rounded-full ml-2">{{$inprocess_issues}}</span>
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
                                <li class="w-full">
                                    <div class="flex items-center ps-3">
                                        <input id="reply" type="radio" name="issue_condition" value="reply" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 focus:ring-2">
                                        <label for="reply" class="w-full py-2 ms-2 text-sm font-arial text-gray-900 flex items-center">
                                            <span>{{__('issue.Reply')}}</span>
                                            <span id="reply_count" class="bg-blue-100 text-blue-800 text-xs font-medium px-2 py-1 rounded-full ml-2">{{$reply_issues}}</span>
                                        </label>
                                    </div>
                                </li>
                            </ul>
                        </form>
                    </div>
                    @include('user.issue.issue_table')
                    @push('modal')
                        @include('user.issue.issue_modal')
                        @include('rejectmodal.issue_reject', [
                            'message' => __('reject_approvemodal.dash_del'),
                        ])
                    @endpush
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
