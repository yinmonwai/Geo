<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Region;
use App\Models\Sector;
use App\Models\Status;
use App\Models\Capital;
use App\Models\Country;
use App\Models\Profile;
use App\Models\Currency;
use App\Models\Director;
use App\Models\District;
use App\Models\LandArea;
use App\Models\Landtype;
use App\Models\Township;
use App\Models\Honorific;
use App\Models\HrManager;
use App\Models\LabourType;
use App\Models\CapitalType;
use App\Models\CompanyName;
use App\Models\Nationality;
use App\Models\Shareholder;
use App\Models\BudgetPeriod;
use App\Models\Businesszone;
use App\Models\GeneralAmend;
use Illuminate\Http\Request;
use App\Models\InvestmentForm;
use App\Models\AppointedLabour;
use App\Models\PlaceOfInvestment;
use App\Models\BusinessTypeDetail;
use App\Models\ConstructionPeriod;
use Illuminate\Support\Facades\DB;
use App\Enums\ContributionTypeEnum;
use App\Http\Requests\TerminateCompanyRequest;
use App\Models\CapitalAttach;
use App\Models\InvestorInformation;
use App\Models\Product;
use App\Models\Raw;
use App\Models\TerminateList;
use App\Models\ValidityOfEndorsement;
use Illuminate\Support\Facades\Auth;

class InvestorprofileController extends Controller
{
    public function index(){
        $users = User::where('is_admin', false)
        ->where('active', true)
        ->join('profiles', 'users.id', '=', 'profiles.user_id')
        ->orderBy('profiles.permit_date', 'desc')
        ->orderByRaw('CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(profiles.permit_no, "-", -1), "/", 1) AS UNSIGNED) DESC')
        ->select('users.*') // Select users columns only
        ->with('profile') // Eager load profiles
        ->paginate(5);

        return view('admin.investorprofile.investorprofile', compact('users'));
    }

    public function terminate(Profile $profile, TerminateCompanyRequest $request){
        $validateData = $request->validated();

        $terminateList = TerminateList::firstOrCreate(array_merge($validateData, [
            'profile_id' => $profile->id
        ]));

        $profile->update([
            'terminate' => 1,
        ]);

        return response()->json(['message' => 'This company has been terminated!', 'terminateList' => $terminateList]);
    }

    public function reactivate(Profile $profile){
        $terminateList = TerminateList::where('profile_id', $profile->id)->first();
        $terminateList ? $terminateList->delete() : '';

        $profile->update([
            'terminate' => 0,
        ]);

        return response()->json(['message' => 'This company has been reactivated!']);
    }


    // terminate list render
    public function terminateList(TerminateList $terminateList) {
        return $terminateList;
    }

    public function paginate(Request $request)
    {
        $users = User::where('is_admin', false)
        ->where('active', true)
        ->join('profiles', 'users.id', '=', 'profiles.user_id')
        ->orderBy('profiles.permit_date', 'desc')
        ->orderByRaw('CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(profiles.permit_no, "-", -1), "/", 1) AS UNSIGNED) DESC')
        ->select('users.*') // Select users columns only
        ->with('profile') // Eager load profiles
        ->paginate(5);
        return view('admin.investorprofile.investorprofile_table', compact('users'))->render();
    }

