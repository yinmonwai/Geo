<?php

namespace App\Http\Controllers;

use App\Http\Requests\InvestorLocationUpdateRequest;
use App\Models\Businesszone;
use App\Models\Country;
use App\Models\District;
use App\Models\Profile;
use App\Models\Region;
use App\Models\Sector;
use App\Models\Landtype;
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
        $landtypes = Landtype::where('user_id', null)->orWhere('user_id', auth()->id())->get();
        // $regions = DB::table('regions')->get();
        $regions = Region::where('id', 13)->get();
        return view('user.geolocation.investorlocation', compact('profile','countries','sectors', 'regions', 'landtypes'));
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
        //for preview cover
        if ($request->file('cover')) {
            $path = Storage::disk('public')->put(('covers'), $request->file('cover'));
            if ($old = $filterprofile->cover) {
                Storage::disk('public')->delete($old);
            }
            $filterprofile->update(array_merge($request->validated(), [
                'cover' => $path,
                'landtype_id' => $landid,
                'geolocation' => $geolocation,
            ]));
        } else {
            $filterprofile->update(array_merge($request->validated(), [
                'landtype_id' => $landid,
                'geolocation' => $geolocation,
            ]));
        }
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
        return redirect()->route('geolocation')->with('message', 'Information is added successfully!');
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
}
