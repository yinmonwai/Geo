<div class="adminshareholder_table_data">
    <div class="relative overflow-x-auto whitespace-nowrap sm:rounded-lg mt-1 space-y-6">
        <table id="adminshareholder_table" class="w-full font-arial text-sm text-white-200 text-center">
            <thead
                class="bg-white text-gray-700 font-semibold border-b-2">
                <tr>
                    <td class="py-3 w-16">No.</td>
                    <td>Name</td>
                    <td>Passport/NRC</td>
                    <td>Email</td>
                    <td>Ratio</td>
                    <td>Nationality</td>
                    <td>Meeting Number</td>
                    <td>Meeting Date</td>
                    <td>Action</td>
                </tr>
            </thead>
            <tbody>
                @foreach ($shareholders as $shareholder)
                    <tr
                        class="border-b h-12 bg-white border-gray-200 hover:bg-gray-100 text-gray-700">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $shareholder->name }}</td>
                        <td>{{ $shareholder->passport_nrc }}</td>
                        <td>{{ $shareholder->email }}</td>
                        <td>{{ $shareholder->share_ratio }}</td>
                        <td>{{ $shareholder->nationality->name }}</td>
                        <td>{{ $shareholder->meeting_number }}</td>
                        <td>{{ $shareholder->meeting_date }}</td>
                        <td>
                            <button type="button" id="shareholder_detail_btn" value="{{ $shareholder->id }}" class="text-white bg-[#2112ff] hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-3 py-1.5 mr-2 my-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">Detail</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="adminshareholder_pagination font-arial mt-4">
        {{$shareholders->links()}}
    </div>
</div>
