<?php
// Configuration des paramètres
$merchant = "WINNERR";
$apipassword = "55c071e2c1322dad47f29708981439f5";
$currency = "USD";
$returnUrl = "http://localhost:8080/confirmation.php";
$sessionEndpoint = "https://ap-gateway.mastercard.com/api/rest/version/59/merchant/$merchant/session";

// Fonction pour générer un ID de commande aléatoire
function genRandomID($min = 2000000, $max = 8000000) {
    return rand($min, $max);
}

// Fonction pour créer une session de paiement
function createPaymentSession($amount, $merchant, $apipassword, $currency, $returnUrl, $sessionEndpoint) {
    $orderid = genRandomID();
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $sessionEndpoint);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);    
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 2);

    $data = array(
        "apiOperation" => "CREATE_CHECKOUT_SESSION",
        "interaction" => array(
            "operation" => "PURCHASE",
            "returnUrl" => $returnUrl
        ),
        "order" => array(
            "id" => $orderid,
            "amount" => $amount,
            "currency" => $currency,
        )
    );

    $jsonData = json_encode($data);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);

    $headers = [
        'Content-Type: application/json',
        'Authorization: Basic ' . base64_encode("merchant.$merchant:$apipassword")
    ];
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

    $result = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $sessionId = "";
    $sessionVersion = "";
    $error = null;

    if (curl_errno($ch)) {
        $error = "CURL ERROR: " . curl_error($ch);
    } else {
        $responseData = json_decode($result);
        if ($responseData && isset($responseData->session)) {
            $sessionId = $responseData->session->id;
            $sessionVersion = $responseData->session->version;
        } else {
            $error = "Erreur lors de la création de la session de paiement";
        }
    }
    
    curl_close($ch);
    
    return array(
        'sessionId' => $sessionId,
        'sessionVersion' => $sessionVersion,
        'error' => $error,
        'orderId' => $orderid
    );
}

// Fonction pour valider le montant
function validateAmount($amount) {
    $amount = floatval($amount);
    return $amount >= 1 && $amount <= 10000;
}

// Fonction pour sécuriser les données d'entrée
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
?>
