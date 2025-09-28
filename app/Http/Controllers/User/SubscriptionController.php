<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubscriptionController extends Controller
{
    public function index()
    {
        return view('pages.user.subscription.index', [
            'subscriptions' => Auth::user()->Subscription()->orderByDesc('id')->getResults(),
        ]);
    }
}
