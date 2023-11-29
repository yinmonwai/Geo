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
                            <form id="admin_issue_filter_form" class="flex flex-row items-center gap-3 w-full">
                                <div class="w-1/4">
                                    <input type="search" name="admin_issue_SearchInput" id="admin_issue_SearchInput" class="block p-2.5 w-full font-arial z-20 text-sm rounded-lg border bg-white border-gray-300 placeholder-gray-900 text-gray-700 focus:border-greenprimary" placeholder="{{__('buttons.search')}}">
                                </div>
                                <div class="w-1/4">
                                    <select id="admin_issue_condition" class="block p-2 w-full font-arial z-20 text-sm rounded-lg border bg-white border-gray-300 placeholder-gray-900 text-gray-700 focus:border-greenprimary" name="admin_issue_condition">
                                        <option value="" selected>{{__('buttons.select_status')}}</option>
                                        @foreach ($condition_status as $status)
                                            <option value="{{ $status->id }}">{{ $status->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <button class="rounded-lg inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-greenprimary border-t border-b border-gray-200 hover:bg-green-700 focus:z-10 focus:ring-2" id="filter" type="submit">
                                    <i class="fa-solid fa-magnifying-glass me-2"></i>
                                    {{__('buttons.filter')}}
                                </button>
                                @if (auth()->user()->admin_type_id == 2)
                                    <div class="w-1/4 flex items-center ps-4 border border-gray-200 rounded">
                                        <input id="submitted" type="checkbox" name="submitted" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 focus:ring-2">
                                        <label for="submitted" class="w-full py-2 ms-2 text-sm font-arial text-gray-900 flex items-center">
                                        <span>{{__('issue.submitted')}}</span>
                                        <span id="submit_count" class="bg-blue-100 text-blue-800 text-xs font-medium px-2 py-1 rounded-full ml-2">{{$submitted_issues}}</span>
                                        </label>
                                    </div>
                                @elseif (auth()->user()->admin_type_id == 1)
                                    <div class="w-1/4 flex items-center ps-4 border border-gray-200 rounded">
                                        <input id="sentback" type="checkbox" name="sentback" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 focus:ring-2">
                                        <label for="sentback" class="w-full py-2 ms-2 text-sm font-arial text-gray-900 flex items-center">
                                        <span>{{__('issue.sentback')}}</span>
                                        <span id="sendback_count" class="bg-blue-100 text-blue-800 text-xs font-medium px-2 py-1 rounded-full ml-2">{{$sentback_issues}}</span>
                                        </label>
                                    </div>
                                @endif
                            </form>
                        </div>
                        @include('admin.admin_issue.admin_issue_table')
                        @push('adminmodal')
                            @include('admin.admin_issue.admin_issue_modal')
                            @include('admin.admin_issue.admin_issue_confirm_modal')
                        @endpush
                    </section>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
