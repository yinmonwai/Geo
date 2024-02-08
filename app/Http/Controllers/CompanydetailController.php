<?php

namespace App\Http\Controllers;

use App\Http\Requests\AppointedLabourUpdateRequest;
use App\Models\Status;
use App\Models\Country;
use App\Models\Profile;
use App\Models\Currency;
use Illuminate\Http\Request;
use App\Models\AppointedLabour;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;
use App\Http\Requests\DetailUpdateRequest;
use App\Http\Requests\GeneralAmendRequest;
use App\Http\Requests\ProductUpdateRequest;
use App\Http\Requests\RawUpdateRequest;
use App\Models\GeneralAmend;
use App\Models\LabourType;
use App\Models\Honorific;
use App\Models\Product;
use App\Models\Raw;

class CompanydetailController extends Controller
{
    public function index()
    {
        $profile = Profile::where('user_id', '=', auth()->id())->first();
        $status_states = Status::all();
        $currencies = Currency::all();
        $countries = Country::all();
        $appointedlabours = AppointedLabour::where('profile_id', $profile->id)->paginate(5);
        $generalAmendData = GeneralAmend::where('profile_id', auth()->user()->profile->id)
        ->orderBy('status_id', 'asc')
        ->orderBy('meeting_date', 'asc')
        ->paginate(5);
        $labourtypes = LabourType::all();
        $honorifics = Honorific::all();
        $raw_materials = Raw::where('profile_id', $profile->id)->orderBy('raw_status_id', 'asc')->paginate(5);
        $products = Product::where('profile_id', $profile->id)->orderBy('product_status_id', 'asc')->paginate(5);
        return view('user.detail.detail', compact('profile', 'currencies', 'countries', 'status_states', 'appointedlabours', 'generalAmendData', 'labourtypes', 'honorifics', 'raw_materials', 'products'));
    }

    public function update(DetailUpdateRequest $request)
    {
        $profile = $request->user()->profile();

        $userProfile = Profile::where('user_id', auth()->user()->id)->first();

        if ($request->file('enviromental_manage_plan_attach')) {
            $enviroment_manage_plan_path = Storage::disk('public')->put(('enviromental_manage_plan_attach'), $request->file('enviromental_manage_plan_attach'));
            if ($old = $userProfile->enviromental_manage_plan_attach) {
                Storage::disk('public')->delete($old);
            }
        } else {
            $enviroment_manage_plan_path = $userProfile->enviromental_manage_plan_attach;
        }

        if ($request->file('indusry_reg_attach')) {
            $industry_reg_attach_path = Storage::disk('public')->put(('indusry_reg_attach'), $request->file('indusry_reg_attach'));
            if ($old = $userProfile->indusry_reg_attach) {
                Storage::disk('public')->delete($old);
            }
        } else {
            $industry_reg_attach_path = $userProfile->indusry_reg_attach;
        }

        if ($request->file('construct_bcc_attach')) {
            $construct_bcc_path = Storage::disk('public')->put(('construct_bcc_attach'), $request->file('construct_bcc_attach'));
            if ($old = $userProfile->construct_bcc_attach) {
                Storage::disk('public')->delete($old);
            }
        } else {
            $construct_bcc_path = $userProfile->construct_bcc_attach;
        }

        if($request->file('construct_permit_attach')) {
            $construct_permit_path = Storage::disk('public')->put(('construct_permit_attach'), $request->file('construct_permit_attach'));
            if ($old = $userProfile->construct_permit_attach) {
                Storage::disk('public')->delete($old);
            }
        } else {
            $construct_permit_path = $userProfile->construct_permit_attach;
        }

        if ($request->file('fire_insu_attach')) {
            $fire_path = Storage::disk('public')->put(('fire_insu_attach'), $request->file('fire_insu_attach'));
            if ($old = $userProfile->fire_insu_attach) {
                Storage::disk('public')->delete($old);
            }
        } else {
            $fire_path = $userProfile->fire_insu_attach;
        }

        if ($request->file('municipal_attach')) {
            $muni_path = Storage::disk('public')->put(('municipal_attach'), $request->file('municipal_attach'));
            if ($old = $userProfile->municipal_attach) {
                Storage::disk('public')->delete($old);
            }
        } else {
            $muni_path = $userProfile->municipal_attach;
        }

        if ($request->file('export_inport_attach')) {
            $ei_path = Storage::disk('public')->put(('export_inport_attach'), $request->file('export_inport_attach'));
            if ($old = $userProfile->export_inport_attach) {
                Storage::disk('public')->delete($old);
            }
        } else {
            $ei_path = $userProfile->export_inport_attach;
        }

        if ($request->file('recommendation_attach')) {
            $recommand_path = Storage::disk('public')->put(('recommendation_attach'), $request->file('recommendation_attach'));
            if ($old = $userProfile->recommendation_attach) {
                Storage::disk('public')->delete($old);
            }
        } else {
            $recommand_path = $userProfile->recommendation_attach;
        }

        if ($request->file('hotel_license_attach')) {
            $hotel_license_attach_path = Storage::disk('public')->put(('hotel_license_attach'), $request->file('hotel_license_attach'));
            if ($old = $userProfile->hotel_license_attach) {
                Storage::disk('public')->delete($old);
            }
        } else {
            $hotel_license_attach_path = $userProfile->hotel_license_attach;
        }

        $profile->update(array_merge($request->validated(), [
                'construct_bcc_attach' => $construct_bcc_path,
                'construct_permit_attach' => $construct_permit_path,
                'fire_insu_attach' => $fire_path,
                'municipal_attach' => $muni_path,
                'export_inport_attach' => $ei_path,
                'recommendation_attach' => $recommand_path,
                'enviromental_manage_plan_attach' => $enviroment_manage_plan_path,
                'indusry_reg_attach' => $industry_reg_attach_path,
                'hotel_license_attach' => $hotel_license_attach_path,
            ]));
        return back()->with('message', __('alerts.investdata_add_success'));
    }

