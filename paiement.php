<?php
require 'vendor/autoload.php';

\FedaPay\FedaPay::setApiKey("sk_live_xek6-nlsdkm8loLJhjMllMFe");
\FedaPay\FedaPay::setEnvironment("sandbox");

$transaction = \FedaPay\Transaction::create([
    "amount" => 5000,
    "currency" => ["iso" => "XOF"],
    "description" => "Inscription formation",
    "callback_url" => "https://jurospetroe@gmail.com/webhook.php",
    "return_url" => "https://jurospetroe@gmail.com/index.php?success=1"
]);

header("Location: " . $transaction->generateToken());
exit;