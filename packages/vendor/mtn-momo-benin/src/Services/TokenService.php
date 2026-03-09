<?php

namespace Vendor\MtnMomoBenin\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TokenService
{
    private string $apiUser;
    private string $apiKey;
    private string $environment;
    private string $baseUrl;

    public function __construct()
    {
        $this->apiUser     = config('mtn_momo.api_user', '');
        $this->apiKey      = config('mtn_momo.api_key', '');
        $this->environment = config('mtn_momo.environment', 'sandbox');
        $this->baseUrl     = $this->resolveBaseUrl();
    }

    /**
     * Obtenir un Bearer token valide (depuis le cache ou en le régénérant).
     */
    public function getAccessToken(): string
    {
        $cacheKey      = 'mtn_access_token';
        $cacheMinutes  = (int) config('mtn_momo.token_cache_minutes', 50);

        return Cache::remember($cacheKey, now()->addMinutes($cacheMinutes), function () {
            return $this->fetchNewToken();
        });
    }

    /**
     * Forcer le renouvellement du token en vidant le cache.
     */
    public function refreshToken(): string
    {
        Cache::forget('mtn_access_token');
        return $this->getAccessToken();
    }

    /**
     * Récupérer un nouveau token depuis l'API MTN.
     */
    private function fetchNewToken(): string
    {
        $subscriptionKey = $this->getRandomSubscriptionKey();
        $credentials     = base64_encode($this->apiUser . ':' . $this->apiKey);

        try {
            $response = Http::withHeaders([
                'Authorization'            => 'Basic ' . $credentials,
                'Ocp-Apim-Subscription-Key' => $subscriptionKey,
            ])
                ->retry(2, 500)
                ->post($this->baseUrl . '/collection/token/');

            if ($response->failed()) {
                Log::error('MTN MOMO: Échec de récupération du token', [
                    'status' => $response->status(),
                    'body'   => $response->body(),
                ]);
                throw new \RuntimeException('Impossible d\'obtenir le token MTN MOMO: HTTP ' . $response->status());
            }

            $data = $response->json();

            if (empty($data['access_token'])) {
                Log::error('MTN MOMO: Token absent dans la réponse');
                throw new \RuntimeException('Token absent dans la réponse MTN MOMO.');
            }

            return $data['access_token'];
        } catch (\Exception $e) {
            Log::error('MTN MOMO: Exception lors de la récupération du token', [
                'message' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    private function getRandomSubscriptionKey(): string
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
