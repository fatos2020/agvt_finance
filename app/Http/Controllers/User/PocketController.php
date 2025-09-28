<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Pocket;
use App\Http\Requests\Pocket\StorePocketRequest;
use App\Http\Requests\Pocket\UpdatePocketRequest;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class PocketController extends Controller
{
    public function __construct(private ?User $user)
    {
        $this->user = Auth::user();
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $activeSubscription = $this->user->activeSubscription();//recuper labonnement actif de lutilisateur actuellement connecté

        return view('pages.user.pocket.index', [
            'pockets' => $this->user->pockets()->orderByDesc('id')->get(),
            'remaining_pockets' => $activeSubscription->plan->max_pocket - $this->user->pockets()->count()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $activeSubscription = Subscription::where('user_id', $this->user->id)->where('status', Subscription::STATUS_ACTIF)->first();
        if (!$activeSubscription->canAddMorePockets()) {
            return redirect()->back()->with('error', 'Impossible d\'ajouter plus de poche');
        }
        return view('pages.user.pocket.edit');
        /*if (!$this->user->activeSubscription()?->canAddMorePockets) {
            return back()->with('error', 'Impossible d\'ajouter une poche. Limite atteinte.');
        }
        return view('pages.user.pocket.edit'); */
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePocketRequest $request)
    {
        $this->user->pockets()?->create($request->all());

        $this->user->activeSubscription()?->increment('pocket_count');

        return to_route('pocket.index')->with('success', 'Poche ajoutee avec succes');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pocket $pocket)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pocket $pocket)
    {
        return view('pages.user.pocket.edit', [
            'pocket' => $pocket
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePocketRequest $request, Pocket $pocket)
    {
        $pocket->update($request->validated());

        $pocket->calculateProgression();
        $pocket->save();

        return to_route('pocket.index')->with('success', 'Poche modifiée avec succès');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pocket $pocket)
    {
        $pocket->delete();

        return back()->with('success', 'Poche supprimée avec succès');
    }
}
