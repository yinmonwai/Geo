<div class="investorprofile-data1">
    <div class="relative overflow-x-auto sm:rounded-lg mt-1 space-y-6">
        <table id="investorprofile_table1" class="w-full font-arial text-sm text-white-200 text-center">
            <thead
                class="bg-white text-gray-700 font-semibold border-b-2">
                <tr>
                    <td class="py-3 pl-2">{{__('companyprofile.no')}}</td>
                    <td>{{__('companyprofile.c_name')}}</td>
                    <td>{{__('companyprofile.c_reg_no')}}</td>
                    <td>{{__('companyprofile.p_no')}}</td>
                    <td>{{__('companyprofile.p_date')}}</td>
                    {{-- <td>{{__('companyprofile.p_type')}}</td> --}}
                    <td>{{__('companyprofile.username')}}</td>
                    <td>{{__('buttons.terminate')}}</td>
                    <td>{{__('buttons.action')}}</td>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    @php
                        if (($user->profile->admin_remark && $user->profile->remark_status == 0) && $user->profile->admin_remark) {
                            $bgColorClass = 'bg-yellow-200 hover:bg-yellow-300';
                        }
                        elseif ($user->profile->admin_remark && $user->profile->remark_status == 1) {
                            $bgColorClass = 'bg-green-200 hover:bg-green-300';
                        }
                        elseif ($user->profile->admin_remark == null) {
                            $bgColorClass = 'bg-white hover:bg-gray-100';
                        }
                    @endphp
                    <tr class="border-b h-12 border-gray-200 text-gray-700 {{ $bgColorClass }}">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $user->profile->company_name }}</td>
                        <td>{{ $user->profile->company_reg_no }}</td>
                        <td>{{ $user->profile->permit_no }}</td>
                        <td>{{ $user->profile->permit_date }}</td>
                        {{-- <td>{{ $user->profile?->permit_type?->name }}</td> --}}
                        <td>{{ $user->email}}</td>
                        <td>{{ $user->profile->terminate == 1 ? 'Yes' : 'No'}}</td>
                        <td>
                            <div class="inline-flex gap-2">
                                    @if ($user->profile->geolocation)
                                        <a href="{{ route('map', ['geo' => $user->profile->geolocation, 'from_profile' => 1]) }}" class="font-medium text-blue-500 hover:underline">
                                            {{__('buttons.map')}}
                                        </a>
                                        <p>|</p>
                                    @endif
                                    <a href="{{route('investorprofile.show',$user->profile->id)}}" class="font-medium text-blue-500 hover:underline">
                                        {{__('buttons.view')}}
                                    </a>
                                    <p>|</p>
                                    <a href="{{route('investorprofile.edit',$user->id)}}" class="font-medium text-blue-500 hover:underline i_profile_edit">
                                        {{__('buttons.edit')}}
                                    </a>
                                    <p>|</p>
                                    <form method="post" id="delete_account_{{$user->id}}"
                                        action="{{ url('/delete_account/' . $user->id) }}">
                                        @csrf
                                        @method('delete')
                                        <button class="delete_account font-medium text-blue-500 hover:underline" value="{{$user->id}}">
                                            {{__('buttons.del')}}
                                        </button>
                                    </form>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="investorprofile_paginate font-arial mt-4">
        {{$users->links()}}
    </div>
</div>
