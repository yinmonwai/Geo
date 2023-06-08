<div class="admindirector_table_data">
    <div class="relative overflow-x-auto sm:rounded-lg mt-1 space-y-6">
        <table id="admindirector_table" class="w-full font-arial text-sm text-white-200 text-center">
            <thead
                class="bg-white text-gray-700 font-semibold border-b-2">
                <tr>
                    <td class="py-3 w-16">No.</td>
                    <td>Name</td>
                    <td>Passport/NRC</td>
                    <td>Address</td>
                    <td>Phone</td>
                    <td>Email</td>
                    <td>Nationality</td>
                </tr>
            </thead>
            <tbody>
                @foreach ($directors as $director)
                    <tr
                        class="border-b h-12 bg-white border-gray-200 hover:bg-gray-100 text-gray-700">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $director->name }}</td>
                        <td>{{ $director->passport_nrc }}</td>
                        <td>{{ $director->address }}</td>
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
