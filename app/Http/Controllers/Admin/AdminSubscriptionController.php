<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use Illuminate\Http\Request;

class AdminSubscriptionController extends Controller
{
    public function index()
    {
        return view("pages.admin.subscription.index", [
            'subscriptions' => Subscription::orderByDesc('created_at')->get()
        ]);
    }

    public function show(Subscription $item)
    {
        return view("pages.admin.subscription.show", [
            'subscription' => $item
        ]);
    }

    public function disable(Subscription $item)
    {
        $item->status = Subscription::STATUS_DISABLED;
        $item->save();

        return redirect()->route('admin.subscription')->with('success', 'Abonnement desactive avec succes');
    }

    public function enable(Subscription $item)
    {
        $item->status = Subscription::STATUS_ACTIF;
        $item->save();

        return redirect()->route('admin.subscription')->with('success', 'Abonnement activé avec succes');
    }
}
