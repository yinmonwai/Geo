<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Sector;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index(){
    $users = User::where('active', true)->where('is_admin', false)->with('profile')->get();
    $sectors = Sector::withCount('profiles')->get()->map(fn($v)=>[$v->name, $v->profiles_count]);
    return view('admin.admindashboard.admindashboard', compact('users', 'sectors'));
    }
}
