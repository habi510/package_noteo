<?php

namespace Vendor\MtnMomoBenin\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static string getAccessToken()
 * @method static array  requestToPay(string $phoneNumber, float $amount, string $referenceId, string $payerMessage = '', string $payeeNote = '')
 * @method static array  getTransactionStatus(string $referenceId)
 *
 * @see \Vendor\MtnMomoBenin\Services\MtnMomoService
 */
class MtnMomo extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'mtn-momo';
    }
}
