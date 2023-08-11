<div class="admininvestor_table_data">
    <div class="relative overflow-x-auto sm:rounded-lg mt-1 space-y-6">
        <table id="admininvestor_table" class="w-full font-arial text-sm text-white-200 text-center">
            <thead
                class="bg-white text-gray-700 font-semibold border-b-2">
                <tr>
                    <td class="py-3 w-16">{{__('companyprofile.no')}}</td>
                    <td>{{__('companyprofile.status')}}</td>
                    <td>{{__('companyprofile.name')}}</td>
                    <td>{{__('companyprofile.email')}}</td>
                    <td>{{__('companyprofile.ph_no')}}</td>
                    <td>{{__('companyprofile.meeting_no')}}</td>
                    <td>{{__('companyprofile.meeting_date')}}</td>
                </tr>
            </thead>
            <tbody>
                @foreach ($investornames as $investor)
                    <tr
                        class="border-b h-12 bg-white border-gray-200 hover:bg-gray-100 text-gray-700">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $investor->status?->name }}</td>
                        <td>{{ $investor->name }}</td>
                        <td>{{ $investor->email }}</td>
                        <td>{{ $investor->phone }}</td>
                        <td>{{ $investor->meeting_number }}</td>
                        <td>{{ $investor->meeting_date }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="admininvestor_pagination font-arial mt-4">
        {{$investornames->links()}}
    </div>
</div>
