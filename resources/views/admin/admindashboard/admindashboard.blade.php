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
                    <div id="chart" style="height: 400px; width: 100%;" class="px-2 mt-3"></div>
                </div>
            </div>
            <div class="p-2 bg-white border-2 shadow sm:rounded-sm border-neutral-300">
                <div class="content-center w-full px-2 mt-5">
                    <h4 class="text-sm font-semibold text-gray-700 font-arial">
                        {{__('admindash.p_data_ana')}}
                    </h4>
                    <div id="chart2" style="height: 400px; width: 100%;" class="px-2 mt-3"></div>
                </div>
            </div>
            <div class="p-2 bg-white border-2 shadow sm:rounded-sm border-neutral-300">
                <div class="content-center w-full px-2 mt-5">
                    <h4 class="text-sm font-semibold text-gray-700 font-arial">
                        {{__('admindash.sec_data_ana')}}
                    </h4>
                    <div id="sectorChart" style="height:5in;width:100%" class="px-2 mt-3"></div>
                </div>
            </div>
            <div class="p-2 bg-white border-2 shadow sm:rounded-sm border-neutral-300">
                <div class="content-center w-full px-2 mt-5">
                    <h4 class="text-sm font-semibold text-gray-700 font-arial">
                        {{__('admindash.fcountry_data_ana')}}
                    </h4>
                    <div id="foreignChart" style="height:5in;width:100%" class="px-2 mt-3"></div>
                </div>
            </div>
            <div class="col-span-2 p-2 bg-white border-2 shadow sm:rounded-sm border-neutral-300">
                <div class="content-center w-full px-2 mt-5">
                    <h4 class="text-sm font-semibold text-gray-700 font-arial">
                        {{__('admindash.yearly_data_ana')}}
                    </h4>
                    <div id="lineChart" style="height:4in;width:100%" class="px-2 mt-3"></div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
