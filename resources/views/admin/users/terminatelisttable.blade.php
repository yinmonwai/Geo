<div class="terminate_list_table">
    <div class="relative overflow-x-auto sm:rounded-lg mt-1 space-y-6">
        <table class="w-full font-arial text-sm text-white-200 text-center">
            <thead
                class="bg-white text-gray-700 font-semibold border-b-2">
                <tr>
                    <td class="py-3 pl-2">{{__('buttons.no')}}</td>
                    <td>{{__('companyprofile.c_name')}}</td>
                    <td>{{__('companyprofile.p_no')  }}</td>
                    <td>{{ __('companyprofile.business_detail') }}</td>
                    <td>{{ __('companyprofile.c_location') }}</td>
                    <td>{{__('companyprofile.meeting_date')}}</td>
                    <td>{{__('companyprofile.meeting_no')}}</td>
                </tr>
            </thead>
            <tbody>
                @foreach ($terminateList as $t_list)
                    <tr>
                        <td class="py-3 pl-2">{{ $loop->iteration }}</td>
                        <td>{{ $t_list->profile->company_name }}</td>
                        <td>{{ $t_list->profile->permit_no }}</td>
                        <td>{{ $t_list->profile->type_of_business }}</td>
                            @php
                                $address = [
                                    $t_list->profile->businesszone?->name_mm,
                                    $t_list->profile->region?->name_mm,
                                    $t_list->profile->districts?->name_mm,
                                    $t_list->profile->townships?->name_mm,
                                    $t_list->profile->village
                                ];

                                // Remove empty or null values from the array
                                $address = array_filter($address);

                                // Use implode only if there are non-empty values
                                $location = implode('၊ ', $address) ?: '';
                            @endphp
                        <td>{{ $location }}</td>
                        <td>{{$t_list->terminate_meeting_date}}</td>
                        <td>{{$t_list->terminate_meeting_number}}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="terminate_list_pagination font-arial mt-4">
        {{$terminateList->links()}}
    </div>
</div>
