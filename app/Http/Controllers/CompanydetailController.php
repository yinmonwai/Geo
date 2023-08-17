<?php

namespace App\Http\Controllers;

use App\Models\Status;
use App\Models\Country;
use App\Models\Profile;
use App\Models\Currency;
use App\Models\EmployeeList;
use Illuminate\Http\Request;
use App\Models\AppointedLabour;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;
use App\Http\Requests\DetailUpdateRequest;
use App\Http\Requests\EmployeeListUpdateRequest;
use App\Http\Requests\GeneralAmendRequest;
use App\Models\GeneralAmend;

class CompanydetailController extends Controller
{
    public function index()
    {
        $profile = Profile::where('user_id', '=', auth()->id())->first();
        $status_states = Status::all();
        $currencies = Currency::all();
        $countries = Country::all();
        $employees = EmployeeList::where('profile_id', $profile->id)
        ->orderBy('status_id', 'asc')
        ->orderBy('meeting_date', 'asc')
        ->paginate(5);
        $generalAmendData = GeneralAmend::where('profile_id', auth()->user()->profile->id)
        ->orderBy('status_id', 'asc')
        ->orderBy('meeting_date', 'asc')
        ->paginate(5);

        return view('user.detail.detail', compact('profile', 'currencies', 'countries', 'status_states', 'employees', 'generalAmendData'));
    }

    public function update(DetailUpdateRequest $request)
    {
        $profile = $request->user()->profile();

        $userProfile = Profile::where('user_id', auth()->user()->id)->first();

        if ($request->file('enviromental_manage_plan_attach')) {
            $enviroment_manage_plan_path = Storage::disk('public')->put(('enviromental_manage_plan_attach'), $request->file('enviromental_manage_plan_attach'));
            if ($old = $userProfile->enviromental_manage_plan_attach) {
                Storage::disk('public')->delete($old);
            }
        } else {
            $enviroment_manage_plan_path = $userProfile->enviromental_manage_plan_attach;
        }

        if ($request->file('indusry_reg_attach')) {
            $industry_reg_attach_path = Storage::disk('public')->put(('indusry_reg_attach'), $request->file('indusry_reg_attach'));
            if ($old = $userProfile->indusry_reg_attach) {
                Storage::disk('public')->delete($old);
            }
        } else {
            $industry_reg_attach_path = $userProfile->indusry_reg_attach;
        }

        if ($request->file('construct_attach')) {
            $construct_path = Storage::disk('public')->put(('construct_attach'), $request->file('construct_attach'));
            if ($old = $userProfile->construct_attach) {
                Storage::disk('public')->delete($old);
            }
        } else {
            $construct_path = $userProfile->construct_attach;
        }

        if ($request->file('fire_insu_attach')) {
            $fire_path = Storage::disk('public')->put(('fire_insu_attach'), $request->file('fire_insu_attach'));
            if ($old = $userProfile->fire_insu_attach) {
                Storage::disk('public')->delete($old);
            }
        } else {
            $fire_path = $userProfile->fire_insu_attach;
        }

        if ($request->file('municipal_attach')) {
            $muni_path = Storage::disk('public')->put(('municipal_attach'), $request->file('municipal_attach'));
            if ($old = $userProfile->municipal_attach) {
                Storage::disk('public')->delete($old);
            }
        } else {
            $muni_path = $userProfile->municipal_attach;
        }

        if ($request->file('export_inport_attach')) {
            $ei_path = Storage::disk('public')->put(('export_inport_attach'), $request->file('export_inport_attach'));
            if ($old = $userProfile->export_inport_attach) {
                Storage::disk('public')->delete($old);
            }
        } else {
            $ei_path = $userProfile->export_inport_attach;
        }

        if ($request->file('recommendation_attach')) {
            $recommand_path = Storage::disk('public')->put(('recommendation_attach'), $request->file('recommendation_attach'));
            if ($old = $userProfile->recommendation_attach) {
                Storage::disk('public')->delete($old);
            }
        } else {
            $recommand_path = $userProfile->recommendation_attach;
        }
        $profile->update(array_merge($request->validated(), [
                'construct_attach' => $construct_path,
                'fire_insu_attach' => $fire_path,
                'municipal_attach' => $muni_path,
                'export_inport_attach' => $ei_path,
                'recommendation_attach' => $recommand_path,
                'enviromental_manage_plan_attach' => $enviroment_manage_plan_path,
                'indusry_reg_attach' => $industry_reg_attach_path
            ]));
        return back()->with('message', __('alerts.investdata_add_success'));
    }

