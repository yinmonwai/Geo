<x-app-layout>
    <x-slot name="header">
        {{-- <h2 class="textanime font-semibold text-xl text-gray-800 text-gray-200 leading-tight">
            {{ __('Company Information') }}
        </h2> --}}
        <div>
        </div>
    </x-slot>

    <div class="">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg border-2 border-neutral-300">
                <div class="p-6 text-gray-100">
                    <section>
                        <header>
                            <h2 class="text-lg font-semibold font-arial text-gray-700 mb-1">
                                {{ __('userdata.com_data') }}
                            </h2>
                            <p class="mb-4 font-arial font-semibold text-sm text-greenprimary">
                                {{ __("userdata.info_com") }}
                            </p>
                        </header>
                        <div class="w-full">
                            <div class="mt-3 font-arial">
                                <table class="w-full text-sm text-gray-700">
                                    <tr>
                                        <th class="border-r p-2 border-gray-300 w-64 text-left">{{__('companyprofile.i_name')}} :</th>
                                        <td class="pl-24 p-2">{{$userdata?->investor_name}}</td>
                                    </tr>
                                    <tr>
                                        <th class="border-r p-2 border-gray-300 w-64 text-left">{{__('companyprofile.c_name')}} :</th>
                                        <td class="pl-24 p-2">{{$userdata->company_name}}</td>
                                    </tr>
                                    <tr>
                                        <th class="border-r p-2 border-gray-300 w-64 text-left">{{__('companyprofile.c_reg_date')}} :</th>
                                        <td class="pl-24 p-2">{{$userdata?->company_reg_no}}</td>
                                    </tr>
                                    <tr>
                                        <th class="border-r p-2 border-gray-300 w-64 text-left">{{__('companyprofile.business_detail')}} :</th>
                                        <td class="pl-24 p-2">{{$userdata->businesstype_detail}}</td>
                                    </tr>
                                    <tr>
                                        <th class="border-r p-2 border-gray-300 w-64 text-left">{{__('userdata.business_location')}} :</th>
                                        <td class="pl-24 p-2">{{$userdata->business_location}}</td>
                                    </tr>
                                    <tr>
                                        <th class="border-r p-2 border-gray-300 w-64 text-left">{{__('companyprofile.p_no')}} :</th>
                                        <td class="pl-24 p-2">{{$userdata->permit_no}}</td>
                                    </tr>
                                    <tr>
                                        <th class="border-r p-2 border-gray-300 w-64 text-left">{{__('companyprofile.p_date')}} :</th>
                                        <td class="pl-24 p-2">{{$userdata->permit_date}}</td>
                                    </tr>
                                    <tr>
                                        <th class="border-r p-2 border-gray-300 w-64 text-left">{{__('investorlocation.l_area')}} :</th>
                                        <td class="pl-24 p-2">{{$userdata->land_area}}</td>
                                    </tr>
                                    <tr>
                                        <th class="border-r p-2 border-gray-300 w-64 text-left">{{__('investorlocation.country')}} :</th>
                                        <td class="pl-24 p-2">{{$userdata->country?->name}}</td>
                                    </tr>
                                    <tr>
                                        <th class="border-r p-2 border-gray-300 w-64 text-left">{{__('investorlocation.sec')}} :</th>
                                        <td class="pl-24 p-2">{{$userdata->sector?->name}}</td>
                                    </tr>
                                    <tr>
                                        <th class="border-r p-2 border-gray-300 w-64 text-left">{{__('investorlocation.geo')}} :</th>
                                        <td class="pl-24 p-2">{{implode(',', $userdata->geolocation ?? [])}}</td>
                                    </tr>
                                    <tr>
                                        <th class="border-r p-2 border-gray-300 w-64 text-left">{{__('investorlocation.i_type')}} :</th>
                                        <td class="pl-24 p-2">
                                            @if ($userdata->type == '0')
                                                Local
                                            @elseif ($userdata->type == '1')
                                                Foreign
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="border-r p-2 border-gray-300 w-64 text-left">{{__('userdata.invest_total')}} :</th>
                                        <td class="pl-24 p-2">{{$userdata->total_invest_amount}}</td>
                                    </tr>
                                    <tr>
                                        <th class="border-r p-2 border-gray-300 w-64 text-left">{{__('userdata.labour_l')}} :</th>
                                        <td class="pl-24 p-2">{{$userdata->labour_local}}</td>
                                    </tr>
                                    <tr>
                                        <th class="border-r p-2 border-gray-300 w-64 text-left">{{__('userdata.labour_f')}} :</th>
                                        <td class="pl-24 p-2">{{$userdata->labour_foreign}}</td>
                                    </tr>
                                    <tr>
                                        <th class="border-r p-2 border-gray-300 w-64 text-left">{{__('userdata.invest_period')}} :</th>
                                        <td class="pl-24 p-2">{{$userdata->investment_period}}</td>
                                    </tr>
                                </table>
                                <div class="w-3/4">
                                    <div class="gap-2 mt-5">
                                        <a href="{{route('userdata.index')}}" class="inline-flex items-center px-3 py-2 font-medium focus:ring-4 focus:outline-none font-medium rounded-md text-sm px-4 py-2 bg-red-600 hover:bg-red-700 focus:ring-red-800 font-arial">{{__('buttons.back')}}</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
