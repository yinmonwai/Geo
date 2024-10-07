<?php

namespace App\Http\Controllers;

use App\Http\Requests\AdminUpdateRequest;
use App\Models\AdminType;
use App\Models\Issue;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class AdminManagementController extends Controller
{
    public function index(){
        $admins = User::where('is_admin', 1)->with('admin_type')->paginate(10);
        $admin_types = AdminType::get();
        return view('admin.admin_management.admin_management', compact('admins', 'admin_types'));
    }

    public function paginate(){
        $admins = User::where('is_admin', 1)->with('admin_type')->paginate(10);
        return view('admin.admin_management.admin_management_table', compact('admins'))->render();
    }

    public function admin_fetch(){
        $admins = User::where('is_admin', 1)->with('admin_type')->paginate(10);
        return view('admin.admin_management.admin_management_table', compact('admins'))->render();
    }

    public function admin_destroy(User $admin){
        Issue::where('case_officer_id', $admin->id)
            ->orWhere('reapply_admin_id', $admin->id)
            ->update([
                'case_officer_id' => null,
                'reapply_admin_id' => null,
            ]);
        $admin->delete();
        return response()->json(['message' => __('alerts.data_delete_success')]);
    }

    public function search(Request $request){
        $searchItem = $request->item;
        $admins = User::query()
        ->with('admin_type')
        ->where('is_admin', 1) // Make sure this is applied to all cases
        ->when($searchItem, function ($query) use ($searchItem) {
            $query->where(function ($q) use ($searchItem) {
                $q->where('name', 'LIKE', "%{$searchItem}%")
                  ->orWhere('email', 'LIKE', "%{$searchItem}%")
                  ->orWhereHas('admin_type', function ($q) use ($searchItem) {
                      $q->where('name', 'LIKE', "%{$searchItem}%");
                  });
            });
        })
        ->paginate(10);
        return view('admin.admin_management.admin_management_table', compact('admins'))->render();
    }

    public function admin_create(AdminUpdateRequest $request){
        $validatedData = $request->validated();
        if ($request->filled('password')) {
            $validatedData['password'] = bcrypt($validatedData['password']);
        } else {
            unset($validatedData['password']);
        }
        $admin = User::firstOrCreate(array_merge($validatedData, [
            'active' => 1,
            'is_admin' => 1,
        ]));
        return response()->json(['message' => __('alerts.data_create_success'), 'admin' => $admin]);
    }

    public function admin_edit(User $admin){
        return $admin;
    }

    public function admin_update(AdminUpdateRequest $request, User $admin)
    {
        $validatedData = $request->validated();
        if ($request->filled('password')) {
            $validatedData['password'] = bcrypt($validatedData['password']);
        } else {
            unset($validatedData['password']);
        }
        $admin->update($validatedData);

        return Response::json(['message'=>__('alerts.data_update_success'), 'admin'=>$admin]);
    }
}
