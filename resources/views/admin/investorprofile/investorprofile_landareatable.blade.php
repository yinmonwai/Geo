<div class="land_area_table">
    <div class="relative overflow-x-auto sm:rounded-lg mt-1 space-y-6">
        <table class="w-full font-arial text-sm text-white-200 text-center">
            <thead
                class="bg-white text-gray-700 font-semibold border-b-2">
                <tr>
                    <td class="py-3 pl-2">{{__('companyprofile.no')}}</td>
                    <td>{{__('investorlocation.status')}}</td>
                    <td>{{__('investorlocation.l_area')}}</td>
                    <td>{{__('investorlocation.condition') }}</td>
                    <td>{{__('companyprofile.meeting_date')}}</td>
                    <td>{{__('companyprofile.meeting_no') }}</td>
                </tr>
            </thead>
            <tbody>
                @foreach ($landArea as $l_area)
                    <tr
                        class="border-b h-12 bg-white border-gray-200 hover:bg-gray-100 text-gray-700">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $l_area->status->name}}
                            <input type="hidden" id="profileId" value="{{ $l_area->profile_id }}">
                        </td>
                        <td>{{ $l_area->area }}</td>
                        @if ($l_area->condition == '1')
                            <td>Increase</td>
                        @elseif ($l_area->condition == '0')
                            <td>Decrease</td>
                        @elseif ($l_area->condition == null)
                            <td>-</td>
                        @endif
                        <td>{{ $l_area->meeting_date }}</td>
                        <td>{{ $l_area->meeting_number}}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="land_area_pagination font-arial mt-4">
        {{$landArea->links()}}
    </div>
</div>
