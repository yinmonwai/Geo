<?php

namespace App\Http\Controllers;

use App\Models\BusinessTypeDetail;
use App\Models\CompanyName;
use App\Models\ConstructionPeriod;
use App\Models\Director;
use App\Models\HrManager;
use App\Models\InvestorInformation;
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

    public function terminate(Profile $profile){
        $profile->update([
            'terminate' => 1,
        ]);
        return response()->json(['message' => 'This company has been terminated!']);
    }

    public function paginate(Request $request)
    {
        $users = User::where('is_admin', false)->where('active', true)->with('profile')->paginate(5);
        return view('admin.investorprofile.investorprofile_table', compact('users'))->render();
    }
    public function show(Profile $profile){
        $directors = Director::with('nationality')->where('profile_id', $profile->id)->paginate(5);
        $investornames = InvestorInformation::where('profile_id', $profile->id)->orderBy('status_id', 'asc')
            ->orderBy('meeting_date', 'asc')
            ->paginate(5);
        $businessdetails = BusinessTypeDetail::where('profile_id', $profile->id)
            ->orderBy('status_id', 'asc')
            ->orderBy('meeting_date', 'asc')
            ->paginate(5);
        $companynames = CompanyName::where('profile_id', $profile->id)
            ->orderBy('status_id', 'asc')
            ->orderBy('meeting_date', 'asc')
            ->paginate(5);
        $hrmanagers = HrManager::where('profile_id', $profile->id)->paginate(5);
        $constructions = ConstructionPeriod::where('profile_id', $profile->id)
            ->orderBy('status_id', 'asc')
            ->orderBy('meeting_date', 'asc')
            ->paginate(5);
        $shareholders = Shareholder::with('nationality')->where('profile_id', $profile->id)->paginate(5);
        return view('admin.investorprofile.investorprofile_show', compact(
            'profile', 'shareholders', 'directors','investornames','businessdetails','companynames','hrmanagers','constructions'
        ));
    }

    public function investorpaginate(Request $request){
        $id = $request->query('id');
        $investornames = InvestorInformation::where('profile_id', $id)
        ->orderBy('status_id', 'asc')
        ->orderBy('meeting_date', 'asc')
        ->paginate(5);
        return view('admin.investorprofile.investorprofile_investortable', compact('investornames'))->render();
    }

    public function businesspaginate(Request $request){
        $id = $request->query('id');
        $businessdetails = BusinessTypeDetail::where('profile_id', $id)
            ->orderBy('status_id', 'asc')
            ->orderBy('meeting_date', 'asc')
            ->paginate(5);
        return view('admin.investorprofile.investorprofile_businesstable', compact('businessdetails'))->render();
    }

    public function companyNamepaginate(Request $request){
        $id = $request->query('id');
        $companynames = CompanyName::where('profile_id', $id)
        ->orderBy('status_id', 'asc')
        ->orderBy('meeting_date', 'asc')
        ->paginate(5);
        return view('admin.investorprofile.investorprofile_companyNametable', compact('companynames'))->render();
    }

    public function hrmanagerpaginate(Request $request){
        $id = $request->query('id');
        $hrmanagers = HrManager::where('profile_id', $id)->paginate(5);
        return view('admin.investorprofile.investorprofile_hrmanagertable', compact('hrmanagers'))->render();
    }

    public function constructionpaginate(Request $request){
        $id = $request->query('id');
        $constructions = ConstructionPeriod::where('profile_id', $id)
            ->orderBy('status_id', 'asc')
            ->orderBy('meeting_date', 'asc')
            ->paginate(5);
        return view('admin.investorprofile.investorprofile_constructiontable', compact('constructions'))->render();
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

    public function search(Request $request){
        $searchItem = $request->item;
        $users = User::query()
        ->where('active', true)
        ->where('is_admin', false)
        ->whereHas('profile', function ($query) use ($searchItem) {
            $query->where('company_name', 'LIKE', '%' . $searchItem . '%')
                ->orWhere('company_reg_no', 'LIKE', '%' . $searchItem . '%')
                ->orWhere('permit_no', 'LIKE', '%' . $searchItem . '%')
                ->orWhere('permit_date', 'LIKE', '%' . $searchItem . '%');
        })
        ->paginate(5);
        return view('admin.investorprofile.investorprofile_table', compact('users'))->render();
    }
    public function investor_search(Request $request){
        $searchItem = $request->item;
        $investornames = InvestorInformation::query()
            ->with('status')->where('profile_id', $request->id)
            ->where('name', 'LIKE', '%' . $searchItem . '%')
            ->orWhere('email', 'LIKE', '%' . $searchItem . '%')
            ->orWhere('phone', 'LIKE', '%' . $searchItem . '%')
            ->orWhere('meeting_number', 'LIKE', '%' . $searchItem . '%')
            ->orWhere('meeting_date', 'LIKE', '%' . $searchItem . '%')
            ->orWhereHas('status', function ($query) use ($searchItem) {
                $query->where('name', 'LIKE', '%' . $searchItem . '%');
            })
            ->paginate(5);
        return view('admin.investorprofile.investorprofile_investortable', compact('investornames'))->render();
    }
    public function business_search(Request $request){
        $searchItem = $request->item;
        $businessdetails = BusinessTypeDetail::where('profile_id', $request->id)
            ->where('name', 'LIKE', '%' . $searchItem . '%')
            ->orWhere('meeting_number', 'LIKE', '%' . $searchItem . '%')
            ->orWhere('meeting_date', 'LIKE', '%' . $searchItem . '%')
            ->orWhereHas('status', function ($query) use ($searchItem) {
                $query->where('name', 'LIKE', '%' . $searchItem . '%');
            })
            ->paginate(5);
        return view('admin.investorprofile.investorprofile_businesstable', compact('businessdetails'))->render();
    }

    public function companyName_search(Request $request){
        $searchItem = $request->item;
        $companynames = CompanyName::where('profile_id', $request->id)
            ->where('name', 'LIKE', '%' . $searchItem . '%')
            ->orWhere('meeting_number', 'LIKE', '%' . $searchItem . '%')
            ->orWhere('meeting_date', 'LIKE', '%' . $searchItem . '%')
            ->orWhereHas('status', function ($query) use ($searchItem) {
                $query->where('name', 'LIKE', '%' . $searchItem . '%');
            })
            ->paginate(5);
        return view('admin.investorprofile.investorprofile_companyNametable', compact('companynames'))->render();
    }

    public function hrmanager_search(Request $request){
        $searchItem = $request->item;
        $hrmanagers = HrManager::where('profile_id', $request->id)
            ->where('name', 'LIKE', '%' . $searchItem . '%')
            ->orWhere('email', 'LIKE', '%' . $searchItem . '%')
            ->orWhere('phone', 'LIKE', '%' . $searchItem . '%')
            ->paginate(5);
        return view('admin.investorprofile.investorprofile_hrmanagertable', compact('hrmanagers'))->render();
    }
    public function construction_search(Request $request){
        $searchItem = $request->item;
        $constructions = ConstructionPeriod::where('profile_id', $request->id)
            ->where('construction_start', 'LIKE', '%' . $searchItem . '%')
            ->orWhere('construction_end', 'LIKE', '%' . $searchItem . '%')
            ->orWhere('day', 'LIKE', '%' . $searchItem . '%')
            ->orWhere('month', 'LIKE', '%' . $searchItem . '%')
            ->orWhere('year', 'LIKE', '%' . $searchItem . '%')
            ->orWhere('meeting_number', 'LIKE', '%' . $searchItem . '%')
            ->orWhere('meeting_date', 'LIKE', '%' . $searchItem . '%')
            ->orWhereHas('status', function ($query) use ($searchItem) {
                $query->where('name', 'LIKE', '%' . $searchItem . '%');
            })
            ->paginate(5);
        return view('admin.investorprofile.investorprofile_constructiontable', compact('constructions'))->render();
    }

    public function dir_search(Request $request){
        $searchItem = $request->item;
        $directors = Director::query()
        ->with('nationality')->where('profile_id', $request->id)
        ->where('name', 'LIKE', '%' . $searchItem . '%')
        ->orWhere('passport_nrc', 'LIKE', '%' . $searchItem . '%')
        ->orWhere('address', 'LIKE', '%' . $searchItem . '%')
        ->orWhere('phone', 'LIKE', '%' . $searchItem . '%')
        ->orWhere('email', 'LIKE', '%' . $searchItem . '%')
        ->orWhereHas('nationality', function ($query) use ($searchItem) {
            $query->where('name', 'LIKE', '%' . $searchItem . '%');
        })
        ->paginate(5);
        return view('admin.investorprofile.investorprofile_directortable', compact('directors'))->render();
    }

    public function share_search(Request $request){
        $searchItem = $request->item;
        $shareholders = Shareholder::query()
        ->with('nationality')->where('profile_id', $request->id)
        ->where('name', 'LIKE', '%' . $searchItem . '%')
        ->orWhere('designation', 'LIKE', '%' . $searchItem . '%')
        ->orWhere('passport_nrc', 'LIKE', '%' . $searchItem . '%')
        ->orWhere('address', 'LIKE', '%' . $searchItem . '%')
        ->orWhere('phone', 'LIKE', '%' . $searchItem . '%')
        ->orWhere('email', 'LIKE', '%' . $searchItem . '%')
        ->orWhereHas('nationality', function ($query) use ($searchItem) {
            $query->where('name', 'LIKE', '%' . $searchItem . '%');
        })
        ->paginate(5);
        return view('admin.investorprofile.investorprofile_shareholdertable', compact('shareholders'))->render();
    }
}
