<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __construct(private ?User $user)
    {
        $this->user = Auth::user();
    }

    public function index(Request $request)
    {
        return view('pages.user.index', [
            'totalBalance' => $this->user->totalBalance(),
            'currentMonthExpenses' => $this->user->currentMontExpenses(),
            'currentMonthIncome' => $this->user->currentMontIncomes(),
            'monthlyExpenses' => $this->user->monthlyExpenses(),
            'monthlyIncomes' => $this->user->monthlyIncomes(),
            'lastTransactions' => $this->user->transactions()->latest()->take(3)->get(),
            'lastPockets' => $this->user->pockets()->latest()->take(3)->get(),
            'latestCard' => $this->user->Cards()->latest()->first(),

        ]);
    }
}
