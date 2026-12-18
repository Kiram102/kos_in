<?php
return [
'merchant_id' => env('MERCHANT_ID'),
'client_key' => env('CLIENT_KEY'),
'server_key' => env('SERVER_KEY'),
'is_production' => env('IS_PRODUCTION', false),
'is_3ds' => env('MIDTRANS_IS_3DS', true)
];