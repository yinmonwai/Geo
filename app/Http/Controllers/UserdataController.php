<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateUserdataRequest;
use App\Models\Country;
use App\Models\FormOfInvest;
use App\Models\PermitType;
use App\Models\Sector;
use App\Models\Userdata;
use Illuminate\Http\Request;

class UserdataController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // $search = $request->searchInput;
        if ($request->ajax()) {
            $userdatas = Userdata::paginate(5);
            return view('admin.userdata.companydatatable', compact('userdatas'))->render();
        } else {
            $userdatas = Userdata::paginate(5);
            return view('admin.userdata.userdata', compact('userdatas'));
        }
        // $userdatas = Userdata::orwhere('investor_name', 'LIKE', '%'.$search.'%')
        //     ->orwhere('company_name', 'LIKE', '%'.$search.'%')
        //     ->orwhere('company_reg_no', 'LIKE', '%'.$search.'%')
        //     ->orwhere('permit_no', 'LIKE', '%'.$search.'%')->get();
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $countries = Country::all();
        $sectors = Sector::all();
        return view('admin.userdata.userdataform', compact('countries', 'sectors'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UpdateUserdataRequest $request)
    {
        $val = $request->validated();
        $val['geolocation'] = array_map('floatval', explode(',', $val['geolocation']));
        Userdata::create($val);

        return redirect()->route('userdata.index')->with('message', __('alerts.data_create_success'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Userdata $userdata)
    {
        return view('admin.userdata.userdataform_show', compact('userdata'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Userdata $userdata)
    {
        return view('admin.userdata.userdataform_edit', [
            'userdata' => $userdata,
            'countries' =>  Country::all(),
            'sectors' =>  Sector::all(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserdataRequest $request, Userdata $userdata)
    {
        $val = $request->validated();
        $val['geolocation'] = array_map('floatval', explode(',', $val['geolocation']));
        $userdata->update($val);

        return back()->with('message', __('alerts.data_update_success'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Userdata $userdata)
    {
        $userdata->delete();

        return redirect()->route('userdata.index')->with('error', __('alerts.data_delete_success'));
    }

    //search
    public function search(Request $request)
    {
        $searchItem = $request->input('item');
        $userdatas = Userdata::query()
            ->where('company_name', 'LIKE', '%' . $searchItem . '%')
            ->orWhere('permit_no', 'LIKE', '%' . $searchItem . '%')
            ->orWhere('permit_date', 'LIKE', '%' . $searchItem . '%')
            ->orWhere('investor_name', 'LIKE', '%' . $searchItem . '%')
            ->paginate(5);
        return view('admin.userdata.companydatatable', compact('userdatas'))->render();
    }


}
