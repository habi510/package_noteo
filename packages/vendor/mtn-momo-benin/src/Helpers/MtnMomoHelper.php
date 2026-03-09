<?php

namespace Vendor\MtnMomoBenin\Helpers;

class MtnMomoHelper
{
    /**
     * Générer un UUID v4.
     */
    public static function generateUuid(): string
    {
        return sprintf(
            '%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0x0fff) | 0x4000,
            mt_rand(0, 0x3fff) | 0x8000,
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff)
        );
    }

    /**
     * Valider le format d'un numéro béninois (229XXXXXXXX - 11 chiffres).
     */
    public static function isValidBeninNumber(string $phoneNumber): bool
    {
        return (bool) preg_match('/^229\d{8}$/', $phoneNumber);
    }

    /**
     * Formater un montant en XOF avec séparateur de milliers.
     */
    public static function formatAmount(float $amount, string $currency = 'XOF'): string
    {
        return number_format($amount, 0, ',', ' ') . ' ' . $currency;
    }

    /**
     * Nettoyer un numéro de téléphone (supprimer espaces et tirets).
     */
    public static function sanitizePhoneNumber(string $phoneNumber): string
    {
        return preg_replace('/[\s\-\+]/', '', $phoneNumber);
    }

    /**
     * Générer un token unique pour un lien de paiement.
     */
    public static function generatePaymentToken(): string
    {
        return hash('sha256', uniqid('mtn_', true) . random_bytes(16));
    }
}
