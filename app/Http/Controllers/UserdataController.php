<?php

namespace App\Http\Controllers;

use App\Exports\CompanyReport;
use App\Http\Requests\UpdateUserdataRequest;
use App\Models\Businesszone;
use App\Models\Country;
use App\Models\District;
use App\Models\FormOfInvest;
use App\Models\PermitType;
use App\Models\Profile;
use App\Models\Region;
use App\Models\Sector;
use App\Models\Township;
use App\Models\Userdata;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\DB;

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
            $profiles = Profile::whereHas('user', fn($q) => $q->where('active', true))
                ->orderBy('permit_date')

                ->orderBy(DB::raw("REPLACE(permit_no, ' ', '')"))

                ->paginate(20);
            $region = Region::where('id', 13)->first();
            $districts = District::get();
            $townships = Township::get();
            $businessZones = Businesszone::where('region_id', 13)->get();
            $permitTypes = PermitType::whereIn('id', [1, 2, 16])->get();
            $investmentForm = FormOfInvest::whereIn('id', [1, 2, 4])->get();
            $countries = Country::get();

            return view('admin.userdata.userdata', compact('userdatas', 'profiles', 'region', 'districts', 'townships', 'businessZones', 'permitTypes', 'investmentForm', 'countries'));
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

    // get All Data
    public function getAllData()
    {
        $profiles = Profile::whereHas('user', fn($q) => $q->where('active', true))->paginate(20);

        return view('admin.userdata.reporttable', compact('profiles'))->render();
    }

    // excel export
    public function excelExport(Request $request)
    {
        $filterResult = Profile::query()
            ->whereHas('user', fn($q) => $q->where('active', true))
            ->when($request->companyName, fn($query, $value) => $query->where('company_name', 'LIKE', '%' . $value . '%'))
            ->when($request->received_letter_brandname, fn($query, $value) => $query->where('received_letter_brandname', 'LIKE', '%' . $value . '%'))
            ->when($request->investmentForm, fn($query, $value) => $query->where('form_of_invest_id', $value))
            ->when($request->permitNo, fn($query, $value) => $query->where('permit_no', 'LIKE', '%' . $value . '%'))
            ->when($request->permitStartDate, fn($query, $value) => $query->where('permit_date', '>=', $value))
            ->when($request->permitEndDate, fn($query, $value) => $query->where('permit_date', '<=', $value))
            // ->when($request->permitDate, fn($query, $value) => $query->where('permit_date', 'LIKE' , '%' . $value . '%'))
            // ->when($request->permitMonth, fn($query, $value) => $query->where('permit_date', 'LIKE' , '%' . $value . '%'))
            // ->when($request->permitYear, fn($query, $value) => $query->where('permit_date', 'LIKE' , '%' . $value . '%'))
            ->when($request->permitType, fn($query, $value) => $query->where('permit_type_id', $value))
            ->when($request->district, fn($query, $value) => $query->where('district_id', $value))
            ->when($request->township, fn($query, $value) => $query->where('township_id', $value))
            ->when($request->village, fn($query, $value) => $query->where('village', 'LIKE', '%' . $value . '%'))
            ->when($request->industrialZone, fn($query, $value) => $query->where('businesszone_id', $value))
            ->when($request->investor_country, fn($query, $value) => $query->where('country_id', $value))
            // ->when($request->proposal_local, fn($query, $value) => $query->where('proposal_local', 'LIKE', '%' . $value . '%'))
            // ->when($request->proposal_foreign, fn($query, $value) => $query->where('proposal_foreign', 'LIKE', '%' . $value . '%'))
            ->when($request->is_no_location, fn($query) => $query->where('geolocation', null))
            ->when($request->is_no_form_of_invest, fn($query) => $query->where('form_of_invest_id', null))
            ->when(is_numeric($request->terminate), function ($query) use ($request) {
                $query->where('terminate', 'LIKE', '%' . $request->terminate . '%');
            })

            ->orderBy('permit_date')

            ->orderBy(DB::raw("REPLACE(permit_no, ' ', '')"))


            ->get();
        $export = new CompanyReport($filterResult);

        return Excel::download($export, 'company_report.xlsx');
    }

    // filter report search
    public function filterReportSearch(Request $request)
    {
        // dd($request->permitType);
        // dd($request->terminate);
        $profiles = Profile::query();
        $profiles->whereHas('user', fn($q) => $q->where('active', true))
            ->when($request->companyName, fn($query, $value) => $query->where('company_name', 'LIKE', '%' . $value . '%'))
            ->when($request->investmentForm, fn($query, $value) => $query->where('form_of_invest_id', $value))
            ->when($request->received_letter_brandname, fn($query, $value) => $query->where('received_letter_brandname', 'LIKE', '%' . $value . '%'))
            ->when($request->permitNo, fn($query, $value) => $query->where('permit_no', 'LIKE', '%' . $value . '%'))
            // ->when($request->permitDate, fn($query, $value) => $query->where('permit_date', 'LIKE' , '%' . $value . '%'))
            // ->when($request->permitMonth, fn($query, $value) => $query->where('permit_date', 'LIKE' , '%' . $value . '%'))
            // ->when($request->permitYear, fn($query, $value) => $query->where('permit_date', 'LIKE' , '%' . $value . '%'))
            ->when($request->permitStartDate, fn($query, $value) => $query->where('permit_date', '>=', $value))
            ->when($request->permitEndDate, fn($query, $value) => $query->where('permit_date', '<=', $value))
            ->when($request->permitType, fn($query, $value) => $query->where('permit_type_id', $value))
            ->when($request->district, fn($query, $value) => $query->where('district_id', $value))
            ->when($request->township, fn($query, $value) => $query->where('township_id', $value))
            ->when($request->village, fn($query, $value) => $query->where('village', 'LIKE', '%' . $value . '%'))
            ->when($request->industrialZone, fn($query, $value) => $query->where('businesszone_id', $value))
            ->when($request->investor_country, fn($query, $value) => $query->where('country_id', $value))
            // ->when($request->proposal_local, fn($query, $value) => $query->where('proposal_local', 'LIKE', '%' . $value . '%'))
            // ->when($request->proposal_foreign, fn($query, $value) => $query->where('proposal_foreign', 'LIKE', '%' . $value . '%'))
            ->when($request->is_no_location, fn($query) => $query->where('geolocation', null))
            ->when($request->is_no_form_of_invest, fn($query) => $query->where('form_of_invest_id', null))
            ->when(is_numeric($request->terminate), function ($query) use ($request) {
                $query->where('terminate', 'LIKE', '%' . $request->terminate . '%');
            });
        $perPage = $profiles->count() > 20 ? $profiles->count() : 20;
        $profiles = $profiles->paginate($perPage);

        return view('admin.userdata.reporttable', compact('profiles'))->render();
    }

    // filter district businesszone
    public function filterDistrictBusinesszone($region_id)
    {
        $districts = District::where('region_id', $region_id)->get();
        $businessZones = Businesszone::where('region_id', $region_id)->get();
        return response()->json(['district' => $districts, 'businesszone' => $businessZones]);
    }

    // filter township
    public function filterTownship($district_id)
    {
        $townships = Township::where('district_id', $district_id)->get();
        return $townships;
    }

    // report pagination
    public function reportPagination()
    {
        $profiles = Profile::whereHas('user', fn($q) => $q->where('active', true))
            ->orderBy('permit_date')

            ->orderBy(DB::raw("REPLACE(permit_no, ' ', '')"))
            ->paginate(20);
        return view('admin.userdata.reporttable', compact('profiles'))->render();
    }
}
