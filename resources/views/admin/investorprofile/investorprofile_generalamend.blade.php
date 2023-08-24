<div class="general_amend_table">
    <div class="relative overflow-x-auto sm:rounded-lg mt-1 space-y-6">
        <table class="w-full font-arial text-sm text-white-200 text-center">
            <thead
                class="bg-white text-gray-700 font-semibold border-b-2">
                <tr>
                    <td class="py-3 pl-2">{{__('companyprofile.no')}}</td>
                    <td>{{__('investorlocation.status')}}</td>
                    <td>{{__('detail.g_info')}}</td>
                    <td>{{__('companyprofile.meeting_date')}}</td>
                    <td>{{__('companyprofile.meeting_no') }}</td>
                </tr>
            </thead>
            <tbody>
                @foreach ($generalAmend as $g_amend)
                    <tr
                        class="border-b h-12 bg-white border-gray-200 hover:bg-gray-100 text-gray-700">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $g_amend->status->name}}</td>
                        <td>{{ $g_amend->general_amend_information }} 
                            <input type="hidden" id="profileId" value="{{ $g_amend->profile_id }}">
                        </td>
                        <td>{{ $g_amend->meeting_date }}</td>
                        <td>{{ $g_amend->meeting_number}}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="general_amend_pagination font-arial mt-4">
        {{$generalAmend->links()}}
    </div>
</div>
