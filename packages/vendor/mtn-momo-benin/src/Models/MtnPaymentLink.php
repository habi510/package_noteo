<?php

namespace Vendor\MtnMomoBenin\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MtnPaymentLink extends Model
{
    protected $table = 'mtn_momo_payment_links';

    protected $fillable = [
        'token',
        'nom',
        'prenom',
        'montant',
        'services',
        'description',
        'is_used',
        'created_by',
        'expires_at',
    ];

    protected $casts = [
        'services'   => 'array',
        'is_used'    => 'boolean',
        'montant'    => 'float',
        'expires_at' => 'datetime',
    ];

    public function transactions(): HasMany
    {
        return $this->hasMany(MtnTransaction::class, 'payment_link_token', 'token');
    }

    public function isExpired(): bool
    {
        return $this->expires_at !== null && $this->expires_at->isPast();
    }

    public function getFullNameAttribute(): string
    {
        return $this->prenom . ' ' . $this->nom;
    }
}
