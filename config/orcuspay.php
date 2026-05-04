<?php

return [
    'access_key' => env('ORCUSPAY_ACCESS_KEY'),
    'secret_key' => env('ORCUSPAY_SECRET_KEY'),
    'api_url' => env('ORCUSPAY_API_URL', 'https://brain.orcuspay.com/api'),
    'timeout' => (int) env('ORCUSPAY_TIMEOUT', 30),
];
