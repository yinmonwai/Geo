<?php

namespace App\Http\Controllers;

use App\Http\Requests\IconUpdateRequest;
use App\Models\Sector;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;

class SectorController extends Controller
{
    public function index(Request $request){
        if($request->ajax()){
            $sectors = Sector::paginate(6);
            return view('admin.sectors.sectortable',compact('sectors'))->render();
        }else{
            $sectors = Sector::paginate(6);
            return view('admin.sectors.sector', compact('sectors'));
        }
    }
    public function fetch(){
        $sectors = Sector::all();
        return $sectors;
    }
    public function edit(Sector $sector){ //route model binding
        return $sector->append('icon_path'); //or u can do with camal case iconPath
    }
    public function update(IconUpdateRequest $request, Sector $sector){
        $path = Storage::disk('public')->put(('icons'), $request->file('icon'));
        if ($old = $sector->icon) {
            Storage::disk('public')->delete($old);
        }
        $sector->update(['icon'=>$path]);
        return Response::json(['message'=>'Icon is added successfully!', 'sector'=>$sector->append('icon_path')]);
    }
    public function search(Request $request){
        $searchItem = $request->item;
        $sectors = Sector::query()
        ->where('name', 'LIKE', '%' . $searchItem . '%')
        ->paginate(10);
        return view('admin.sectors.sectortable', compact('sectors'))->render();
    }
}
