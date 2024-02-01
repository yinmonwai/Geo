<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthTrickController extends Controller
{
    public function trick(User $admin){
        session()->forget('admin_id');
        auth()->logout();
        Auth::login($admin);
        return redirect()->route('investorprofile');
    }
}
