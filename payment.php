<?php
$page_title = "Patients";
include 'includes/config.php';
include 'functions.php';
include 'includes/header.php';
require 'callback_payment.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patient_name = trim($_POST['patient_name'] ?? '');
    $amount       = floatval($_POST['amount'] ?? 0);

    if ($patient_name === '' || $amount <= 0) {
        $error = "❌ Please enter a valid patient name and amount.";
    } else {
        $payment = new Payment();
        $redirectUrl = $payment->startDeposit($amount, $patient_name);

        if ($redirectUrl) {
            header("Location: $redirectUrl");
            exit;
        } else {
            $error = "❌ Payment initialization failed!";
        }
    }
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Payment Page</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">Make a Payment</h2>

    <?php if (!empty($error)) : ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" novalidate>
        <div class="mb-3">
            <label for="patient_name" class="form-label">Patient Name</label>
            <input type="text" name="patient_name" id="patient_name" 
                   class="form-control" placeholder="Enter patient full name" required>
        </div>

        <div class="mb-3">
            <label for="amount" class="form-label">Amount (BDT)</label>
            <input type="number" name="amount" id="amount" class="form-control" 
                   min="1" step="0.01" placeholder="Enter amount" required>
        </div>

        <button type="submit" class="btn btn-danger w-100">Pay Now</button>
    </form>
</div>
</body>
</html>
