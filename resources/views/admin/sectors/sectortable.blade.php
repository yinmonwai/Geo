<div class="sector-table-data">
    <div class="relative overflow-x-auto sm:rounded-lg mt-1 space-y-6">
        <table id="sector-table" class="w-full font-arial text-sm text-center">
            <thead
                class="bg-white text-gray-700 font-semibold border-b-2">
                <tr>
                    <td class="py-3 pl-2">{{__('companyprofile.no')}}</td>
                    <td>{{__('sector.icon')}}</td>
                    <td>{{__('sector.sec_name')}}</td>
                    <td>{{__('buttons.action')}}</td>
                </tr>
            </thead>
            <tbody>
                @foreach ($sectors as $sector)
                    <tr
                        class="border-b h-12 bg-white border-gray-200 hover:bg-gray-100 text-gray-700">
                        <td>{{ $loop->iteration }}</td>
                        <td class="flex justify-center items-center py-3">
                            <img class="w-16 h-16 rounded-full ring-1 ring-gray-200" src="{{ asset("/storage/$sector->icon") }}" alt="">
                        </td>
                        <td>{{ $sector->name }}</td>
                        <td>
                            <div class="inline-flex">
                                <button value="{{$sector->id}}" class="open-btn font-medium text-blue-500 hover:underline">
                                    {{__('buttons.edit')}}
                                </button>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{-- <div class="sectorpaginate font-arial mt-4">
        {{$sectors->links()}}
    </div> --}}
</div>