    public function remove_remark(Profile $profile){
       $profile->update([
        'admin_remark' => null,
       ]);
       return redirect()->route('investorprofile.show', $profile->id)->with('success', 'Admin remark removed successfully.');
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
        $endorsements = ValidityOfEndorsement::where('profile_id', $profile->id)
        ->orderBy('status_id', 'asc')
        ->orderBy('meeting_date', 'asc')
        ->paginate(5);
        $constructions = ConstructionPeriod::where('profile_id', $profile->id)
            ->orderBy('status_id', 'asc')
            ->orderBy('meeting_date', 'asc')
            ->paginate(5);
        $shareholders = Shareholder::with('nationality')->where('profile_id', $profile->id)->paginate(5);
        $regions = Region::get();
        $districts = District::get();
        $townships = Township::get();
        $sectors = Sector::get();
        $landTypes = Landtype::get();
        $businessZones = Businesszone::get();
        $countries = Country::get();
        $currencies = Currency::get();
        $investmentForm = InvestmentForm::where('profile_id', $profile->id)
                        ->orderBy('status_id', 'asc')
                        ->orderBy('meeting_date', 'asc')
                        ->paginate(5);
        $investmentPlace = PlaceOfInvestment::where('profile_id', $profile->id)
                        ->orderBy('status_id', 'asc')
                        ->orderBy('meeting_date', 'asc')
                        ->paginate(5);
        $generalAmend = GeneralAmend::where('profile_id', $profile->id)
                        ->orderBy('status_id', 'asc')
                        ->orderBy('meeting_date', 'asc')
                        ->paginate(5);
        $landArea = LandArea::where('profile_id', $profile->id)
                            ->orderBy('status_id', 'asc')
                            ->orderBy('meeting_date', 'asc')
                            ->paginate(5);
        $appointedLabour = AppointedLabour::where('profile_id', $profile->id)
                        ->orderBy('id', 'desc')
                        ->paginate(5);
        $terminateList = TerminateList::where('profile_id', $profile->id)->first();

        $budgetPeriods = BudgetPeriod::where('budget_periods.profile_id', $profile->id)->get();
        $capitals = Capital::select('*')
                    ->leftJoin('capital_types', 'capitals.capital_type_id', 'capital_types.id')
                    ->where('capital_types.type', 'capital')
                    ->where('capitals.profile_id', $profile->id)
                    // ->where('capitals.is_proposal', 1)
                    ->orWhere('capitals.profile_id', null)
                    ->orderBy('capital_types.type', 'asc')
                    ->orderBy('capital_types.id', 'asc')
                    ->get();

        $nonCapitals = Capital::select('*')
                    ->leftJoin('capital_types', 'capitals.capital_type_id', 'capital_types.id')
                    ->where('capital_types.type', 'noncapital')
                    ->where('capitals.profile_id', $profile->id)
                    // ->where('capitals.is_proposal', 1)
                    ->orWhere('capitals.profile_id', null)
                    ->orderBy('capital_types.type', 'asc')
                    ->orderBy('capital_types.id', 'asc')
                    ->get();
        $capitalTypes = CapitalType::select('*')
                        ->where('profile_id', $profile->id)
                        ->orWhere('profile_id', null)
                        ->orderBy('type', 'asc')
                        ->orderBy('id', 'asc')
                        ->get();

        $usdProposalTotal = Capital::where('is_proposal', 1)->where('profile_id', $profile->id)->sum('amount');
        $mmkProposalTotal = Capital::where('is_proposal', 1)->where('profile_id', $profile->id)->sum('amount_mmk');

        $totalByPeriod = BudgetPeriod::select('capitals.budget_period_id as budget_period_id', DB::raw('SUM(capitals.amount) as total_usd_amount_by_period'), DB::raw('SUM(capitals.amount_mmk) as total_mmk_amount_by_period'))
                    ->leftJoin('capitals', 'budget_periods.id', 'capitals.budget_period_id')
                    ->whereNotNull('capitals.budget_period_id')
                    ->where('capitals.profile_id', $profile->id)
                    ->groupBy('capitals.budget_period_id')
                    ->orderBy('capitals.budget_period_id', 'asc')
                    ->get();

        $total = Capital::select(
            'capitals.capital_type_id',
            DB::raw('SUM(CASE WHEN capitals.is_proposal = 0 THEN capitals.amount ELSE 0 END) as proposal_0_amount'),
            DB::raw('SUM(CASE WHEN capitals.is_proposal = 0 THEN capitals.amount_mmk ELSE 0 END) as proposal_0_amount_mmk'),
            DB::raw('SUM(CASE WHEN capitals.is_proposal = 1 THEN capitals.amount ELSE 0 END) as proposal_1_amount'),
            DB::raw('SUM(CASE WHEN capitals.is_proposal = 1 THEN capitals.amount_mmk ELSE 0 END) as proposal_1_amount_mmk'),
            'capital_types.type',
        )
        ->leftJoin('capital_types', 'capitals.capital_type_id', '=', 'capital_types.id')
        ->where('capitals.profile_id', $profile->id)
        ->whereIn('is_proposal', [0 , 1])
        ->groupBy('capitals.capital_type_id', 'capital_types.type') // Include capital_types.type in the GROUP BY clause
        ->orderBy('capital_types.type', 'asc')
        ->orderBy('capital_types.id', 'asc')
        ->get();

        $usdFinalTotal = 0;
        $mmkFinalTotal = 0;
        foreach ($total as $item) {
            $usdFinalTotal += $item['proposal_1_amount'] - $item['proposal_0_amount'];
            $mmkFinalTotal += $item['proposal_1_amount_mmk'] - $item['proposal_0_amount_mmk'];
        }

        $raw_materials = Raw::where('profile_id', $profile->id)->orderBy('raw_status_id', 'asc')->paginate(5);
        $products = Product::where('profile_id', $profile->id)->orderBy('product_status_id', 'asc')->paginate(5);
        $capital_attaches = CapitalAttach::where('profile_id', $profile->id)->get();

        return view('admin.investorprofile.investorprofile_show', compact(
            'profile', 'shareholders', 'directors', 'investornames', 'businessdetails', 'companynames', 'hrmanagers', 'endorsements', 'constructions', 'regions', 'districts', 'townships', 'sectors', 'landTypes', 'businessZones', 'countries', 'currencies', 'investmentForm', 'investmentPlace', 'generalAmend', 'landArea', 'appointedLabour',  'budgetPeriods', 'capitals','capitalTypes', 'terminateList', 'nonCapitals', 'usdProposalTotal', 'mmkProposalTotal', 'totalByPeriod', 'total', 'usdFinalTotal', 'mmkFinalTotal', 'raw_materials', 'products', 'capital_attaches'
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

    public function endorsementpaginate(Request $request){
        $id = $request->query('id');
        $endorsements = ValidityOfEndorsement::where('profile_id', $id)
            ->orderBy('status_id', 'asc')
            ->orderBy('meeting_date', 'asc')
            ->paginate(5);
        return view('admin.investorprofile.investorprofile_endorsementtable', compact('endorsements'))->render();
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

    public function raw_paginate(Request $request){
        $id = $request->query('id');
        $raw_materials = Raw::where('profile_id', $id)
        ->orderBy('raw_status_id', 'asc')
        ->paginate(5);
        return view('admin.investorprofile.investorprofile_raw', compact('raw_materials'))->render();
    }

    public function product_paginate(Request $request){
        $id = $request->query('id');
        $products = Product::where('profile_id', $id)
        ->orderBy('product_status_id', 'asc')
        ->paginate(5);
        return view('admin.investorprofile.investorprofile_product', compact('products'))->render();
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
                            ->orWhere('permit_date', 'LIKE', '%' . $searchItem . '%')
                            ->orWhereHas('permit_type', function ($permitTypeQuery) use ($searchItem) {
                                $permitTypeQuery->where('name', 'LIKE', '%' . $searchItem . '%');
                            });
                    })
                    ->paginate(5);

        return view('admin.investorprofile.investorprofile_table', compact('users'))->render();
    }

    public function investor_search(Request $request){
        $searchItem = $request->item;
        $id = $request->id;
        $investornames = InvestorInformation::query()
                        ->with('status')->where('profile_id', $request->id)
                        ->where(function ($query) use ($searchItem) {
                            $query->where('name', 'LIKE', '%' . $searchItem . '%')
                                ->orWhere('email', 'LIKE', '%' . $searchItem . '%')
                                ->orWhere('phone', 'LIKE', '%' . $searchItem . '%')
                                ->orWhere('meeting_number', 'LIKE', '%' . $searchItem . '%')
                                ->orWhere('meeting_date', 'LIKE', '%' . $searchItem . '%');
                        })
                        ->orWhereHas('status', function ($query) use ($searchItem, $id) {
                            $query->where('name', 'LIKE', '%' . $searchItem . '%')
                                ->where('profile_id', $id);
                        })
                        ->orderBy('status_id', 'asc')
                        ->orderBy('meeting_date', 'asc')
                        ->paginate(5);
        return view('admin.investorprofile.investorprofile_investortable', compact('investornames'))->render();
    }

    public function business_search(Request $request){
        $searchItem = $request->item;
        $id = $request->id;

        $businessdetails = BusinessTypeDetail::query()
                            ->with('status')->where('profile_id', $id)
                            ->where(function ($query) use ($searchItem) {
                                $query->where('name', 'LIKE', '%' . $searchItem . '%')
                                ->orWhere('meeting_number', 'LIKE', '%' . $searchItem . '%')
                                ->orWhere('meeting_date', 'LIKE', '%' . $searchItem . '%');
                            })
                            ->orWhereHas('status', function ($query) use ($searchItem, $id) {
                                $query->where('name', 'LIKE', '%' . $searchItem . '%')
                                    ->where('profile_id', $id);
                            })
                            ->orderBy('status_id', 'asc')
                            ->orderBy('meeting_date', 'asc')
                            ->paginate(5);

        return view('admin.investorprofile.investorprofile_businesstable', compact('businessdetails'))->render();
    }

    public function companyName_search(Request $request){
        $searchItem = $request->item;
        $id = $request->id;

        $companynames = CompanyName::query()
                        ->with('status')->where('profile_id', $id)
                        ->where(function ($query) use ($searchItem) {
                            $query->where('name', 'LIKE', '%' . $searchItem . '%')
                            ->orWhere('meeting_number', 'LIKE', '%' . $searchItem . '%')
                            ->orWhere('meeting_date', 'LIKE', '%' . $searchItem . '%');
                        })
                        ->orWhereHas('status', function ($query) use ($searchItem, $id) {
                            $query->where('name', 'LIKE', '%' . $searchItem . '%')
                                ->where('profile_id', $id);
                        })
                        ->orderBy('status_id', 'asc')
                        ->orderBy('meeting_date', 'asc')
                        ->paginate(5);
        return view('admin.investorprofile.investorprofile_companyNametable', compact('companynames'))->render();
    }

    public function hrmanager_search(Request $request){
        $searchItem = $request->item;
        $id = $request->id;

        $hrmanagers = HrManager::query()
                        ->where('profile_id', $id)
                        ->where(function ($query) use ($searchItem) {
                            $query->where('name', 'LIKE', '%' . $searchItem . '%')
                                ->orWhere('email', 'LIKE', '%' . $searchItem . '%')
                                ->orWhere('phone', 'LIKE', '%' . $searchItem . '%');
                        })
                        ->paginate(5);

        return view('admin.investorprofile.investorprofile_hrmanagertable', compact('hrmanagers'))->render();
    }

    public function endorsement_search(Request $request){
        $searchItem = $request->item;
        $id = $request->id;
        $endorsements = ValidityOfEndorsement::query()
                        ->with('status')->where('profile_id', $id)
                        ->where(function($query) use ($searchItem) {
                            $query->where('endorsement_start', 'LIKE', '%' . $searchItem . '%')
                                ->orWhere('endorsement_end', 'LIKE', '%' . $searchItem . '%')
                                ->orWhere('day', 'LIKE', '%' . $searchItem . '%')
                                ->orWhere('month', 'LIKE', '%' . $searchItem . '%')
                                ->orWhere('year', 'LIKE', '%' . $searchItem . '%')
                                ->orWhere('meeting_number', 'LIKE', '%' . $searchItem . '%')
                                ->orWhere('meeting_date', 'LIKE', '%' . $searchItem . '%');
                        })
                        ->orWhereHas('status', function ($query) use ($searchItem, $id) {
                            $query->where('name', 'LIKE', '%' . $searchItem . '%')
                                ->where('profile_id', $id);
                        })
                        ->orderBy('status_id', 'asc')
                        ->orderBy('meeting_date', 'asc')
                        ->paginate(5);
        return view('admin.investorprofile.investorprofile_endorsementtable', compact('endorsements'))->render();
    }

    public function construction_search(Request $request){
        $searchItem = $request->item;
        $id = $request->id;
        $constructions = ConstructionPeriod::query()
                        ->with('status')->where('profile_id', $id)
                        ->where(function($query) use ($searchItem) {
                            $query->where('construction_start', 'LIKE', '%' . $searchItem . '%')
                                ->orWhere('construction_end', 'LIKE', '%' . $searchItem . '%')
                                ->orWhere('day', 'LIKE', '%' . $searchItem . '%')
                                ->orWhere('month', 'LIKE', '%' . $searchItem . '%')
                                ->orWhere('year', 'LIKE', '%' . $searchItem . '%')
                                ->orWhere('meeting_number', 'LIKE', '%' . $searchItem . '%')
                                ->orWhere('meeting_date', 'LIKE', '%' . $searchItem . '%');
                        })
                        ->orWhereHas('status', function ($query) use ($searchItem, $id) {
                            $query->where('name', 'LIKE', '%' . $searchItem . '%')
                                ->where('profile_id', $id);
                        })
                        ->orderBy('status_id', 'asc')
                        ->orderBy('meeting_date', 'asc')
                        ->paginate(5);
        return view('admin.investorprofile.investorprofile_constructiontable', compact('constructions'))->render();
    }

    // public function dir_search(Request $request){
    //     $searchItem = $request->item;
    //     if ($searchItem == null) {
    //         $directors = Director::where('profile_id', $request->id)->paginate(5);
    //     } else {
    //         $directors = Director::query()
    //             ->with('nationality')->where('profile_id', $request->id)
    //             ->where('name', 'LIKE', '%' . $searchItem . '%')
    //             ->orWhere('passport_nrc', 'LIKE', '%' . $searchItem . '%')
    //             ->orWhere('address', 'LIKE', '%' . $searchItem . '%')
    //             ->orWhere('phone', 'LIKE', '%' . $searchItem . '%')
    //             ->orWhere('email', 'LIKE', '%' . $searchItem . '%')
    //             ->orWhereHas('nationality', function ($query) use ($searchItem) {
    //                 $query->where('name', 'LIKE', '%' . $searchItem . '%');
    //             })
    //             ->paginate(5);
    //     }
    //     return view('admin.investorprofile.investorprofile_directortable', compact('directors'))->render();
    // }

    public function share_search(Request $request){
        $searchItem = $request->item;
        $id = $request->id;

        $shareholders = Shareholder::query()
                        ->with('nationality')->where('profile_id', $request->id)
                        ->where('profile_id', $id)
                        ->where(function ($query) use ($searchItem) {
                            $query->where('name', 'LIKE', '%' . $searchItem . '%')
                                ->orWhere('designation', 'LIKE', '%' . $searchItem . '%')
                                ->orWhere('passport_nrc', 'LIKE', '%' . $searchItem . '%')
                                ->orWhere('address', 'LIKE', '%' . $searchItem . '%')
                                ->orWhere('phone', 'LIKE', '%' . $searchItem . '%')
                                ->orWhere('email', 'LIKE', '%' . $searchItem . '%');
                        })
                        ->orWhereHas('nationality', function ($query) use ($searchItem, $id) {
                            $query->where('name', 'LIKE', '%' . $searchItem . '%')
                                ->where('profile_id', $id);
                        })
                        ->paginate(5);
        return view('admin.investorprofile.investorprofile_shareholdertable', compact('shareholders'))->render();
    }

    // investment form search
    public function investmentFormSearch($profile_id, Request $request) {
        $searchItem = $request->item;

        $investmentForm = InvestmentForm::query()
                            ->with('status', 'investment')->where('profile_id', $profile_id)
                            ->where(function ($query) use ($searchItem) {
                                $query->where('meeting_number', 'LIKE', '%' . $searchItem . '%')
                                    ->orWhere('meeting_date', 'LIKE', '%' . $searchItem . '%')
                                    ->orWhere('remark', 'LIKE', '%' . $searchItem . '%');

                            })
                            ->orWhereHas('status', function ($query) use ($searchItem, $profile_id) {
                                $query->where('name', 'LIKE', '%' . $searchItem . '%')
                                    ->where('profile_id', $profile_id);
                            })
                            ->orWhereHas('investment', function ($query) use ($searchItem, $profile_id) {
                                $query->where('name', 'LIKE', '%' . $searchItem . '%')
                                    ->where('profile_id', $profile_id);
                            })
                            ->orderBy('status_id', 'asc')
                            ->orderBy('meeting_date', 'asc')
                            ->paginate(5);

        return view('admin.investorprofile.investorprofile_investmentformtable', compact('investmentForm'))->render();
    }

    // investment form pagination
    public function investmentFormPagination(Request $request) {
        $investmentForm = InvestmentForm::where('profile_id', $request->profileId)
                            ->orderBy('status_id', 'asc')
                            ->orderBy('meeting_date', 'asc')
                            ->paginate(5);

        return view('admin.investorprofile.investorprofile_investmentformtable', compact('investmentForm'))->render();
    }

    // land area search
    public function landAreaSearch($profile_id, Request $request) {
        $searchItem = $request->item;

        $conditionSearch = $searchItem == 'Increase' || $searchItem == 'INCREASE' || $searchItem == 'increase' ? '1' : '0';

        $landArea = LandArea::query()
                    ->with('status')->where('profile_id', $profile_id)
                    ->where(function ($query) use ($searchItem, $conditionSearch) {
                        $query->where('area', 'LIKE', '%' . $searchItem . '%')
                            ->orWhere('meeting_number', 'LIKE', '%' . $searchItem . '%')
                            ->orWhere('meeting_date', 'LIKE', '%' . $searchItem . '%')
                            ->orWhere('condition', 'LIKE', '%' . $conditionSearch . '%');
                    })
                    ->orWhereHas('status', function ($query) use ($searchItem, $profile_id) {
                        $query->where('name', 'LIKE', '%' . $searchItem . '%')
                            ->where('profile_id', $profile_id);
                    })
                    ->orderBy('status_id', 'asc')
                    ->orderBy('meeting_date', 'asc')
                    ->paginate(5);


        return view('admin.investorprofile.investorprofile_landareatable', compact('landArea'))->render();
    }

    // land area pagination
    public function landAreaPagination(Request $request) {
        $landArea = LandArea::where('profile_id', $request->profileId)
                    ->orderBy('status_id', 'asc')
                    ->orderBy('meeting_date', 'asc')
                    ->paginate(5);

        return view('admin.investorprofile.investorprofile_landareatable', compact('landArea'))->render();
    }

    // investment place search
    public function investmentPlaceSearch($profile_id, Request $request) {
        $searchItem = $request->item;

        $investmentPlace = PlaceOfInvestment::query()
                            ->with('status', 'district', 'township', 'industrial_zone')->where('profile_id', $profile_id)
                            ->where(function ($query) use ($searchItem) {
                                $query->where('village', 'LIKE', '%' . $searchItem . '%')
                                ->orWhere('meeting_date', 'LIKE' . $searchItem . '%')
                                ->orWhere('meeting_number', 'LIKE' . $searchItem . '%');
                            })
                            ->orWhereHas('status', function ($query) use ($searchItem, $profile_id) {
                                $query->where('name', 'LIKE', '%' . $searchItem . '%')
                                    ->where('profile_id', $profile_id);
                            })
                            ->orWhereHas('district', function ($query) use ($searchItem, $profile_id) {
                                $query->where('name_mm', 'LIKE', '%' . $searchItem . '%')
                                    ->where('profile_id', $profile_id);
                            })
                            ->orWhereHas('township', function ($query) use ($searchItem, $profile_id) {
                                $query->where('name_mm', 'LIKE', '%' . $searchItem . '%')
                                    ->where('profile_id', $profile_id);
                            })
                            ->orWhereHas('industrial_zone', function($query) use ($searchItem, $profile_id) {
                                $query->where('name_mm', 'LIKE', '%' . $searchItem . '%')
                                    ->where('profile_id', $profile_id);
                            })
                            ->orderBy('status_id', 'asc')
                            ->orderBy('meeting_date', 'asc')
                            ->paginate(5);

        return view('admin.investorprofile.investorprofile_investmentplacetable', compact('investmentPlace'))->render();
    }

    // investment place pagination
    public function investmentPlacePagination(Request $request) {
        $investmentPlace = PlaceOfInvestment::where('profile_id', $request->profileId)
                            ->orderBy('status_id', 'asc')
                            ->orderBy('meeting_date', 'asc')
                            ->paginate(5);
        return view('admin.investorprofile.investorprofile_investmentplacetable', compact('investmentPlace'))->render();
    }

    // appointed labour search
    public function appointedLabourSearch($profile_id, Request $request) {
        $searchItem = $request->item;
        $genderSearch = $searchItem == 'male' || $searchItem == 'Male' || $searchItem == 'MALE' ? 0 : 1;

        $appointedLabour = AppointedLabour::query()
                            ->where('profile_id', $profile_id)
                            ->where(function ($query) use ($searchItem, $genderSearch) {
                                $query->where('name', 'LIKE', '%' . $searchItem . '%')
                                    ->orWhere('passport', 'LIKE', '%' . $searchItem . '%')
                                    ->orWhere('gender', 'LIKE', '%' . $genderSearch . '%');
                            })
                            ->orWhereHas('labourType', function ($query) use ($searchItem, $profile_id) {
                                $query->where('name', 'LIKE', '%' . $searchItem . '%')
                                    ->where('profile_id', $profile_id);
                            })
                            ->orderBy('id', 'desc')
                            ->paginate(5);
        return view('admin.investorprofile.investorprofile_appointedlabourtable', compact('appointedLabour'))->render();
    }

    // appointed labour pagination
    public function appointedLabourPagination(Request $request) {
        $appointedLabour = AppointedLabour::where('profile_id', $request->profileId)
                            ->orderBy('id', 'desc')
                            ->paginate(5);

        return view('admin.investorprofile.investorprofile_appointedlabourtable', compact('appointedLabour'))->render();
    }

    // general amend search
    public function generalAmendSearch($profile_id, Request $request) {
        $searchItem = $request->item;

        $generalAmend = GeneralAmend::query()
                        ->with('status')->where('profile_id', $profile_id)
                        ->where(function ($query) use ($searchItem) {
                            $query->orWhere('general_amend_information', 'LIKE', '%' . $searchItem . '%')
                                ->orWhere('meeting_date', 'LIKE', '%' . $searchItem . '%')
                                ->orWhere('meeting_number', 'LIKE', '%' . $searchItem . '%');
                        })
                        ->orWhereHas('status', function($query) use ($searchItem, $profile_id) {
                            $query->where('name', 'LIKE', '%' . $searchItem . '%')
                                ->where('profile_id', $profile_id);
                        })
                        ->orderBy('status_id', 'asc')
                        ->orderBy('meeting_date', 'asc')
                        ->paginate(5);

        return view('admin.investorprofile.investorprofile_generalamend', compact('generalAmend'))->render();
    }

    // general amend pagination
    public function generalAmendPagination(Request $request) {
        $generalAmend = GeneralAmend::where('profile_id', $request->profileId)
                        ->orderBy('status_id', 'asc')
                        ->orderBy('meeting_date', 'asc')
                        ->paginate(5);

        return view('admin.investorprofile.investorprofile_generalamend', compact('generalAmend'))->render();
    }

    public function raw_search(Request $request){
        $searchItem = $request->item;
        $id = $request->id;

        $raw_materials = Raw::query()
                        ->with('status')->where('profile_id', $id)
                        ->WhereHas('status', function ($query) use ($searchItem, $id) {
                            $query->where('name', 'LIKE', '%' . $searchItem . '%')
                                ->where('profile_id', $id);
                        })
                        ->orderBy('raw_status_id', 'asc')
                        ->paginate(5);
        return view('admin.investorprofile.investorprofile_raw', compact('raw_materials'))->render();
    }

    public function product_search(Request $request){
        $searchItem = $request->item;
        $id = $request->id;

        $products = Product::query()
                        ->with('status')->where('profile_id', $id)
                        ->WhereHas('status', function ($query) use ($searchItem, $id) {
                            $query->where('name', 'LIKE', '%' . $searchItem . '%')
                                ->where('profile_id', $id);
                        })
                        ->orderBy('product_status_id', 'asc')
                        ->paginate(5);
        return view('admin.investorprofile.investorprofile_product', compact('products'))->render();
    }

    // shareholder modal
    public function shareholderModal($shareholder_id) {
        $shareholderdata = Shareholder::where('id', $shareholder_id)->with('nationality')->first();
        return $shareholderdata;
    }

    // investment place modal
    public function investmentplaceModal($investmentplace_id) {
        $investmentPlaceData = PlaceOfInvestment::where('id', $investmentplace_id)
                                ->with('industrial_zone', 'status', 'region', 'district', 'township')
                                ->first();
        return $investmentPlaceData;
    }

    // appointed labour modal
    public function appointedLabourModal($appointedLabour_id) {
        $appointedLabourData = AppointedLabour::where('id', $appointedLabour_id)
                                ->with('honorific', 'labourType')
                                ->first();
        return $appointedLabourData;
    }

    public function edit(User $user){
        $admin_id = auth()->user()->id;
        auth()->logout();
        Auth::login($user);
        session()->put('admin_id', $admin_id);
        return redirect()->route('dashboard');
    }
}
