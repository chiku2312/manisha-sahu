<?php
ini_set("display_errors", 1);
ini_set("display_startup_errors", 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../lib/config.php';

$headers = [
    "Content-Type: application/json",
    "x-client-id: " . CASHFREE_CLIENT_ID,
    "x-client-secret: " . CASHFREE_CLIENT_SECRET,
    "x-api-version: 2023-03-01"
];

$payload = [
    "type" => "DIGILOCKER",
    "redirect_url" => "http://160.187.22.100/kyc.php",
    "reference_id" => "KYC_" . time()
];

$ch = curl_init("https://api.cashfree.com/verification/session");
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));

$response = curl_exec($ch);

if ($response === false) {
    die("Curl error: " . curl_error($ch));
}

curl_close($ch);

$data = json_decode($response, true);

if (!isset($data['redirect_url'])) {
    echo "<pre>";
    print_r($data);
    exit;
}

header("Location: " . $data['redirect_url']);
exit;
