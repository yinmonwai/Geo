<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\Sector;
use App\Models\User;
use App\Models\Userdata;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $users = User::where('active', true)->where('is_admin', false)->with('profile')->get();
        $sectors = Sector::withCount('profiles')->get()->map(fn ($v) => [$v->name, $v->profiles_count]);

        // one time use relation
        Country::resolveRelationUsing('userdatas', fn (Country $self) => $self->hasMany(Userdata::class));
        $country_data = Country::withCount('userdatas')
            ->get();
        $by_country = $country_data
            ->filter(fn ($v) => $v->userdatas_count)
            ->sortBy('userdatas_count')
            ->map(fn ($v) => [$v->name, $v->userdatas_count])
            ->values();

        $year_data = Userdata::selectRaw('YEAR(permit_date) as permit_year, COUNT(*) as userdatas_count')
            ->groupByRaw('permit_year')
            ->orderBy('permit_year')
            ->get();
        $min_year = $year_data->min('permit_year');
        $max_year = now()->year; // $year_data->max('permit_year');
        $years = range($min_year, $max_year);

        $year_keyed = $year_data->pluck('userdatas_count', 'permit_year');
        $by_year = collect($years)->map($year_keyed->get(...));

        return view('admin.admindashboard.admindashboard', compact('users', 'sectors', 'by_country', 'by_year', 'years'));
    }
}
