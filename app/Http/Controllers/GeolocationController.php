<?php

namespace App\Http\Controllers;

use App\Http\Requests\InvestorLocationUpdateRequest;
use App\Http\Requests\landAreaUpdateRequest;
use App\Models\Businesszone;
use App\Models\Country;
use App\Models\District;
use App\Models\LandArea;
use App\Models\Profile;
use App\Models\Region;
use App\Models\Sector;
use App\Models\Status;
use App\Models\Landtype;
use App\Models\Township;
// use App\Models\Userdata;
use App\Models\PlaceOfInvestment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;
use App\Http\Requests\PlaceOfInvestmentRequest;
use Illuminate\Http\Request;

class GeolocationController extends Controller
{
    public function index(){
        $profile = Profile::where('user_id', '=', auth()->id())->first();
        // $countries = Country::all();
        $sectors = Sector::all();
        $status_states = Status::all();
        $landtypes = Landtype::where('user_id', null)->orWhere('user_id', auth()->id())->get();
        $statuses = Status::get();
        // $regions = DB::table('regions')->get();
        $regions = Region::where('id', 13)->get();
        $landAreas = LandArea::where('profile_id', $profile->id)
        ->orderBy('status_id', 'asc')
        ->orderBy('meeting_date', 'asc')
        ->paginate(5);
        $townships = Township::get();
        $districts = District::get();
        $businesszones = Businesszone::get();
        $placeOfInvestmentData = PlaceOfInvestment::where('profile_id', $profile->id)
        ->orderBy('status_id', 'asc')
        ->orderBy('meeting_date', 'asc')
        ->paginate(5);

        return view('user.geolocation.investorlocation', compact('profile','sectors', 'regions', 'landtypes', 'landAreas', 'status_states', 'statuses', 'townships', 'districts', 'businesszones', 'placeOfInvestmentData'));
    }

    public function update(InvestorLocationUpdateRequest $request)
    {
        $filterprofile = Profile::where('user_id', '=', auth()->id())->first();
        //for landtype
        $landid = $request->landtype_id;
        if ($request->other_land_type) {
            if($old_other = Landtype::where('user_id', '=', auth()->id())->first()){
                $old_other->update(['name' => $request->other_land_type]);
                $landid = $old_other->id;
            }else{
                $otherland = Landtype::create(['name' => $request->other_land_type, 'user_id' => auth()->id()]);
                $landid = $otherland->id;
            }
        }

        $latitude = $request->latitude;
        $longitude = $request->longitude;
        $geolocationArray = [$longitude, $latitude];
        if ($geolocationArray) {
            $geolocation = array_map('floatval', $geolocationArray);
        } else {
            $geolocation = null;
        }

        //for preview cover, front view and inside view
        if ($request->file('cover')) {
            $coverpath = Storage::disk('public')->put(('covers'), $request->file('cover'));
            if ($coverold = $filterprofile->cover) {
                Storage::disk('public')->delete($coverold);
            }
        } else {
            $coverpath = $filterprofile->cover;
        }

        if ($request->file('frontcover')) {
            $frontpath = Storage::disk('public')->put(('frontcovers'), $request->file('frontcover'));
            if ($frontold = $filterprofile->frontcover) {
                Storage::disk('public')->delete($frontold);
            }
        } else {
            $frontpath = $filterprofile->frontcover;
        }

        if ($request->file('insidecover')) {
            $insidepath = Storage::disk('public')->put(('insidecovers'), $request->file('insidecover'));
            if ($insideold = $filterprofile->insidecover) {
                Storage::disk('public')->delete($insideold);
            }
        } else {
            $insidepath = $filterprofile->insidecover;
        }

        //for other attachments
        if ($request->file('quarterly_report')) {
            $quarterly_path = Storage::disk('public')->put(('quarterly_reports'), $request->file('quarterly_report'));
            if ($quarterly_old = $filterprofile->quarterly_report) {
                Storage::disk('public')->delete($quarterly_old);
            }
        } else {
            $quarterly_path = $filterprofile->quarterly_report;
        }

        if ($request->file('annual_report')) {
            $annual_path = Storage::disk('public')->put(('annual_reports'), $request->file('annual_report'));
            if ($annual_old = $filterprofile->annual_report) {
                Storage::disk('public')->delete($annual_old);
            }
        } else {
            $annual_path = $filterprofile->annual_report;
        }

        if ($request->land_lease_contract_stamp == true) {
            if ($request->file('land_lease_contract_stamp_attach')) {
                $land_lease_contract_stamp_path = Storage::disk('public')->put(('land_lease_contract_stamp_attaches'), $request->file('land_lease_contract_stamp_attach'));
                if ($land_lease_contract_stamp_old = $filterprofile->land_lease_contract_stamp_attach) {
                    Storage::disk('public')->delete($land_lease_contract_stamp_old);
                }
            } else {
                $land_lease_contract_stamp_path = $filterprofile->land_lease_contract_stamp_attach;
            }
        } else {
            $filterprofile->land_lease_contract_stamp_attach ? Storage::disk('public')->delete($filterprofile->land_lease_contract_stamp_attach) : '';
            $land_lease_contract_stamp_path = null;
        }

        if ($request->land_lease_contract_register == true) {
            if ($request->file('land_lease_contract_register_attach')) {
                $land_lease_contract_register_attach_path = Storage::disk('public')->put(('land_lease_contract_register_attaches'), $request->file('land_lease_contract_register_attach'));
                if ($land_lease_contract_register_attach_old = $filterprofile->land_lease_contract_register_attach) {
                    Storage::disk('public')->delete($land_lease_contract_register_attach_old);
                }
            } else {
                $land_lease_contract_register_attach_path = $filterprofile->land_lease_contract_register_attach;
            }
        } else {
            $filterprofile->land_lease_contract_register_attach ? Storage::disk('public')->delete($filterprofile->land_lease_contract_register_attach) : '';
            $land_lease_contract_register_attach_path = null;
        }

        $filterprofile->update(array_merge($request->validated(), [
            'cover' => $coverpath,
            'frontcover' => $frontpath,
            'insidecover' => $insidepath,
            'landtype_id' => $landid,
            'geolocation' => $geolocation,
            'village' => $request->village,
            'quarterly_report' => $quarterly_path,
            'annual_report' => $annual_path,
            'land_lease_contract_stamp_attach' => $land_lease_contract_stamp_path,
            'land_lease_contract_register_attach' => $land_lease_contract_register_attach_path,
        ]));

        //for Userdata table
        // $userdata = Userdata::where('user_id', auth()->id())->first();
        // if($userdata){
        //     $userdata->update([
        //         'land_area' => $request->land_area,
        //         'country_id' => $request->country_id,
        //         'sector_id' => $request->sector_id,
        //         'geolocation' => $geolocation,
        //         // 'type' => $request->type,
        //     ]);
        // }
        return redirect()->route('geolocation')->with('message', __('alerts.info_add_success'));
    }

