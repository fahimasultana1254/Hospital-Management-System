<?php
class Payment {
    private $pdo;
    private $site_url;

    public function __construct() {
        require __DIR__ . '/includes/config.php';
        $this->pdo = $pdo;
        $this->site_url = $site_url;
    }

    // Fetch bKash API credentials
    private function getApiCredentials() {
        $stmt = $this->pdo->prepare("SELECT * FROM api_credentials WHERE id = 1 LIMIT 1");
        $stmt->execute();
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$data) {
            error_log("❌ API credentials not found.");
            return false;
        }
        return [
            'username'   => $data['username'],
            'password'   => $data['password'],
            'api_key'    => $data['api_key'],
            'secret_key' => $data['secret_key']
        ];
    }

    // Start a deposit
    public function startDeposit($amount, $patient_name = '') {
        $api = $this->getApiCredentials();
        if (!$api) return false;

        $tokenData = $this->grantToken($api);
        if (empty($tokenData['statusCode']) || $tokenData['statusCode'] !== '0000') {
            error_log("❌ Token generation failed: " . json_encode($tokenData));
            return false;
        }

        $token = $tokenData['id_token'];
        $invoice = 'INV-' . time(); // unique invoice

        $this->saveTempPayment($invoice, $patient_name, $amount);

        $paymentResponse = $this->createPayment($amount, $api, $token, $invoice);

        if (!empty($paymentResponse['paymentID']) && !empty($paymentResponse['bkashURL'])) {
            $paymentID = urlencode($paymentResponse['paymentID']);
            return $paymentResponse['bkashURL'] . "&paymentID=$paymentID&paynow=" . urlencode($token);
        } else {
            error_log("❌ Payment creation failed: " . json_encode($paymentResponse));
            return false;
        }
    }

    // Get bKash token
    private function grantToken($api) {
        $postData = [
            'app_key'    => $api['api_key'],
            'app_secret' => $api['secret_key']
        ];

        $ch = curl_init('https://tokenized.pay.bka.sh/v1.2.0-beta/tokenized/checkout/token/grant');
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type:application/json',
            'username:' . $api['username'],
            'password:' . $api['password']
        ]);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($postData));
        $response = curl_exec($ch);
        curl_close($ch);

        return json_decode($response, true);
    }

    // Create bKash payment
    private function createPayment($amount, $api, $token, $invoice) {
        $callbackURL = $this->site_url . '/done_callback.php?paynow=' . urlencode($token);

        $body = [
            'mode'                  => '0011',
            'amount'                => number_format((float)$amount, 2, '.', ''),
            'currency'              => 'BDT',
            'intent'                => 'sale',
            'payerReference'        => '0',
            'merchantInvoiceNumber' => $invoice,
            'callbackURL'           => $callbackURL
        ];

        $ch = curl_init('https://tokenized.pay.bka.sh/v1.2.0-beta/tokenized/checkout/create');
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type:application/json',
            'Authorization:' . $token,
            'X-APP-Key:' . $api['api_key']
        ]);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
        $response = curl_exec($ch);
        curl_close($ch);

        return json_decode($response, true);
    }

private function saveTempPayment($invoice, $patient_name, $amount) {
    $stmt = $this->pdo->prepare("
        INSERT INTO auto_payments (invoice, patient_name, amount, status, created_at) 
        VALUES (?, ?, ?, 'pending', NOW())
    ");
    $stmt->execute([$invoice, $patient_name, $amount]);
}
}
?>
