<?php

namespace Vendor\MtnMomoBenin\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Vendor\MtnMomoBenin\Models\MtnTransaction;
use Vendor\MtnMomoBenin\Services\MtnMomoService;
use Vendor\MtnMomoBenin\Services\PaymentLinkService;

class CheckPendingTransactionsCommand extends Command
{
    protected $signature   = 'mtn-momo:check-pending';
    protected $description = 'Vérifie et met à jour le statut des transactions MTN MOMO en attente (PENDING) de plus de 2 minutes';

    public function __construct(
        private readonly MtnMomoService    $mtnService,
        private readonly PaymentLinkService $linkService
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        $pendingTransactions = MtnTransaction::where('status', 'PENDING')
            ->where('created_at', '<=', now()->subMinutes(
                (int) config('mtn_momo.pending_check_delay_minutes', 2)
            ))
            ->get();

        if ($pendingTransactions->isEmpty()) {
            $this->info('Aucune transaction PENDING à vérifier.');
            return self::SUCCESS;
        }

        $this->info("Vérification de {$pendingTransactions->count()} transaction(s) PENDING...");
        $bar = $this->output->createProgressBar($pendingTransactions->count());
        $bar->start();

        $updated  = 0;
        $failed   = 0;

        foreach ($pendingTransactions as $transaction) {
            try {
                $statusData = $this->mtnService->getTransactionStatus($transaction->reference_id);
                $status     = match (strtoupper($statusData['status'] ?? 'PENDING')) {
                    'SUCCESSFUL' => 'SUCCESSFUL',
                    'FAILED'     => 'FAILED',
                    default      => 'PENDING',
                };

                if ($status !== $transaction->status) {
                    $updateData = [
                        'status'       => $status,
                        'mtn_response' => $statusData,
                    ];

                    if ($status === 'SUCCESSFUL' && $transaction->paid_at === null) {
                        $updateData['paid_at'] = now();
                    }

                    $transaction->update($updateData);

                    if ($status === 'SUCCESSFUL' && $transaction->payment_link_token) {
                        $this->linkService->markAsUsed($transaction->payment_link_token);
                    }

                    $updated++;
                }
            } catch (\Exception $e) {
                $failed++;
                Log::error('MTN MOMO check-pending: Erreur', [
                    'reference_id' => $transaction->reference_id,
                    'message'      => $e->getMessage(),
                ]);
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info("Terminé. Mises à jour: {$updated} | Erreurs: {$failed}");

        return self::SUCCESS;
    }
}