    public function district_businesszone($region_id){
        $districts = District::where('region_id', $region_id)->get();
        $businesszones = Businesszone::where('region_id', $region_id)->get();
        return Response::json(['district' => $districts, 'businesszone' => $businesszones]);
    }

    public function districtBusinesszone($region_id) {
        $districts = District::where('region_id', $region_id)->get();
        $businesszones = Businesszone::where('region_id', $region_id)->get();
        return Response::json(['district' => $districts, 'businesszone' => $businesszones]);
    }

    public function township($district_id){
        $townships = Township::where('district_id', $district_id)->get();
        return $townships;
    }

    //landArea
    public function landarea_create(landAreaUpdateRequest $request)
    {
        $validatedData = $request->validated();
        $landarea = LandArea::firstOrCreate(array_merge($validatedData,[
            'profile_id' => $request->user()->profile->id,
            'condition' => $request->condition,
        ]
        ));
        return response()->json(['message'=>__('alerts.land_create_success'), 'landarea'=>$landarea]);
    }

    public function landarea_fetch(){
        $landAreas = LandArea::where('profile_id', auth()->user()->profile->id)
        ->with('status')
        ->orderBy('status_id', 'asc')
        ->orderBy('meeting_date', 'asc')
        ->paginate(5);
        return view('user.geolocation.landarea_table', compact('landAreas'))->render();
    }

    public function landarea_search(Request $request){
        $searchItem = $request->item;
        $id = auth()->user()->profile->id;
        $conditionSearch = $searchItem == 'Increase' || $searchItem == 'INCREASE' || $searchItem == 'increase' ? '1' : '0';

        $landAreas = LandArea::query()
                    ->with('status')->where('profile_id', auth()->user()->profile->id)
                    ->where(function ($query) use ($searchItem, $conditionSearch) {
                        $query->where('area', 'LIKE', '%' . $searchItem . '%')
                            ->orwhere('meeting_number', 'LIKE', '%' . $searchItem . '%')
                            ->orwhere('meeting_date', 'LIKE', '%' . $searchItem . '%')
                            ->orWhere('condition', 'LIKE', '%' . $conditionSearch . '%')
                            ->orwhere('area_square', 'LIKE', '%' . $searchItem . '%');
                    })
                    ->orWhereHas('status', function ($query) use ($searchItem, $id) {
                        $query->where('name', 'LIKE', '%' . $searchItem . '%')
                            ->where('profile_id', $id);
                    })
                    ->orderBy('status_id', 'asc')
                    ->orderBy('meeting_date', 'asc')
                    ->paginate(5);
        return view('user.geolocation.landarea_table', compact('landAreas'))->render();
    }

