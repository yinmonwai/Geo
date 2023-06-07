<?php

namespace App\Http\Controllers;

use App\Models\BudgetPeriod;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Http\Request;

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
        $budget_period->delete();

        return true;
    }
}
