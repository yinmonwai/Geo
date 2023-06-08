<div class="adminshareholder_table_data">
    <div class="relative overflow-x-auto sm:rounded-lg mt-1 space-y-6">
        <table id="adminshareholder_table" class="w-full font-arial text-sm text-white-200 text-center">
            <thead
                class="bg-white text-gray-700 font-semibold border-b-2">
                <tr>
                    <td class="py-3 w-16">No.</td>
                    <td>Name</td>
                    <td>Designation</td>
                    <td>Passport/NRC</td>
                    <td>Address</td>
                    <td>Phone</td>
                    <td>Email</td>
                    <td>Nationality</td>
                </tr>
            </thead>
            <tbody>
                @foreach ($shareholders as $shareholder)
                    <tr
                        class="border-b h-12 bg-white border-gray-200 hover:bg-gray-100 text-gray-700">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $shareholder->name }}</td>
                        <td>{{ $shareholder->designation }}</td>
                        <td>{{ $shareholder->passport_nrc }}</td>
                        <td>{{ $shareholder->address }}</td>
                        <td>{{ $shareholder->phone }}</td>
                        <td>{{ $shareholder->email }}</td>
                        <td>{{ $shareholder->nationality->name }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="adminshareholder_pagination font-arial mt-4">
        {{$shareholders->links()}}
    </div>
</div>
