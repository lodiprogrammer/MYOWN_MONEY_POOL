<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;   // ✅ facade, bukan model

class Coa extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'household_group_id',
        'number',
        'name',
        'type',
        'normal_balance',
        'group_id',
        'is_active',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'household_group_id' => 'integer',
            'group_id' => 'integer',
            'is_active' => 'boolean',
            'created_by' => 'integer',
            'updated_by' => 'integer',
        ];
    }

    protected static function currentUserId(): ?int
    {
        if (! Auth::check()) {          // ✅ facade
            return null;
        }

        $id = Auth::id();               // ✅ facade

        return $id !== null ? (int) $id : null;
    }

    protected static function booted(): void
    {
        static::creating(function (Coa $coa) {
            $userId = static::currentUserId();

            if ($userId !== null) {
                $coa->created_by = $coa->created_by ?? $userId;
                $coa->updated_by = $coa->updated_by ?? $userId;
            }
        });

        static::created(function (Coa $coa) {
            $snapshot = [];
            foreach (['number', 'name', 'type', 'normal_balance', 'group_id', 'is_active'] as $attr) {
                $snapshot[$attr] = ['old' => null, 'new' => $coa->{$attr}];
            }

            CoaLog::create([
                'coa_id' => $coa->id,
                'household_group_id' => $coa->household_group_id,
                'user_id' => $coa->created_by ?? static::currentUserId(),
                'action' => 'created',
                'changes' => $snapshot,
                'created_at' => now(),
            ]);
        });

        static::updating(function (Coa $coa) {
            $userId = static::currentUserId();

            if ($userId !== null) {
                $coa->updated_by = $userId;
            }
        });

        static::updated(function (Coa $coa) {
            $dirty = $coa->getChanges();
            unset($dirty['updated_at'], $dirty['updated_by']);

            if (empty($dirty)) {
                return;
            }

            $diff = [];
            foreach ($dirty as $key => $newVal) {
                $oldVal = $coa->getOriginal($key);
                $diff[$key] = ['old' => $oldVal, 'new' => $newVal];
            }

            CoaLog::create([
                'coa_id' => $coa->id,
                'household_group_id' => $coa->household_group_id,
                'user_id' => $coa->updated_by ?? static::currentUserId(),
                'action' => 'updated',
                'changes' => $diff,
                'created_at' => now(),
            ]);
        });

        static::deleted(function (Coa $coa) {
            CoaLog::create([
                'coa_id' => $coa->id,
                'household_group_id' => $coa->household_group_id,
                'user_id' => static::currentUserId()
                    ?? $coa->updated_by
                    ?? $coa->created_by,
                'action' => 'deleted',
                'changes' => [
                    'number' => ['old' => $coa->number, 'new' => null],
                    'name' => ['old' => $coa->name, 'new' => null],
                ],
                'created_at' => now(),
            ]);
        });
    }

    // Relasi — sesuaikan dengan model yang ADA di app/Models/
    public function householdGroup(): BelongsTo
    {
        return $this->belongsTo(Group::class, 'household_group_id');  // ✅ kalau pakai Group
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(CoaLog::class, 'coa_id')->latest('created_at');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeForGroup(Builder $query, int $groupId): Builder
    {
        return $query->where('household_group_id', $groupId);
    }
}
