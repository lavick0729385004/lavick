<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentGatewayLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'gateway_id',
        'payment_id',
        'direction',
        'endpoint',
        'request_payload',
        'response_payload',
        'status_code',
    ];

    protected $casts = [
        'request_payload' => 'json',
        'response_payload' => 'json',
        'status_code' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function gateway(): BelongsTo
    {
        return $this->belongsTo(PaymentGateway::class);
    }

    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }
}
