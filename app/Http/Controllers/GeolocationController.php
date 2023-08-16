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
use App\Models\Landtype;
use App\Models\Status;
use App\Models\Township;
use App\Models\User;
use App\Models\Userdata;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;

class GeolocationController extends Controller
{
    public function index(){
        $profile = Profile::where('user_id', '=', auth()->id())->first();
        $countries = Country::all();
        $sectors = Sector::all();
        $status_states = Status::all();
        $landtypes = Landtype::where('user_id', null)->orWhere('user_id', auth()->id())->get();
        // $regions = DB::table('regions')->get();
        $regions = Region::where('id', 13)->get();
        $landAreas = LandArea::where('profile_id', $profile->id)
        ->orderBy('status_id', 'asc')
        ->orderBy('meeting_date', 'asc')
        ->paginate(5);
        return view('user.geolocation.investorlocation', compact('profile','countries','sectors', 'regions', 'landtypes', 'landAreas', 'status_states'));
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
        //for geolocation lat lng
        $geolocationvalue = $request->geolocation;
        $geolocationArray = explode(',', $geolocationvalue);
        $geolocation = array_map('floatval', $geolocationArray);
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
        $filterprofile->update(array_merge($request->validated(), [
            'cover' => $coverpath,
            'frontcover' => $frontpath,
            'insidecover' => $insidepath,
            'landtype_id' => $landid,
            'geolocation' => $geolocation,
        ]));

        //for Userdata table
        $userdata = Userdata::where('user_id', auth()->id())->first();
        if($userdata){
            $userdata->update([
                'land_area' => $request->land_area,
                'country_id' => $request->country_id,
                'sector_id' => $request->sector_id,
                'geolocation' => $geolocation,
                'type' => $request->type,
            ]);
        }
        return redirect()->route('geolocation')->with('message', __('alerts.info_add_success'));
    }

    public function district_businesszone($region_id){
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
        $landAreas = LandArea::query()
        ->with('status')->where('profile_id', auth()->user()->profile->id)
        ->where('area', 'LIKE', '%' . $searchItem . '%')
        ->orwhere('meeting_number', 'LIKE', '%' . $searchItem . '%')
        ->orwhere('meeting_date', 'LIKE', '%' . $searchItem . '%')
        ->orWhere('condition', 'LIKE', '%' . $searchItem . '%')
        ->orWhereHas('status', function ($query) use ($searchItem) {
            $query->where('name', 'LIKE', '%' . $searchItem . '%');
        })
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
}
