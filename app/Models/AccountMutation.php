<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class AccountMutation extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'household_group_id',
        'voucher_number',
        'date',
        'note',
        'total',
        'status',
        'posted_by',
        'posted_at',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'household_group_id' => 'integer',
            'date' => 'date',
            'total' => 'integer',
            'posted_by' => 'integer',
            'posted_at' => 'datetime',
            'created_by' => 'integer',
            'updated_by' => 'integer',
        ];
    }

    private static function currentUserId(): ?int
    {
        return Auth::check() ? Auth::id() : null;
    }

    protected static function booted(): void
    {
        static::creating(function (AccountMutation $model) {
            $userId = self::currentUserId();
            if ($userId) {
                $model->created_by = $model->created_by ?? $userId;
                $model->updated_by = $model->updated_by ?? $userId;
            }
        });

        static::created(function (AccountMutation $model) {
            AccountMutationLog::create([
                'account_mutation_id' => $model->id,
                'household_group_id' => $model->household_group_id,
                'user_id' => $model->created_by ?? self::currentUserId(),
                'action' => 'created',
                'changes' => [
                    'voucher_number' => ['old' => null, 'new' => $model->voucher_number],
                    'date' => ['old' => null, 'new' => optional($model->date)->format('Y-m-d')],
                    'total' => ['old' => null, 'new' => $model->total],
                    'status' => ['old' => null, 'new' => $model->status],
                ],
                'created_at' => now(),
            ]);
        });

        static::updating(function (AccountMutation $model) {
            $userId = self::currentUserId();
            if ($userId) {
                $model->updated_by = $userId;
            }
        });

        static::updated(function (AccountMutation $model) {
            $dirty = $model->getChanges();
            unset($dirty['updated_at'], $dirty['updated_by']);

            if (empty($dirty)) {
                return;
            }

            $diff = [];
            foreach ($dirty as $key => $newVal) {
                $oldVal = $model->getOriginal($key);
                if ($oldVal instanceof \Carbon\CarbonInterface) {
                    $oldVal = $oldVal->format('Y-m-d H:i:s');
                }
                if ($newVal instanceof \Carbon\CarbonInterface) {
                    $newVal = $newVal->format('Y-m-d H:i:s');
                }
                $diff[$key] = ['old' => $oldVal, 'new' => $newVal];
            }

            AccountMutationLog::create([
                'account_mutation_id' => $model->id,
                'household_group_id' => $model->household_group_id,
                'user_id' => $model->updated_by ?? self::currentUserId(),
                'action' => isset($dirty['status']) && $dirty['status'] === 'posted' ? 'posted' : 'updated',
                'changes' => $diff,
                'created_at' => now(),
            ]);
        });

        static::deleted(function (AccountMutation $model) {
            AccountMutationLog::create([
                'account_mutation_id' => $model->id,
                'household_group_id' => $model->household_group_id,
                'user_id' => self::currentUserId() ?? $model->updated_by ?? $model->created_by,
                'action' => 'deleted',
                'changes' => [
                    'voucher_number' => ['old' => $model->voucher_number, 'new' => null],
                    'total' => ['old' => $model->total, 'new' => null],
                ],
                'created_at' => now(),
            ]);
        });
    }

    public function details(): HasMany
    {
        return $this->hasMany(AccountMutationDetail::class, 'account_mutation_id');
    }

    public function journalEntries(): HasMany
    {
        return $this->hasMany(JournalEntry::class, 'account_mutation_id');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(AccountMutationLog::class, 'account_mutation_id')->orderByDesc('id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function scopeForGroup(Builder $query, int $groupId): Builder
    {
        return $query->where('household_group_id', $groupId);
    }
}
