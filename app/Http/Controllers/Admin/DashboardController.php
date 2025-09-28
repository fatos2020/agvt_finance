<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        return view("pages.admin.index", [
            //Le nombre total d'utilisateurs(users)
            'totalUsers' => User::where('role', 'user')->count(),
            //Le nombre total de transaction
            'totalTransaction' => Transaction::count(),
            //La somme totale des subscriptions
            'totalIncomes' => Subscription::sum('amount'),
            //le nombre total de souscription
            'totalSubs' => Subscription::count(),
            //Les souscriptions avec un abonnement gratuit
            'activeSubs' => Subscription::where('payment_status', Subscription::PAYEMENT_STATUS_NO_PAYEMENT_REQUIRED)->count(),
            //La somme totale des souscriptions mensuelles
            'currentMonthIncomes' => Subscription::whereMonth('created_at', now()->month)->sum('amount'),
            //les 3 dernieres souscriptions
            'latestSubs' => Subscription::with('subscriber')->latest()->take(3)->get(),

        ]);
    }
}
