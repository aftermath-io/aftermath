<?php

return [
    'operator' => env('LEGAL_OPERATOR'),
    'representative' => env('LEGAL_REPRESENTATIVE'),
    'street' => env('LEGAL_STREET'),
    'postal_code' => env('LEGAL_POSTAL_CODE'),
    'city' => env('LEGAL_CITY'),
    'country' => env('LEGAL_COUNTRY', 'Deutschland'),
    'email' => env('LEGAL_EMAIL'),
    'phone' => env('LEGAL_PHONE'),
    'register_court' => env('LEGAL_REGISTER_COURT'),
    'register_number' => env('LEGAL_REGISTER_NUMBER'),
    'vat_id' => env('LEGAL_VAT_ID'),
];
