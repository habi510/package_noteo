<?php

namespace Vendor\MtnMomoBenin\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Vendor\MtnMomoBenin\Helpers\MtnMomoHelper;

class MtnMomoService
{
    private string $environment;
    private string $currency;
    private string $callbackUrl;
    private string $baseUrl;

    public function __construct(private readonly TokenService $tokenService)
    {
        $this->environment = config('mtn_momo.environment', 'sandbox');
        $this->currency    = config('mtn_momo.currency', 'XOF');
        $this->callbackUrl = config('mtn_momo.callback_url', '');
        $this->baseUrl     = $this->resolveBaseUrl();
    }

    /**
     * Obtenir un Bearer token (mis en cache).
     */
    public function getAccessToken(): string
    {
        return $this->tokenService->getAccessToken();
    }

    /**
     * Initier un paiement Request To Pay.
     *
     * @param string $phoneNumber  Numéro béninois format 229XXXXXXXX
     * @param float  $amount       Montant à débiter
     * @param string $referenceId  UUID v4 unique
     * @param string $payerMessage Message pour le payeur
     * @param string $payeeNote    Note pour le bénéficiaire
     *
     * @return array{status: string, referenceId: string}
     */
    public function requestToPay(
        string $phoneNumber,
        float  $amount,
        string $referenceId,
        string $payerMessage = '',
        string $payeeNote    = ''
    ): array {
        if (!MtnMomoHelper::isValidBeninNumber($phoneNumber)) {
            throw new \InvalidArgumentException(
                'Numéro de téléphone invalide. Format attendu : 229XXXXXXXX (11 chiffres).'
            );
        }

        $token           = $this->getAccessToken();
        $subscriptionKey = $this->getSubscriptionKey();

        $payload = [
            'amount'                => (string) intval($amount),
            'currency'              => $this->currency,
            'externalId'            => $referenceId,
            'payer'                 => [
                'partyIdType' => 'MSISDN',
                'partyId'     => $phoneNumber,
            ],
            'payerMessage' => $payerMessage,
            'payeeNote'    => $payeeNote,
        ];

        $headers = [
            'Authorization'             => 'Bearer ' . $token,
            'X-Reference-Id'            => $referenceId,
            'X-Target-Environment'      => $this->environment,
            'Ocp-Apim-Subscription-Key' => $subscriptionKey,
            'Content-Type'              => 'application/json',
        ];

        if (!empty($this->callbackUrl)) {
            $headers['X-Callback-Url'] = $this->callbackUrl;
        }

        try {
            $response = Http::withHeaders($headers)
                ->retry(2, 500)
                ->post($this->baseUrl . '/collection/v1_0/requesttopay', $payload);

            if ($response->status() === 202) {
                return [
                    'status'      => 'PENDING',
                    'referenceId' => $referenceId,
                ];
            }

            Log::error('MTN MOMO: Échec requestToPay', [
                'status'      => $response->status(),
                'referenceId' => $referenceId,
                'phone'       => substr($phoneNumber, 0, 6) . '***',
            ]);

            throw new \RuntimeException('Échec de l\'initiation du paiement MTN MOMO: HTTP ' . $response->status());
        } catch (\Exception $e) {
            Log::error('MTN MOMO: Exception requestToPay', [
                'message'     => $e->getMessage(),
                'referenceId' => $referenceId,
            ]);
            throw $e;
        }
    }

    /**
     * Vérifier le statut d'une transaction.
     *
     * @return array{status: string, ...}
     */
    public function getTransactionStatus(string $referenceId): array
    {
        $token           = $this->getAccessToken();
        $subscriptionKey = $this->getSubscriptionKey();

        try {
            $response = Http::withHeaders([
                'Authorization'             => 'Bearer ' . $token,
                'X-Target-Environment'      => $this->environment,
                'Ocp-Apim-Subscription-Key' => $subscriptionKey,
            ])
                ->retry(2, 500)
                ->get($this->baseUrl . '/collection/v1_0/requesttopay/' . $referenceId);

            if ($response->failed()) {
                Log::error('MTN MOMO: Échec getTransactionStatus', [
                    'status'      => $response->status(),
                    'referenceId' => $referenceId,
                ]);
                throw new \RuntimeException('Impossible de récupérer le statut: HTTP ' . $response->status());
            }

            return $response->json() ?? ['status' => 'UNKNOWN'];
        } catch (\Exception $e) {
            Log::error('MTN MOMO: Exception getTransactionStatus', [
                'message'     => $e->getMessage(),
                'referenceId' => $referenceId,
            ]);
            throw $e;
        }
    }

    /**
     * Sélectionner aléatoirement une clé de souscription.
     */
    private function getSubscriptionKey(): string
    {
        $keys = config('mtn_momo.subscription_keys', []);
        $keys = array_filter($keys);

        if (empty($keys)) {
            throw new \RuntimeException('Aucune clé de souscription MTN MOMO configurée.');
        }

        return $keys[array_rand($keys)];
    }

    private function resolveBaseUrl(): string
    {
        return match ($this->environment) {
            'production' => 'https://proxy.momoapi.mtn.com',
            default      => 'https://sandbox.momodeveloper.mtn.com',
        };
    }
}
