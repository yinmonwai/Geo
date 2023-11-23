<?php

namespace App\Http\Controllers;

use App\Models\BudgetPeriod;
use App\Models\CapitalAttach;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BudgetPeriodController extends Controller
{
    public function store(Request $request)
    {
        //** @var User */
        $user = auth()->user();
        /** @var Profile */
        $profile = $user->profile;
        $profile->budget_periods()->create([]);

        return true;
    }

    public function destroy(BudgetPeriod $budget_period)
    {
        if ($budget_period->capital_attach) {
            Storage::disk('public')->delete($budget_period->capital_attach->attach);
            CapitalAttach::where('budget_period_id', $budget_period->id)->delete();
        }
        $budget_period->delete();

        return true;
    }
}
