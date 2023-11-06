<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Http\Request;

class RemarkStatusController extends Controller
{
    public function index(Request $request){
        $profile = Profile::where('user_id', auth()->user()->id)->update([
            'remark_status' => $request->select,
        ]);
        return response()->json(['message' => 'Submitted Successfully!']);
    }
}
