<div class="table-data1">
    <div class="relative overflow-x-auto sm:rounded-lg mt-1 space-y-6">
        <table id="my-table1" class="w-full font-arial text-sm text-white-200 text-center">
            <thead
                class="bg-white text-gray-700 font-semibold border-b-2">
                <tr>
                    <td class="py-3 pl-2">{{__('buttons.no')}}</td>
                    <td>{{__('companyprofile.c_name')}}</td>
                    <td>{{__('companyprofile.c_reg_no')}}</td>
                    <td>{{__('companyprofile.p_no')}}</td>
                    <td>{{__('companyprofile.p_date')}}</td>
                    <td>{{__('companyprofile.contact_person_name')}}</td>
                    <td>{{__('companyprofile.contact_person_phone')}}</td>
                    <td>{{__('buttons.action')}}</td>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    <tr
                        class="border-b h-12 bg-white border-gray-200 hover:bg-gray-100 text-gray-700">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $user->profile->company_name ?? '-' }}</td>
                        <td>{{ $user->profile->company_reg_no ?? '-' }}</td>
                        <td>{{ $user->profile?->permit_no }}</td>
                        <td>{{ $user->profile?->permit_date }}</td>
                        <td>{{ $user->profile?->contact_person_name}}</td>
                        <td>{{ $user->profile?->contact_person_phone }}</td>
                        <td>
                            <div class="inline-flex gap-2">
                                <form method="post" id="approve_mail_{{$user->id}}"
                                    action="{{ route('users.approve', $user) }}">
                                    @csrf
                                    @method('patch')
                                    <button value="{{$user->id}}" class="company_approve font-medium text-blue-500 hover:underline">
                                        {{__('buttons.approve')}}
                                        {{-- <svg xmlns="http://www.w3.org/2000/svg" width="16"
                                            height="16" fill="white"
                                            class="bi bi-check" viewBox="0 0 16 16">
                                            <path
                                                d="M10.97 4.97a.75.75 0 0 1 1.07 1.05l-3.99 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425a.267.267 0 0 1 .02-.022z" />
                                        </svg> --}}
                                    </button>
                                    <input type="hidden" name="admin_remark" id="admin_remark"/>
                                </form>
                                <p>|</p>
                                <form method="post" id="reject_mail_{{$user->id}}"
                                    action="{{ route('users.reject', $user) }}">
                                    @csrf
                                    @method('delete')
                                    <button class="company_reject font-medium text-blue-500 hover:underline" value="{{$user->id}}">
                                        {{__('buttons.reject')}}
                                        {{-- <svg xmlns="http://www.w3.org/2000/svg" width="16"
                                            height="16" fill="white" class="bi bi-x"
                                            viewBox="0 0 16 16">
                                            <path
                                                d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708z" />
                                        </svg> --}}
                                    </button>
                                </form>
                            </div>

                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="paginate1 font-arial mt-4">
        {{$users->links()}}
    </div>
</div>
