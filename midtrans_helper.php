
<?php
// Native PHP implementation for Midtrans functions

function createSnapToken($params, $server_key) {
    $url = 'https://app.sandbox.midtrans.com/snap/v1/transactions';
    
    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($params),
        CURLOPT_HTTPHEADER => [
            'Accept: application/json',
            'Content-Type: application/json',
            'Authorization: Basic ' . base64_encode($server_key . ':')
        ],
    ]);
    
    $response = curl_exec($curl);
    $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    $error = curl_error($curl);
    curl_close($curl);
    
    if ($error) {
        throw new Exception('cURL Error: ' . $error);
    }
    
    if ($httpCode !== 201) {
        throw new Exception('HTTP Error: ' . $httpCode . ' - ' . $response);
    }
    
    $result = json_decode($response, true);
    if (!$result || !isset($result['token'])) {
        throw new Exception('Invalid response from Midtrans');
    }
    
    return $result['token'];
}

function getTransactionStatus($order_id, $server_key) {
    $url = 'https://api.sandbox.midtrans.com/v2/' . $order_id . '/status';
    
    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_HTTPHEADER => [
            'Accept: application/json',
            'Content-Type: application/json',
            'Authorization: Basic ' . base64_encode($server_key . ':')
        ],
    ]);
    
    $response = curl_exec($curl);
    $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    $error = curl_error($curl);
    curl_close($curl);
    
    error_log("Transaction status check - Order: $order_id, HTTP Code: $httpCode, Response: $response");
    
    if ($error) {
        throw new Exception('cURL Error: ' . $error);
    }
    
    if ($httpCode !== 200) {
        throw new Exception('HTTP Error: ' . $httpCode . ' - Response: ' . $response);
    }
    
    return json_decode($response, true);
}

function cancelTransaction($order_id, $server_key) {
    $url = 'https://api.sandbox.midtrans.com/v2/' . $order_id . '/cancel';
    
    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => [
            'Accept: application/json',
            'Content-Type: application/json',
            'Authorization: Basic ' . base64_encode($server_key . ':')
        ],
    ]);
    
    $response = curl_exec($curl);
    $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    $error = curl_error($curl);
    curl_close($curl);
    
    if ($error) {
        throw new Exception('cURL Error: ' . $error);
    }
    
    return json_decode($response, true);
}
?>
