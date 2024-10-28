<?php

namespace App\Http\Controllers;

use App\Models\Status;
use App\Models\Profile;
use App\Http\Requests\InvestorInfoUpdateRequest;
use App\Http\Requests\HRManagerUpdateRequest;
// use App\Models\Userdata;
use App\Models\PermitType;
use App\Models\CompanyName;
use App\Models\InvestorInformation;
use App\Models\HrManager;
use App\Models\Director;
use App\Models\Nationality;
use App\Models\Shareholder;
use App\Models\FormOfInvest;
use Illuminate\Http\Request;
use App\Models\BusinessTypeDetail;
use App\Models\ConstructionPeriod;
use Illuminate\Support\Facades\Response;
use App\Http\Requests\DirectorUpdateRequest;
use App\Http\Requests\DashboardUpdateRequest;
use App\Http\Requests\CompanyNameUpdateRequest;
use App\Http\Requests\ShareholderUpdateRequest;
use App\Http\Requests\BusinessDetailUpdateRequest;
use App\Http\Requests\ConstructionPeriodUpdateRequest;
use App\Http\Requests\EndorsementValidityUpdateRequest;
use App\Http\Requests\InvestmentFormRequest;
use App\Models\Country;
use App\Models\InvestmentForm;
use App\Models\ValidityOfEndorsement;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $profile = Profile::where('user_id', '=', auth()->id())->first();
        $permit_types = PermitType::whereIn('id', [1,2,16])->get();
        $form_of_invests = FormOfInvest::whereIn('id', [1,2,4])->get();
        $directors = Director::with('nationality')->where('profile_id', auth()->user()->profile->id)->orderBy('meeting_date', 'asc')->paginate(5);
        $hrmanagers = HrManager::where('profile_id', auth()->user()->profile->id)->paginate(5);
        $shareholders = Shareholder::with('nationality')->where('profile_id', auth()->user()->profile->id)->orderBy('meeting_date', 'asc')->paginate(5);
        $nationalities = Nationality::all();
        $status_states = Status::all();
        $companynames = CompanyName::where('profile_id', $profile->id)
        ->orderBy('status_id', 'asc')
        ->orderBy('meeting_date', 'asc')
        ->paginate(5);
        $businessdetails = BusinessTypeDetail::where('profile_id', $profile->id)
        ->orderBy('status_id', 'asc')
        ->orderBy('meeting_date', 'asc')
        ->paginate(5);
        $investornames = InvestorInformation::where('profile_id', $profile->id)
        ->orderBy('status_id', 'asc')
        ->orderBy('meeting_date', 'asc')
        ->paginate(5);
        $endorsementData = ValidityOfEndorsement::where('profile_id', $profile->id)
        ->orderBy('status_id', 'asc')
        ->orderBy('meeting_date', 'asc')
        ->paginate(5);
        $constructionData = ConstructionPeriod::where('profile_id', $profile->id)
        ->orderBy('status_id', 'asc')
        ->orderBy('meeting_date', 'asc')
        ->paginate(5);
        $investFormData = InvestmentForm::where('profile_id', $profile->id)
        ->orderBy('status_id', 'asc')
        ->orderBy('investment_id', 'asc')
        ->orderBy('meeting_date', 'asc')
        ->paginate(5);
        $countries = Country::all();
        return view('user.dashboard.dashboard', compact('profile', 'countries', 'permit_types', 'form_of_invests', 'directors', 'shareholders', 'nationalities', 'companynames', 'status_states', 'businessdetails','hrmanagers','investornames', 'constructionData', 'investFormData', 'endorsementData'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(DashboardUpdateRequest $request)
    {
        $validatedData = $request->validated();
        $profile = Profile::where('user_id', auth()->user()->id)->first();

        if ($request->file('company_certificate')) {
            $company_certificate_path = Storage::disk('public')->put(('company_certificate'), $request->file('company_certificate'));
            if ($company_certificate_old = $profile->company_certificate) {
                Storage::disk('public')->delete($company_certificate_old);
            }
        } else {
            $company_certificate_path = $profile->company_certificate;
        }

        if ($request->file('extract_form')) {
            $extract_form_path = Storage::disk('public')->put(('extract_form'), $request->file('extract_form'));
            if ($extract_form_old = $profile->extract_form) {
                Storage::disk('public')->delete($extract_form_old);
            }
        } else {
            $extract_form_path = $profile->extract_form;
        }

        if ($validatedData['form_of_invest_id'] == 1) {
            $validatedData['local_invest'] = 100;
            $validatedData['foreign_invest'] = 0;
        }else if ($validatedData['form_of_invest_id'] == 2) {
            $validatedData['local_invest'] = 0;
            $validatedData['foreign_invest'] = 100;
        }

        $profile = $request->user()->profile();
        $profile->update(array_merge($validatedData, [
            'commercial_date' => $request->commercial_date,
            'contact_person_name' => $request->contact_person_name,
            'contact_person_phone' => $request->contact_person_phone,
            'contact_person_email' => $request->contact_person_email,
            'bank_account_number' => $request->bank_account_number,
            'bank_name' => $request->bank_name,
            'company_certificate' => $company_certificate_path,
            'extract_form' => $extract_form_path,
        ]));


        return redirect()->route('dashboard.update')->with('message', __('alerts.com_update_success'));
    }
    //investorname
    public function investorname_search(Request $request){
        $searchItem = $request->item;
        $id = auth()->user()->profile->id;

        $investornames = InvestorInformation::query()
                        ->with('status')->where('profile_id', $id)
                        ->where(function($query) use ($searchItem) {
                            $query->where('name', 'LIKE', '%' . $searchItem . '%')
                                ->orwhere('email', 'LIKE', '%' . $searchItem . '%')
                                ->orwhere('phone', 'LIKE', '%' . $searchItem . '%')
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
        return view('user.dashboard.investorname_table', compact('investornames'))->render();
    }

    public function investorname_create(InvestorInfoUpdateRequest $request){
        $validatedData = $request->validated();
        $investorname = InvestorInformation::firstOrCreate(array_merge($validatedData,[
            'profile_id' => $request->user()->profile->id,
            ]
        ));
        return response()->json(['message' => __('alerts.i_info_create_success'), 'investorname' => $investorname]);
    }

    public function investorname_edit(InvestorInformation $investorname){
        return $investorname;
    }

    public function investorname_update(InvestorInfoUpdateRequest $request, InvestorInformation $investorname)
    {
        $investorname->update($request->validated());

        return Response::json(['message'=>__('alerts.i_info_update_success'), 'investorname'=>$investorname]);
    }

    public function investorname_fetch(){
        $investornames = InvestorInformation::where('profile_id', auth()->user()->profile->id)
        ->with('status')
        ->orderBy('status_id', 'asc')
        ->orderBy('meeting_date', 'asc')
        ->paginate(5);
        return view('user.dashboard.investorname_table', compact('investornames'))->render();
    }

    public function investorname_destroy(InvestorInformation $investorname){
        $investorname->delete();
        return response()->json(['message' => __('alerts.i_info_delete_success')]);
    }

    public function investorname_paginate(){
        $investornames = InvestorInformation::where('profile_id', auth()->user()->profile->id)->paginate(5);
        return view('user.dashboard.investorname_table', compact('investornames'))->render();
    }
    //businessdetail
    public function businessdetail_search(Request $request){
        $searchItem = $request->item;
        $id = auth()->user()->profile->id;

        $businessdetails = BusinessTypeDetail::query()
            ->with('status')->where('profile_id', $id)
            ->where(function($query) use ($searchItem) {
                $query->where('name', 'LIKE', '%' . $searchItem . '%')
                    ->orWhere('meeting_number', 'LIKE', '%' . $searchItem . '%')
                    ->orWhere('meeting_date', 'LIKE', '%' . $searchItem . '%');
            })
            ->orWhereHas('status', function ($query) use ($searchItem, $id) {
                $query->where('name', 'LIKE', '%' . $searchItem . '%')
                    ->where('profile_id', $id);
            })
            ->orderBy('status_id', 'asc')
            ->orderBy('meeting_number', 'asc')
            ->paginate(5);
        return view('user.dashboard.businessdetail_table', compact('businessdetails'))->render();
    }

    public function businessdetail_create(BusinessDetailUpdateRequest $request){
        $validatedData = $request->validated();
        $businessdetail = BusinessTypeDetail::firstOrCreate($validatedData,[
            'profile_id' => $request->user()->profile->id,
            ]
        );
        return response()->json(['message' => __('alerts.bdetail_create_success'), 'businessdetail' => $businessdetail]);
    }

    public function businessdetail_edit(BusinessTypeDetail $businessdetail){
        return $businessdetail;
    }

    public function businessdetail_update(BusinessDetailUpdateRequest $request, BusinessTypeDetail $businessdetail)
    {
        $businessdetail->update($request->validated());

        return Response::json(['message'=>__('alerts.bdetail_update_success'), 'businessdetail'=>$businessdetail]);
    }

    public function businessdetail_fetch(){
        $businessdetails = BusinessTypeDetail::where('profile_id', auth()->user()->profile->id)
        ->with('status')
        ->orderBy('status_id', 'asc')
        ->orderBy('meeting_date', 'asc')
        ->paginate(5);
        return view('user.dashboard.businessdetail_table', compact('businessdetails'))->render();
    }

    public function businessdetail_destroy(BusinessTypeDetail $businessdetail){
        $businessdetail->delete();
        return response()->json(['message' => __('alerts.bdetail_delete_success')]);
    }

    public function businessdetail_paginate(){
        $businessdetails = BusinessTypeDetail::where('profile_id', auth()->user()->profile->id)->paginate(5);
        return view('user.dashboard.businessdetail_table', compact('businessdetails'))->render();
    }
    //companyname
    public function companyname_fetch(){
        $companynames = CompanyName::where('profile_id', auth()->user()->profile->id)
        ->with('status')
        ->orderBy('status_id', 'asc')
        ->orderBy('meeting_date', 'asc')
        ->paginate(5);
        return view('user.dashboard.companyname_table', compact('companynames'))->render();
    }

    public function companyname_edit(CompanyName $companyname){
        return $companyname;
    }

    public function companyname_update(CompanyNameUpdateRequest $request, CompanyName $companyname)
    {
        $companyname->update($request->validated());

        return Response::json(['message'=>__('alerts.cname_update_success'), 'companyname'=>$companyname]);
    }

    public function companyname_destroy(CompanyName $companyname)
    {
        $companyname->delete();
        return response()->json(['message' => __('alerts.cname_delete_success')]);
    }

    public function companyname_paginate(Request $request){
        $companynames = CompanyName::where('profile_id', auth()->user()->profile->id)->paginate(5);
        return view('user.dashboard.companyname_table', compact('companynames'))->render();
    }

    public function companyname_create(CompanyNameUpdateRequest $request){
        $validatedData = $request->validated();
        $companyname = CompanyName::firstOrCreate($validatedData,[
            'profile_id' => $request->user()->profile->id,
            ]
        );
        return response()->json(['message' => __('alerts.cname_create_success'), 'companyname' => $companyname]);
    }

    public function com_search(Request $request){
        $searchItem = $request->item;
        $id = auth()->user()->profile->id;

        $companynames = CompanyName::query()
                    ->with('status')->where('profile_id', $id)
                    ->where(function($query) use ($searchItem) {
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
        return view('user.dashboard.companyname_table', compact('companynames'))->render();
    }

    //director
    // public function director_fetch(){
    //     $directors = Director::with('nationality')->where('profile_id', auth()->user()->profile->id)->orderBy('meeting_date', 'asc')->paginate(5);
    //     return view('user.dashboard.director_table', compact('directors'))->render();
    // }

    // public function director_edit(Director $director){
    //     return $director;
    // }

    // public function director_update(DirectorUpdateRequest $request, Director $director)
    // {
    //     $director->update($request->validated());

    //     return Response::json(['message'=>__('alerts.dir_update_success'), 'director'=>$director]);
    // }

    // public function director_destroy(Director $director)
    // {
    //     $director->delete();
    //     return response()->json(['message' => __('alerts.dir_delete_success')]);
    // }

    // public function director_paginate(Request $request){
    //     $directors = Director::with('nationality')->where('profile_id', auth()->user()->profile->id)->orderBy('meeting_date', 'asc')->paginate(5);
    //     return view('user.dashboard.director_table', compact('directors'))->render();
    // }

    // public function director_create(DirectorUpdateRequest $request){
    //     $validatedData = $request->validated();
    //     $director = Director::firstOrCreate($validatedData,[
    //         'profile_id' => $request->user()->profile->id,
    //         ]
    //     );
    //     return response()->json(['message' => __('alerts.dir_create_success'), 'director' => $director]);
    // }

    // public function dir_search(Request $request){
    //     $searchItem = $request->item;
    //     $directors = Director::query()
    //     ->with('nationality')->where('profile_id', auth()->user()->profile->id)
    //     ->where('name', 'LIKE', '%' . $searchItem . '%')
    //     ->orWhere('passport_nrc', 'LIKE', '%' . $searchItem . '%')
    //     ->orWhere('address', 'LIKE', '%' . $searchItem . '%')
    //     ->orWhere('f_address', 'LIKE', '%' . $searchItem . '%')
    //     ->orWhere('phone', 'LIKE', '%' . $searchItem . '%')
    //     ->orWhere('email', 'LIKE', '%' . $searchItem . '%')
    //     ->orWhere('meeting_number', 'LIKE', '%' . $searchItem . '%')
    //     ->orWhere('meeting_date', 'LIKE', '%' . $searchItem . '%')
    //     ->orWhereHas('nationality', function ($query) use ($searchItem) {
    //         $query->where('name', 'LIKE', '%' . $searchItem . '%');
    //     })
    //     ->orderBy('meeting_date', 'asc')
    //     ->paginate(5);
    //     return view('user.dashboard.director_table', compact('directors'))->render();
    // }

    //hrManager
    public function hrmanager_fetch(){
        $hrmanagers = HrManager::where('profile_id', auth()->user()->profile->id)->paginate(5);
        return view('user.dashboard.hrmanager_table', compact('hrmanagers'))->render();
    }

    public function hrmanager_edit(HrManager $hrmanager){
        return $hrmanager;
    }

    public function hrmanager_update(HRManagerUpdateRequest $request, HrManager $hrmanager)
    {
        $hrmanager->update($request->validated());

        return Response::json(['message'=>__('alerts.hr_update_success'), 'hrmanager'=>$hrmanager]);
    }

    public function hrmanager_destroy(HrManager $hrmanager)
    {
        $hrmanager->delete();
        return response()->json(['message' => __('alerts.hr_delete_success')]);
    }

    public function hrmanager_paginate(Request $request){
        $hrmanagers=HrManager::where('profile_id', auth()->user()->profile->id)->paginate(5);
        return view('user.dashboard.hrmanager_table', compact('hrmanagers'))->render();
    }

    public function hrmanager_create(HRManagerUpdateRequest $request){
        $validatedData=$request->validated();
        $hrmanager=HrManager::firstOrCreate($validatedData,[
            'profile_id' => $request->user()->profile->id,
        ]
        );
        return response()->json(['message' =>__('alerts.hr_create_success'),'hrmanager' => $hrmanager]);
    }

    public function hr_search(Request $request){
        $searchItem = $request->item;
        $id = auth()->user()->profile->id;

        $hrmanagers = HrManager::query()
        ->where('profile_id', $id)
        ->where(function($query) use ($searchItem) {
            $query->where('name', 'LIKE', '%' . $searchItem . '%')
                ->orWhere('phone', 'LIKE', '%' . $searchItem . '%')
                ->orWhere('email', 'LIKE', '%' . $searchItem . '%');
        })
        ->paginate(5);
        return view('user.dashboard.hrmanager_table', compact('hrmanagers'))->render();
    }

    //shareholder
    public function shareholder_fetch(){
        $shareholders = Shareholder::with('nationality')->where('profile_id', auth()->user()->profile->id)->orderBy('meeting_date', 'asc')->paginate(5);
        return view('user.dashboard.shareholder_table', compact('shareholders'))->render();
    }

    public function shareholder_edit(Shareholder $shareholder){
        return $shareholder;
    }

    public function shareholder_update(ShareholderUpdateRequest $request, Shareholder $shareholder)
    {
        $shareholder->update($request->validated());

        return Response::json(['message'=>__('alerts.share_update_success'), 'shareholder'=>$shareholder]);
    }

    public function shareholder_destroy(Shareholder $shareholder)
    {
        $shareholder->delete();
        return response()->json(['message'=>__('alerts.share_delete_success')]);
    }

    public function shareholder_paginate(Request $request){
        $shareholders = Shareholder::with('nationality')->orderBy('meeting_date', 'asc')->paginate(5);
        return view('user.dashboard.shareholder_table', compact('shareholders'))->render();
    }

    public function shareholder_create(ShareholderUpdateRequest $request){
        $validatedData = $request->validated();
        $shareholder = Shareholder::firstOrCreate($validatedData,[
            'profile_id' => $request->user()->profile->id,
            ]
        );
        return response()->json(['message' => __('alerts.share_create_success'), 'shareholder' => $shareholder]);
    }

    public function share_search(Request $request){
        $searchItem = $request->item;
        $id = auth()->user()->profile->id;

        $shareholders = Shareholder::query()
                        ->with('nationality')->where('profile_id', $id)
                        ->where(function ($query) use ($searchItem) {
                            $query->where('name', 'LIKE', '%' . $searchItem . '%')
                                ->orWhere('designation', 'LIKE', '%' . $searchItem . '%')
                                ->orWhere('passport_nrc', 'LIKE', '%' . $searchItem . '%')
                                ->orWhere('address', 'LIKE', '%' . $searchItem . '%')
                                ->orWhere('phone', 'LIKE', '%' . $searchItem . '%')
                                ->orWhere('email', 'LIKE', '%' . $searchItem . '%')
                                ->orWhere('meeting_number', 'LIKE', '%' . $searchItem . '%')
                                ->orWhere('meeting_date', 'LIKE', '%' . $searchItem . '%');
                        })
                        ->orWhereHas('nationality', function ($query) use ($searchItem, $id) {
                            $query->where('name', 'LIKE', '%' . $searchItem . '%')
                                ->where('profile_id', $id);
                        })
                        ->orderBy('meeting_date', 'asc')
                        ->paginate(5);
        return view('user.dashboard.shareholder_table', compact('shareholders'))->render();
    }

    // Endorsement Validity save
    public function saveEndorsement(EndorsementValidityUpdateRequest $request) {
        $validatedData = $request->validated();
        $endorsementData = ValidityOfEndorsement::firstOrCreate($validatedData,[
            'profile_id' => $request->user()->profile->id,
            'year' => $request->endorsement_year,
            'month' => $request->endorsement_month,
            'day' => $request->endorsement_day
            ]
        );
        return response()->json(['message' => __('alerts.endorsement_create_success'), 'endorsementData' => $endorsementData]);
    }

    public function fetchEndorsement () {
        $endorsementData = ValidityOfEndorsement::where('profile_id', auth()->user()->profile->id)
        ->orderBy('status_id', 'asc')
        ->orderBy('meeting_date', 'asc')
        ->paginate(5);
        return view('user.dashboard.endorsementValidity_table', compact('endorsementData'))->render();
    }

    // endorsement paginate
    public function endorsementPaginate(Request $request){
        $endorsementData = ValidityOfEndorsement::where('profile_id', auth()->user()->profile->id)
        ->orderBy('status_id', 'asc')
        ->orderBy('meeting_date', 'asc')
        ->paginate(5);
        return view('user.dashboard.endorsementValidity_table', compact('endorsementData'))->render();
    }

    // endorsement edit
    public function endorsement_edit(ValidityOfEndorsement $endorsement_id){
        return $endorsement_id;
    }

    // endorsement update
    public function endorsement_update(EndorsementValidityUpdateRequest $request, $endorsementValidity) {
        $validatedData = $request->validated();
        $endorsementValidity = ValidityOfEndorsement::where('id', $endorsementValidity)
        ->update(array_merge($validatedData,[
            'profile_id' => $request->user()->profile->id,
            'year' => $request->endorsement_year,
            'month' => $request->endorsement_month,
            'day' => $request->endorsement_day
        ]));
        return Response::json(['message'=>__('alerts.endorsement_update_success'), 'endorsementValidity'=>$endorsementValidity]);
    }

    // endorsement search
    public function endorsement_search(Request $request) {
        $searchItem = $request->item;
        $id = auth()->user()->profile->id;

        $endorsementData = ValidityOfEndorsement::query()
                            ->with('status')->where('profile_id', $id)
                            ->where(function ($query) use ($searchItem) {
                                $query->where('meeting_number', 'LIKE', '%' . $searchItem . '%')
                                    ->orWhere('meeting_date', 'LIKE', '%' . $searchItem . '%')
                                    ->orWhere('endorsement_start', 'LIKE', '%' . $searchItem . '%')
                                    ->orWhere('endorsement_end', 'LIKE', '%' . $searchItem . '%');
                            })
                            ->orWhereHas('status', function ($query) use ($searchItem, $id) {
                                $query->where('name', 'LIKE', '%' . $searchItem . '%')
                                    ->where('profile_id', $id);
                            })
                            ->orderBy('status_id', 'asc')
                            ->orderBy('meeting_date', 'asc')
                            ->paginate(5);


        return view('user.dashboard.endorsementValidity_table', compact('endorsementData'))->render();
    }

    // endorsement delete
    public function endorsement_delete(Request $request)
    {
        ValidityOfEndorsement::where('id', $request->id)->delete();

        return response()->json(['message' => __('alerts.endorsement_delete_success')]);
    }

    // construction period save
    public function saveContruction(ConstructionPeriodUpdateRequest $request) {
        $validatedData = $request->validated();
        $constructionData = ConstructionPeriod::firstOrCreate($validatedData,[
            'profile_id' => $request->user()->profile->id,
            'year' => $request->year,
            'month' => $request->month,
            'day' => $request->day
            ]
        );
        return response()->json(['message' => __('alerts.construction_create_success'), 'constructionData' => $constructionData]);
    }

    public function fetchConstruction () {
        $constructionData = ConstructionPeriod::where('profile_id', auth()->user()->profile->id)
        ->orderBy('status_id', 'asc')
        ->orderBy('meeting_date', 'asc')
        ->paginate(5);
        return view('user.dashboard.constructionPeriod_table', compact('constructionData'))->render();
    }

    // construction paginate
    public function constructionPaginate(Request $request){
        $constructionData = ConstructionPeriod::where('profile_id', auth()->user()->profile->id)
        ->orderBy('status_id', 'asc')
        ->orderBy('meeting_date', 'asc')
        ->paginate(5);
        return view('user.dashboard.constructionPeriod_table', compact('constructionData'))->render();
    }

    // construction edit
    public function construction_edit(ConstructionPeriod $construction_id){
        return $construction_id;
    }

    // construction update
    public function construction_update(ConstructionPeriodUpdateRequest $request, $constructionPeriod) {
        $validatedData = $request->validated();
        $constructionPeriod = ConstructionPeriod::where('id', $constructionPeriod)
        ->update(array_merge($validatedData,[
            'profile_id' => $request->user()->profile->id,
            'year' => $request->year,
            'month' => $request->month,
            'day' => $request->day
        ]));
        return Response::json(['message'=>__('alerts.construction_update_success'), 'constructionPeriod'=>$constructionPeriod]);
    }

    // construction search
    public function construction_search(Request $request) {
        $searchItem = $request->item;
        $id = auth()->user()->profile->id;

        $constructionData = ConstructionPeriod::query()
                            ->with('status')->where('profile_id', $id)
                            ->where(function ($query) use ($searchItem) {
                                $query->where('meeting_number', 'LIKE', '%' . $searchItem . '%')
                                    ->orWhere('meeting_date', 'LIKE', '%' . $searchItem . '%')
                                    ->orWhere('construction_start', 'LIKE', '%' . $searchItem . '%')
                                    ->orWhere('construction_end', 'LIKE', '%' . $searchItem . '%');
                            })
                            ->orWhereHas('status', function ($query) use ($searchItem, $id) {
                                $query->where('name', 'LIKE', '%' . $searchItem . '%')
                                    ->where('profile_id', $id);
                            })
                            ->orderBy('status_id', 'asc')
                            ->orderBy('meeting_date', 'asc')
                            ->paginate(5);


        return view('user.dashboard.constructionPeriod_table', compact('constructionData'))->render();
    }

    // construction delete
    public function construction_delete(Request $request)
    {
        ConstructionPeriod::where('id', $request->id)->delete();

        return response()->json(['message' => __('alerts.construction_delete_success')]);
    }

    // investment create
    public function investmentCreate(InvestmentFormRequest $request) {
        $validateData = $request->validated();

        if ($validateData['investment_id'] == 1) {
            $localInvestment = $validateData['local_investment'] = 100;
            $foreignInvestment = $validateData['foreign_investment'] = 0;
        }else if ($validateData['investment_id'] == 2) {
            $localInvestment = $validateData['local_investment'] = 0;
            $foreignInvestment = $validateData['foreign_investment'] = 100;
        } else if ($validateData['investment_id'] == 4) {
            $localInvestment = $request->local_investment;
            $foreignInvestment = $request->foreign_investment;
        }

        $investFormData = InvestmentForm::firstOrCreate($validateData, [
            'profile_id' => $request->user()->profile->id,
            'local_investment' => $localInvestment,
            'foreign_investment' => $foreignInvestment,
            'remark' => $request->remark
        ]);

        return response()->json([
            'investFormData' => $investFormData,
            'message' => __('alerts.investment_form_success')
        ]);
    }

    // investment render
    public function investmentRender() {
        $investFormData = InvestmentForm::where('profile_id', auth()->user()->profile->id)
        ->orderBy('status_id', 'asc')
        ->orderBy('investment_id', 'asc')
        ->orderBy('meeting_date', 'asc')
        ->paginate(5);

        return view('user.dashboard.investmentForm_table', compact('investFormData'))->render();
    }

    // investment pagination
    public function investmentPagination() {
        $investFormData = InvestmentForm::where('profile_id', auth()->user()->profile->id)
        ->orderBy('status_id', 'asc')
        ->orderBy('investment_id', 'asc')
        ->orderBy('meeting_date', 'asc')
        ->paginate(5);

        return view('user.dashboard.investmentForm_table', compact('investFormData'))->render();
    }

    // investment search
    public function investmentSearch(Request $request) {
        $searchItem = $request->item;
        $id = auth()->user()->profile->id;

            $investFormData = InvestmentForm::query()
                            ->with('status', 'investment')->where('profile_id', $id)
                            ->where(function ($query) use ($searchItem) {
                                $query->where('meeting_number', 'LIKE', '%' . $searchItem . '%')
                                    ->orWhere('meeting_date', 'LIKE', '%' . $searchItem . '%')
                                    ->orWhere('remark', 'LIKE', '%' . $searchItem . '%');
                            })
                            ->orWhereHas('status', function($query) use ($searchItem, $id) {
                                $query->where('name', 'LIKE', '%' . $searchItem . '%')
                                    ->where('profile_id', $id);
                            })
                            ->orWhereHas('investment', function ($query) use ($searchItem, $id) {
                                $query->where('name', 'LIKE', '%' . $searchItem . '%')
                                    ->where('profile_id', $id);
                            })
                            ->orderBy('status_id', 'asc')
                            ->orderBy('investment_id', 'asc')
                            ->orderBy('meeting_date', 'asc')
                            ->paginate(5);

        return view('user.dashboard.investmentForm_table', compact('investFormData'))->render();
    }

    // Investment edit
    public function investmentEdit(InvestmentForm $investmentForm_id) {
        return $investmentForm_id;
    }

    // investment update
    public function investmentUpdate(InvestmentFormRequest $request, $investmentForm) {
        $validateData = $request->validated();

        if ($validateData['investment_id'] == 1) {
            $localInvestment = $validateData['local_investment'] = 100;
            $foreignInvestment = $validateData['foreign_investment'] = 0;
        }else if ($validateData['investment_id'] == 2) {
            $localInvestment = $validateData['local_investment'] = 0;
            $foreignInvestment = $validateData['foreign_investment'] = 100;
        } else if ($validateData['investment_id'] == 4) {
            $localInvestment = $request->local_investment;
            $foreignInvestment = $request->foreign_investment;
        }

        InvestmentForm::where('id', $investmentForm)->update(
            array_merge($validateData, [
            'profile_id' => $request->user()->profile->id,
            'local_investment' => $localInvestment,
            'foreign_investment' => $foreignInvestment,
            'remark' => $request->remark,
            ]));

        $investmentFormData = InvestmentForm::where('id', $investmentForm)->first();

        return response()->json([
            'message' => __('alerts.investment_form_update'),
            'investmentFormData' => $investmentFormData
        ]);
    }

    // investment delete
    public function investmentDelete(InvestmentForm $investmentForm) {
        $investmentForm->delete();
        return response()->json([
            'investmentData' => $investmentForm,
            'message' => __('alerts.investment_form_delete')
        ]);
    }
}
