<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Account extends Model
{
    protected $fillable = [
        'name',
        'logo',
        'currency',
        'status',
    ];

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'users_accounts')
            ->withPivot('id', 'role')
            ->withTimestamps();
    }

    public function entries(): HasMany
    {
        return $this->hasMany(TransactionEntry::class);
    }
}