    public function landarea_edit(LandArea $landarea){
        return $landarea;
    }

    public function landarea_update(landAreaUpdateRequest $request, LandArea $landarea)
    {
        $landarea->update(array_merge($request->validated(), [
            'condition' => $request->condition,
        ]));

        return Response::json(['message'=>__('alerts.land_update_success'), 'landarea'=>$landarea]);
    }

    public function landarea_destroy(LandArea $landarea){
        $landarea->delete();
        return response()->json(['message' => __('alerts.land_delete_success')]);
    }

    public function landarea_paginate(){
        $landAreas = LandArea::where('profile_id', auth()->user()->profile->id)->paginate(5);
        return view('user.geolocation.landarea_table', compact('landAreas'))->render();
    }

    public function townships($district_id) {
        $townships = Township::where('district_id', $district_id)->get();
        return $townships;
    }

    // place of investment create
    public function create(PlaceOfInvestmentRequest $request) {
        $validateData = $request->validated();
        $placeOfInvestmentData = PlaceOfInvestment::firstOrCreate($validateData, [
            'profile_id' => auth()->user()->profile->id,
        ]);

        return response()->json([
            'placeOfInvestmentData' => $placeOfInvestmentData,
            'message' => __('alerts.investment_place_success')
        ]);
    }

    // ivestment place render
    public function investmentPlaceRender() {
        $placeOfInvestmentData = PlaceOfInvestment::where('profile_id', auth()->user()->profile->id)
        ->orderBy('status_id', 'asc')
        ->orderBy('meeting_date', 'asc')
        ->paginate(5);
        return view('user.geolocation.investmentPlace_table', compact('placeOfInvestmentData'))->render();
    }

    // investment place pagination
    public function investmentPlacePagination() {
        $placeOfInvestmentData = PlaceOfInvestment::where('profile_id', auth()->user()->profile->id)
        ->orderBy('status_id', 'asc')
        ->orderBy('meeting_date', 'asc')
        ->paginate(5);

        return view('user.geolocation.investmentPlace_table', compact('placeOfInvestmentData'))->render();
    }

    // investment place search
    public function search(Request $request) {
        $searchItem = $request->item;
        $id = auth()->user()->profile->id;

        $placeOfInvestmentData = PlaceOfInvestment::query()
                            ->with('status', 'district', 'township', 'industrial_zone')->where('profile_id', $id)
                            ->where(function ($query) use ($searchItem) {
                                $query->where('village', 'LIKE', '%' . $searchItem . '%');
                            })
                            ->orWhereHas('status', function($query) use ($searchItem, $id) {
                                $query->where('name', 'LIKE', '%' . $searchItem . '%')
                                    ->where('profile_id', $id);
                            })
                            ->orWhereHas('district', function($query) use ($searchItem, $id) {
                                $query->where('name_mm', 'LIKE', '%' . $searchItem . '%')
                                    ->where('profile_id', $id);
                            })
                            ->orWhereHas('township', function($query) use ($searchItem, $id) {
                                $query->where('name_mm', 'LIKE', '%' . $searchItem . '%')
                                    ->where('profile_id', $id);
                            })
                            ->orWhereHas('industrial_zone', function($query) use ($searchItem, $id) {
                                $query->where('name_mm', 'LIKE', '%' . $searchItem . '%')
                                    ->where('profile_id', $id);
                            })
                            ->orderBy('status_id', 'asc')
                            ->orderBy('meeting_date', 'asc')
                            ->paginate(5);

        return view('user.geolocation.investmentPlace_table', compact('placeOfInvestmentData'))->render();
    }

    // investment place edit
    public function edit(PlaceOfInvestment $investmentPlace) {
        return $investmentPlace;
    }

    // investment place update
    public function investmentPlaceUpdate(PlaceOfInvestment $investmentPlace, PlaceOfInvestmentRequest $request) {
        $investmentPlace->update($request->validated());

        return response()->json([
            'placeOfInvestmentData' => $investmentPlace,
            'message' => __("alerts.investment_place_update")
        ]);
    }

    // investment delete
    public function investmentPlaceDelete(PlaceOfInvestment $investmentPlace) {
        $investmentPlace->delete();
        return response()->json([
            'investmentForm' => $investmentPlace,
            'message' => __('alerts.investment_place_delete')
        ]);
    }
}