    //AppointedLabour List
    public function appointedlabour_search(Request $request){
        $searchItem = $request->item;
        $id = auth()->user()->profile->id;

        $genderSearch = $searchItem == 'male' || $searchItem == 'Male' || $searchItem == 'MALE' ? 0 : 1;

        $appointedlabours = AppointedLabour::query()
                            ->where('profile_id', $id)
                            ->where(function ($query) use ($searchItem, $genderSearch) {
                                $query->where('name', 'LIKE', '%' . $searchItem . '%')
                                    ->orWhere('passport', 'LIKE', '%' . $searchItem . '%')
                                    ->orWhere('gender', 'LIKE', '%' . $genderSearch . '%');
                            })
                            ->orWhereHas('labourType', function ($query) use ($searchItem, $id) {
                                $query->where('name', 'LIKE', '%' . $searchItem . '%')
                                    ->where('profile_id', $id);
                            })
                            ->orderBy('id', 'desc')
                            ->paginate(5);
        return view('user.detail.appointedlabour_table', compact('appointedlabours'))->render();
    }

    public function appointedlabour_create(AppointedLabourUpdateRequest $request){
        $validatedData = $request->validated();
        $labourimage = null;
        $labourformc = null;
        $labourcard = null;
        $labourextract_form = null;
        $labour_mic_approve_letter = null;

        if ($request->file('image')) {
            $labourimage = Storage::disk('public')->put(('appointedlabour_image'), $request->file('image'));
        }
        if ($request->file('formc')) {
            $labourformc = Storage::disk('public')->put(('appointedlabour_formc'), $request->file('formc'));
        }
        if ($request->file('labour_card')) {
            $labourcard = Storage::disk('public')->put(('appointedlabour_labourcard'), $request->file('labour_card'));
        }
        if ($request->file('extract_form')) {
            $labourextract_form = Storage::disk('public')->put(('appointedlabour_extract_form'), $request->file('extract_form'));
        }
        if ($request->file('mic_approve_letter')) {
            $labour_mic_approve_letter = Storage::disk('public')->put(('appointedlabour_mic_approve_letter'), $request->file('mic_approve_letter'));
        }
        $appointedlabour = AppointedLabour::firstOrCreate(array_merge($validatedData, [
            'profile_id' => $request->user()->profile->id,
            'image' => $labourimage,
            'formc' => $labourformc,
            'labour_card' => $labourcard,
            'extract_form' => $labourextract_form,
            'mic_approve_letter' => $labour_mic_approve_letter,
        ]));
        return response()->json(['message' => __('alerts.employee_create_success'), 'appointedlabour' => $appointedlabour]);
    }

