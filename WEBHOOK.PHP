<?php
require 'vendor/autoload.php';

\FedaPay\FedaPay::setApiKey("sk_live_xek6-nlsdkm8loLJhjMllMFe");
\FedaPay\FedaPay::setEnvironment("sandbox");

// recevoir données FedaPay
$payload = file_get_contents("php://input");
$data = json_decode($payload, true);

if(!$data){
  http_response_code(400);
  exit;
}

$transactionId = $data["id"] ?? null;

if(!$transactionId){
  exit;
}

try {

  $transaction = \FedaPay\Transaction::retrieve($transactionId);

  if($transaction->status == "approved"){

    file_put_contents("paiements.txt",
      "PAIEMENT OK - ID: ".$transaction->id." - ".date("Y-m-d H:i:s")."\n",
      FILE_APPEND
    );

  }

} catch(Exception $e){
  file_put_contents("error.txt", $e->getMessage());
}