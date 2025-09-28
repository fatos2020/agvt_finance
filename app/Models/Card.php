<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Card extends Model
{
    public const CARD_TYPE_VISA = 'VISA';
    public const CARD_TYPE_MASTERCARD = 'MASTERCARD';
    public const CARD_TYPE_AMEX = 'AMERICAN EXPRESS';
    public const CARD_TYPE_UP = 'UnionPay';

    protected $fillable = [
        'name',
        'type',
        'card_number',
        'cvv',
        'expiry_date',
        'balance',
        'user_id'
    ];

    public function owner()
    {
        $this->belongsTo(User::class, 'user_id', 'id');
    }

    public static function getCardTypes()
    {
        return [self::CARD_TYPE_VISA, self::CARD_TYPE_MASTERCARD, self::CARD_TYPE_AMEX, self::CARD_TYPE_UP];
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($card) {
            $card->balance = rand(0, 999999);
        });
    }
}
