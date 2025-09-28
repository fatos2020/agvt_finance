<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Pocket;
use App\Models\Transaction;
use App\Http\Requests\Transaction\StoreTransactionRequest;
use App\Http\Requests\Transaction\UpdateTransactionRequest;
use App\Models\Card;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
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

        return view('pages.user.transaction.index', [
            'transactions' => $this->user->transactions()->orderByDesc('id')->get(),
            'remaining_transaction' => $activeSubscription->plan->max_transaction - $this->user->transactions()->count()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.user.transaction.edit', [
            'types' => Transaction::getTypes(),
            'cards' => $this->user->cards()->where('balance', '>', 0)->get(),
            'source_pockets' => $this->user->pockets()->where('is_blocked', '!=', 1)->where('balance', '>', 0)->get(),
            'dest_pockets' => $this->user->pockets()->get()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTransactionRequest $request)
    {
        //Obtenez les entités source et destination via la methode polymorphe
        $source = $this->getEntity($request->source_type, $request->source_id);
        $destination = $this->getEntity($request->destination_type, $request->destination_id);

        //Creer la transaction
        $transaction = $this->user->transactions()->create([
            'type' => $request->type,
            'description' => $request->description,
            'amount' => $request->amount,
        ]);

        if ($source) {
            $transaction->source()->associate($source);
        }

        if ($destination) {
            $transaction->destination()->associate($destination);
        }

        //Enregistrer la transaction
        $transaction->save();

        //Mettre à jour le solde de la source, si elle existe
        if ($source) {
            $source->balance -= $request->amount;

            if ($request->source_type === 'pocket') {
                $source->calculateProgression();
            }

            $source->save(); //Sauvegarder apres modification
        }

        // Mettre à jour le solde de la destination, si elle existe
        if ($destination) {
            $destination->balance += $request->amount;

            if ($request->destination_type === 'pocket') {
                $destination->calculateProgression();
            }
            $destination->save(); // Sauvegarder apres modification
        }

        // Incrementer le compteur de transactions de l'utiisateur
        $this->user->activeSubscription()->increment('transaction_count');
        return to_route('transaction.index')->with('success', 'Transaction ajoutée avec succès');
    }

    private function getEntity(?string $type, ?int $id): ?object
    {
        if (!$type || !$id) {
            return null;
        }

        return match ($type) {
            'card' => Card::findOrFail($id),
            'pocket' => Pocket::findOrFail($id),
            default => throw new \InvalidArgumentException("Type d'entité non valide: $type"),
        };
    }

    /**
     * Display the specified resource.
     */
    public function show(Transaction $transaction)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Transaction $transaction)
    {
        return view('pages.user.transaction.edit', [
            'types' => Transaction::getTypes(),
            'cards' => $this->user->cards()->where('balance', '>', 0)->get(),
            'source_pockets' => $this->user->pockets()->where('is_blocked', '!=', 1)->where('balance', '>', 0)->get(),
            'dest_pockets' => $this->user->pockets()->get(),
            'transaction' => $transaction
        ]);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTransactionRequest $request, Transaction $transaction)
    {
        //Obtenez les entités source et destination via la methode polymorphe
        $source = $this->getEntity($request->source_type, $request->source_id);
        $destination = $this->getEntity($request->destination_type, $request->destination_id);

        //Modifier la transaction
        $transaction->fill([
            'type' => $request->type,
            'description' => $request->description,
            'amount' => $request->amount,
        ]);

        if ($source) {
            $transaction->source()->associate($source);
        }

        if ($destination) {
            $transaction->destination()->associate($destination);
        }

        //Enregistrer la transaction
        $transaction->update();

        //Mettre à jour le solde de la source, si elle existe
        if ($source) {
            $source->balance -= $request->amount;

            if ($request->source_type === 'pocket') {
                $source->calculateProgression();
            }

            $source->save(); //Sauvegarder apres modification
        }

        // Mettre à jour le solde de la destination, si elle existe
        if ($destination) {
            $destination->balance += $request->amount;

            if ($request->destination_type === 'pocket') {
                $destination->calculateProgression();
            }
            $destination->save(); // Sauvegarder apres modification
        }
        return to_route('transaction.index')->with('success', 'Transaction ajoutée avec succès');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Transaction $transaction)
    {
        //Mettre à jour le solde de la source, si elle existe
        if ($transaction->source) {
            $transaction->source->balance += $transaction->amount;

            if ($transaction->source_type === 'pocket') {
                $transaction->source->calculateProgression();
            }

            $transaction->source->save();
        }

        //Mettre à jour le solde de la destination, si elle existe
        if ($transaction->destination) {
            $transaction->destination->balance -= $transaction->amount;

            if ($transaction->destination_type === 'pocket') {
                $transaction->destination->calculateProgression();
            }
            $transaction->destination->save();
        }

        //Supprimer la transaction
        $transaction->delete();

        //Decrementer le compteur de transactions de l'utilisateur
        $this->user->activeSubscription()->decrement('transaction_count');

        return back()->with('success', 'Transaction supprimée avec succès');
    }
}
