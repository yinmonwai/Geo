<?php

namespace App\Http\Controllers;

use App\Http\Requests\DetailUpdateRequest;
use App\Http\Requests\EmployeeListUpdateRequest;
use App\Models\AppointedLabour;
use App\Models\Country;
use App\Models\Currency;
use App\Models\EmployeeList;
use App\Models\Profile;
use App\Models\Status;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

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
        return view('user.detail.detail', compact('profile', 'currencies', 'countries', 'status_states', 'employees'));
    }

    public function update(DetailUpdateRequest $request)
    {
        $profile = $request->user()->profile();
        $profile->update($request->validated());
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
}
