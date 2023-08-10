<div class="construction_table_data">
    <div class="relative overflow-x-auto sm:rounded-lg mt-1 space-y-6">
        <table id="construction-table" class="w-full font-arial text-sm text-white-200 text-center">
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
                    <td>{{ __('companyprofile.action') }}</td>
                    <td>
                        <a id="construction_period" class="inline-flex font-arial text-semibold uppercase items-center px-2 py-2 text-xs font-medium text-center rounded-lg focus:ring-2 focus:outline-none bg-greenprimary hover:bg-green-500 focus:ring-green-700">
                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="white" class="bi bi-plus" viewBox="0 0 16 16">
                                <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4z"/>
                            </svg>
                        </a>
                    </td>
                </tr>
            </thead>

            <tbody id="constructionBody">
                    @foreach ($constructionData as $data)
                    <tr
                        class="border-b h-12 bg-white border-gray-200 hover:bg-gray-100 text-gray-700">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $data->status->name }}</td>
                        <td>{{ $data->construction_start }}</td>
                        <td>{{ $data->construction_end }}</td>
                        <td class="w-1/5">
                            @if ($data->year)
                                {{ $data->year }} {{__('companyprofile.year')}}
                            @endif

                            @if ($data->month)
                                {{ $data->month }} {{ __('companyprofile.month') }}
                            @endif

                            @if ($data->day)
                                {{ $data->day }} {{__('companyprofile.day')}}
                            @endif
                        </td>
                        <td>{{ $data->meeting_number }}</td>
                        <td>{{ $data->meeting_date }}</td>
                        <td>
                            <div class="inline-flex gap-2">
                                <button value="{{$data->id}}" class="construction_edit font-medium text-blue-500 hover:underline">
                                    {{__('buttons.edit')}}
                                </button>
                                <p>|</p>
                                <button id="construction_delete" value="{{$data->id}}" class="construction_delete font-medium text-blue-500 hover:underline">
                                    {{__('buttons.del')}}
                                </button>
                            </div>
                        </td>
                        <td></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="construction-pagination font-arial mt-4">
        {{$constructionData->links()}}
    </div>
</div>

