<?php

namespace App\Http\Controllers;

use App\Models\CapitalType;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Http\Request;

class CapitalTypeController extends Controller
{
    public function store(Request $request)
    {
        /** @var User */
        $user = auth()->user();
        /** @var Profile */
        $profile = $user->profile;
        $profile->capital_types()->create($request->validate(['type' => 'required']));

        return true;
    }

    public function destroy(CapitalType $capital_type)
    {
        $capital_type->delete();

        return true;
    }
}