    public function appointedlabour_edit(AppointedLabour $appointedlabour){
        return $appointedlabour;
    }

    public function appointedlabour_update(AppointedLabourUpdateRequest $request, AppointedLabour $appointedlabour)
    {
        if ($request->file('image')) {
            $labourimage = Storage::disk('public')->put(('appointedlabour_image'), $request->file('image'));
            if($oldimage = $appointedlabour->image){
                Storage::disk('public')->delete($oldimage);
            }
        } else {
            $labourimage = $appointedlabour->image;
        }

        if ($request->file('formc')) {
            $labourformc = Storage::disk('public')->put(('appointedlabour_formc'), $request->file('formc'));
            if ($oldformc = $appointedlabour->formc) {
                Storage::disk('public')->delete($oldformc);
            }
        } else {
            $labourformc = $appointedlabour->formc;
        }

        if ($request->file('labour_card')) {
            $labourcard = Storage::disk('public')->put(('appointedlabour_labourcard'), $request->file('labour_card'));
            if ($oldlabourcard = $appointedlabour->labourcard) {
                Storage::disk('public')->delete($oldlabourcard);
            }
        } else {
            $labourcard = $appointedlabour->labour_card;
        }

        if ($request->file('extract_form')) {
            $labourextract_form = Storage::disk('public')->put(('appointedlabour_extract_form'), $request->file('extract_form'));
            if ($oldextract_form = $appointedlabour->extract_form) {
                Storage::disk('public')->delete($oldextract_form);
            }
        } else {
            $labourextract_form = $appointedlabour->extract_form;
        }

        if ($request->file('mic_approve_letter')) {
            $labour_mic_approve_letter = Storage::disk('public')->put(('appointedlabour_mic_approve_letter'), $request->file('mic_approve_letter'));
            if ($oldlabour_mic_approve_letter = $appointedlabour->mic_approve_letter) {
                Storage::disk('public')->delete($oldlabour_mic_approve_letter);
            }
        } else {
            $labour_mic_approve_letter = $appointedlabour->mic_approve_letter;
        }

        $appointedlabour->update(array_merge($request->validated(), [
            'mic_approve_letter' => $request->mic_approve_letter,
            'image' => $labourimage,
            'formc' => $labourformc,
            'labour_card' => $labourcard,
            'extract_form' => $labourextract_form,
            'mic_approve_letter' => $labour_mic_approve_letter,
        ]));

        return Response::json(['message'=>__('alerts.employee_update_success'), 'appointedlabour'=>$appointedlabour]);
    }

    public function appointedlabour_fetch(){
        $appointedlabours = AppointedLabour::where('profile_id', auth()->user()->profile->id)->paginate(5);
        return view('user.detail.appointedlabour_table', compact('appointedlabours'))->render();
    }

    public function appointedlabour_destroy(AppointedLabour $appointedlabour){
        if ($appointedlabour->image) {
            Storage::disk('public')->delete($appointedlabour->image);
        }

        if ($appointedlabour->formc) {
            Storage::disk('public')->delete($appointedlabour->formc);
        }

        if ($appointedlabour->labour_card) {
            Storage::disk('public')->delete($appointedlabour->labour_card);
        }

        if ($appointedlabour->extract_form) {
            Storage::disk('public')->delete($appointedlabour->extract_form);
        }

        if ($appointedlabour->mic_approve_letter) {
            Storage::disk('public')->delete($appointedlabour->mic_approve_letter);
        }
        $appointedlabour->delete();
        return response()->json(['message' => __('alerts.employee_delete_success')]);
    }

