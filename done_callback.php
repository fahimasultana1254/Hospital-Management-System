<?php
require __DIR__ . '/includes/config.php';

// Ensure required GET parameters
if (!isset($_GET['paymentID'], $_GET['paynow'])) {
    echo "<h4 class='text-warning'>⚠ Invalid callback parameters.</h4>";
    exit;
}

$paymentID = $_GET['paymentID'];
$token     = $_GET['paynow'];

// Fetch bKash API credentials
$stmt = $pdo->prepare("SELECT * FROM api_credentials WHERE id = 1 LIMIT 1");
$stmt->execute();
$api = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$api) {
    echo "<h4 class='text-danger'>❌ bKash API credentials missing.</h4>";
    exit;
}

// Execute the payment
$ch = curl_init('https://tokenized.pay.bka.sh/v1.2.0-beta/tokenized/checkout/execute');
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type:application/json',
    'Authorization:' . $token,
    'X-APP-Key:' . $api['api_key']
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['paymentID' => $paymentID]));
$response = curl_exec($ch);
curl_close($ch);

$result = json_decode($response, true);

// Handle payment response
if (!empty($result['statusMessage']) && $result['statusMessage'] === 'Successful') {

    $txn         = $result['trxID'];
    $amount      = $result['amount'];
    $from_number = $result['customerMsisdn'];
    $invoice     = $result['merchantInvoiceNumber'];

    // Find the pending payment with patient_name
    $stmt = $pdo->prepare("SELECT status, patient_name FROM auto_payments WHERE invoice = ? LIMIT 1");
    $stmt->execute([$invoice]);
    $pending = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$pending) {
        echo "<h4 class='text-danger'>❌ No pending payment found for this invoice.</h4>";
        exit;
    }

    // Prevent duplicate transaction
    $stmt = $pdo->prepare("SELECT id FROM auto_payments WHERE txn_id = ?");
    $stmt->execute([$txn]);
    if ($stmt->rowCount() > 0) {
        echo "<h4 class='text-warning'>⚠ Duplicate transaction detected. Redirecting...</h4>";
        header("refresh:3;url=index.php");
        exit;
    }

    // Update pending payment status
    $stmt = $pdo->prepare("UPDATE auto_payments SET status = 'completed' WHERE invoice = ?");
    $stmt->execute([$invoice]);

    // Success notice and redirect
    echo "<h4 class='text-success'>✅ Payment Successful!</h4>";
    echo "<p>Patient: <strong>{$pending['patient_name']}</strong><br>";
    echo "Amount: <strong>BDT {$amount}</strong><br>";
    echo "Transaction ID: <strong>{$txn}</strong></p>";
    echo "<p>Redirecting to home page...</p>";
    header("refresh:5;url=index.php");
    exit;

} else {
    // Payment failed
    $statusMsg = !empty($result['statusMessage']) ? $result['statusMessage'] : 'Unknown error';

    // Update pending payment as failed if invoice exists
    if (!empty($invoice)) {
        $stmt = $pdo->prepare("UPDATE auto_payments SET status = 'failed' WHERE invoice = ?");
        $stmt->execute([$invoice]);
    }

    echo "<h4 class='text-danger'>❌ Payment Failed: $statusMsg</h4>";
    echo "<pre>" . htmlspecialchars(json_encode($result, JSON_PRETTY_PRINT)) . "</pre>";
    echo "<p>Redirecting to home page...</p>";
    header("refresh:5;url=index.php");
    exit;
}
?>
