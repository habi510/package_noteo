<?php

namespace Vendor\MtnMomoBenin\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controller;
use Vendor\MtnMomoBenin\Helpers\MtnMomoHelper;
use Vendor\MtnMomoBenin\Http\Requests\InitiatePaymentRequest;
use Vendor\MtnMomoBenin\Models\MtnTransaction;
use Vendor\MtnMomoBenin\Services\MtnMomoService;
use Vendor\MtnMomoBenin\Services\PaymentLinkService;

class PaymentController extends Controller
{
    public function __construct(
        private readonly MtnMomoService    $mtnService,
        private readonly PaymentLinkService $linkService
    ) {}

    /**
     * GET /pay/{token} – Afficher la page de paiement.
     */
    public function show(string $token): View|RedirectResponse
    {
        try {
            $link = $this->linkService->resolve($token);
        } catch (\RuntimeException $e) {
            return redirect()->route('mtn-momo.payment.show', ['token' => $token])
                ->with('error', $e->getMessage());
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException) {
            abort(404, 'Lien de paiement introuvable.');
        }

        return view('mtn-momo::payment-page', compact('link'));
    }

    /**
     * POST /pay/{token} – Traiter le paiement.
     */
    public function process(string $token, InitiatePaymentRequest $request): RedirectResponse
    {
        try {
            $link = $this->linkService->resolve($token);
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException) {
            abort(404, 'Lien de paiement introuvable.');
        }

        $referenceId = MtnMomoHelper::generateUuid();
        $phoneNumber = MtnMomoHelper::sanitizePhoneNumber($request->input('phone_number'));

        // Créer la transaction en BDD AVANT d'appeler l'API MTN
        $transaction = MtnTransaction::create([
            'reference_id'       => $referenceId,
            'payment_link_token' => $token,
            'phone_number'       => $phoneNumber,
            'amount'             => $link->montant,
            'currency'           => config('mtn_momo.currency', 'XOF'),
            'payer_name'         => $link->nom,
            'payer_firstname'    => $link->prenom,
            'services'           => $link->services,
            'platform'           => 'MTN',
            'status'             => 'PENDING',
        ]);

        try {
            $this->mtnService->requestToPay(
                phoneNumber:  $phoneNumber,
                amount:       $link->montant,
                referenceId:  $referenceId,
                payerMessage: 'Paiement pour ' . implode(', ', $link->services ?? []),
                payeeNote:    $link->description ?? ''
            );
        } catch (\Exception $e) {
            $transaction->update(['status' => 'FAILED', 'mtn_response' => ['error' => $e->getMessage()]]);
            return back()->with('error', 'Erreur lors de l\'initiation du paiement: ' . $e->getMessage());
        }

        return redirect()->route('mtn-momo.payment.status', ['token' => $token])
            ->with('reference_id', $referenceId);
    }

    /**
     * GET /pay/{token}/status – Page de suivi du statut.
     */
    public function status(string $token): View
    {
        $referenceId = session('reference_id');
        $transaction = $referenceId
            ? MtnTransaction::where('reference_id', $referenceId)->first()
            : null;

        return view('mtn-momo::status-page', compact('token', 'transaction', 'referenceId'));
    }
}
