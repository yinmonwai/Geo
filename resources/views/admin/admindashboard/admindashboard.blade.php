<x-app-layout>
    {{-- <x-slot name="header">

    </x-slot> --}}
    <div class="mt-3">
        @vite('resources/js/admin/admindashboard/admindashboard.js')
    </div>
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div id="user_info" class="hidden">{{ json_encode($users) }}</div>
        <div id= "sector_info" class="hidden">{{ json_encode($sectors) }}</div>
        <div class="grid md:grid-cols-2 gap-2">
            <div class="p-2 bg-white shadow sm:rounded-sm border-2 border-neutral-300">
              <div class="w-full px-2 mt-5 content-center">
                <h4 class="text-sm font-semibold text-gray-700 font-arial">
                  Investment Type Data Analysis
                </h4>
                <div id="chart" style="height: 400px; width: 100%;" class="mt-3 px-2"></div>
              </div>
            </div>
            <div class="p-2 bg-white shadow sm:rounded-sm border-2 border-neutral-300">
              <div class="w-full px-2 mt-5 content-center">
                <h4 class="text-sm font-semibold text-gray-700 font-arial">
                  Permit Type Data Analysis
                </h4>
                <div id="chart2" style="height: 400px; width: 100%;" class="mt-3 px-2"></div>
              </div>
            </div>
            <div class="p-2 bg-white shadow sm:rounded-sm border-2 border-neutral-300">
                <div class="w-full px-2 mt-5 content-center">
                    <h4 class="text-sm font-semibold text-gray-700 font-arial">
                        Sectors' Data Analysis
                    </h4>
                    <div id="sectorChart" style="height:5in;width:100%" class="mt-3 px-2"></div>
                </div>
            </div>
            <div class="p-2 bg-white shadow sm:rounded-sm border-2 border-neutral-300">
                <div class="w-full px-2 mt-5 content-center">
                    <h4 class="text-sm font-semibold text-gray-700 font-arial">
                        Foreign Country Data Analysis
                    </h4>
                    <div id="foreignChart" style="height:5in;width:100%" class="mt-3 px-2"></div>
                </div>
            </div>
            <div class="p-2 bg-white shadow sm:rounded-sm border-2 border-neutral-300 col-span-2">
                <div class="w-full px-2 mt-5 content-center">
                    <h4 class="text-sm font-semibold text-gray-700 font-arial">
                        Yearly Data Analysis
                    </h4>
                    <div id="lineChart" style="height:4in;width:100%" class="mt-3 px-2"></div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
