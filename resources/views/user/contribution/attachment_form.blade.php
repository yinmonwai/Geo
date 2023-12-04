<form class="grid gap-4 mb-3" id="contribution_attach_form">
    @foreach ($budget_periods as $period)
        <div class="border rounded-lg p-4 flex flex-row gap-4">
            <div class="mb-2 inline-flex items-center justify-center w-6 h-6 text-sm font-bold text-white bg-greenprimary rounded-full -top-2 -end-2">{{$loop->index + 1}}</div>
            <div class="mb-2 w-1/4">
                <label class="text-gray-600 text-sm font-arial font-semibold">{{ __('contribution.from') }}</label>
                @if ($period->from)
                    <input type="text" value="{{ $period->from->formatLocalized('%B %Y') }}" disabled class="mt-1 text-sm block w-full font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm">
                @else
                    <input type="text" value="There is no selected From-Period." disabled class="mt-1 text-sm block w-full font-arial border-gray-300 bg-white text-red-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm">
                @endif
            </div>

            <div class="mb-2 w-1/4">
                <label class="text-gray-600 text-sm font-arial font-semibold">{{ __('contribution.to') }}</label>
                @if ($period->to)
                    <input type="text" value="{{ $period->to->formatLocalized('%B %Y') }}" disabled class="mt-1 text-sm block w-full font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm">
                @else
                    <input type="text" value="There is no selected To-Period." disabled class="mt-1 text-sm block w-full font-arial border-gray-300 bg-white text-red-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm">
                @endif
            </div>
            @if ($period->to && $period->from)
                <div class="mb-2 w-1/4">
                    <label class="text-gray-600 text-sm font-arial font-semibold">{{ __('contribution.bank_statement') }}</label>
                    <div class="flex items-center">
                        <input id="contribution_attach{{$period->id}}" accept="application/pdf" name="contribution_attach{{$period->id}}" type="file" class="block w-full text-sm border rounded-lg cursor-pointer text-gray-700 focus:outline-none bg-white border-gray-300 placeholder-gray-400 mt-1 font-arial">
                        @if ($period->capital_attach?->attach != '')
                            <a href="{{asset('/storage/'.$period->capital_attach->attach)}}" class="ml-2 bg-[#2112ff] hover:bg-blue-600 text-white px-3 py-2 rounded-full text-sm transition duration-300 ease-in-out">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" />
                                </svg>
                            </a>
                        @endif
                    </div>
                </div>
                <div class="mb-2 w-1/4">
                    <label class="text-gray-600 text-sm font-arial font-semibold">{{ __('contribution.import_declaration') }}</label>
                    <div class="flex items-center">
                        <input id="import_declaration_attach{{$period->id}}" accept="application/pdf" name="import_declaration{{$period->id}}" type="file" class="block w-full text-sm border rounded-lg cursor-pointer text-gray-700 focus:outline-none bg-white border-gray-300 placeholder-gray-400 mt-1 font-arial">
                        @if ($period->capital_attach?->import_declaration != '')
                            <a href="{{asset('/storage/'.$period->capital_attach->import_declaration)}}" class="ml-2 bg-[#2112ff] hover:bg-blue-600 text-white px-3 py-2 rounded-full text-sm transition duration-300 ease-in-out">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" />
                                </svg>
                            </a>
                        @endif
                    </div>
                </div>
            @endif
            <input type="hidden" value="{{$period->profile_id}}" id="profile_id" name="profile_id">
            <input type="hidden" value="{{$period->id}}" id="period_id{{$period->id}}" name="period_id{{$period->id}}">
        </div>
    @endforeach
</form>
<button type="button" id="contribution_save" class="ml-auto flex gap-2 whitespace-nowrap rounded-md px-4 py-2 transition duration-300 bg-greenprimary hover:bg-green-700 focus:ring-green-800 font-arial text-white text-sm">Save</button>

