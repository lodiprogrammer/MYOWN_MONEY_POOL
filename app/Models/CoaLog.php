<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CoaLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'coa_id',
        'household_group_id',
        'user_id',
        'action',
        'changes',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'coa_id' => 'integer',
            'household_group_id' => 'integer',
            'user_id' => 'integer',
            'changes' => 'array',
            'created_at' => 'datetime',
        ];
    }

    public function coa(): BelongsTo
    {
        return $this->belongsTo(Coa::class, 'coa_id')->withTrashed();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
