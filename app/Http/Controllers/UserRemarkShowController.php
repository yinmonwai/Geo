<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Http\Request;

class UserRemarkShowController extends Controller
{
    public function index(){
        $submitted_remarks = Profile::where('admin_remark', '!=', null)->where('remark_status', 1)->paginate(5);
        return view('admin.user_remark_show_table', compact('submitted_remarks'))->render();
    }

    public function search(Request $request){
        $searchItems = $request->item;
        $submitted_remarks = Profile::where(function ($query) use ($searchItems) {
            $query->where('company_name', 'LIKE', '%' . $searchItems . '%');
        })->paginate(5);
        return view('admin.user_remark_show_table', compact('submitted_remarks'))->render();
    }
}
