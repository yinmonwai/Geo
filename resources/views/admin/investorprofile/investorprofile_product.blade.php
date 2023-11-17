<div class="admin_product_table_wrapper">
    <div class="relative overflow-x-auto sm:rounded-lg mt-1 space-y-6">
        <table id="product_table" class="w-full font-arial text-sm text-white-200 text-center">
            <thead
                class="bg-white text-gray-700 font-semibold border-b-2">
                <tr>
                    <td class="py-3 w-16">{{__('investorlocation.no')}}</td>
                    <td>{{ __('companyprofile.status') }}</td>
                    <td>{{ __('detail.data') }}</td>
                </tr>
            </thead>

            <tbody>
                    @foreach ($products as $data)
                    <tr
                        class="border-b h-12 bg-white border-gray-200 hover:bg-gray-100 text-gray-700">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $data->status?->name }}</td>
                        <td>
                            <a href="{{ asset('storage/' . $data->product_attach) }}" class="ml-2 bg-[#2112ff] hover:bg-blue-600 text-white px-3 py-2 rounded-full text-sm transition duration-300 ease-in-out" id="product_attach">
                                {{__('buttons.view')}}
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="admin_product_pagination font-arial mt-4">
        {{$products->links()}}
    </div>
</div>

