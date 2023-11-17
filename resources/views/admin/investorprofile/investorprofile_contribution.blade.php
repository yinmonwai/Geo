
<form>
    <fieldset class="contents">
        <div class="capital_table_data">
            <div class="relative mt-1 space-y-6 overflow-x-auto">
                <table id="capital_table" class="table-auto border-collapse text-sm text-gray-800">
                    <thead class="bg-white text-gray-700">
                        <tr class="border">
                            <th class="min-w-[5rem] border p-2 font-arial" rowspan="3">{{__('contribution.no')}}</th>
                            <th class="-md left-[-0.5px] z-10 min-w-[5rem] border bg-white p-2 font-arial" rowspan="3">
                                {{__('contribution.con')}}
                            </th>
                            <th class="min-w-[21rem] border p-2 font-arial" rowspan="3"> {{__('contribution.type')}}</th>
                            <th class="min-w-[5rem] border p-2 font-arial" rowspan="2" colspan="2">{{__('contribution.proposal')}}</th>
                            <th class="border p-2" colspan="{{ count($budgetPeriods) }}">
                                <div class="inline-flex w-full items-center">
                                    <span class="flex-1 font-arial">{{__('contribution.actual')}}</span>
                                </div>
                            </th>
                            <th class="min-w-[8rem] border p-2" rowspan="2" colspan="2">{{__('buttons.balance')}}</th>
                        </tr>
                        <tr>
                            @foreach ($budgetPeriods as $budgetPeriod)
                                <td class="w-[10rem] space-y-0.5 border text-right">
                                    <div class="font-bold text-xs font-arial p-1">{{ $budgetPeriod->from?->format('d-M-y') }}</div>
                                    <div class="font-bold text-xs font-arial p-1">{{ $budgetPeriod->to?->format('d-M-y') }}</div>
                                </td>
                            @endforeach
                        </tr>
                        <tr>
                            <th class="min-w-[9rem] border p-1 font-arial">
                                {{ __('contribution.con_actual_usd') }}
                            </th>
                            <th class="min-w-[9rem] border p-1 font-arial">
                                {{ __('contribution.con_actual_mmk') }}
                            </th>

                            <th class="min-w-[5rem] border font-arial {{ count($budgetPeriods) != 0 ? 'hidden' : ''}}">
                                <div class="w-full flex">
                                    <span class="inline-block border-r w-[10rem] px-3 text-sm font-arial">{{ __('contribution.con_actual_usd') }}</span>
                                    <span class="inline-block w-[10rem] px-3 text-sm font-arial">{{ __('contribution.con_actual_mmk') }}</span>
                                </div>
                            </th>
                            @foreach ($budgetPeriods as $budgetPeriod)
                                <th class="min-w-[5rem] border p-1 font-arial">
                                    <div class="w-full flex">
                                        <span class="inline-block border-r w-[10rem] px-3 text-sm font-arial">{{ __('contribution.con_actual_usd') }}</span>
                                        <span class="inline-block w-[10rem] px-3 text-sm font-arial">{{ __('contribution.con_actual_mmk') }}</span>
                                    </div>
                                </th>
                            @endforeach
                            <th class="min-w-[9rem] border p-1 font-arial">
                                {{ __('contribution.con_actual_usd') }}
                            </th>
                            <th class="min-w-[9rem] border p-1 font-arial">
                                {{ __('contribution.con_actual_mmk') }}
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="min-w-[5rem] border p-2 font-arial text-center">1</td>
                            <td class="-md left-[-0.5px] z-10 min-w-[5rem] border bg-white p-2 font-arial text-center font-bold">Capital</td>
                            <td class="min-w-[21rem] border font-arial">
                                @foreach ($capitalTypes as $capitalType)
                                    @if ($capitalType->type == 'capital')
                                        <div class="{{ $capitalType->profile_id != null ? 'bg-green-200/50' : ''}} py-2 ps-2 {{ !$loop->first ? 'border-t' : 'border-none'}}">{{ $capitalType->name }}</div>
                                    @endif
                                @endforeach
                            </td>
                            @if (count($capitals) == 0)
                                @for ($i = 0; $i < 2; $i++)
                                    <td class="min-w-[5rem] border font-arial text-right">
                                        @foreach ($capitalTypes as $capitalType)
                                            @if ($capitalType->type == 'capital')
                                                <div class="bg-green-200/50 py-2 pe-2 {{ !$loop->first ? 'border-t' : 'border-none'}}">0</div>
                                            @endif
                                        @endforeach
                                    </td>
                                @endfor
                                <td class="min-w-[8rem] border font-arial text-right">
                                    @foreach ($capitalTypes as $capitalType)
                                        @if ($capitalType->type == 'capital')
                                            <div class="w-full flex">
                                                <span class="inline-block border-r w-[10rem] font-arial">
                                                    <div class="bg-green-200/50 py-2 pe-2 {{ !$loop->first ? 'border-t' : 'border-none'}}">0</div>
                                                </span>
                                                <span class="inline-block w-[10rem] text-sm font-arial">
                                                    <div class="bg-green-200/50 py-2 pe-2 {{ !$loop->first ? 'border-t' : 'border-none'}}">0</div>
                                                </span>
                                            </div>
                                        @endif
                                    @endforeach
                                </td>
                                @for ($i = 0; $i < 2; $i++)
                                    <td class="min-w-[5rem] border font-arial text-right">
                                        @foreach ($capitalTypes as $capitalType)
                                            @if ($capitalType->type == 'capital')
                                                <div class="py-2 pe-2 {{ !$loop->first ? 'border-t' : 'border-none'}}">0</div>
                                            @endif
                                        @endforeach
                                    </td>
                                @endfor
                            @else
                                <td class="min-w-[5rem] border font-arial text-right">
                                    @foreach ($capitals as $capital)
                                        @if ($capital->is_proposal == 1)
                                            <div class="bg-green-200/50 py-2 pe-2 {{ !$loop->first ? 'border-t' : 'border-none'}}">{{  $capital->amount ? $capital->amount : '0' }}</div>
                                        @endif
                                    @endforeach
                                </td>
                                <td class="min-w-[5rem] border font-arial text-right">
                                    @foreach ($capitals as $capital)
                                        @if ($capital->is_proposal == 1)
                                            <div class="bg-green-200/50 py-2 pe-2 {{ !$loop->first ? 'border-t' : 'border-none'}}">{{ $capital->amount_mmk }}</div>
                                        @endif
                                    @endforeach
                                </td>
                                @foreach ($budgetPeriods as $budgetPeriod)
                                    <td class="min-w-[8rem] border font-arial text-right">
                                        <div class="w-full flex">
                                            <span class="inline-block border-r font-arial">
                                                @foreach ($capitals as $capital)
                                                    @if ($budgetPeriod->id == $capital->budget_period_id && $capital->is_proposal == 0)
                                                        <div class="bg-green-200/50 w-[10rem] py-2 pe-2 {{ !$loop->first ? 'border-t' : 'border-none'}}">
                                                            {{ $capital->amount }}
                                                        </div>
                                                    @endif
                                                @endforeach
                                            </span>
                                            <span class="inline-block w-1/2 text-sm font-arial">
                                                @foreach ($capitals as $capital)
                                                    @if ($budgetPeriod->id == $capital->budget_period_id && $capital->is_proposal == 0)
                                                        <div class="bg-green-200/50 py-2 pe-2 {{ !$loop->first ? 'border-t' : 'border-none'}}">
                                                            {{ $capital->amount_mmk }}
                                                        </div>
                                                    @endif
                                                @endforeach
                                            </span>
                                        </div>
                                    </td>
                                @endforeach
                                <td class="min-w-[5rem] border text-right">
                                    @foreach ($total as $usdTotal)
                                        @if ($usdTotal->type == 'capital')
                                            <div class="py-2 pe-2 {{ !$loop->first ? 'border-t' : 'border-none'}}">
                                                {{ $usdTotal->proposal_1_amount - $usdTotal->proposal_0_amount }}
                                            </div>
                                        @endif
                                    @endforeach
                                </td>
                                <td class="min-w-[5rem] border text-right">
                                    @foreach ($total as $mmkTotal)
                                        @if ($mmkTotal->type == 'capital')
                                            <div class="py-2 pe-2 {{ !$loop->first ? 'border-t' : 'border-none'}}">
                                                {{ $mmkTotal->proposal_1_amount_mmk - $mmkTotal->proposal_0_amount_mmk }}
                                            </div>
                                        @endif
                                    @endforeach
                                </td>
                            @endif
                        </tr>

                        <tr>
                            <td class="min-w-[5rem] border p-2 font-arial text-center">2</td>
                            <td class="-md left-[-0.5px] z-10 min-w-[5rem] border bg-white p-2 font-arial text-center font-bold">NonCapital</td>
                            <td class="min-w-[21rem] border font-arial">
                                @foreach ($capitalTypes as $capitalType)
                                    @if ($capitalType->type == 'noncapital')
                                        <div class="{{ $capitalType->profile_id != null ? 'bg-green-200/50' : '' }} py-2 ps-2 {{ !$loop->last ? 'border-b' : 'border-none'}}">{{ $capitalType->name }}</div>
                                    @endif
                                @endforeach
                            </td>
                            @if (count($nonCapitals) == 0)
                                @for ($i = 0; $i < 2; $i++)
                                    <td class="min-w-[5rem] border font-arial text-right">
                                        @foreach ($capitalTypes as $capitalType)
                                            @if ($capitalType->type == 'noncapital')
                                                <div class="bg-green-200/50 py-2 pe-2 {{ !$loop->last ? 'border-b' : 'border-none'}}">0</div>
                                            @endif
                                        @endforeach
                                    </td>
                                @endfor
                                <td class="min-w-[8rem] border font-arial text-right">
                                    <div class="w-full flex">
                                        <span class="inline-block border-r w-[10rem] text-sm font-arial">
                                            @foreach ($capitalTypes as $capitalType)
                                                @if ($capitalType->type == 'noncapital')
                                                    <div class="bg-green-200/50 py-2 pe-2 {{ !$loop->last ? 'border-b' : 'border-none' }}">
                                                        0
                                                    </div>
                                                @endif
                                            @endforeach
                                        </span>
                                        <span class="inline-block w-1/2 text-sm font-arial">
                                            @foreach ($capitalTypes as $capitalType)
                                                @if ($capitalType->type == 'noncapital')
                                                    <div class="bg-green-200/50 py-2 pe-2 {{ !$loop->last ? 'border-b' : 'border-none'}}">
                                                        0
                                                    </div>
                                                @endif
                                            @endforeach
                                        </span>
                                    </div>
                                </td>
                                @for ($i = 0; $i < 2; $i++)
                                    <td class="min-w-[5rem] border font-arial text-right">
                                        @foreach ($capitalTypes as $capitalType)
                                            @if ($capitalType->type == 'noncapital')
                                                <div class="py-2 pe-2 {{ !$loop->last ? 'border-b' : 'border-none'}}">0</div>
                                            @endif
                                        @endforeach
                                    </td>
                                @endfor
                            @else
                                <td class="min-w-[5rem] border font-arial text-right">
                                    @foreach ($nonCapitals as $nonCapital)
                                        @if ($nonCapital->is_proposal == 1)
                                            <div class="bg-green-200/50 py-2 pe-2 {{ !$loop->last ? 'border-b' : 'border-none'}}">{{ $nonCapital->amount }}</div>
                                        @endif
                                    @endforeach
                                </td>
                                <td class="min-w-[5rem] border font-arial text-right">
                                    @foreach ($nonCapitals as $nonCapital)
                                        @if ($nonCapital->is_proposal == 1)
                                            <div class="bg-green-200/50 py-2 pe-2 {{ !$loop->last ? 'border-b' : 'border-none'}}">{{ $nonCapital->amount_mmk }}</div>
                                        @endif
                                    @endforeach
                                </td>
                                @foreach ($budgetPeriods as $budgetPeriod)
                                    <td class="min-w-[8rem] border font-arial text-right">
                                        <div class="w-full flex">
                                            <span class="inline-block border-r text-sm font-arial">
                                                @foreach ($nonCapitals as $nonCapital)
                                                    @if ($budgetPeriod->id == $nonCapital->budget_period_id && $nonCapital->is_proposal == 0)
                                                        <div class="bg-green-200/50 py-2 pe-2 w-[10rem] {{ !$loop->last ? 'border-b' : 'border-none' }}">
                                                            {{ $nonCapital->amount }}
                                                        </div>
                                                    @endif
                                                @endforeach
                                            </span>
                                            <span class="inline-block w-1/2 text-sm font-arial">
                                                @foreach ($nonCapitals as $nonCapital)
                                                    @if ($budgetPeriod->id == $nonCapital->budget_period_id && $nonCapital->is_proposal == 0)
                                                        <div class="bg-green-200/50 py-2 pe-2 {{ !$loop->last ? 'border-b' : 'border-none'}}">
                                                            {{ $nonCapital->amount_mmk }}
                                                        </div>
                                                    @endif
                                                @endforeach
                                            </span>
                                        </div>
                                    </td>
                                @endforeach
                                <td class="min-w-[5rem] border text-right">
                                    @foreach ($total as $usdTotal)
                                        @if ($usdTotal->type == 'noncapital')
                                            <div class="py-2 pe-2 {{ !$loop->first ? 'border-t' : 'border-none'}}">
                                                {{  $usdTotal->proposal_1_amount - $usdTotal->proposal_0_amount }}
                                            </div>
                                        @endif
                                    @endforeach
                                </td>
                                <td class="min-w-[5rem] border text-right">
                                    @foreach ($total as $mmkTotal)
                                        @if ($mmkTotal->type == 'noncapital')
                                            <div class="py-2 pe-2 {{ !$loop->first ? 'border-t' : 'border-none'}}">
                                                {{ $mmkTotal->proposal_1_amount_mmk - $mmkTotal->proposal_0_amount_mmk }}
                                            </div>
                                        @endif
                                    @endforeach
                                </td>
                            @endif
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th class="-md left-[-0.5px] z-10 border bg-white"></th>
                            <th class="-md left-[-0.5px] z-10 border bg-white"></th>
                            <th class="border p-2 text-center font-arial">{{__('buttons.total')}}</th>
                            <th class="border p-2 text-right tabular-nums">
                                <span>{{ $usdProposalTotal }}</span>
                            </th>
                            <th class="border p-2 text-right tabular-nums">
                                <span>{{ $mmkProposalTotal }}</span>
                            </th>

                           @if (count($capitals) == 0)
                                <th class="min-w-[8rem] border font-arial text-right">
                                    <div class="w-full flex">
                                        <span class="inline-block border-r w-[10rem] text-sm font-arial">
                                            <div class="pe-2">0</div>
                                        </span>
                                        <span class="inline-block w-[10rem] text-sm font-arial">
                                            <div class="pe-2">0</div>
                                        </span>
                                    </div>
                                </th>
                            @else
                                @foreach ($budgetPeriods as $budgetPeriod)
                                    <th class="min-w-[8rem] border font-arial text-right">
                                        <div class="w-full flex">
                                            <span class="inline-block border-r w-[10rem] text-sm font-arial">
                                                @foreach ($totalByPeriod as $usdTotalPeriod)
                                                    <div class="pe-2">{{ $budgetPeriod->id == $usdTotalPeriod->budget_period_id ? $usdTotalPeriod->total_usd_amount_by_period : '' }}</div>
                                                @endforeach
                                            </span>
                                            <span class="inline-block w-[10rem] text-sm font-arial">
                                                @foreach ($totalByPeriod as $usdTotalPeriod)
                                                    <div class="pe-2">{{ $budgetPeriod->id == $usdTotalPeriod->budget_period_id ? $usdTotalPeriod->total_mmk_amount_by_period : '' }}</div>
                                                @endforeach
                                            </span>
                                        </div>
                                    </th>
                                @endforeach
                            @endif
                            <th class="min-w-[5rem] border font-arial text-right">
                                <span class="pe-2">{{ $usdFinalTotal }}</span>
                            </th>
                            <th class="min-w-[5rem] border font-arial text-right">
                                <span class="pe-2">{{ $mmkFinalTotal }}</span>
                            </th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </fieldset>
</form>
