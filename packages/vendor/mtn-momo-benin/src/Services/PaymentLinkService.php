<?php

namespace Vendor\MtnMomoBenin\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Vendor\MtnMomoBenin\Helpers\MtnMomoHelper;
use Vendor\MtnMomoBenin\Models\MtnPaymentLink;

class PaymentLinkService
{
    /**
     * Créer un nouveau lien de paiement.
     *
     * @param array{nom: string, prenom: string, montant: float, services: array, description: string, expires_at: string|null} $data
     */
    public function create(array $data): MtnPaymentLink
    {
        $expiryDays = config('mtn_momo.link_expiry_days', 7);
        $expiresAt  = isset($data['expires_at']) && $data['expires_at']
            ? Carbon::parse($data['expires_at'])
            : Carbon::now()->addDays($expiryDays);

        return MtnPaymentLink::create([
            'token'       => MtnMomoHelper::generatePaymentToken(),
            'nom'         => $data['nom'],
            'prenom'      => $data['prenom'],
            'montant'     => $data['montant'],
            'services'    => $data['services'] ?? [],
            'description' => $data['description'] ?? null,
            'is_used'     => false,
            'created_by'  => Auth::id(),
            'expires_at'  => $expiresAt,
        ]);
    }

    /**
     * Résoudre un lien de paiement par son token.
     *
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException
     * @throws \RuntimeException si le lien est expiré ou déjà utilisé
     */
    public function resolve(string $token): MtnPaymentLink
    {
        $link = MtnPaymentLink::where('token', $token)->firstOrFail();

        if ($link->isExpired()) {
            throw new \RuntimeException('Ce lien de paiement a expiré.');
        }

        if ($link->is_used) {
            throw new \RuntimeException('Ce lien de paiement a déjà été utilisé.');
        }

        return $link;
    }

    /**
     * Marquer un lien comme utilisé après paiement réussi.
     */
    public function markAsUsed(string $token): void
    {
        MtnPaymentLink::where('token', $token)->update(['is_used' => true]);
    }
}
