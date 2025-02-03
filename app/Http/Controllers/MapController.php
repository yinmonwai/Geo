<?php

namespace App\Http\Controllers;

use App\Models\Businesszone;
use App\Models\District;
use App\Models\Profile;
use App\Models\Sector;
use App\Models\Township;
use App\Models\FormOfInvest;
use App\Models\PermitType;
use App\Models\User;
use Illuminate\Http\Request;

class MapController extends Controller
{
    public function index(Request $request){
        if ($request->ajax()) {
            $profiles = Profile::with('sector', 'townships', 'districts', 'country', 'region', 'landtype', 'businesszone', 'commercial_country', 'currency', 'permit_type', 'form_of_invest', 'capitals')->whereNotNull('geolocation')->get();
            return $profiles;
        }

        $from_profile = $request->from_profile ?: 0;
        $selected_profile_geo = null;
        if ($from_profile == 1) {
           $selected_profile_geo = $request->geo;
        }

        $user = User::where('id', auth()->id())->where('is_admin', true)->first();
        $sectors = Sector::whereIn('id', [4, 5, 2, 9, 12])->get();
        $permit_types = PermitType::whereIn('id', [1, 2, 16])->get();
        $districts = District::where('region_id', 13)->orderby('name')->get();
        $townships = Township::whereIn('district_id', [80,81,82,83,84,85,86,87,88,89,90,91,92,93])->orderby('name')->get();
        $formOfInvests = FormOfInvest::whereIn('id', [1,2,4])->get();
        $businesszones = Businesszone::where('region_id', 13)->get();
        return view('admin.map.map', compact('districts', 'townships', 'sectors', 'formOfInvests', 'businesszones', 'user', 'selected_profile_geo', 'from_profile', 'permit_types'));
    }

    public function township(Request $request){
        if(count($request->all()) == 0){
            $townships = Township::whereIn('district_id', [80,81,82,83,84,85,86,87,88,89,90,91,92,93])->orderby('name')->get();
        } else {
            $townships = Township::whereIn('district_id', $request->district)->get();
        }
        return $townships;
    }

    public function filtering(Request $request){
        return Profile::query()
        ->when($request->formOfInvest, fn($query, $value) => $query->whereIn('form_of_invest_id', $value))
        ->when($request->sector, fn($query, $value) => $query->whereIn('sector_id', $value))
        ->when($request->district, fn ($query, $value) => $query->whereIn('district_id', $value))
        ->when($request->township, fn ($query, $value) => $query->whereIn('township_id', $value))
        ->when($request->permit_start, fn($query, $value) => $query->where('permit_date', '>=', $value))
        ->when($request->permit_end, fn($query, $value) => $query->where('permit_date', '<=', $value))
        ->when($request->businesszone, fn($query, $value) => $query->whereIn('businesszone_id', $value))->with('sector', 'townships', 'districts', 'country', 'region', 'landtype', 'businesszone', 'commercial_country', 'currency', 'permit_type', 'form_of_invest', 'capitals')
        ->when($request->permit_type, fn($query, $value) => $query->whereIn('permit_type_id', $value))
        ->whereNotNull('geolocation')
        ->get();
    }

    public function color (Request $request){
        $colordata = $request->color;
        User::where('id', auth()->id())->where('is_admin', true)->update([
            'area_color' => $colordata,
        ]);
        return $colordata;
    }
}
