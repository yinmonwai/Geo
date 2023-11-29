<div class="issue_table_wrapper">
    <div class="relative overflow-x-auto sm:rounded-lg mt-1 space-y-6">
        <table id="issue_table" class="w-full font-arial text-sm text-white-200 text-center">
            <thead
                class="bg-white text-gray-700 font-semibold border-b-2">
                <tr>
                    <td class="py-3 w-16">{{__('companyprofile.no')}}</td>
                    <td>{{__('companyprofile.c_name')}}</td>
                    <td>{{__('issue.subject')}}</td>
                    <td>{{__('issue.issue')}}</td>
                    <td>{{__('companyprofile.status')}}</td>
                    <td class="w-28">{{__('companyprofile.action')}}</td>
                </tr>
            </thead>
            <tbody>
                @foreach ($issues as $issue)
                    <tr
                        class="border-b h-12 bg-white border-gray-200 hover:bg-gray-100 text-gray-700">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $issue->profile->company_name }}</td>
                        <td>{{ $issue->subject }}</td>
                        <td>{{ $issue->issue }}</td>
                        <td>
                            @if ($issue->condition_status->id == 1)
                                <span class="bg-blue-100 text-blue-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded">{{ $issue->condition_status->name }}</span>
                            @elseif ($issue->condition_status->id == 2)
                                <span class="bg-green-100 text-green-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded">{{ $issue->condition_status->name }}</span>
                            @elseif ($issue->condition_status->id == 3)
                                <span class="bg-yellow-100 text-yellow-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded">{{ $issue->condition_status->name }}</span>
                            @elseif ($issue->condition_status->id == 4)
                                <span class="bg-red-100 text-red-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded">{{ $issue->condition_status->name }}</span>
                            @elseif ($issue->condition_status->id == 5)
                                <span class="bg-purple-100 text-purple-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded">{{ $issue->condition_status->name }}</span>
                            @elseif ($issue->condition_status->id == 6)
                                <span class="bg-pink-100 text-pink-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded">{{ $issue->condition_status->name }}</span>
                            @endif
                        </td>
                        @if ($issue->condition_status->id == 5 && auth()->user()->admin_type_id == 1)
                            <td>
                                <div class="inline-flex gap-2">
                                    <button value="{{$issue->id}}" class="issue_view font-medium text-blue-500 hover:underline">
                                        {{__('buttons.view')}}
                                    </button> |
                                    <button value="{{$issue->id}}" data-approve="2" class="issue_approve font-medium text-blue-500 hover:underline">
                                        {{__('buttons.approve')}}
                                    </button> |
                                    <button value="{{$issue->id}}" data-reply="3" class="issue_reply font-medium text-blue-500 hover:underline">
                                        {{__('buttons.reply')}}
                                    </button>
                                </div>
                            </td>
                        @elseif (auth()->user()->admin_type_id == 1 && $issue->condition_status->id == 1)
                            <td>
                                <button value="{{$issue->id}}" class="issue_view font-medium text-blue-500 hover:underline">
                                    {{__('buttons.view')}}
                                </button> |
                                <button value="{{$issue->id}}" data-submit="6" class="issue_submit font-medium text-blue-500 hover:underline">
                                    {{__('buttons.submit')}}
                                </button>
                            </td>
                        @elseif (auth()->user()->admin_type_id == 2 && $issue->condition_status->id == 6)
                            <td>
                                <button value="{{$issue->id}}" class="issue_view font-medium text-blue-500 hover:underline">
                                    {{__('buttons.view')}}
                                </button> |
                                <button value="{{$issue->id}}" data-sendback="5" class="issue_sendback font-medium text-blue-500 hover:underline">
                                    {{__('buttons.sendback')}}
                                </button>
                            </td>
                        @elseif (auth()->user()->admin_type_id == 2 && $issue->condition_status->id != 6)
                        <td>
                            <button value="{{$issue->id}}" class="issue_view font-medium text-blue-500 hover:underline">
                                {{__('buttons.view')}}
                            </button>
                        </td>
                        @elseif (auth()->user()->admin_type_id == 1 && $issue->condition_status->id != 1 && $issue->condition_status->id != 5)
                            <td>
                                <button value="{{$issue->id}}" class="issue_view font-medium text-blue-500 hover:underline">
                                    {{__('buttons.view')}}
                                </button>
                            </td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="issue_pagination font-arial mt-4">
        {{$issues->links()}}
    </div>
</div>
