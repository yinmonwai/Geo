<?php

namespace App\Http\Controllers;

use App\Models\Director;
use App\Models\Profile;
use App\Models\Shareholder;
use App\Models\User;
use Illuminate\Http\Request;

class InvestorprofileController extends Controller
{
    public function index(){
        $users = User::where('is_admin', false)->where('active', true)->with('profile')->paginate(5);
        return view('admin.investorprofile.investorprofile', compact('users'));
    }

    public function paginate(Request $request)
    {
        $users = User::where('is_admin', false)->where('active', true)->with('profile')->paginate(5);
        return view('admin.investorprofile.investorprofile_table', compact('users'))->render();
    }
    public function show(Profile $profile){
        $directors = Director::with('nationality')->where('profile_id', $profile->id)->paginate(5);
        $shareholders = Shareholder::with('nationality')->where('profile_id', $profile->id)->paginate(5);
        return view('admin.investorprofile.investorprofile_show', compact('profile', 'shareholders', 'directors'));
    }

    public function directorpaginate(Request $request){
        $id = $request->query('id');
        $directors = Director::with('nationality')->where('profile_id', $id)->paginate(5);
        return view('admin.investorprofile.investorprofile_directortable', compact('directors'))->render();
    }

    public function shareholderpaginate(Request $request){
        $id = $request->query('id');
        $shareholders = Shareholder::with('nationality')->where('profile_id', $id)->paginate(5);
        return view('admin.investorprofile.investorprofile_shareholdertable', compact('shareholders'))->render();
    }
}
