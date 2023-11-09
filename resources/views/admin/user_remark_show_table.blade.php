<div class="user_remarkinfo_table_data">
    <table id="user_remarkinfo_table" class="w-full font-arial text-sm text-white-200 text-center">
        <thead
            class="bg-white text-gray-700 font-semibold border-b-2">
            <tr>
                <td class="py-3 w-16">{{__('companyprofile.no')}}</td>
                <td>{{__('companyprofile.name')}}</td>
            </tr>
        </thead>
        <tbody>
            @foreach ($submitted_remarks as $submitted_remark)
                <tr
                    class="border-b h-12 bg-white border-gray-200 hover:bg-gray-100 text-gray-700">
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $submitted_remark->company_name }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="submitted_remarks_pagination font-arial mt-4">
        {{$submitted_remarks->links()}}
    </div>
</div>
