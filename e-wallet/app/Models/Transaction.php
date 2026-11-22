<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    protected $fillable = ['wallet_id', 'user_id', 'related_user_id', 'type', 'amount_cents', 'status', 'reference', 'description'];

    protected function casts(): array
    {
        return ['amount_cents' => 'integer'];
    }

    public function wallet(): BelongsTo { return $this->belongsTo(Wallet::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function relatedUser(): BelongsTo { return $this->belongsTo(User::class, 'related_user_id'); }

    public function getAmountAttribute(): string
    {
        return number_format($this->amount_cents / 100, 2);
    }
}
