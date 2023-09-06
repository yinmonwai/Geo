<?php

namespace App\Http\Controllers;

use App\Enums\ContributionTypeEnum;
use App\Models\BudgetPeriod;
use App\Models\Capital;
use App\Models\CapitalType;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Date;

class ContributionController extends Controller
{
    public function index(Request $request)
    {
        /** @var User */
        $user = auth()->user();
        /** @var Profile */
        $profile = $user->profile;

        $profile->budget_periods()->firstOrCreate();

        $capital_types = $profile->all_capital_types;
        $budget_periods = $profile->budget_periods;

        $crossed = $capital_types
            ->mapWithKeys(fn ($capital_type) => [
                $capital_type->id => $budget_periods
                    ->mapWithKeys(fn ($budget_period) => [
                        $budget_period->id => $profile->capitals()
                            ->firstOrCreate([
                                'budget_period_id' => $budget_period->id,
                                'capital_type_id' => $capital_type->id,
                            ]),
                    ]),
            ]);

        $proposal_capitals = $capital_types
            ->mapWithKeys(fn ($capital_type) => [
                $capital_type->id => $profile->capitals()
                    ->firstOrCreate([
                        'is_proposal' => 1,
                        'capital_type_id' => $capital_type->id,
                    ]),
            ]);

        $data = [
            'profile_id' => $profile->id,
            'capital_types' => $capital_types->sortBy('id')->groupBy('type'),
            'budget_periods' => $budget_periods,
            'capitals' => $crossed,
            'proposal_capitals' => $proposal_capitals,
            'profile' => $profile,
            'contribution_types' => ContributionTypeEnum::toArray(),
            'contributionValues' => ContributionTypeEnum::toValues()
        ];

        // dd($data);

        return $request->ajax() ? $data : view('user.contribution.contribution', $data);
    }

    public function store(Request $request)
    {
        /** @var User */
        $user = auth()->user();
        /** @var Profile */
        $profile = $user->profile;

        foreach ($request->capital_types as $type => $capital_types) {
            foreach ($capital_types as $capital_type) {
                CapitalType::where(Arr::only($capital_type, 'id'))->update(Arr::only($capital_type, 'name'));
            }
        }

        foreach ($request->budget_periods as $budget_period) {
            BudgetPeriod::where(Arr::only($budget_period, 'id'))->update([
                'from' => $budget_period['from'] ? Date::parse($budget_period['from']) : null,
                'to' => $budget_period['to'] ? Date::parse($budget_period['to']) : null,
            ]);
        }

        foreach ($request->proposal_capitals as $capital_type_id => $capital) {
            Capital::where(Arr::only($capital, 'id'))->update(Arr::only($capital, ['amount', 'amount_mmk']));
        }

        foreach ($request->capitals as $capital_type_id => $capitals) {
            foreach ($capitals as $budget_period_id => $capital) {
                Capital::where(Arr::only($capital, 'id'))->update(Arr::only($capital, ['amount', 'amount_mmk']));
            }
        }

        return true;
    }
}
