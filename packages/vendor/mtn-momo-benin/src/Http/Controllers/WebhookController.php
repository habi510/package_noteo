<?php

namespace Vendor\MtnMomoBenin\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use Vendor\MtnMomoBenin\Models\MtnTransaction;
use Vendor\MtnMomoBenin\Services\PaymentLinkService;

class WebhookController extends Controller
{
    public function __construct(private readonly PaymentLinkService $linkService) {}

    /**
     * POST /mtn-momo/webhook – Réception du callback MTN.
     */
    public function handle(Request $request): JsonResponse
    {
        Log::info('MTN MOMO Webhook reçu', ['payload' => $request->all()]);

        $referenceId = $request->input('referenceId') ?? $request->input('externalId');

        if (!$referenceId) {
            return response()->json(['message' => 'referenceId manquant.'], 400);
        }

        $transaction = MtnTransaction::where('reference_id', $referenceId)->first();

        if (!$transaction) {
            Log::warning('MTN MOMO Webhook: Transaction introuvable', ['referenceId' => $referenceId]);
            return response()->json(['message' => 'Transaction introuvable.'], 404);
        }

        $status = match (strtoupper($request->input('status', 'PENDING'))) {
            'SUCCESSFUL' => 'SUCCESSFUL',
            'FAILED'     => 'FAILED',
            default      => 'PENDING',
        };

        $updateData = [
            'status'       => $status,
            'mtn_response' => $request->all(),
        ];

        if ($status === 'SUCCESSFUL' && $transaction->paid_at === null) {
            $updateData['paid_at'] = now();
        }

        $transaction->update($updateData);

        if ($status === 'SUCCESSFUL' && $transaction->payment_link_token) {
            $this->linkService->markAsUsed($transaction->payment_link_token);
        }

        return response()->json(['message' => 'Webhook traité avec succès.']);
    }

    /**
     * GET /pay/{token}/check-status – Endpoint de polling pour le statut (fetch JS).
     */
    public function checkStatus(Request $request): JsonResponse
    {
        $referenceId = $request->query('reference_id');

        if (!$referenceId) {
            return response()->json(['status' => 'UNKNOWN'], 400);
        }

        $transaction = MtnTransaction::where('reference_id', $referenceId)->first();

        if (!$transaction) {
            return response()->json(['status' => 'UNKNOWN'], 404);
        }

        return response()->json([
            'status'       => $transaction->status,
            'reference_id' => $transaction->reference_id,
            'amount'       => $transaction->amount,
            'currency'     => $transaction->currency,
            'paid_at'      => $transaction->paid_at?->toISOString(),
        ]);
    }
}
