<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AccountMutationDetail extends Model
{
    protected $fillable = [
        'account_mutation_id',
        'coa_id',
        'account_number',
        'account_name',
        'description',
        'debit',
        'credit',
    ];

    protected function casts(): array
    {
        return [
            'account_mutation_id' => 'integer',
            'coa_id' => 'integer',
            'debit' => 'integer',
            'credit' => 'integer',
        ];
    }

    public function mutation(): BelongsTo
    {
        return $this->belongsTo(AccountMutation::class, 'account_mutation_id');
    }

    public function coa(): BelongsTo
    {
        return $this->belongsTo(Coa::class, 'coa_id')->withTrashed();
    }
}
