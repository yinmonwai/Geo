<div class="issue_table_wrapper">
    <div class="relative overflow-x-auto sm:rounded-lg mt-1 space-y-6">
        <table id="issue_table" class="w-full font-arial text-sm text-white-200 text-center">
            <thead class="bg-white text-gray-700 font-semibold border-b-2">
                <tr>
                    <td class="py-3 w-16">{{__('companyprofile.no')}}</td>
                    <td>{{__('companyprofile.c_name')}}</td>
                    <td>{{__('issue.issue')}}</td>
                    <td>Officar</td>
                    <td>{{__('companyprofile.status')}}</td>
                    <td>{{__('buttons.assign')}}</td>
                    <td>{{__('issue.created_at')}}</td>

                    <td class="w-28">{{__('companyprofile.action')}}</td>
                </tr>
            </thead>
            <tbody>
                {{-- @dd($issues) --}}
                @foreach ($issues as $issue)
                <tr class="border-b h-12 bg-white border-gray-200 hover:bg-gray-100 text-gray-700">
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        <a href="{{route('investorprofile.show', $issue->profile->id)}}"
                            class="font-arial text-blue-500 hover:underline">
                            {{ $issue->profile->company_name }}
                        </a>
                    </td>
                    <td>{{ $issue->issue }}</td>
                    <td>
                        @if($issue->condition_status_id === 1)
                        {{'-'}}

                        @elseif($issue->condition_status_id === 7)
                        {{ $issue->case_officer ? $issue->case_officer->name : '-' }}
                        @elseif($issue->condition_status_id === 6)
                        {{ $issue->submitted_admin_id ? $issue->submitted_admin->name : '-' }}
                        @elseif($issue->condition_status_id === 5)
                        {{ $issue->sent_back_admin_id ? $issue->case_officer->name : '-' }}
                        @elseif($issue->condition_status_id === 8)
                        {{ $issue->reapply_admin_id ? $issue->reapply_admin->name : '-' }}
                        @elseif($issue->condition_status_id === 2)
                        {{'-'}}
                        @endif
                    </td>
                    <td>
                        @if ($issue->condition_status->id == 1)
                        <span
                            class="bg-blue-100 text-blue-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded">Applied</span>
                        @elseif ($issue->condition_status->id == 2)
                        <span class="bg-green-100 text-green-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded">{{
                            $issue->condition_status->name }}</span>
                        @elseif ($issue->condition_status->id == 3)
                        <span class="bg-yellow-100 text-yellow-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded">{{
                            $issue->condition_status->name }}</span>
                        @elseif ($issue->condition_status->id == 4)
                        <span class="bg-red-100 text-red-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded">{{
                            $issue->condition_status->name }}</span>
                        @elseif ($issue->condition_status->id == 5)
                        <span class="bg-purple-100 text-purple-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded">{{
                            $issue->condition_status->name }}</span>
                        @elseif ($issue->condition_status->id == 6)
                        <span class="bg-pink-100 text-pink-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded">{{
                            $issue->condition_status->name }}</span>
                        @elseif ($issue->condition_status->id == 7)
                        <span class="bg-red-100 text-red-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded">{{
                            $issue->condition_status->name }}</span>
                        @elseif ($issue->condition_status->id == 8)
                        <span class="bg-yellow-100 text-yellow-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded">{{
                            $issue->condition_status->name }}</span>
                        @endif
                    </td>
                    <td>{{ $issue->case_officer ? $issue->case_officer->name : '-' }}</td>
                    <td>{{ \Carbon\Carbon::parse($issue->created_at)->format('d-M-Y g:i A') }}</td>
                    <td>
                        <button value="{{$issue->id}}" data-condition="{{$issue->condition_status->id}}"
                            data-admin="{{auth()->user()->admin_type_id}}" data-co="{{$issue->case_officer_id}}"
                            data-admin_id="{{auth()->user()->id}}" data-submitted_admin="{{$issue->submitted_admin_id}}"
                            data-sentback_admin="{{$issue->sent_back_admin_id}}"
                            data-reapply_admin="{{$issue->reapply_admin_id}}"
                            class="issue_view font-medium text-blue-500 hover:underline">
                            {{__('buttons.view')}}
                        </button>
                        @if ($issue->condition_status->id == 4)
                        |
                        <button value="{{$issue->id}}" data-del="true"
                            class="issue_delete font-medium text-red-500 hover:underline">
                            {{__('buttons.del')}}
                        </button>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="issue_pagination font-arial mt-4" data-condition="">
        {{$issues->links()}}
    </div>
</div>