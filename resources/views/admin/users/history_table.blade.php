<div class="history-table-data">
    <div class="relative overflow-x-auto sm:rounded-lg mt-1 space-y-6">
        <table id="history-table" class="w-full font-arial text-sm text-white-200 text-center">
            <thead
                class="bg-white text-gray-700 font-semibold border-b-2">
                <tr>
                    <td class="py-3 pl-2">{{__('buttons.no')}}</td>
                    <td>{{__('companyprofile.name')}}</td>
                    <td>{{__('companyprofile.email')}}</td>
                    <td>{{__('companyprofile.c_name')}}</td>
                    <td>{{__('companyprofile.c_reg_no')}}</td>
                    <td>{{__('companyprofile.p_no')}}</td>
                    <td>{{__('companyprofile.p_date')}}</td>
                    <td>{{__('companyprofile.action')}}</td>
                </tr>
            </thead>
            <tbody>
                @foreach ($companies as $company)
                    <tr
                        class="border-b h-12 bg-white border-gray-200 hover:bg-gray-100 text-gray-700">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $company->name }}</td>
                        <td>{{ $company->email }}</td>
                        <td>{{ $company->company_name ?? '-' }}</td>
                        <td>{{ $company->company_reg_no ?? '-' }}</td>
                        <td>{{ $company->permit_no ?? '-' }}</td>
                        <td>{{ $company->permit_date ?? '-' }}</td>
                        <td>
                            {!! $company->active == 1 ? '<span class="bg-green-500 text-white text-xs font-medium me-2 px-2.5 py-1 rounded-full p-2">Approve</span>' : '<span class="bg-red-500 text-white text-xs font-medium me-2 px-2.5 py-1 rounded-full p-2">Reject</span>' !!}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="history_paginate font-arial mt-4">
        {{$companies->links()}}
    </div>
</div>