    public function appointedlabour_paginate(){
        $appointedlabours = AppointedLabour::where('profile_id', auth()->user()->profile->id)->paginate(5);
        return view('user.detail.appointedlabour_table', compact('appointedlabours'))->render();
    }

    // general amend create
    public function generalAmendCreate(GeneralAmendRequest $request) {
        $generalAmendData = GeneralAmend::firstOrCreate($request->validated(), [
            'profile_id' => auth()->user()->profile->id
        ]);

        return response()->json([
            'generalAmendData' => $generalAmendData,
            'message' => __('alerts.g_amend_create')
        ]);
    }

    // general amend render
    public function generalAmendRender() {
      $generalAmendData = GeneralAmend::where('profile_id', auth()->user()->profile->id)
        ->orderBy('status_id', 'asc')
        ->orderBy('meeting_date', 'asc')
        ->paginate(5);

        return view('user.detail.generalAmend_table', compact('generalAmendData'))->render();
    }

    // general amend pagination
    public function generalAmendPagination() {
        $generalAmendData = GeneralAmend::where('profile_id', auth()->user()->profile->id)
        ->orderBy('status_id', 'asc')
        ->orderBy('meeting_date', 'asc')
        ->paginate(5);

        return view('user.detail.generalAmend_table', compact('generalAmendData'))->render();
    }

    public function generalAmendSearch(Request $request) {
        $searchKey = $request->item;
        $id = auth()->user()->profile->id;

        $generalAmendData = GeneralAmend::query()
                        ->with('status')->where('profile_id', $id)
                        ->where(function ($query) use ($searchKey) {
                            $query->where('general_amend_information', 'LIKE', '%' . $searchKey . '%')
                                ->orWhere('meeting_number', 'LIKE', '%' . $searchKey . '%')
                                ->orWhere('meeting_date', 'LIKE', '%' . $searchKey . '%');
                        })
                        ->orWhereHas('status', function($query) use ($searchKey, $id) {
                            $query->where('name', 'LIKE', '%' . $searchKey . '%')
                                ->where('profile_id', $id);
                        })
                        ->orderBy('status_id', 'asc')
                        ->orderBy('meeting_date', 'asc')
                        ->paginate(5);

        return view('user.detail.generalAmend_table', compact('generalAmendData'))->render();
    }

    // general amend edit
    public function generalAmendEdit(GeneralAmend $generalAmend) {
        return $generalAmend;
    }

    // general amend update
    public function generalAmendUpdate(GeneralAmend $generalAmend, GeneralAmendRequest $request) {
        $generalAmend->update($request->validated());

        return response()->json([
            'generalAmendData' => $generalAmend,
            'message' => __('alerts.g_amend_update')
        ]);
    }

    // general amend delete
    public function generalAmendDelete(GeneralAmend $generalAmend) {
        $generalAmend->delete();

        return response()->json([
            'generalAmendData' => $generalAmend,
            'message' => __('alerts.g_amend_delete')
        ]);
    }

    //Raw Material List
    public function raw_fetch(){
        $raw_materials = Raw::where('profile_id', auth()->user()->profile->id)
        ->with('status')
        ->orderBy('raw_status_id', 'asc')
        ->paginate(5);
        return view('user.detail.raw_table', compact('raw_materials'))->render();
    }

    public function raw_edit(Raw $raw){
        return $raw;
    }

    public function raw_update(RawUpdateRequest $request, Raw $raw)
    {
        if ($request->file('raw_attach')) {
            $raw_path = Storage::disk('public')->put(('raw_attach'), $request->file('raw_attach'));
            if ($old = $raw->raw_attach) {
                Storage::disk('public')->delete($old);
            }
        } else {
            $raw_path = $raw->raw_attach;
        }

        $raw->update(array_merge($request->validated(), [
            'raw_attach' => $raw_path,
        ]));

        return Response::json(['message'=>__('alerts.raw_update_success'), 'raw'=>$raw]);
    }