    //Employee List
    public function employee_search(Request $request){
        $searchItem = $request->item;
        $employees = EmployeeList::query()
        ->with('status')->where('profile_id', auth()->user()->profile->id)
        ->where('e_local', 'LIKE', '%' . $searchItem . '%')
        ->orwhere('el_condition', 'LIKE', '%' . $searchItem . '%')
        ->orwhere('e_foreign', 'LIKE', '%' . $searchItem . '%')
        ->orwhere('ef_condition', 'LIKE', '%' . $searchItem . '%')
        ->orWhere('meeting_number', 'LIKE', '%' . $searchItem . '%')
        ->orWhere('meeting_date', 'LIKE', '%' . $searchItem . '%')
        ->orWhereHas('status', function ($query) use ($searchItem) {
            $query->where('name', 'LIKE', '%' . $searchItem . '%');
        })
        ->orderBy('status_id', 'asc')
        ->orderBy('meeting_date', 'asc')
        ->paginate(5);
    return view('user.detail.employee_table', compact('employees'))->render();
    }

    public function employee_create(EmployeeListUpdateRequest $request){
        $validatedData = $request->validated();
        $employee = EmployeeList::firstOrCreate($validatedData,[
            'profile_id' => $request->user()->profile->id,
            'el_condition' => $request->el_condition,
            'ef_condition' => $request->ef_condition,
            ]
        );
        return response()->json(['message' => __('alerts.employee_create_success'), 'employee' => $employee]);
    }

    public function employee_edit(EmployeeList $employee){
        return $employee;
    }

    public function employee_update(EmployeeListUpdateRequest $request, EmployeeList $employee)
    {
        $employee->update(array_merge($request->validated(), [
            'el_condition' => $request->el_condition,
            'ef_condition' => $request->ef_condition,
        ]));
        return Response::json(['message'=>__('alerts.employee_update_success'), 'employee'=>$employee]);
    }

    public function employee_fetch(){
        $employees = EmployeeList::where('profile_id', auth()->user()->profile->id)
        ->with('status')
        ->orderBy('status_id', 'asc')
        ->orderBy('meeting_date', 'asc')
        ->paginate(5);
        return view('user.detail.employee_table', compact('employees'))->render();
    }

    public function employee_destroy(EmployeeList $employee){
        $employee->delete();
        return response()->json(['message' => __('alerts.employee_delete_success')]);
    }

    public function employee_paginate(){
        $employees = EmployeeList::where('profile_id', auth()->user()->profile->id)->paginate(5);
        return view('user.detail.employee_table', compact('employees'))->render();
    }

    // general amend create
    public function generalAmendCreate(GeneralAmendRequest $request) {
        $generalAmendData = GeneralAmend::firstOrCreate($request->validated(), [
            'profile_id' => auth()->user()->profile->id
        ]);

        return response()->json([
            'generalAmendData' => $generalAmendData,
            'message' => __('alerts.g_amend_create')
        ]);
    }

    // general amend render
    public function generalAmendRender() {
      $generalAmendData = GeneralAmend::where('profile_id', auth()->user()->profile->id)
        ->orderBy('status_id', 'asc')
        ->orderBy('meeting_date', 'asc')
        ->paginate(5);

        return view('user.detail.generalAmend_table', compact('generalAmendData'))->render();
    }

    // general amend pagination
    public function generalAmendPagination() {
        $generalAmendData = GeneralAmend::where('profile_id', auth()->user()->profile->id)
        ->orderBy('status_id', 'asc')
        ->orderBy('meeting_date', 'asc')
        ->paginate(5);

        return view('user.detail.generalAmend_table', compact('generalAmendData'))->render();
    }

    public function generalAmendSearch(Request $request) {
        $searchKey = $request->item;

        $generalAmendData = GeneralAmend::query()
                        ->with('status')->where('profile_id', auth()->user()->profile->id)
                        ->where('general_amend_information', 'LIKE', '%' . $searchKey . '%')
                        ->orWhere('meeting_number', 'LIKE', '%' . $searchKey . '%')
                        ->orWhere('meeting_date', 'LIKE', '%' . $searchKey . '%')
                        ->orWhereHas('status', function($query) use ($searchKey) {
                            $query->where('name', 'LIKE', '%' . $searchKey . '%');
                        })
                        ->paginate(5);

        return view('user.detail.generalAmend_table', compact('generalAmendData'))->render();
    }

    // general amend edit
    public function generalAmendEdit(GeneralAmend $generalAmend) {
        return $generalAmend;
    }

    // general amend update
    public function generalAmendUpdate(GeneralAmend $generalAmend, GeneralAmendRequest $request) {
        $generalAmend->update($request->validated());

        return response()->json([
            'generalAmendData' => $generalAmend,
            'message' => __('alerts.g_amend_update')
        ]);
    }

    // general amend delete
    public function generalAmendDelete(GeneralAmend $generalAmend) {
        $generalAmend->delete();

        return response()->json([
            'generalAmendData' => $generalAmend,
            'message' => __('alerts.g_amend_delete')
        ]);
    }
}
