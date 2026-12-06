<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JournalEntry extends Model
{
    protected $fillable = [
        'household_group_id',
        'account_mutation_id',
        'number',
        'date',
        'coa_id',
        'description',
        'debit',
        'credit',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'household_group_id' => 'integer',
            'account_mutation_id' => 'integer',
            'date' => 'date',
            'coa_id' => 'integer',
            'debit' => 'integer',
            'credit' => 'integer',
            'created_by' => 'integer',
            'updated_by' => 'integer',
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
