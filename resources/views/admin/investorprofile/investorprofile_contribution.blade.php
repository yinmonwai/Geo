<form>
    <fieldset class="contents" :disabled="loading">
        <div class="capital_table_data">
            <div class="relative mt-1 space-y-6 overflow-x-auto whitespace-nowrap">
                <table id="capital_table" class="table-auto text-sm border border-collapse text-gray-800 min-w-full">
                    <thead class="bg-white text-gray-700">
                        <tr>
                            <th class="min-w-[5rem] border p-2 font-arial" rowspan="2">{{ __('contribution.no') }}</th>
                            <th class="-md left-[-0.5px] z-10 min-w-[5rem] border bg-white p-2 font-arial" rowspan="2">{{ __('contribution.con') }}</th>
                            <th class="min-w-[21rem] border p-2 font-arial" rowspan="2">{{ __('contribution.type') }}</th>
                            <th class="min-w-[5rem] border p-2 font-arial" rowspan="2">{{ __('contribution.proposal') }}</th>
                            <th class="border p-2" colspan="{{ count($budgetPeriods) }}">
                                <span>{{ __('contribution.actual') }}</span>
                            </th>
                            <th class="min-w-[8rem] border p-2" rowspan="2">{{ __('buttons.total') }}</th>
                        </tr>
                        <tr>
                        @foreach ($budgetPeriods as $budgetPeriod)
                            <td class="min-w-[7rem] space-y-0.5 border text-right">
                                <div class="block w-full min-w-[8rem] px-2 py-1.5 text-right text-xs font-arial">
                                    {{ $budgetPeriod->from->format('d-M-Y') }}
                                </div>
                                <div class="block w-full min-w-[8rem] px-2 py-1.5 text-right text-xs font-arial">
                                    {{ $budgetPeriod->to->format('d-M-Y') }}
                                </div>
                            </td>
                        @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="min-w-[5rem] border p-2 font-arial text-center">1</td>
                            <td class="-md left-[-0.5px] z-10 min-w-[5rem] border bg-white p-2 font-arial">
                                <div class="font-bold text-center">Capital</div>
                            </td>
                            <td class="min-w-[21rem] border font-arial">
                                @foreach ($capitalTypes as $c_type)
                                    @if ($c_type->type == 'capital' )
                                        <div class="@if ($c_type->profile_id != null) bg-green-200 @endif py-2 ps-2 @if (!$loop->first)border-t @endif">
                                            {{ $c_type->name }}
                                        </div>
                                    @endif
                                @endforeach
                            </td>
                            <td class="min-w-[5rem] border text-right font-arial">
                                @foreach ($capitals as $c)
                                    @if ($c->is_proposal == 1)
                                        <div class="bg-green-200 py-2 pe-2 @if (!$loop->first) border-t @endif">{{ $c->amount }}</div>
                                    @endif
                                @endforeach
                            </td>

                            @foreach ($budgetPeriods as $b_period)
                                <td class="w-[7rem] border text-right">
                                    @foreach ($capitals as $c)
                                        @if ($b_period->id == $c->budget_period_id && $c->is_proposal == 0)
                                            <div class="bg-green-200 py-2 pe-2 @if (!$loop->first) border-t @endif">{{ $c->amount }}</div>
                                        @endif
                                    @endforeach
                                </td>
                            @endforeach

                            <td class="min-w-[8rem] border text-right">
                                @foreach ($total as $t_total)
                                    @if ($t_total->type == 'capital')
                                        <div class="py-2 pe-2 @if (!$loop->first) border-t @endif">
                                            {{ (int)$t_total->total }}
                                        </div>
                                    @endif
                                @endforeach
                            </td>
                        </tr>
                        <tr>
                            <td class="min-w-[5rem] border p-2 font-arial text-center">2</td>
                            <td class="-md left-[-0.5px] z-10 min-w-[5rem] border bg-white p-2 font-arial">
                                <div class="font-bold text-center">Non Capital</div>
                            </td>
                            <td class="min-w-[21rem] border font-arial">
                                @foreach ($capitalTypes as $c_type)
                                    @if ($c_type->type == 'noncapital')
                                        <div class="@if ($c_type->profile_id != null) bg-green-200 @endif py-2 ps-2 @if (!$loop->last) border-b @endif">{{ $c_type->name }}</div>
                                    @endif
                                @endforeach
                            </td>
                            <td class="min-w-[5rem] border text-right font-arial">
                                @foreach ($nonCapitals as $non_c)
                                    @if ($non_c->is_proposal == 1)
                                        <div class="bg-green-200 py-2 pe-2 @if (!$loop->last) border-b @endif">{{ $non_c->amount }}</div>
                                    @endif
                                @endforeach
                            </td>
                            @foreach ($budgetPeriods as $b_period)
                                <td class="w-[7rem] border text-right">
                                    @foreach ($nonCapitals as $non_c)
                                        @if ($b_period->id == $non_c->budget_period_id && $non_c->is_proposal == 0)
                                            <div class="bg-green-200 py-2 pe-2 @if (!$loop->last) border-b @endif">{{ $non_c->amount }}</div>
                                        @endif
                                    @endforeach
                                </td>
                            @endforeach
                            <td class="min-w-[8rem] border text-right">
                                @foreach ($total as $t_total)
                                    @if ($t_total->type == 'noncapital')
                                        <div class="py-2 pe-2 @if (!$loop->last) border-b @endif">
                                            {{ (int)$t_total->total }}
                                        </div>
                                    @endif
                                @endforeach
                            </td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td class="min-w-[5rem] border p-2 font-arial"></td>
                            <td class="-md left-[-0.5px] z-10 min-w-[5rem] border bg-white p-2 font-arial"></td>
                            <td class="min-w-[21rem] border text-center font-bold p-2 font-arial">{{ __('buttons.total') }}</td>
                            <td class="min-w-[5rem] border font-bold text-right font-arial">
                                <div class="pe-2">{{ (int)$proposalTotal }}</div>
                            </td>
                            @foreach ($totalByPeriod as $p_total)
                                <td class="w-[8rem] space-y-0.5 border text-right font-bold">
                                    <div class="pe-2">{{ (int)$p_total->total_amount_by_period }}</div>
                                </td>
                            @endforeach
                            <td class="w-[8rem] space-y-0.5 border text-right font-bold">
                                <div class="pe-2">{{ $finaltotal }}</div>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </fieldset>
</form>
