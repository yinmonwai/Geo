<div class="investment_place_table">
    <div class="relative overflow-x-auto sm:rounded-lg mt-1 space-y-6">
        <table class="w-full font-arial text-sm text-white-200 text-center">
            <thead
                class="bg-white text-gray-700 font-semibold border-b-2">
                <tr>
                    <td class="py-3 pl-2">{{__('companyprofile.no')}}</td>
                    <td>{{__('investorlocation.status')}}</td>
                    <td>{{__('investorlocation.DT')}}</td>
                    <td>{{__('investorlocation.TS')}}</td>
                    <td>{{__('investorlocation.village')}}</td>
                    <td>{{__('investorlocation.industrial_zone')}}</td>
                    <td>{{__('companyprofile.meeting_date')}}</td>
                    <td>{{__('companyprofile.meeting_no') }}</td>
                    <td>Action</td>
                </tr>
            </thead>
            <tbody>
                @foreach ($investmentPlace as $i_place)
                    <tr
                        class="border-b h-12 bg-white border-gray-200 hover:bg-gray-100 text-gray-700">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $i_place->status->name}}</td>
                        <td>{{ $i_place->district->name_mm }}
                            <input type="hidden" id="profileId" value="{{ $i_place->profile_id }}">
                        </td>
                        <td>{{ $i_place->township->name_mm }}</td>
                        <td>{{ $i_place->village }}</td>
                        <td>{{ $i_place->industrial_zone ? $i_place->industrial_zone->name_mm : '-' }}</td>
                        <td>{{ $i_place->meeting_date }}</td>
                        <td>{{ $i_place->meeting_number}}</td>
                        <td>
                            <button type="button" id="investment_place_detail_btn" value="{{ $i_place->id }}" class="text-white bg-[#2112ff] hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-3 py-1.5 mr-2 my-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">Detail</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="investment_place_pagination font-arial mt-4">
        {{$investmentPlace->links()}}
    </div>
</div>
