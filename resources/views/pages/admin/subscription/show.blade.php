@extends('components.layouts.app.sidebar')

@section('contents')
    <!-- Page Heading -->
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-bold">Détails de l'abonnement</h1>
    </div>

    <div class="overflow-x-auto rounded-lg bg-white p-2 shadow-md">
        <div class="flex flex-col">
            <div class="flex flex-row justify-between">
                <div class="flex flex-col">
                    <div class="flex flex-row">
                        <span class="font-semibold">Prénom & Nom:</span>
                        <span class="ml-2">
                            <font color="red">{{ $subscription->subscriber->first_name }}
                                {{ $subscription->subscriber->last_name }}</font>
                        </span>
                    </div>
                    <div class="flex flex-row">
                        <span class="font-semibold">Type d'abonnement:</span>
                        <span class="ml-2">
                            <font color="red">{{ $subscription->plan->name }}</font>
                        </span>
                    </div>
                    <div class="flex flex-row">
                        <span class="font-semibold">Début:</span>
                        <span class="ml-2">
                            <font color="red">{{ $subscription->start_date }}</font>
                        </span>
                    </div>
                    <div class="flex flex-row">
                        <span class="font-semibold">Fin:</span>
                        <span class="ml-2">
                            <font color="red">{{ $subscription->end_date }}</font>
                        </span>
                    </div>
                    <div class="flex flex-row">
                        <span class="font-semibold">Statut du paiement:</span>
                        <span class="ml-2">
                            <font color="red">{{ $subscription->payment_status }}</font>
                        </span>
                    </div>
                    <div class="flex flex-row">
                        <span class="font-semibold">Statut:</span>
                        <span class="ml-2">
                            <font color="red">{{ $subscription->status }}</font>
                        </span>
                    </div>
                </div>
                <div class="flex flex-col">
                    <div class="flex flex-row">
                        <span class="font-semibold">Nombre de cartes ajoutées:</span>
                        <span class="ml-2">
                            <font color="red">{{ $subscription->card_count }}</font>
                        </span>
                    </div>
                    <div class="flex flex-row">
                        <span class="font-semibold">Nombre de poches créées:</span>
                        <span class="ml-2">
                            <font color="red">{{ $subscription->pocket_count }}</font>
                        </span>
                    </div>
                    <div class="flex flex-row">
                        <span class="font-semibold">Nombre de transactions effectuées:</span>
                        <span class="ml-2">
                            <font color="red">{{ $subscription->transaction_count }}</font>
                        </span>
                    </div>
                    <div class="flex flex-row">
                        <span class="font-semibold">Montant:</span>
                        <span class="ml-2">
                            <font color="red">${{ $subscription->amount }}</font>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
