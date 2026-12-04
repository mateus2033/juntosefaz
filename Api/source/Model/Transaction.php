<?php

namespace Source\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Source\Enum\TransactionStatus;

class Transaction extends Model {

    protected $table = 'transactions';

    protected $fillable = [
        'product_id',
        'quantity',
        'amount',
        'status',
        'gateway_id',
        'idempotency_key',
    ];

    protected $attributes = [
        'status' => TransactionStatus::STATUS_PENDING
    ];

    protected $casts = [
        'product_id' => 'integer',
        'quantity' => 'integer',
        'amount' => 'float',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}