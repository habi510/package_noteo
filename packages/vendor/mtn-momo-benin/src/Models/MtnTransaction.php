<?php

namespace Vendor\MtnMomoBenin\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MtnTransaction extends Model
{
    protected $table = 'mtn_momo_transactions';

    protected $fillable = [
        'reference_id',
        'payment_link_token',
        'phone_number',
        'amount',
        'currency',
        'payer_name',
        'payer_firstname',
        'services',
        'platform',
        'status',
        'mtn_response',
        'paid_at',
    ];

    protected $casts = [
        'services'     => 'array',
        'mtn_response' => 'array',
        'amount'       => 'float',
        'paid_at'      => 'datetime',
    ];

    public function paymentLink(): BelongsTo
    {
        return $this->belongsTo(MtnPaymentLink::class, 'payment_link_token', 'token');
    }

    public function isSuccessful(): bool
    {
        return $this->status === 'SUCCESSFUL';
    }

    public function isFailed(): bool
    {
        return $this->status === 'FAILED';
    }

    public function isPending(): bool
    {
        return $this->status === 'PENDING';
    }
}
