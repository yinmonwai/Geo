<x-app-layout>
    {{-- @vite('resources/js/admin/map/map.js') --}}
    <div id="map" style="height: 100%;" class="relative">
        <div class="leaflet-control coordinate font-arial text-red-600"></div>
        <input type="hidden" value='@json($user)' id="user_info">
        <input type="hidden" value="{{ $townships->toJson() }}" id="township_info">
        <input type="hidden" value="{{ json_encode($selected_profile_geo) }}" id="selected_profile_geo">
        <div class="h-screen flex flex-col justify-between items-center p-2">
            <div class="leaflet-control p-20 bg-white shadow sm:rounded-lg border-2 border-neutral-300 multisearch w-11/12 mx-auto hidden flex justify-center items-start">
                <div class="selectContainer absolute w-4/5 grid grid-cols-3 justify-center transform -translate-x-1/2" style="left: 46%; top: 22%;">
                    <div class="grid grid-cols-3">
                        <label class="mx-1 font-semibold text-sm font-arial text-gray-700 col-span-1" for="">{{__('map.type')}}</label>
                        <select class="multiSelect" id="sel1" multiple
                            multiselect-search="true"
                            multiselect-select-all="true"
                            multiselect-max-items="1"
                        >
                            @foreach ($formOfInvests as $formOfInvest)
                                <option value="{{$formOfInvest->id}}">{{$formOfInvest->name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid grid-cols-3">
                        <label class="mx-1 font-semibold text-sm font-arial text-gray-700 col-span-1" for="">{{__('investorlocation.sec')}}</label>
                        <select class="multiSelect" id="sel2" multiple
                            multiselect-search="true"
                            multiselect-select-all="true"
                            multiselect-max-items="1"
                        >
                            @foreach ($sectors as $sector)
                                <option value="{{$sector->id}}">{{$sector->name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid grid-cols-3">
                        <label class="mx-1 font-semibold text-sm font-arial text-gray-700 col-span-1" for="">{{__('investorlocation.DT')}}</label>
                        <select class="multiSelect" id="sel3" multiple
                            multiselect-search="true"
                            multiselect-select-all="true"
                            multiselect-max-items="1"
                        >
                            @foreach ($districts as $district)
                                <option value="{{$district->id}}">{{$district->name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mt-1 grid grid-cols-3">
                        <label class="mx-1 font-semibold text-sm font-arial text-gray-700 col-span-1" for="">{{__('investorlocation.TS')}}</label>
                        <select class="multiSelect" id="sel4" multiple
                            multiselect-search="true"
                            multiselect-select-all="true"
                            multiselect-max-items="1"
                        >
                        @foreach ($townships as $township)
                            <option value="{{$township->id}}">{{$township->name}}</option>
                        @endforeach
                        </select>
                    </div>
                    <div class="mt-1 grid grid-cols-3">
                        <label class="mx-1 font-semibold text-sm font-arial text-gray-700 col-span-1" for="">{{__('investorlocation.BZ')}}</label>
                        <select class="multiSelect" id="sel5" multiple
                            multiselect-search="true"
                            multiselect-select-all="true"
                            multiselect-max-items="1"
                        >
                            @foreach ($businesszones as $businesszone)
                                <option value="{{$businesszone->id}}">{{$businesszone->name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mt-1 grid grid-cols-3">
                        <label class="mx-1 font-semibold text-sm font-arial text-gray-700 col-span-1" for="">{{__('companyprofile.p_type')}}</label>
                        <select class="multiSelect" id="sel6" multiple
                            multiselect-search="true"
                            multiselect-select-all="true"
                            multiselect-max-items="1"
                        >
                            @foreach ($permit_types as $permit_type)
                                <option value="{{$permit_type->id}}">{{$permit_type->name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid grid-cols-3 mt-1">
                        <label class="mx-1 font-semibold text-sm font-arial text-gray-700 col-span-1" for="">{{__('investorlocation.permit_start_date')}}</label>
                        <input id="permitStartDate" class="p-1 font-arial text-sm rounded-md border border-gray-300 placeholder-gray-400 text-gray-700 focus:border-greenprimary col-span-2" name="permitStartDate" type="date">
                    </div>
                    <div class="grid grid-cols-3 mt-1">
                        <label class="mx-1 font-semibold text-sm font-arial text-gray-700 col-span-1" for="">{{__('investorlocation.permit_end_date')}}</label>
                        <input id="permitEndDate" class="p-1 font-arial text-sm rounded-md border border-gray-300 placeholder-gray-400 text-gray-700 focus:border-greenprimary col-span-2" name="permitEndDate" type="date">
                    </div>
                    <div class="mt-1 grid grid-cols-3">
                        <div class="col-span-1">
                            <label for="" class="mx-1 font-semibold text-sm font-arial text-gray-700 col-span-1">{{__('map.sel_area')}} </label>
                        </div>
                        <div class="pl-2 border border-gray-200 rounded col-span-2 flex items-center">
                            <input id="area_checkbox" type="checkbox" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500">
                            <label for="area_checkbox" class="w-full ml-2 text-sm font-medium text-gray-500 font-arial">{{__('map.check')}}</label>
                        </div>
                    </div>
                </div>
                <div class="searchContainer vertical-center">
                    <button type="button" class="bg-greenprimary hover:bg-green-700 text-white font-bold py-2 px-3 mx-2 rounded searchBtn">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-search" viewBox="0 0 16 16">
                            <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/>
                        </svg>
                    </button>
                    <button type="button" class="remove bg-white rounded-md p-2 inline-flex items-center justify-center text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-indigo-500">
                        <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
            <div class="leaflet-control flex justify-end items-center">
                <div class="sizeSetContainer vertical-center fixed">
                    <button type="button" id="ScreenSize" class="mb-1 bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-3 mx-2 rounded">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-arrows-fullscreen" viewBox="0 0 16 16">
                            <path fill-rule="evenodd" d="M5.828 10.172a.5.5 0 0 0-.707 0l-4.096 4.096V11.5a.5.5 0 0 0-1 0v3.975a.5.5 0 0 0 .5.5H4.5a.5.5 0 0 0 0-1H1.732l4.096-4.096a.5.5 0 0 0 0-.707zm4.344 0a.5.5 0 0 1 .707 0l4.096 4.096V11.5a.5.5 0 1 1 1 0v3.975a.5.5 0 0 1-.5.5H11.5a.5.5 0 0 1 0-1h2.768l-4.096-4.096a.5.5 0 0 1 0-.707zm0-4.344a.5.5 0 0 0 .707 0l4.096-4.096V4.5a.5.5 0 1 0 1 0V.525a.5.5 0 0 0-.5-.5H11.5a.5.5 0 0 0 0 1h2.768l-4.096 4.096a.5.5 0 0 0 0 .707zm-4.344 0a.5.5 0 0 1-.707 0L1.025 1.732V4.5a.5.5 0 0 1-1 0V.525a.5.5 0 0 1 .5-.5H4.5a.5.5 0 0 1 0 1H1.732l4.096 4.096a.5.5 0 0 1 0 .707z"/>
                        </svg>
                    </button><br>
                    <button type="button" class="mb-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-3 mx-2 rounded" id="Reset">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-arrow-counterclockwise" viewBox="0 0 16 16">
                            <path fill-rule="evenodd" d="M8 3a5 5 0 1 1-4.546 2.914.5.5 0 0 0-.908-.417A6 6 0 1 0 8 2v1z"/>
                            <path d="M8 4.466V.534a.25.25 0 0 0-.41-.192L5.23 2.308a.25.25 0 0 0 0 .384l2.36 1.966A.25.25 0 0 0 8 4.466z"/>
                        </svg>
                    </button><br>
                    <button type="button" class="mb-1 bg-yellow-600 hover:bg-yellow-700 text-white font-bold py-2 px-3 mx-2 rounded" id="Setting">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-gear" viewBox="0 0 16 16">
                            <path d="M8 4.754a3.246 3.246 0 1 0 0 6.492 3.246 3.246 0 0 0 0-6.492zM5.754 8a2.246 2.246 0 1 1 4.492 0 2.246 2.246 0 0 1-4.492 0z"/>
                            <path d="M9.796 1.343c-.527-1.79-3.065-1.79-3.592 0l-.094.319a.873.873 0 0 1-1.255.52l-.292-.16c-1.64-.892-3.433.902-2.54 2.541l.159.292a.873.873 0 0 1-.52 1.255l-.319.094c-1.79.527-1.79 3.065 0 3.592l.319.094a.873.873 0 0 1 .52 1.255l-.16.292c-.892 1.64.901 3.434 2.541 2.54l.292-.159a.873.873 0 0 1 1.255.52l.094.319c.527 1.79 3.065 1.79 3.592 0l.094-.319a.873.873 0 0 1 1.255-.52l.292.16c1.64.893 3.434-.902 2.54-2.541l-.159-.292a.873.873 0 0 1 .52-1.255l.319-.094c1.79-.527 1.79-3.065 0-3.592l-.319-.094a.873.873 0 0 1-.52-1.255l.16-.292c.893-1.64-.902-3.433-2.541-2.54l-.292.159a.873.873 0 0 1-1.255-.52l-.094-.319zm-2.633.283c.246-.835 1.428-.835 1.674 0l.094.319a1.873 1.873 0 0 0 2.693 1.115l.291-.16c.764-.415 1.6.42 1.184 1.185l-.159.292a1.873 1.873 0 0 0 1.116 2.692l.318.094c.835.246.835 1.428 0 1.674l-.319.094a1.873 1.873 0 0 0-1.115 2.693l.16.291c.415.764-.42 1.6-1.185 1.184l-.291-.159a1.873 1.873 0 0 0-2.693 1.116l-.094.318c-.246.835-1.428.835-1.674 0l-.094-.319a1.873 1.873 0 0 0-2.692-1.115l-.292.16c-.764.415-1.6-.42-1.184-1.185l.159-.291A1.873 1.873 0 0 0 1.945 8.93l-.319-.094c-.835-.246-.835-1.428 0-1.674l.319-.094A1.873 1.873 0 0 0 3.06 4.377l-.16-.292c-.415-.764.42-1.6 1.185-1.184l.292.159a1.873 1.873 0 0 0 2.692-1.115l.094-.319z"/>
                        </svg>
                    </button><br>
                    <button type="button" class="mb-1 bg-greenprimary hover:bg-green-700 text-white font-bold py-2 px-3 mx-2 rounded navbtn">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="white" class="bi bi-filter" viewBox="0 0 16 16">
                            <path d="M6 10.5a.5.5 0 0 1 .5-.5h3a.5.5 0 0 1 0 1h-3a.5.5 0 0 1-.5-.5zm-2-3a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7a.5.5 0 0 1-.5-.5zm-2-3a.5.5 0 0 1 .5-.5h11a.5.5 0 0 1 0 1h-11a.5.5 0 0 1-.5-.5z"/>
                        </svg>
                    </button><br>
                    <button type="button" class="mb-1 bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-3 mx-2 rounded" id="Layer">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-globe-americas" viewBox="0 0 16 16">
                            <path d="M8 0a8 8 0 1 0 0 16A8 8 0 0 0 8 0M2.04 4.326c.325 1.329 2.532 2.54 3.717 3.19.48.263.793.434.743.484-.08.08-.162.158-.242.234-.416.396-.787.749-.758 1.266.035.634.618.824 1.214 1.017.577.188 1.168.38 1.286.983.082.417-.075.988-.22 1.52-.215.782-.406 1.48.22 1.48 1.5-.5 3.798-3.186 4-5 .138-1.243-2-2-3.5-2.5-.478-.16-.755.081-.99.284-.172.15-.322.279-.51.216-.445-.148-2.5-2-1.5-2.5.78-.39.952-.171 1.227.182.078.099.163.208.273.318.609.304.662-.132.723-.633.039-.322.081-.671.277-.867.434-.434 1.265-.791 2.028-1.12.712-.306 1.365-.587 1.579-.88A7 7 0 1 1 2.04 4.327Z"/>
                        </svg>
                    </button>
                </div>
            </div>
            <div id="iconSize" class="fixed bottom-12 flex items-center justify-center space-x-4 leaflet-control bg-gray-900 h-12 w-2/3 mx-auto rounded-3xl shadow-md hidden">
                <div class="flex items-center me-4">
                    <input checked id="cluster-checkbox" type="checkbox" value="" class="w-4 h-4 text-red-600 bg-gray-100 border-gray-300 rounded focus:ring-red-500 dark:focus:ring-red-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                    <label for="cluster-checkbox" class="ms-2 text-sm font-arial font-semibold text-white">{{__('map.cluster_on/off')}}</label>
                </div>
                <div class="flex items-center me-4">
                    <input checked id="tooltip-checkbox" type="checkbox" value="" class="w-4 h-4 text-green-600 bg-gray-100 border-gray-300 rounded focus:ring-green-500 dark:focus:ring-green-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                    <label for="tooltip-checkbox" class="ms-2 text-sm font-arial font-semibold text-white">{{__('map.label_show/hide')}}</label>
                </div>
                <label for="iconSize" class="block text-white text-sm font-semibold font-arail">{{__('map.icon_size')}}</label>
                <div class="flex items-center icon_size">
                    <input type="radio" id="small" name="size" value="[40, 40]" class="sr-only">
                    <label for="small" class="inline-flex items-center justify-center w-8 h-8 border rounded-full border-greenprimary cursor-pointer hover:bg-green-400 hover:border-green-400 transition duration-300">
                        <span class="text-white text-sm">S</span>
                    </label>
                    <span class="text-gray-300 text-xs ml-1 font-arial">{{__('map.small')}}</span>
                </div>
                <div class="flex items-center icon_size">
                    <input type="radio" id="medium" name="size" value="[50, 50]" class="sr-only" checked>
                    <label for="medium" class="inline-flex items-center justify-center w-8 h-8 border rounded-full border-greenprimary cursor-pointer hover:bg-green-400 hover:border-green-400 transition duration-300">
                        <span class="text-white text-sm">M</span>
                    </label>
                    <span class="text-gray-300 text-xs ml-1 font-arial">{{__('map.medium')}}</span>
                </div>
                <div class="flex items-center icon_size">
                    <input type="radio" id="large" name="size" value="[60, 60]" class="sr-only">
                    <label for="large" class="inline-flex items-center justify-center w-8 h-8 border rounded-full border-greenprimary cursor-pointer hover:bg-green-400 hover:border-green-400 transition duration-300">
                        <span class="text-white text-sm">L</span>
                    </label>
                    <span class="text-gray-300 text-xs ml-1 font-arial">{{__('map.large')}}</span>
                </div>

                <div class="flex items-center">
                    <button type="button" class="removesetting inline-flex items-center justify-center w-6 h-6 border rounded-full text-gray-300 border-gray-900 cursor-pointer hover:bg-gray-700 hover:border-gray-700 transition duration-300">
                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
            <div class="leaflet-control fixed bottom-1 flex items-center justify-center hidden" id="layers">
                <div class="inline-flex rounded-md shadow-sm" role="group">
                    <button type="button" id="Country" class="inline-flex items-center px-4 py-1 text-sm font-medium border-t border-b focus:z-10 focus:ring-2 bg-blue-700 border-blue-600 text-white hover:text-white hover:bg-blue-600 focus:ring-blue-500 focus:text-white rounded-l-lg">
                        {{__('investorlocation.country')}}
                    </button>
                    <button type="button" id="State" class="inline-flex items-center px-4 py-1 text-sm font-medium border-t border-b focus:z-10 focus:ring-2 bg-blue-700 border-blue-600 text-white hover:text-white hover:bg-blue-600 focus:ring-blue-500 focus:text-white">
                        {{__('investorlocation.RG')}}
                    </button>
                    <button type="button" id="District" class="inline-flex items-center px-4 py-1 text-sm font-medium border-t border-b focus:z-10 focus:ring-2 bg-blue-700 border-blue-600 text-white hover:text-white hover:bg-blue-600 focus:ring-blue-500 focus:text-white">
                        {{__('investorlocation.DT')}}
                    </button>
                    <button type="button" id="Township" class="inline-flex items-center px-4 py-1 text-sm font-medium border-t border-b focus:z-10 focus:ring-2 bg-blue-700 border-blue-600 text-white hover:text-white hover:bg-blue-600 focus:ring-blue-500 focus:text-white">
                        {{__('investorlocation.TS')}}
                    </button>
                    <div class="inline-flex items-center px-4 py-1 text-sm font-medium border-t border-b focus:z-10 focus:ring-2 bg-green-600 border-green-500 text-white hover:text-white hover:bg-green-500 focus:ring-green-400 focus:text-white" id="colorDiv">
                        <label for="area_color" class="mr-2"> {{__('map.color')}}</label>
                        <input type="color" id="area_color" class="w-8 h-8 p-0" @if($user->area_color) value="{{$user->area_color}}" @else value="#2436db" @endif>
                    </div>
                    <button type="button" id="Clear" class="inline-flex items-center px-4 py-1 text-sm font-medium border-t border-b focus:z-10 focus:ring-2 bg-red-700 border-red-600 text-white hover:text-white hover:bg-red-600 focus:ring-blue-500 focus:text-white">
                        {{__('map.clear')}}
                    </button>
                    <button type="button" id="exit" class="inline-flex items-center px-2 py-1 text-sm font-medium border-t border-b rounded-r-md focus:z-10 focus:ring-2 bg-gray-700 border-gray-600 text-white hover:text-white hover:bg-gray-600 focus:ring-blue-500 focus:text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
            @include('admin.map.map_modal')
            <div id="loader">
                <div class="loader-spinner"></div>
            </div>
        </div>
    </div>
    <script src="{{ asset('/data/townshiplayer.js') }}"></script>
    <script src="{{ asset('data/geofactory.js') }}" defer></script>
    <script src="{{ asset('/data/map/map.js') }}" defer></script>
</x-app-layout>
