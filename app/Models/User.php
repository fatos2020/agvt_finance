<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    public const USER_ROLE = 'user';
    public const ADMIN_ROLE = 'admin';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'role',
        'image',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    public function imageUrl()
    {
        return Storage::url($this->image);
    }
    //les abonnement actifs 
    public function Subscription()
    {
        return $this->hasMany(Subscription::class, 'user_id', 'id');
    }

    public function activeSubscription()
    {
        return $this->Subscription()->where('status', Subscription::STATUS_ACTIF)->first();
    }

    public function cards()
    {
        return $this->hasMany(Card::class, 'user_id', 'id');
    }

    public function pockets()
    {
        return $this->hasMany(Pocket::class, 'user_id', 'id');
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'user_id', 'id');
    }

    //permet de calculer les sommes totales des poches et des cartes
    public function totalBalance()
    {
        return $this->pockets()->sum('balance') + $this->cards()->sum('balance');
    }

    //permet de calculer les depenses du mois courant 
    public function currentMontExpenses()
    {
        return $this->transactions()->where('type', Transaction::TYPE_TRANSACTION_EXPENSE)
            ->whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->sum('amount');
    }

    //permet de calculer les revenus du mois courant 
    public function currentMontIncomes()
    {
        return $this->transactions()->where('type', Transaction::TYPE_TRANSACTION_INCOME)
            ->whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->sum('amount');
    }

    //Calcule le montant des depenses mensuelles de l'année courante 

    public function monthlyExpenses()
    {
        $monthlyExpenses = []; //creation dun tableau avec cle/valeur

        foreach ($this->transactions as $transaction) {
            if ($transaction->type == Transaction::TYPE_TRANSACTION_EXPENSE && $transaction->created_at->format('Y') == now()->format('Y')) {
                $month = $transaction->created_at->format('Y-m');
                if (!isset($monthlyExpenses[$month])) {
                    $monthlyExpenses[$month] = 0;
                }
                $monthlyExpenses[$month] += $transaction->amount;
            }
        }
        return $monthlyExpenses;
    }

    //Calcule le montant des revenues mensuelles de l'année courante 
    public function monthlyIncomes()
    {
        $monthlyIncomes = []; //creation dun tableau avec cle/valeur

        foreach ($this->transactions as $transaction) {
            if ($transaction->type == Transaction::TYPE_TRANSACTION_INCOME && $transaction->created_at->format('Y') == now()->format('Y')) {
                $month = $transaction->created_at->format('Y-m');
                if (!isset($monthlyIncomes[$month])) {
                    $monthlyIncomes[$month] = 0;
                }
                $monthlyIncomes[$month] += $transaction->amount;
            }
        }
        return $monthlyIncomes;
    }


    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->take(2)
            ->map(fn($word) => Str::substr($word, 0, 1))
            ->implode('');
    }
}
