<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('livewire.auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'role' => User::USER_ROLE,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $start_date = now();
        $end_date = $start_date->copy()->addYear();

        $freePlan = Plan::where('duration', Plan::FREE_ACCESS)->first();

        Subscription::create([
            'user_id' => $user->id,
            'plan_id' => $freePlan->id,
            'period' => Plan::YEARLY_DURATION,
            'start_date' => $start_date,
            'end_date' => $end_date,
            'amount' => $freePlan->price,
            'payment_status' => Subscription::PAYEMENT_STATUS_NO_PAYEMENT_REQUIRED,
            'status' => Subscription::STATUS_ACTIF,

        ]);


        //Reafacto this : by creation a service

        $startDate = now();
        $endDate = $startDate->copy()->addYear();

        //did after
        /*$freePlan = Plan::where('duration', '=', Plan::FREE_ACCESS)->first();
        Subscription::create([
            'userId' => $user->id,
            'planId' => $freePlan->id,
            'period' => Plan::YEARLY_DURATION,
            'startDate' => now(),
            'endDate' => $endDate,
            'amount' => $freePlan->price,
            'paymentStatus' => Subscription::PAYMENT_STATUS_NO_PAYMENT_REQUIRED,
            'status' => Subscription::STATUS_ACTIVE,
        ]); */

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
