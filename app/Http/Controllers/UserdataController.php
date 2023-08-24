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
            $profiles = Profile::paginate(20);
            $region = Region::where('id', 13)->first();
            $districts = District::get();
            $townships = Township::get();
            $businessZones = Businesszone::get();
            $permitTypes = PermitType::get();
            $investmentForm = FormOfInvest::get();

            return view('admin.userdata.userdata', compact('userdatas', 'profiles', 'region', 'districts', 'townships', 'businessZones', 'permitTypes', 'investmentForm'));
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
    public function getAllData() {
        $profiles = Profile::paginate(20);

        return view('admin.userdata.reporttable', compact('profiles'))->render();
    }

    // excel export
    public function excelExport(Request $request) {
            $profiles = Profile::select('profiles.*', 'form_of_invests.name as investment_form_name', 'regions.name_mm as region_name', 'districts.name_mm as district_name', 'townships.name_mm as township_name', 'businesszones.name_mm as businesszone_name', 'permit_types.name as permit_name')
                        ->join('form_of_invests', 'profiles.form_of_invest_id', 'form_of_invests.id')
                        ->join('regions', 'profiles.region_id', 'regions.id')
                        ->join('districts', 'profiles.district_id', 'districts.id')
                        ->join('townships', 'profiles.township_id', 'townships.id')
                        ->join('businesszones', 'profiles.businesszone_id', 'businesszones.id')
                        ->join('permit_types', 'profiles.permit_type_id', 'permit_types.id')
                        ->get();

            foreach ($profiles as $profile) {
                if ($profile->company_name != null || $profile->investment_form_name != null || $profile->permit_no != null ||
                    $profile->permit_date != null || $profile->permit_name != null || $profile->businesszone_name != null ||
                    $profile->district_name != null || $profile->township_name != null || $profile->township_name != null ||
                    $profile->village != null ) {

                        $filterResult = Profile::select('profiles.*', 'form_of_invests.name as investment_form_name', 'regions.name_mm as region_name', 'districts.name_mm as district_name', 'townships.name_mm as township_name', 'businesszones.name_mm as businesszone_name', 'permit_types.name as permit_name')
                            ->join('form_of_invests', 'profiles.form_of_invest_id', 'form_of_invests.id')
                            ->join('regions', 'profiles.region_id', 'regions.id')
                            ->join('districts', 'profiles.district_id', 'districts.id')
                            ->join('townships', 'profiles.township_id', 'townships.id')
                            ->join('businesszones', 'profiles.businesszone_id', 'businesszones.id')
                            ->join('permit_types', 'profiles.permit_type_id', 'permit_types.id')
                            ->where('profiles.company_name', 'LIKE', '%' . $request->companyName . '%')
                            ->where('profiles.company_name', 'LIKE', '%' . $request->companyName . '%')
                            ->where('form_of_invests.id', 'LIKE', '%' . $request->investmentForm . '%')
                            ->where('profiles.permit_no', 'LIKE', '%' . $request->permitNo . '%')
                            ->where('profiles.permit_date', 'LIKE', '%' . $request->permitDate . '%')
                            ->where('profiles.permit_date', 'LIKE', '%' . $request->permitMonth . '%')
                            ->where('profiles.permit_date', 'LIKE', '%' . $request->permitYear . '%')
                            ->where('permit_types.name', 'LIKE', '%' . $request->permitType . '%')
                            ->where('businesszones.id', 'LIKE' , '%' . $request->industrialZone . '%')
                            ->where('districts.id', 'LIKE', '%' . $request->district . '%')
                            ->where('townships.id', 'LIKE', '%' . $request->township . '%')
                            ->where('profiles.village', 'LIKE', '%' . $request->village . '%')
                            ->get();

                    $export = new CompanyReport($filterResult);
                    return Excel::download($export, 'company_report.xlsx');
                }
            }
            $export = new CompanyReport(Profile::all());
            return Excel::download($export, 'company_report.xlsx');
    }

    // filter report search
    public function filterReportSearch(Request $request) {
        $profiles = Profile::select('profiles.*', 'form_of_invests.name as investment_form_name', 'regions.name_mm as region_name', 'districts.name_mm as district_name', 'townships.name_mm as township_name', 'businesszones.name_mm as businesszone_name', 'permit_types.name as permit_name')
                        ->join('form_of_invests', 'profiles.form_of_invest_id', 'form_of_invests.id')
                        ->join('regions', 'profiles.region_id', 'regions.id')
                        ->join('districts', 'profiles.district_id', 'districts.id')
                        ->join('townships', 'profiles.township_id', 'townships.id')
                        ->join('businesszones', 'profiles.businesszone_id', 'businesszones.id')
                        ->join('permit_types', 'profiles.permit_type_id', 'permit_types.id')
                        ->where('profiles.company_name', 'LIKE', '%' . $request->companyName . '%')
                        ->where('form_of_invests.id', 'LIKE', '%' . $request->investmentForm . '%')
                        ->where('profiles.permit_no', 'LIKE', '%' . $request->permitNo . '%')
                        ->where('profiles.permit_date', 'LIKE', '%' . $request->permitDate . '%')
                        ->where('profiles.permit_date', 'LIKE', '%' . $request->permitMonth . '%')
                        ->where('profiles.permit_date', 'LIKE', '%' . $request->permitYear . '%')
                        ->where('permit_types.name', 'LIKE', '%' . $request->permitType . '%')
                        ->where('businesszones.id', 'LIKE' , '%' . $request->industrialZone . '%')
                        ->where('districts.id', 'LIKE', '%' . $request->district . '%')
                        ->where('townships.id', 'LIKE', '%' . $request->township . '%')
                        ->where('profiles.village', 'LIKE', '%' . $request->village . '%')
                        ->paginate(20);

        return view('admin.userdata.reporttable', compact('profiles'))->render();
    }

    // filter district businesszone
    public function filterDistrictBusinesszone($region_id) {
        $districts = District::where('region_id', $region_id)->get();
        $businessZones = Businesszone::where('region_id', $region_id)->get();
        return response()->json(['district' => $districts, 'businesszone' => $businessZones]);
    }

    // filter township
    public function filterTownship($district_id) {
        $townships = Township::where('district_id', $district_id)->get();
        return $townships;
    }

    // report pagination
    public function reportPagination() {
        $profiles = Profile::paginate(20);

        return view('admin.userdata.reporttable', compact('profiles'))->render();
    }
}
