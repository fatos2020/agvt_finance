<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Throwable;
use Illuminate\Support\Str;

class GoogleAuthController extends Controller
{
    public function redirect(Request $request)
    {
        return Socialite::driver("google")->redirect();
    }

    public function callback()
    {
        try {
            $user = Socialite::driver("google")->user();
        } catch (\Exception $e) {
            return redirect('/')->with("error", 'Echec de connexion avec google');
        }
        $existingUser = User::where('email', $user->email)->first();
        if ($existingUser) {
            Auth::login($existingUser);
        } else {
            $newUser = User::updateOrCreate(
                ['email' => $user->email],
                [
                    'first_name' => $user->user['given_name'],
                    'last_name' => $user->user['family_name'],
                    //'image' => $user->user->getAvatar(),
                    'role' => User::USER_ROLE,
                    'password' => bcrypt(Str::random(8)),
                    'email_verified_at' => now()
                ]
            );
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
            Auth::login($newUser);
        }
        if (Auth::user()->role == User::ADMIN_ROLE) {
            return to_route('admin.home');
        }

        return redirect('/home');

    }

}