    public function raw_destroy(Raw $raw)
    {
        if ($raw->raw_attach) {
            Storage::disk('public')->delete($raw->raw_attach);
        }
        $raw->delete();
        return response()->json(['message' => __('alerts.raw_delete_success')]);
    }

    public function raw_paginate(Request $request){
        $raw_materials = Raw::where('profile_id', auth()->user()->profile->id)->paginate(5);
        return view('user.detail.raw_table', compact('raw_materials'))->render();
    }

    public function raw_create(RawUpdateRequest $request){
        $raw_attach = null;
        if ($request->file('raw_attach')) {
            $raw_attach = Storage::disk('public')->put(('raw_attach'), $request->file('raw_attach'));
        }
        $validatedData = $request->validated();
        $raw = Raw::firstOrCreate($validatedData,[
            'profile_id' => $request->user()->profile->id,
            'raw_attach' => $raw_attach,
            ]
        );
        return response()->json(['message' => __('alerts.raw_create_success'), 'raw' => $raw]);
    }

    public function raw_search(Request $request){
        $searchItem = $request->item;
        $id = auth()->user()->profile->id;

        $raw_materials = Raw::query()
                    ->with('status')->where('profile_id', $id)
                    ->whereHas('status', function ($query) use ($searchItem, $id) {
                        $query->where('name', 'LIKE', '%' . $searchItem . '%')
                            ->where('profile_id', $id);
                    })
                    ->orderBy('raw_status_id', 'asc')
                    ->paginate(5);
        return view('user.detail.raw_table', compact('raw_materials'))->render();
    }

    //Product List
    public function product_fetch(){
        $products = Product::where('profile_id', auth()->user()->profile->id)
        ->with('status')
        ->orderBy('product_status_id', 'asc')
        ->paginate(5);
        return view('user.detail.product_table', compact('products'))->render();
    }

    public function product_edit(Product $product){
        return $product;
    }

    public function product_update(ProductUpdateRequest $request, Product $product)
    {
        if ($request->file('product_attach')) {
            $product_path = Storage::disk('public')->put(('product_attach'), $request->file('product_attach'));
            if ($old = $product->product_attach) {
                Storage::disk('public')->delete($old);
            }
        } else {
            $product_path = $product->product_attach;
        }
        $product->update(array_merge($request->validated(), [
            'product_attach' => $product_path,
        ]));

        return Response::json(['message'=>__('alerts.product_update_success'), 'product'=>$product]);
    }

    public function product_destroy(Product $product)
    {
        if ($product->product_attach) {
            Storage::disk('public')->delete($product->product_attach);
        }
        $product->delete();
        return response()->json(['message' => __('alerts.product_delete_success')]);
    }

    public function product_paginate(Request $request){
        $products = Product::where('profile_id', auth()->user()->profile->id)->paginate(5);
        return view('user.detail.product_table', compact('products'))->render();
    }

    public function product_create(ProductUpdateRequest $request){
        $product_attach = null;
        if ($request->file('product_attach')) {
            $product_attach = Storage::disk('public')->put(('product_attach'), $request->file('product_attach'));
        }
        $validatedData = $request->validated();
        $product = Product::firstOrCreate($validatedData, [
            'profile_id' => $request->user()->profile->id,
            'product_attach' => $product_attach,
            ]
        );
        return response()->json(['message' => __('alerts.product_create_success'), 'product' => $product]);
    }

    public function product_search(Request $request){
        $searchItem = $request->item;
        $id = auth()->user()->profile->id;

        $products = Product::query()
                    ->with('status')->where('profile_id', $id)
                    ->whereHas('status', function ($query) use ($searchItem, $id) {
                        $query->where('name', 'LIKE', '%' . $searchItem . '%')
                            ->where('profile_id', $id);
                    })
                    ->orderBy('product_status_id', 'asc')
                    ->paginate(5);
        return view('user.detail.product_table', compact('products'))->render();
    }
}
