<?php

namespace App\Http\Controllers;

use App\Mail\UserApproved;
use App\Mail\UserRejected;
use App\Models\ApproveRejectHistory;
use App\Models\Profile;
use App\Models\TerminateList;
use App\Models\User;
use App\Models\Userdata;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class UserController extends Controller
{
    public function index()
    {
        $users = User::where('is_admin', false)->where('active', false)->with('profile')->paginate(5);
        $terminateList = TerminateList::orderBy('terminate_meeting_date', 'asc')->paginate(5);
        $companies = ApproveRejectHistory::paginate(5);
        return view('admin.users.users', compact('users', 'terminateList', 'companies'));
    }

    public function update(Request $request, User $user)
    {
        $user->update([
            'active' => true,
        ]);

        Profile::where('user_id', $user->id)->update([
            'admin_remark' => $request->admin_remark,
        ]);

        // Userdata::create([
        //     'user_id' => $user->id,
        //     'company_name' => $user->profile->company_name,
        //     'company_reg_no' => $user->profile->company_reg_no,
        //     'permit_no' => $user->profile->permit_no,
        //     'permit_date' => $user->profile->permit_date,
        // ]);

        ApproveRejectHistory::create([
            'name' => $user->name,
            'email' => $user->email,
            'company_name' => $user->profile->company_name,
            'company_reg_no' => $user->profile->company_reg_no,
            'permit_no' => $user->profile->permit_no,
            'permit_date' => $user->profile->permit_date,
            'user_id' => $user->id,
            'email_verified_at' => $user->email_verified_at,
            'password' => $user->password,
            'active' => $user->active,
            'is_admin' => $user->is_admin,
        ]);

        // Mail::to($user->email)->send(new UserApproved($user));
        return back()->with('message', __('alerts.approve_success'));
    }

    public function paginate(Request $request)
    {
        $users = User::where('is_admin', false)->where('active',false)->with('profile')->paginate(5);
        return view('admin.users.companyregistertable', compact('users'))->render();
    }

    public function destroy(User $user, Request $request)
    {
        ApproveRejectHistory::create([
            'name' => $user->name,
            'email' => $user->email,
            'company_name' => $user->profile->company_name,
            'company_reg_no' => $user->profile->company_reg_no,
            'permit_no' => $user->profile->permit_no,
            'permit_date' => $user->profile->permit_date,
            'user_id' => $user->id,
            'email_verified_at' => $user->email_verified_at,
            'password' => $user->password,
            'active' => $user->active,
            'is_admin' => $user->is_admin,
        ]);
        $user->delete();
        Mail::to($user->email)->send(new UserRejected($user, $request->reject_msg));
        return back()->with('error', __('alerts.reject_success'));
    }

    public function search(Request $request){
        $searchItem = $request->item;
        $users = User::query()
        ->where('active', false)
        ->where('is_admin', false)
        ->whereHas('profile', function ($query) use ($searchItem) {
            $query->where('company_name', 'LIKE', '%' . $searchItem . '%')
                ->orWhere('company_reg_no', 'LIKE', '%' . $searchItem . '%')
                ->orWhere('permit_no', 'LIKE', '%' . $searchItem . '%')
                ->orWhere('permit_date', 'LIKE', '%' . $searchItem . '%');
        })
        ->paginate(5);
        return view('admin.users.companyregistertable', compact('users'))->render();
    }

    // terminate company search
    public function terminateCompanySearch(Request $request) {
        $searchItems = $request->item;
        $terminateList = TerminateList::with('profile')
        ->where(function ($query) use ($searchItems) {
            $query->whereHas('profile', function ($subQuery) use ($searchItems) {
                $subQuery->with('districts', 'businesszone', 'townships')
                    ->where('company_name', 'LIKE', '%' . $searchItems . '%')
                    ->orWhere('permit_no', 'LIKE', '%' . $searchItems . '%')
                    ->orWhere('type_of_business', 'LIKE', '%' . $searchItems . '%')
                    ->orwhere('village', 'LIKE', '%' . $searchItems . '%')
                    ->orWhereHas('districts', function ($districtQuery) use ($searchItems) {
                        $districtQuery->where('name_mm', 'LIKE', '%' . $searchItems . '%');
                    })
                    ->orWhereHas('businesszone', function ($zoneQuery) use ($searchItems) {
                        $zoneQuery->where('name_mm', 'LIKE', '%' . $searchItems . '%');
                    })
                    ->orWhereHas('townships', function ($townShipQuery) use ($searchItems) {
                        $townShipQuery->where('name_mm', 'LIKE', '%' . $searchItems . '%');
                    });
            })
            ->orWhere('terminate_meeting_number', 'LIKE', '%' . $searchItems . '%')
            ->orWhere('terminate_meeting_date', 'LIKE', '%' . $searchItems . '%');
        })
        ->orderBy('terminate_meeting_date', 'asc')
        ->paginate(5);

        return view('admin.users.terminatelisttable', compact('terminateList'))->render();
    }

    // terminate company pagination
    public function terminateCompanyPagination() {
        $terminateList = TerminateList::orderBy('terminate_meeting_date', 'asc')->paginate(5);
        return view('admin.users.terminatelisttable', compact('terminateList'))->render();
    }

    // history search
    public function historySearch(Request $request) {
        $searchItems = $request->item;
        $companies = ApproveRejectHistory::with('user')
        ->where(function ($query) use ($searchItems) {
            $query->Where('name', 'LIKE', '%' . $searchItems . '%')
                ->orWhere('email', 'LIKE', '%' . $searchItems . '%')
                ->orWhere('company_name', 'LIKE', '%' . $searchItems . '%')
                ->orWhere('company_reg_no', 'LIKE', '%' . $searchItems . '%')
                ->orWhere('permit_no', 'LIKE', '%' . $searchItems . '%')
                ->orWhere('permit_date', 'LIKE', '%' . $searchItems . '%');
        })
        ->paginate(5);

        return view('admin.users.history_table', compact('companies'))->render();
    }

    // history pagination
    public function historyPagination() {
        $companies = ApproveRejectHistory::paginate(5);
        return view('admin.users.history_table', compact('companies'))->render();
    }
}
