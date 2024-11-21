
<div class="report_table">
    <div class="relative sm:rounded-lg mt-1 space-y-6">
        <div class="overflow-auto whitespace-nowrap">
            <table id="my-table" class="min-w-full font-arial text-sm text-white-200 text-center">
                <thead
                    class="bg-white text-gray-700 font-semibold border-b-2">
                    <tr>
                        <td class="py-3 w-16">{{__('companyprofile.no')}}</td>
                        <td>{{__('companyprofile.c_name')}}</td>
                        <td>{{__('companyprofile.investment_name')}}</td>
                        <td>{{__('companyprofile.p_no') }}</td>
                        <td>{{__('companyprofile.p_date') }}</td>
                        <td>{{__('companyprofile.p_type') }}</td>
                        <td>{{__('companyprofile.c_reg_no')}}</td>
                        <td>{{__('investorlocation.country')}}</td>
                        <td class="w-1/4">{{__('companyprofile.c_location')}}</td>
                        <td>{{__('userdata.lati')}}</td>
                        <td>{{__('userdata.longi')}}</td>
                        <td>{{__('companyprofile.business_detail') }}</td>
                        <td>{{__('companyprofile.p_local')}}</td>
                        <td>{{__('companyprofile.p_foreign')}}</td>
                        <td>{{__('detail.brand')}}</td>
                        <td>{{__('contribution.proposal_mmk')}}</td>
                        <td>{{__('contribution.proposal_usd')}}</td>
                        <td>{{__('buttons.terminate')}}</td>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($profiles as $profile)
                        @php
                           $proposal_mmk = $profile->capitals && $profile->capitals->isNotEmpty()
                            ? $profile->capitals->where('is_proposal', 1)->sum('amount_mmk')
                            : '-';

                            $proposal_usd = $profile->capitals && $profile->capitals->isNotEmpty()
                                ? $profile->capitals->where('is_proposal', 1)->sum('amount')
                                : '-';
                        @endphp
                        <tr
                            class="border-b h-12 bg-white border-gray-200 hover:bg-gray-100 text-gray-700">
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $profile->company_name == null ? '-' : $profile->company_name }}</td>
                            <td>{{ $profile->form_of_invest_id == null ? '-' : $profile->form_of_invest->name }}</td>
                            <td>{{ $profile->permit_no == null ? '-' : $profile->permit_no }}</td>
                            <td>{{ $profile->permit_date == null ? '-' : $profile->permit_date }}</td>
                            <td>{{ $profile->permit_type_id == null ? '-' : $profile->permit_type->name }}</td>
                            <td>{{ $profile->company_reg_no == null ? '-' : $profile->company_reg_no }}</td>
                            <td>{{ $profile->country_id ? $profile->country->name : '-' }}</td>
                            @if ($profile->township_id == null || $profile->district_id == null || $profile->region_id == null )
                                <td>-</td>
                            @else
                                <td class="w-1/4">{{ $profile->land_plot_no }} / {{ $profile->land_measure_no }} / {{($profile->businesszone ? ($profile->businesszone->name == 'Other Zone' ? $profile->other_businesszone : $profile->businesszone->name_mm . '/')  : '')}} {{ $profile->village }} / {{ $profile->townships->name_mm }} / {{ $profile->districts->name_mm }} / {{ $profile->region->name_mm }}</td>
                            @endif
                            <td>{{ $profile->geolocation ? $profile->geolocation[0] : '-' }}</td>
                            <td>{{ $profile->geolocation ? $profile->geolocation[1] : '-' }}</td>
                            <td>{{ $profile->type_of_business == null ? '-' : $profile->type_of_business }}</td>
                            <td>{{ $profile->proposal_local ? $profile->proposal_local : '-' }}</td>
                            <td>{{ $profile->proposal_foreign ? $profile->proposal_foreign : '-' }}</td>
                            <td>{{ $profile->received_letter_brandname ? $profile->received_letter_brandname : '-' }}</td>
                            <td>{{ $proposal_mmk }}</td>
                            <td>{{ $proposal_usd }}</td>
                            <td>{{ $profile->terminate == 1 ? 'Yes' : 'No' }}</td>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="pagination font-arial mt-4">
        {{$profiles->links()}}
    </div>
</div>
