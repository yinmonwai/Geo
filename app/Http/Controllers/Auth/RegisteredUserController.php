<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\PermitType;
use App\Models\Profile;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        $permit_types = PermitType::whereIn('id', [1,2,16])->get();
        return view('auth.register', compact('permit_types'));
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $formatted_permit_no = $request->permit_short_type
        ? "{$request->permit_short_type} - {$request->permit_no}/{$request->permit_year}"
        : "{$request->permit_no}/{$request->permit_year}";

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:'.User::class],
            'company_name' => ['required', 'string'],
            'company_reg_no' => ['required'],
            'permit_date' => ['required'],
            'permit_type_id' => ['required'],
            'contact_person_name' => ['required'],
            'contact_person_phone' => ['required'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'captcha' => ['required', 'captcha'],
        ],
        [
            'captcha.captcha' => 'The captcha verification failed. Please try again.', //if captcha field triggered the validation of captcha, custom msg will show
        ]);

        if (Profile::where('permit_no', $formatted_permit_no)->exists()) {
            return back()->withErrors(['permit_no' => 'Permit No must be unique.'])->withInput();
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);
        $user->profile()->create([
            'company_name' => $request->company_name,
            'company_reg_no' => $request->company_reg_no,
            'permit_no' => $formatted_permit_no,
            'permit_date' => $request->permit_date,
            'permit_type_id' => $request->permit_type_id,
            'contact_person_name' => $request->contact_person_name,
            'contact_person_phone' => $request->contact_person_phone,
        ]);
        event(new Registered($user));

        // Auth::login($user);

        // return redirect(RouteServiceProvider::HOME);
        return redirect(route('login'));
    }

    public function reloadCaptcha()
    {
        return response()->json(['captcha'=> captcha_img()]);
    }

    public function fetch_permit_short($id){
        $permitType = PermitType::find($id);
        return response()->json([
            'permitType' => $permitType,
        ]);
    }
}
