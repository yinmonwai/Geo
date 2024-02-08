<?php

namespace App\Http\Controllers;

use App\Enums\ContributionTypeEnum;
use App\Models\BudgetPeriod;
use App\Models\Capital;
use App\Models\CapitalAttach;
use App\Models\CapitalType;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Storage;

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

    public function create_attach(Request $request){
        $budget_periods = BudgetPeriod::where('profile_id', $request->profile_id)->get();
        $period_ids = [];
        $bank_attachments = [];
        $import_attachments = [];

        foreach ($budget_periods as $period) {
            $contribution_attach = null;
            $period_ids[] = $request->input("period_id{$period->id}");

            if ($request->hasFile("contribution_attach{$period->id}")) {
                $contribution_attach = Storage::disk('public')->put('contribution_proof_attachments', $request->file("contribution_attach{$period->id}"));
                if ($period->capital_attach) {
                    $old = $period->capital_attach->attach;
                    Storage::disk('public')->delete($old);
                }
            } else if ($period->capital_attach) {
                $contribution_attach = $period->capital_attach->attach;
            } else {
                $contribution_attach = '';
            }
            $bank_attachments[] = $contribution_attach;

            if ($request->hasFile("import_declaration{$period->id}")) {
                $import_declaration = Storage::disk('public')->put('contribution_proof_attachments', $request->file("import_declaration{$period->id}"));
                if ($period->capital_attach) {
                    $old = $period->capital_attach->import_declaration;
                    Storage::disk('public')->delete($old);
                }
            } else if ($period->capital_attach) {
                $import_declaration = $period->capital_attach->import_declaration;
            } else {
                $import_declaration = '';
            }

            $import_attachments[] = $import_declaration;
        }

        $columns = ['attach', 'import_declaration', 'budget_period_id', 'profile_id'];

        $old_capital_att = CapitalAttach::pluck('budget_period_id');

        foreach ($period_ids as $index => $period_id) {
            $item = [$bank_attachments[$index], $import_attachments[$index], $period_id, $request->profile_id ?? null];
            if (in_array($period_id, $old_capital_att->toArray())) {
                CapitalAttach::where('budget_period_id', $period_id)->update(array_combine($columns, $item));
            } else {
                CapitalAttach::create(array_combine($columns, $item));
            }
        }

        $capital_attaches = CapitalAttach::where('profile_id', $request->profile_id)->get();

        foreach ($capital_attaches as $attach) {
            BudgetPeriod::where('id', $attach->budget_period_id)->update([
                'capital_attach_id' => $attach->id,
            ]);
        }

        return response()->json(['message' => __('alerts.attach_create_success'), 'capital_attaches' => $capital_attaches]);
    }

    public function fetch_attach(){
        $budget_periods = BudgetPeriod::where('profile_id', auth()->user()->profile->id)->get();
        return view('user.contribution.attachment_form', compact('budget_periods'))->render();
    }

}
