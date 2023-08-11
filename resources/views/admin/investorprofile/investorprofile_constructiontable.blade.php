<div class="adminconstruction_table_data">
    <div class="relative overflow-x-auto sm:rounded-lg mt-1 space-y-6">
        <table id="construction_table" class="w-full font-arial text-sm text-white-200 text-center">
            <thead
                class="bg-white text-gray-700 font-semibold border-b-2">
                <tr>
                    <td class="py-3 w-16">{{__('companyprofile.no')}}</td>
                    <td>{{ __('companyprofile.status') }}</td>
                    <td>{{ __('companyprofile.construction_start_date') }}</td>
                    <td>{{ __('companyprofile.construction_end_date') }}</td>
                    <td class="w-28">{{__('companyprofile.construction_period_time')}}</td>
                    <td>{{ __('companyprofile.meeting_no') }}</td>
                    <td>{{ __('companyprofile.meeting_date') }}</td>
                </tr>
            </thead>
            <tbody>
                @foreach ($constructions as $construction)
                    <tr
                        class="border-b h-12 bg-white border-gray-200 hover:bg-gray-100 text-gray-700">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $construction->status->name }}</td>
                        <td>{{ $construction->construction_start }}</td>
                        <td>{{ $construction->construction_end }}</td>
                        <td class="w-1/5">
                            @if ($construction->year)
                                {{ $construction->year }} {{__('companyprofile.year')}}
                            @endif

                            @if ($construction->month)
                                {{ $construction->month }} {{ __('companyprofile.month') }}
                            @endif

                            @if ($construction->day)
                                {{ $construction->day }} {{__('companyprofile.day')}}
                            @endif
                        </td>
                        <td>{{ $construction->meeting_number }}</td>
                        <td>{{ $construction->meeting_date }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="adminconstruction_pagination font-arial mt-4">
        {{$constructions->links()}}
    </div>
</div>
