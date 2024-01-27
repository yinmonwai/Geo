<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\Profile;
use App\Models\Sector;
use App\Models\User;
use Illuminate\Http\Request;

// use App\Models\Userdata;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $users = User::where('active', true)->where('is_admin', false)->with('profile')->get();
        $sectors = Sector::withCount('profiles')->get()->map(fn ($v) => [$v->name, $v->profiles_count]);

        // one time use relation
        Country::resolveRelationUsing('profiles', function ($own) {
            return $own->hasMany(Profile::class);
        });

        $country_data = Country::withCount('profiles')->get();

        $by_country = $country_data
            ->filter(function ($value) {
                return $value->profiles_count;
            })
            ->sortBy('profiles_count')
            ->map(function ($value) {
                return [$value->name, $value->profiles_count];
            })
            ->values();

        $year_data = Profile::selectRaw('
            YEAR(permit_date) as permit_year,
            COUNT(*) as profiles_count,
            COUNT(CASE WHEN form_of_invest_id = 1 THEN 1 END) as foi1_count,
            COUNT(CASE WHEN form_of_invest_id = 2 THEN 1 END) as foi2_count,
            COUNT(CASE WHEN form_of_invest_id = 4 THEN 1 END) as foi4_count
            ')
            ->groupBy('permit_year')
            ->orderBy('permit_year')
            ->get();
        $min_year = $year_data->min('permit_year');
        $max_year = now()->year; // $year_data->max('permit_year');
        $years = range($min_year, $max_year);

        $by_year = collect($years)->map(fn($year)=>$year_data->firstWhere('permit_year', $year)?->toArray()??[])->map(array_values(...))->prepend(['Permit Year', 'Companies', 'Local', 'Foreign', 'Joint Venture']);
        // dd($by_year);
        return view('admin.admindashboard.admindashboard', compact('users', 'sectors', 'by_country', 'by_year', 'years'));
    }

    public function filter(Request $request){
        $startYear = $request->startYear;
        $endYear = $request->endYear;
        $year_data = Profile::selectRaw('
        YEAR(permit_date) as permit_year,
        COUNT(*) as profiles_count,
        COUNT(CASE WHEN form_of_invest_id = 1 THEN 1 END) as foi1_count,
        COUNT(CASE WHEN form_of_invest_id = 2 THEN 1 END) as foi2_count,
        COUNT(CASE WHEN form_of_invest_id = 4 THEN 1 END) as foi4_count
        ')
        ->when($startYear,
                function($q, $year){
                    $q->whereRaw('YEAR(permit_date) >= ?', [$year]);
                })
        ->when($endYear,
            function($q, $year){
                $q->whereRaw('YEAR(permit_date) <= ?', [$year]);
            })
        ->groupBy('permit_year')
        ->orderBy('permit_year')
        ->get();
        $min_year = $year_data->min('permit_year');
        $max_year = now()->year; // $year_data->max('permit_year');
        $years = range($min_year, $max_year);
        $by_year = collect($years)->map(fn($year)=>$year_data->firstWhere('permit_year', $year)?->toArray()??[])->map(array_values(...))->prepend(['Permit Year', 'Companies', 'Local', 'Foreign', 'Joint Venture']);
        return response()->json(['years' => $years, 'by_year' => $by_year]);
    }

    public function admindashboard_getAllData(){
        $year_data = Profile::selectRaw('
        YEAR(permit_date) as permit_year,
        COUNT(*) as profiles_count,
        COUNT(CASE WHEN form_of_invest_id = 1 THEN 1 END) as foi1_count,
        COUNT(CASE WHEN form_of_invest_id = 2 THEN 1 END) as foi2_count,
        COUNT(CASE WHEN form_of_invest_id = 4 THEN 1 END) as foi4_count
        ')
        ->groupBy('permit_year')
        ->orderBy('permit_year')
        ->get();
        $min_year = $year_data->min('permit_year');
        $max_year = now()->year; // $year_data->max('permit_year');
        $years = range($min_year, $max_year);

        $by_year = collect($years)->map(fn($year)=>$year_data->firstWhere('permit_year', $year)?->toArray()??[])->map(array_values(...))->prepend(['Permit Year', 'Companies', 'Local', 'Foreign', 'Joint Venture']);
        return response()->json(['years' => $years, 'by_year' => $by_year]);
    }
}
