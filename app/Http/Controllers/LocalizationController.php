<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class LocalizationController extends Controller
{
    public function locale(Request $request){
        $locale = $request->language;
        if($locale){
            App::setLocale($locale);
            Session::put('locale', $locale);
        }
        return back();
    }
}
