<x-app-layout>
    {{-- <x-slot name="header">
    </x-slot> --}}
    <div class="mt-3">
        <script>
            const years = @js($years);
            const by_year = @js($by_year);
            const by_country = @js($by_country);
        </script>
        @vite('resources/js/admin/admindashboard/admindashboard.js')
    </div>
    <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div id="user_info" class="hidden">{{ json_encode($users) }}</div>
        <div id="sector_info" class="hidden">{{ json_encode($sectors) }}</div>
        <div class="grid gap-2 md:grid-cols-2">
            <div class="p-2 bg-white border-2 shadow sm:rounded-sm border-neutral-300">
                <div class="content-center w-full px-2 mt-5">
                    <h4 class="text-sm font-semibold text-gray-700 font-arial">
                        {{__('admindash.i_data_ana')}}
                    </h4>
                    <div class="mt-2 mb-2">
                        <button class="inline-flex items-center px-4 py-2 text-sm font-arial text-white bg-blue-600 border-t border-b border-blue-200 hover:bg-blue-900 focus:z-10 focus:ring-2 rounded-lg" id="export_investment_type_data" type="button">
                            <i class="fa-solid fa-file-arrow-down me-2"></i>Export
                        </button>
                    </div>
                    <div id="chart" style="height: 400px; width: 100%;" class="px-2 mt-3"></div>
                </div>
            </div>
            <div class="p-2 bg-white border-2 shadow sm:rounded-sm border-neutral-300">
                <div class="content-center w-full px-2 mt-5">
                    <h4 class="text-sm font-semibold text-gray-700 font-arial">
                        {{__('admindash.p_data_ana')}}
                    </h4>
                    <div class="mt-2 mb-2">
                        <button class="inline-flex items-center px-4 py-2 text-sm font-arial text-white bg-blue-600 border-t border-b border-blue-200 hover:bg-blue-900 focus:z-10 focus:ring-2 rounded-lg" id="export_permit_type_data" type="button">
                            <i class="fa-solid fa-file-arrow-down me-2"></i>Export
                        </button>
                    </div>
                    <div id="chart2" style="height: 400px; width: 100%;" class="px-2 mt-3"></div>
                </div>
            </div>
            <div class="p-2 bg-white border-2 shadow sm:rounded-sm border-neutral-300">
                <div class="content-center w-full px-2 mt-5">
                    <h4 class="text-sm font-semibold text-gray-700 font-arial">
                        {{__('admindash.sec_data_ana')}}
                    </h4>
                    <div class="mt-2 mb-2">
                        <button class="inline-flex items-center px-4 py-2 text-sm font-arial text-white bg-blue-600 border-t border-b border-blue-200 hover:bg-blue-900 focus:z-10 focus:ring-2 rounded-lg" id="export_sector_data" type="button">
                            <i class="fa-solid fa-file-arrow-down me-2"></i>Export
                        </button>
                    </div>
                    <div id="sectorChart" style="height:5in;width:100%" class="px-2 mt-3"></div>
                </div>
            </div>
            <div class="p-2 bg-white border-2 shadow sm:rounded-sm border-neutral-300">
                <div class="content-center w-full px-2 mt-5">
                    <h4 class="text-sm font-semibold text-gray-700 font-arial">
                        {{__('admindash.fcountry_data_ana')}}
                    </h4>
                    <div class="mt-2 mb-2">
                        <button class="inline-flex items-center px-4 py-2 text-sm font-arial text-white bg-blue-600 border-t border-b border-blue-200 hover:bg-blue-900 focus:z-10 focus:ring-2 rounded-lg" id="export_foreign_country_data" type="button">
                            <i class="fa-solid fa-file-arrow-down me-2"></i>Export
                        </button>
                    </div>
                    <div id="foreignChart" style="height:5in;width:100%" class="px-2 mt-3"></div>
                </div>
            </div>
            <div class="col-span-2 p-2 bg-white border-2 shadow sm:rounded-sm border-neutral-300">
                <div class="content-center w-full px-2 mt-5">
                    <h4 class="text-sm font-semibold text-gray-700 font-arial">
                        {{__('admindash.yearly_data_ana')}}
                    </h4>
                    <form id="filter_form">
                        <div class="flex items-center gap-2">
                            <div class="w-1/5 mt-4 flex items-center gap-2">
                                <label for="" class="font-arial text-sm font-bold text-gray-700">From</label>
                                <input id="startYear" class="w-3/4 validated_input block p-2 font-arial z-20 text-sm rounded-lg border bg-white border-gray-300 placeholder-gray-400 text-gray-700 focus:border-greenprimary"
                                       name="startYear" type="number" placeholder="{{__('admindash.place_holder')}}" min="1900" max="2099">
                            </div>
                            <div class="w-1/5 mt-4 flex items-center gap-2">
                                <label for="" class="font-arial text-sm font-bold text-gray-700">To</label>
                                <input id="endYear" class="w-3/4 validated_input block p-2 font-arial z-20 text-sm rounded-lg border bg-white border-gray-300 placeholder-gray-400 text-gray-700 focus:border-greenprimary"
                                       name="endYear" type="number" placeholder="{{__('admindash.place_holder')}}" min="1900" max="2099">
                            </div>
                            <div class="mt-4">
                                <button type="submit" id="yearFilter" class="inline-flex items-center px-4 py-2 text-sm font-arial text-white bg-green-600 border-t border-b border-green-200 hover:bg-green-900 focus:z-10 focus:ring-2 rounded-lg">
                                    <i class="fa-solid fa-magnifying-glass me-2"></i>
                                    Search
                                </button>
                                <button class="inline-flex items-center px-4 py-2 text-sm font-arial text-white bg-gray-600 border-t border-b border-gray-200 hover:bg-gray-900 focus:z-10 focus:ring-2 rounded-lg"
                                    id="refreshButton" type="submit">
                                <i class="fa-solid fa-arrows-rotate me-2"></i>
                                    Refresh</button>
                                <button class="inline-flex items-center px-4 py-2 text-sm font-arial text-white bg-blue-600 border-t border-b border-blue-200 hover:bg-blue-900 focus:z-10 focus:ring-2 rounded-lg"
                                    id="export_yearly_data" type="button">
                                <i class="fa-solid fa-file-arrow-down me-2"></i>
                                    Export</button>
                            </div>
                        </div>
                    </form>
                    <div id="lineChart" style="height:4in;width:100%" class="px-2 mt-3"></div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
