<?php

namespace App\Http\Controllers;

use App\Mail\UserApproved;
use App\Mail\UserRejected;
use App\Models\ApproveRejectHistory;
use App\Models\User;
use App\Models\Userdata;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class UserController extends Controller
{
    public function index()
    {
        $users = User::where('is_admin', false)->where('active', false)->with('profile')->paginate(5);
        return view('admin.users.users', compact('users'));
    }
    public function update(User $user)
    {
        $user->update([
            'active' => true,
        ]);
        Userdata::create(['user_id' => $user->id]);
        ApproveRejectHistory::create([
            'name' => $user->name,
            'email' => $user->email,
            'email_verified_at' => $user->email_verified_at,
            'password' => $user->password,
            'active' => $user->active,
            'is_admin' => $user->is_admin,
        ]);
        Mail::to($user->email)->send(new UserApproved($user));
        return back()->with('message', 'Approved Successfully!');
    }

    public function paginate(Request $request)
    {
        $users = User::where('is_admin', false)->where('active',false)->with('profile')->paginate(5);
        return view('admin.users.companyregistertable', compact('users'))->render();
    }

    public function destroy(User $user)
    {
        ApproveRejectHistory::create([
            'name' => $user->name,
            'email' => $user->email,
            'email_verified_at' => $user->email_verified_at,
            'password' => $user->password,
            'active' => $user->active,
            'is_admin' => $user->is_admin,
        ]);
        $user->delete();
        Mail::to($user->email)->send(new UserRejected($user));
        return back()->with('error', 'Rejected Successfully!');
    }
}
