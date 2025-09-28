<?php

namespace App\Http\Requests\Transaction;

use App\Models\Card;
use App\Models\Pocket;
use App\Models\Transaction;
use Illuminate\Foundation\Http\FormRequest;

class UpdateTransactionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'type' => [
                'required',
                'in:' . implode(',', [
                    Transaction::TYPE_TRANSACTION_EXPENSE,
                    Transaction::TYPE_TRANSACTION_INCOME,
                    Transaction::TYPE_TRANSACTION_TRANSFER
                ])
            ],// Assure-toi que le type soit valide
            'source_id' => [
                'nullable',
                'required_if:type,' . Transaction::TYPE_TRANSACTION_EXPENSE,
                'required_if:type,' . Transaction::TYPE_TRANSACTION_TRANSFER,
                function ($attribute, $value, $fail) {
                    if ($value) {
                        //Vérifie si la source est une carte ou une poche
                        $isCard = Card::find($value);
                        $isPocket = Pocket::find($value);

                        if (!$isCard && !$isPocket) {
                            $fail('La source doit etre soit une carte, soit une poche valide.');
                        }
                    }
                }
            ],
            'destination_id' => [
                'nullable',
                'different:source_id',
                'required_if:type,' . Transaction::TYPE_TRANSACTION_INCOME,
                'required_if:type,' . Transaction::TYPE_TRANSACTION_TRANSFER,
                function ($attribute, $value, $fail) {
                    if ($value) {
                        //verifie si la source est une carte ou une poche
                        $isCard = Card::find($value);
                        $isPocket = Pocket::find($value);

                        if (!$isCard && !$isPocket) {
                            $fail('La source doit etre soit une carte soit une poche valide.');
                        }
                    }
                }
            ],
            'description' => ['nullable', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:10.00'], //Verifie que le montant est valide
        ];
    }
}
