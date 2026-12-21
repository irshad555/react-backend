<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Status extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'title',
        'colour_code',
    ];

    /**
     * Scope query to active statuses.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('type', 'active');
    }

    /**
     * Scope query to inactive statuses.
     */
    public function scopeInactive(Builder $query): Builder
    {
        return $query->where('type', 'inactive');
    }

    /**
     * Users associated with this status.
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
