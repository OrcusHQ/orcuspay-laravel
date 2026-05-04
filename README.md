# Orcuspay Laravel SDK

```bash
composer require orcushq/orcuspay-laravel
php artisan vendor:publish --tag=orcuspay-config
```

```env
ORCUSPAY_ACCESS_KEY=
ORCUSPAY_SECRET_KEY=
ORCUSPAY_API_URL=https://brain.orcuspay.com/api
```

```php
use OrcusPay\Laravel\Facades\OrcusPay;

$session = OrcusPay::createCheckoutSession([
    'customer' => ['name' => 'Test', 'email' => 'test@example.com', 'phone' => '01700000000'],
    'success_url' => route('checkout.success'),
    'cancel_url' => route('checkout.cancel'),
    'line_items' => [[
        'quantity' => 1,
        'price_data' => [
            'unit_amount' => 10000,
            'product_data' => ['name' => 'Demo product'],
        ],
    ]],
]);

return redirect()->away($session['url']);
```
