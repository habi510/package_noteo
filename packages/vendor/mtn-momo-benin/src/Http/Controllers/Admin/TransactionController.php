<?php

namespace Vendor\MtnMomoBenin\Http\Controllers\Admin;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Contracts\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Vendor\MtnMomoBenin\Models\MtnTransaction;
use Vendor\MtnMomoBenin\Services\MtnMomoService;

class TransactionController extends Controller
{
    public function __construct(private readonly MtnMomoService $mtnService) {}

    /**
     * GET /mtn-admin/transactions – Liste paginée avec filtres.
     */
    public function index(Request $request): View
    {
        $query = MtnTransaction::with('paymentLink')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->input('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->input('date_to'));
        }

        $transactions = $query->paginate(20)->withQueryString();

        return view('mtn-momo::dashboard.index', compact('transactions'));
    }

    /**
     * POST /mtn-admin/transactions/{id}/refresh – Re-vérifier le statut MTN.
     */
    public function refresh(string $id): JsonResponse
    {
        $transaction = MtnTransaction::findOrFail($id);

        try {
            $statusData = $this->mtnService->getTransactionStatus($transaction->reference_id);
            $status     = match ($statusData['status'] ?? 'PENDING') {
                'SUCCESSFUL' => 'SUCCESSFUL',
                'FAILED'     => 'FAILED',
                default      => 'PENDING',
            };

            $updateData = [
                'status'       => $status,
                'mtn_response' => $statusData,
            ];

            if ($status === 'SUCCESSFUL' && $transaction->paid_at === null) {
                $updateData['paid_at'] = now();
            }

            $transaction->update($updateData);

            // Marquer le lien comme utilisé si le paiement est réussi
            if ($status === 'SUCCESSFUL' && $transaction->payment_link_token) {
                app(\Vendor\MtnMomoBenin\Services\PaymentLinkService::class)
                    ->markAsUsed($transaction->payment_link_token);
            }

            return response()->json([
                'success' => true,
                'status'  => $status,
                'message' => 'Statut mis à jour avec succès.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour du statut: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * GET /mtn-admin/transactions/export – Export CSV.
     */
    public function export(): StreamedResponse
    {
        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="transactions_mtn_momo_' . date('Y-m-d') . '.csv"',
        ];

        return response()->stream(function () {
            $handle = fopen('php://output', 'w');
            fputs($handle, "\xEF\xBB\xBF"); // BOM UTF-8

            fputcsv($handle, [
                'ID', 'Référence', 'Nom', 'Prénom', 'Téléphone',
                'Montant', 'Devise', 'Plateforme', 'Statut', 'Date',
            ], ';');

            MtnTransaction::chunk(200, function ($transactions) use ($handle) {
                foreach ($transactions as $tx) {
                    fputcsv($handle, [
                        $tx->id,
                        $tx->reference_id,
                        $tx->payer_name,
                        $tx->payer_firstname,
                        $tx->phone_number,
                        $tx->amount,
                        $tx->currency,
                        $tx->platform,
                        $tx->status,
                        $tx->created_at->format('d/m/Y H:i:s'),
                    ], ';');
                }
            });

            fclose($handle);
        }, 200, $headers);
    }
}
