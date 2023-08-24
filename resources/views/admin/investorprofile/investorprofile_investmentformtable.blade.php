<div class="admin_investform_table">
    <div class="relative overflow-x-auto sm:rounded-lg mt-1 space-y-6">
        <table id="investmentform_table" class="w-full font-arial text-sm text-white-200 text-center">
            <thead
                class="bg-white text-gray-700 font-semibold border-b-2">
                <tr>
                    <td class="py-3 w-16">{{__('companyprofile.no')}}</td>
                    <td>{{ __('companyprofile.foi') }}</td>
                    <td>{{ __('companyprofile.status') }}</td>
                    <td>{{ __('companyprofile.meeting_no') }}</td>
                    <td>{{__('companyprofile.meeting_date')}}</td>
                    <td>{{ __('companyprofile.remark') }}</td>
                </tr>
            </thead>
            <tbody>
                    @foreach ($investmentForm as $i_form)
                        <tr
                            class="border-b h-12 bg-white border-gray-200 hover:bg-gray-100 text-gray-700">
                            <td>{{ $loop->iteration }} </td>
                            <td>{{ $i_form->investment->name }}
                                <input type="hidden" name="profileId" id="profileId" value="{{ $i_form->profile_id }}">
                            </td>
                            <td>{{ $i_form->status->name }}</td>
                            <td>{{ $i_form->meeting_number }}</td>
                            <td>{{ $i_form->meeting_date }}</td>
                            @if ($i_form->remark)
                                <td>{{ $i_form->remark }}</td>
                            @else
                                <td>{{ __('companyprofile.no_remark') }}</td>
                            @endif
                        </tr>
                    @endforeach
            </tbody>
        </table>
    </div>
    <div class="investment_form_pagination font-arial mt-4">
        {{$investmentForm->links()}}
    </div>
</div>
