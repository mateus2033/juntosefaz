<?php

namespace Source\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Source\Enum\TransactionStatus;

class Transaction extends Model {

    protected $table = 'transactions';

    protected $fillable = [
        'user_id',
        'product_id',
        'quantity',
        'amount',
        'method',
        'status',
        'gateway_id',
        'idempotency_key',
    ];

    protected $hidden = [
        'created_at',
        'updated_at'
    ];

    protected $attributes = [
        'status' => TransactionStatus::STATUS_PENDING
    ];

    protected $casts = [
        'user_id' => 'integer',
        'product_id' => 'integer',
        'quantity' => 'integer',
        'amount' => 'float',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}