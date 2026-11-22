<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Wallet extends Model
{
    // Store money as integer cents to avoid floating-point rounding errors.
    protected $fillable = ['user_id', 'balance_cents', 'currency'];

    protected function casts(): array
    {
        return ['balance_cents' => 'integer'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Display helper: 12500 cents becomes 125.00.
    public function getBalanceAttribute(): string
    {
        return number_format($this->balance_cents / 100, 2);
    }
}
