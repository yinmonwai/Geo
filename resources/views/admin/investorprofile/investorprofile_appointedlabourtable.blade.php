<div class="appointed_labour_table">
    <div class="relative overflow-x-auto sm:rounded-lg mt-1 space-y-6">
        <table class="w-full font-arial text-sm text-white-200 text-center">
            <thead
                class="bg-white text-gray-700 font-semibold border-b-2">
                <tr>
                    <td class="py-3 pl-2">{{__('companyprofile.no')}}</td>
                    <td>{{__('companyprofile.name')}}</td>
                    <td>{{__('detail.image')}}</td>
                    <td>{{__('detail.labourtype')}}</td>
                    <td>{{__('detail.passport')}}</td>
                    <td>{{__('detail.gender')}}</td>
                    <td>Action</td>
                </tr>
            </thead>
            <tbody>
                @foreach ($appointedLabour as $labour)
                    <tr
                        class="border-b h-12 bg-white border-gray-200 hover:bg-gray-100 text-gray-700">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $labour->name }}</td>
                        <td class="flex justify-center items-center py-3">
                            <img class="w-16 h-16 rounded-full ring-1 ring-gray-200" src="{{asset('storage/'.$labour->image)}}" alt="">
                        </td>
                        <td>{{ $labour->labourType->name }}
                            <input type="hidden" id="profileId" value="{{ $labour->profile_id }}">
                        </td>
                        <td>{{ $labour->passport }}</td>
                        <td>{{ $labour->gender == 1 ? 'Female' : 'Male'}}</td>
                        <td>
                            <button type="button" id="appointed_labour_btn" value="{{ $labour->id }}" class="text-white bg-[#2112ff] hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-3 py-1.5 mr-2 my-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">Detail</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="appointed_labour_pagination font-arial mt-4">
        {{$appointedLabour->links()}}
    </div>
</div>
