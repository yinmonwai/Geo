<div class="adminhrmanager_table_data">
    <div class="relative overflow-x-auto sm:rounded-lg mt-1 space-y-6">
        <table id="hrmanager_table" class="w-full font-arial text-sm text-white-200 text-center">
            <thead
                class="bg-white text-gray-700 font-semibold border-b-2">
                <tr>
                    <td class="py-3 w-16">{{__('companyprofile.no')}}</td>
                    <td>{{__('companyprofile.name')}}</td>
                    <td>{{__('companyprofile.ph_no')}}</td>
                    <td>{{__('companyprofile.email')}}</td>
                </tr>
            </thead>
            <tbody>
                @foreach ($hrmanagers as $hrmanager)
                    <tr
                        class="border-b h-12 bg-white border-gray-200 hover:bg-gray-100 text-gray-700">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $hrmanager->name }}</td>
                        <td>{{ $hrmanager->phone }}</td>
                        <td>{{ $hrmanager->email }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="adminhrmanager_pagination font-arial mt-4">
        {{$hrmanagers->links()}}
    </div>
</div>
