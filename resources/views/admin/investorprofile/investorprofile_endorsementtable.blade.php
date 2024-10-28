<div class="adminendorsement_table_data">
    <div class="relative overflow-x-auto sm:rounded-lg mt-1 space-y-6">
        <table id="endorsement_table" class="w-full font-arial text-sm text-white-200 text-center">
            <thead
                class="bg-white text-gray-700 font-semibold border-b-2">
                <tr>
                    <td class="py-3 w-16">{{__('companyprofile.no')}}</td>
                    <td>{{ __('companyprofile.status') }}</td>
                    <td>{{ __('companyprofile.endorsement_start_date') }}</td>
                    <td>{{ __('companyprofile.endorsement_end_date') }}</td>
                    <td class="w-28">{{__('companyprofile.endorsement_validity_time')}}</td>
                    <td>{{ __('companyprofile.meeting_no') }}</td>
                    <td>{{ __('companyprofile.meeting_date') }}</td>
                </tr>
            </thead>
            <tbody>
                @foreach ($endorsements as $endorsement)
                    <tr
                        class="border-b h-12 bg-white border-gray-200 hover:bg-gray-100 text-gray-700">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $endorsement->status->name }}</td>
                        <td>{{ $endorsement->endorsement_start }}</td>
                        <td>{{ $endorsement->endorsement_end }}</td>
                        <td class="w-1/5">
                            @if ($endorsement->year)
                                {{ $endorsement->year }} {{__('companyprofile.year')}}
                            @endif

                            @if ($endorsement->month)
                                {{ $endorsement->month }} {{ __('companyprofile.month') }}
                            @endif

                            @if ($endorsement->day)
                                {{ $endorsement->day }} {{__('companyprofile.day')}}
                            @endif
                        </td>
                        <td>{{ $endorsement->meeting_number }}</td>
                        <td>{{ $endorsement->meeting_date }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="adminendorsement_pagination font-arial mt-4">
        {{$endorsements->links()}}
    </div>
</div>
