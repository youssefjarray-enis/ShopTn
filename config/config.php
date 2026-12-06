<?php
// Configuration générale — adapter selon votre environnement (XAMPP / WAMP / Laragon)
return [
    'db' => [
        'dsn'  => 'mysql:host=localhost;dbname=boutique;charset=utf8mb4',
        'user' => 'root',
        'pass' => '',
    ],
    'site_name' => 'ShopTN',
    'currency'  => 'DT',
    'mail_from' => 'no-reply@shoptn.local',
    'per_page'  => 8,
];
