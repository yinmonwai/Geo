<div class="issue_table_wrapper">
    <div class="relative overflow-x-auto sm:rounded-lg mt-1 space-y-6">
        <table id="issue_table" class="w-full font-arial text-sm text-white-200 text-center">
            <thead
                class="bg-white text-gray-700 font-semibold border-b-2">
                <tr>
                    <td class="py-3 w-16">{{__('companyprofile.no')}}</td>
                    <td>{{__('issue.subject')}}</td>
                    <td>{{__('issue.issue')}}</td>
                    <td>{{__('issue.attachments')}}</td>
                    <td>{{__('companyprofile.status')}}</td>
                    <td class="w-28">{{__('companyprofile.action')}}</td>
                    <td>
                        <a id="issue_add" class="inline-flex font-arial text-semibold uppercase items-center px-2 py-2 text-xs font-medium text-center rounded-lg focus:ring-2 focus:outline-none bg-greenprimary hover:bg-green-500 focus:ring-green-700">
                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="white" class="bi bi-plus" viewBox="0 0 16 16">
                                <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4z"/>
                            </svg>
                        </a>
                    </td>
                </tr>
            </thead>
            <tbody>
                @foreach ($issues as $issue)
                    <tr
                        class="border-b h-12 bg-white border-gray-200 hover:bg-gray-100 text-gray-700">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $issue->subject }}</td>
                        <td>{{ $issue->issue }}</td>
                        <td>
                            <a href="{{ asset('storage/'.$issue->presented_letter) }}" class="inline-block transition duration-300 ease-in-out transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50">
                                <span class="inline-block bg-blue-500 hover:bg-blue-600 focus:bg-blue-600 text-white font-medium px-3 py-1 rounded">{{__('issue.presented_letter')}}</span>
                            </a>
                            <a href="{{ asset('storage/'.$issue->representative_letter) }}" class="inline-block transition duration-300 ease-in-out transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-opacity-50">
                                <span class="inline-block bg-green-500 hover:bg-green-600 focus:bg-green-600 text-white font-medium px-3 py-1 rounded">{{__('issue.representative_letter')}}</span>
                            </a>
                            <a href="{{ asset('storage/'.$issue->bod_resolution) }}" class="inline-block transition duration-300 ease-in-out transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-opacity-50">
                                <span class="inline-block bg-yellow-500 hover:bg-yellow-600 focus:bg-yellow-600 text-white font-medium px-3 py-1 rounded">{{__('issue.bod_resolution')}}</span>
                            </a>
                        </td>
                        <td>
                            @if ($issue->condition_status->id == 1 || $issue->condition_status->id == 5 || $issue->condition_status->id == 6)
                                <span class="bg-blue-100 text-blue-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded">In Process</span>
                            @elseif ($issue->condition_status->id == 2)
                                <span class="bg-green-100 text-green-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded">{{ $issue->condition_status->name }}</span>
                            @elseif ($issue->condition_status->id == 3)
                                <span class="bg-yellow-100 text-yellow-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded">{{ $issue->condition_status->name }}</span>
                            @elseif ($issue->condition_status->id == 4)
                                <span class="bg-red-100 text-red-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded">{{ $issue->condition_status->name }}</span>
                            @endif
                        </td>
                        @if ($issue->condition_status->id == 3)
                            <td>
                                <div class="inline-flex gap-2">
                                    <button value="{{$issue->id}}" class="issue_edit font-medium text-blue-500 hover:underline">
                                        {{__('buttons.edit')}}
                                    </button>
                                    <p>|</p>
                                    <button id="issue_delete" value="{{$issue->id}}" class="font-medium text-blue-500 hover:underline">
                                        {{__('buttons.del')}}
                                    </button>
                                </div>
                            </td>
                        @else
                            <td>
                                <span class="bg-purple-100 text-purple-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded">None</span>
                            </td>
                        @endif
                        <td></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="issue_pagination font-arial mt-4">
        {{$issues->links()}}
    </div>
</div>
