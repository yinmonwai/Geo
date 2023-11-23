<form x-init="_.mixin({
    sumUSD: (v) => Number(_(v).map('amount').map(_.toNumber).filter().sum().toFixed(4)),
    sumMMK: (v) => Number(_(v).map('amount_mmk').map(_.toNumber).filter().sum().toFixed(4))
});

proposalSumUSD = () => _($data.proposal_capitals).sumUSD();
proposalSumMMK = () => _($data.proposal_capitals).sumMMK();
sumByTypeUSD = (t) => (_($data.proposal_capitals[t.id].amount))-(_($data.capitals[t.id]).sumUSD());
sumByTypeMMK = (t) => (_($data.proposal_capitals[t.id].amount_mmk))-(_($data.capitals[t.id]).sumMMK());
sumByPeriodUSD = (p) => _($data.capitals).map(p.id).sumUSD();
sumByPeriodMMK = (p) => _($data.capitals).map(p.id).sumMMK();
totalUSD = () => (_($data.proposal_capitals).sumUSD()) - (_($data.capitals).map(_.values).flatten().sumUSD());
totalMMK = () => (_($data.proposal_capitals).sumMMK()) - (_($data.capitals).map(_.values).flatten().sumMMK());
newPeriod = async () => refresh(() => axios.post(route('budget_period.store')));
removePeriod = (period) => refresh(() => axios.delete(route('budget_period.destroy', period)));
newType = (type) => refresh(() => axios.post(route('capital_type.store', { type })));
removeType = (type) => refresh(() => axios.delete(route('capital_type.destroy', type)));
all = () => _.pick($data,
    'capital_types',
    'budget_periods',
    'profile_id',
    'capitals',
    'proposal_capitals',
);
refresh = async (fn) => {
    try{
        $data.loading = true;
        await axios.post(route('contribution.store'), all());
        typeof fn === 'function' && await fn();
        const { data } = await axios.get(route('contribution'))
        await _.assign($data, data);
        const res = await axios.get(route('fetch_attach'))
        document.getElementById('contribution_attach_wrapper').innerHTML = res.data;
        $data.loading = false;
    } catch (error) {
        console.log('error');
        $data.loading = false;
    }
};
$focus.last()" x-data="{
    loading: false,
    capital_types: @js($capital_types),
    budget_periods: @js($budget_periods),
    profile_id: @js($profile_id),
    capitals: @js($capitals),
    proposal_capitals: @js($proposal_capitals),
    contribution_types: @js($contribution_types),
    contributionValues: @js($contributionValues)
}" @submit.prevent="refresh">
    <fieldset class="contents" :disabled="loading">
        <div class="capital_table_data">
            <div class="relative mt-1 space-y-6 overflow-x-auto overflow-y-auto whitespace-nowrap">
                <table id="capital_table" class="table-auto border-collapse min-h-full text-sm text-gray-800">
                    <thead class="bg-white text-gray-700">
                        <tr class="border">
                            <th class="min-w-[5rem] border p-2 font-arial" rowspan="3">{{__('contribution.no')}}</th>
                            <th class="-md left-[-0.5px] z-10 min-w-[5rem] border bg-white p-2 font-arial" rowspan="3">
                                {{__('contribution.con')}}
                            </th>
                            <th class="min-w-[21rem] border p-2 font-arial" rowspan="3"> {{__('contribution.type')}}</th>
                            <th class="min-w-[5rem] border p-2 font-arial" rowspan="2" colspan="2">{{__('contribution.proposal')}}</th>
                            <th class="border p-2" :colspan="budget_periods.length">
                                <div class="inline-flex w-full items-center">
                                    <span class="flex-1 font-arial">{{__('contribution.actual')}}</span>
                                    <button tabindex="-1" type="button"
                                        class="whitespace-nowrap rounded-md px-3 ml-2 py-1 transition duration-300 bg-greenprimary hover:bg-green-700 focus:ring-green-800 font-arial text-white text-xs"
                                        @click="newPeriod">{{__('buttons.add_p')}}</button>
                                </div>
                            </th>
                            <th class="min-w-[8rem] border p-2" rowspan="2" colspan="2">{{__('buttons.balance')}}</th>
                            <th class="right-[-0.5px] z-10 min-w-[6rem] border bg-white p-2 font-arial" rowspan="3">
                                {{__('buttons.action')}}
                            </th>
                        </tr>
                        <tr>
                            <template x-for="(period, index) in budget_periods">
                                <th class="w-[8rem] space-y-0.5 border text-right">
                                    <button tabindex="-1" type="button"
                                        class="m-1 whitespace-nowrap rounded-md px-2 py-0.5 text-xs transition duration-300 bg-red-600 hover:bg-red-700 focus:ring-red-800 font-arial text-white"
                                        @click="removePeriod(period)">{{__('buttons.remove')}}</button>
                                    <input required x-flatpickr-month x-model="period.from" placeholder="From"
                                        class="block w-full min-w-[8rem] px-2 py-1.5 text-right text-xs transition duration-300 invalid:border-red-500 invalid:!ring-red-500 disabled:brightness-95 font-arial" />
                                    <input required x-flatpickr-month x-model="period.to" placeholder="To"
                                        class="block w-full min-w-[8rem] px-2 py-1.5 text-right text-xs transition duration-300 invalid:border-red-500 invalid:!ring-red-500 disabled:brightness-95 font-arial" />
                                </th>
                            </template>
                        </tr>
                        <tr>
                            <th class="min-w-[9rem] border p-1 font-arial">
                                {{ __('contribution.con_actual_usd') }}
                            </th>
                            <th class="min-w-[9rem] border p-1 font-arial">
                                {{ __('contribution.con_actual_mmk') }}
                            </th>
                            <template x-for="(period, index) in budget_periods">
                                <th class="min-w-[9rem] border p-1 font-arial">
                                    <div class="flex">
                                        <div class="border-r-2 px-3 text-center text-sm font-arial w-[10rem]">{{ __('contribution.con_actual_usd') }}</div>
                                        <div class="px-3 text-center text-sm font-arial w-[10rem]">{{ __('contribution.con_actual_mmk') }}</div>
                                    </div>
                                </th>
                            </template>
                            <th class="min-w-[9rem] border p-1 font-arial">
                               {{ __('contribution.con_actual_usd') }}
                            </th>
                            <th class="min-w-[9rem] border p-1 font-arial">
                                {{ __('contribution.con_actual_mmk') }}
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="(types, ct) in capital_types" :key="ct">
                            <template x-for="(type, index) in types" :key="type.id">
                                <tr>
                                    <template x-if="index === 0">
                                        <th valign="top" class="-md left-[-0.5px] z-10 border-x border-t bg-white p-2" x-text="ct === 'capital' ? 1 : 2" :rowspan="types.length"></th>
                                    </template>
                                    <template x-if="index === 0">
                                        <th valign="top" class="-md left-[-0.5px] z-10 border-x border-t bg-white p-2"
                                            :rowspan="types.length - 1">
                                            <span class="capitalize font-arial" x-text="contribution_types[ct]"></span>

                                        </th>
                                    </template>
                                    <template x-if="index === types.length - 1">
                                        <th class="-md left-[-0.5px] z-10 border-x bg-white">
                                            <button tabindex="-1" type="button"
                                                class="whitespace-nowrap rounded-md px-3 py-1 transition duration-300 bg-greenprimary hover:bg-green-700 focus:ring-green-800 font-arial text-white text-xs"
                                                @click="newType(ct)">{{__('buttons.add')}}</button>
                                        </th>
                                    </template>
                                    <td class="relative whitespace-nowrap border">
                                        <input required :readonly="type.profile_id === null" type="text"
                                            class="absolute inset-0 w-full border-none bg-green-200/50 px-2 text-left text-sm tabular-nums placeholder:italic invalid:bg-red-200 invalid:!ring-red-500 read-only:bg-white focus:outline-none focus:ring-1 focus:ring-inset disabled:brightness-95 font-arial"
                                            x-model="type.name" :placeholder="`{{__('contribution.invest')}} (${contribution_types[ct]})`" />
                                    </td>
                                    <td class="relative border">
                                        <input @input="proposal_capitals[type.id].amount = $el.value"
                                            :value="proposal_capitals[type.id]?.amount ?? 0" type="text"
                                            class="absolute inset-0 w-full border-none bg-green-200/50 px-2 text-right text-sm tabular-nums invalid:bg-red-200 invalid:!ring-red-500 focus:outline-none focus:ring-1 focus:ring-inset disabled:brightness-95 font-arial"
                                            x-mask:dynamic="$money($input, '.', '', 4)" />
                                    </td>
                                    <td class="relative border">
                                        <input @input="proposal_capitals[type.id].amount_mmk = $el.value"
                                            :value="proposal_capitals[type.id]?.amount_mmk ?? 0" type="text"
                                            class="absolute inset-0 w-full border-none bg-green-200/50 px-2 text-right text-sm tabular-nums invalid:bg-red-200 invalid:!ring-red-500 focus:outline-none focus:ring-1 focus:ring-inset disabled:brightness-95 font-arial"
                                            x-mask:dynamic="$money($input, '.', '', 4)" />
                                    </td>
                                    <template x-for="period in budget_periods" :key="period.id">
                                        <td class="relative border">
                                            <div class="flex">
                                                <input @input="capitals[type.id][period.id].amount = $el.value"
                                                    :value="capitals[type.id]?.[period.id]?.amount ?? 0" type="text"
                                                    class="w-1/2 border-none bg-green-200/50 px-2 text-right text-sm tabular-nums invalid:bg-red-200 invalid:!ring-red-500 focus:outline-none focus:ring-1 focus:ring-inset disabled:brightness-95 font-arial"
                                                    x-mask:dynamic="$money($input, '.', '', 4)" />
                                                <input @input="capitals[type.id][period.id].amount_mmk = $el.value"
                                                    :value="capitals[type.id]?.[period.id]?.amount_mmk ?? 0" type="text"
                                                    class="w-1/2 border-none bg-green-200/50 px-2 text-right text-sm tabular-nums invalid:bg-red-200 invalid:!ring-red-500 focus:outline-none focus:ring-1 focus:ring-inset disabled:brightness-95 font-arial"
                                                    x-mask:dynamic="$money($input, '.', '', 4)" />
                                            </div>
                                        </td>
                                    </template>
                                    <td class="border p-2 text-right tabular-nums">
                                        <span x-text="sumByTypeUSD(type)" class="font-arial"></span>
                                    </td>
                                    <td class="border p-2 text-right tabular-nums">
                                        <span x-text="sumByTypeMMK(type)" class="font-arial"></span>
                                    </td>
                                    <td class="right-[-0.5px] z-10 border bg-white text-center">
                                        <template x-if="type.profile_id !== null">
                                            <button tabindex="-1" type="button"
                                                class="rounded-md px-3 py-1 text-xs font-semibold bg-red-600 hover:bg-red-700 focus:ring-red-800 font-arial text-white"
                                                @click="removeType(type)">{{__('buttons.remove')}}</button>
                                        </template>
                                    </td>
                                </tr>
                            </template>
                        </template>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th class="-md left-[-0.5px] z-10 border bg-white"></th>
                            <th class="-md left-[-0.5px] z-10 border bg-white"></th>
                            <th class="border p-2 text-center font-arial">{{__('buttons.total')}}</th>
                            <th class="border p-2 text-right tabular-nums">
                                <span x-text="proposalSumUSD()" class="font-arial"></span>
                            </th>
                            <th class="border p-2 text-right tabular-nums">
                                <span x-text="proposalSumMMK()" class="font-arial"></span>
                            </th>
                            <template x-for="period in budget_periods">
                                <th class="border p-2 text-right tabular-nums">
                                    <div class="flex">
                                        <span x-text="sumByPeriodUSD(period)" class="w-1/2 border-none px-2 text-right text-sm font-arial"></span>
                                        <span x-text="sumByPeriodMMK(period)" class="w-1/2 border-none text-right text-sm font-arial"></span>
                                    </div>
                                </th>
                            </template>
                            <th class="border p-2 text-right tabular-nums">
                                <span x-text="totalUSD()" class="font-arial"></span>
                            </th>
                            <th class="border p-2 text-right tabular-nums">
                                <span x-text="totalMMK()" class="font-arial"></span>
                            </th>
                            <th class="right-[-0.5px] z-10 border bg-white">
                            </th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        <div class="mt-4 flex">
            <button tabindex="-1" :class="loading && 'scale-95'" id = "contribution_data_save"
                class="ml-auto flex gap-2 whitespace-nowrap rounded-md px-4 py-2 transition duration-300 bg-greenprimary hover:bg-green-700 focus:ring-green-800 font-arial text-white text-sm">
                <x-spinner x-show="loading" x-transition="" />
                {{__('buttons.save')}}
            </button>
        </div>
    </fieldset>
</form>
