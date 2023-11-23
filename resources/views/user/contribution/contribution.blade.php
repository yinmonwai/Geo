<x-app-layout>
    @routes()
    <x-slot name="header">
        @vite('resources/js/user/contribution/contribution.js')
    </x-slot>
    <div class="mx-auto mt-4 max-w-7xl space-y-6 sm:px-6 lg:px-8">
        <div id="capital-del-msg" class="flex rounded-lg bg-green-50 p-4 text-green-800" style="display: none;"
            role="alert">
            <svg aria-hidden="true" class="h-5 w-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"
                xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd"
                    d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                    clip-rule="evenodd"></path>
            </svg>
            <span class="sr-only">Info</span>
            <div class="capital_del_alert ml-3 font-arial text-sm">
            </div>
            <button id="capital-del-close" type="button"
                class="-mx-1.5 -my-1.5 ml-auto inline-flex h-8 w-8 rounded-lg bg-green-50 p-1.5 text-green-500 hover:bg-green-200 focus:ring-2"
                data-dismiss-target="#dash-msg" aria-label="Close">
                <span class="sr-only">Close</span>
                <svg aria-hidden="true" class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20"
                    xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd"
                        d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                        clip-rule="evenodd"></path>
                </svg>
            </button>
        </div>
    </div>
    <div class="mx-auto max-w-7xl p-4 sm:px-6 lg:px-8">
        <div class="border-neutral-300 border-2 bg-white p-4 shadow sm:rounded-lg sm:p-8">
            <div class="p-6 text-gray-700">
                <section>
                    <header>
                        <h2 class="mb-1 font-arial text-lg font-semibold text-gray-700">
                            {{ __('contribution.contributions') }}
                        </h2>
                    </header>
                    @if ($profile->terminate == 1)
                        <div class="flex p-2 rounded-lg bg-yellow-400 text-white w-1/6 mb-2" role="alert">
                            <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                            <span class="sr-only">Info</span>
                            <div class="ml-1 text-sm font-arial font-semibold">
                                <p>{{__('investorprofile.already_terminate')}}</p>
                            </div>
                        </div>
                    @endif
                    @include('user.contribution.form')
                </section>
            </div>
        </div>
    </div>
    <div class="mx-auto max-w-7xl p-4 sm:px-6 lg:px-8">
        <div class="border-neutral-300 border-2 bg-white p-4 shadow sm:rounded-lg sm:p-8">
            <div class="p-6 text-gray-700">
                <section>
                    <div class="flex flex-row items-center justify-between mb-3">
                        <header>
                            <h2 class="mb-1 font-arial text-lg font-semibold text-gray-700">
                                {{ __('contribution.con_attach') }}
                            </h2>
                        </header>
                        <button type="button" id="refresh_contribution_attach" class="text-green-700 border border-green-700 hover:bg-green-700 hover:text-white focus:ring-4 focus:outline-none focus:ring-green-300 font-arial rounded-full text-sm p-2.5 text-center inline-flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99" />
                            </svg>
                        </button>
                    </div>
                    <div class="mt-2" id="contribution_attach_message">
                    </div>
                    <div class="mt-2" id="contribution_attach_error">
                    </div>
                    <div id="contribution_attach_wrapper">
                        @include('user.contribution.attachment_form')
                    </div>
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
