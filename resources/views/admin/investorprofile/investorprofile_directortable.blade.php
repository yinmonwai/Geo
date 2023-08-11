<div class="admindirector_table_data">
    <div class="relative overflow-x-auto sm:rounded-lg mt-1 space-y-6">
        <table id="admindirector_table" class="w-full font-arial text-sm text-white-200 text-center">
            <thead
                class="bg-white text-gray-700 font-semibold border-b-2">
                <tr>
                    <td class="py-3 w-16">{{__('companyprofile.no')}}</td>
                    <td>{{__('companyprofile.name')}}</td>
                    <td>{{__('companyprofile.passport')}}</td>
                    {{-- <td>{{__('companyprofile.m_address')}}</td>
                    <td>{{__('companyprofile.f_address')}}</td> --}}
                    <td>{{__('companyprofile.ph_no')}}</td>
                    <td>{{__('companyprofile.email')}}</td>
                    <td>{{__('companyprofile.nation')}}</td>
                </tr>
            </thead>
            <tbody>
                @foreach ($directors as $director)
                    <tr
                        class="border-b h-12 bg-white border-gray-200 hover:bg-gray-100 text-gray-700">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $director->name }}</td>
                        <td>{{ $director->passport_nrc }}</td>
                        {{-- <td>{{ $director->address }}</td>
                        <td>{{ $director->f_address }}</td> --}}
                        <td>{{ $director->phone }}</td>
                        <td>{{ $director->email }}</td>
                        <td>{{ $director->nationality->name }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="admindirector_pagination font-arial mt-4">
        {{$directors->links()}}
    </div>
</div>
