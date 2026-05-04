<?php

namespace OrcusPay\Laravel\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static array createCheckoutSession(array $payload)
 * @method static array retrieveCheckoutSession(string $sessionId)
 * @method static array listPayments(array $query = [])
 * @method static array getPayment(string $id)
 * @method static array listPaymentLinks(array $query = [])
 * @method static array createPaymentLink(array $payload)
 * @method static array getPaymentLink(string $id)
 */
final class OrcusPay extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'orcuspay';
    }
}
