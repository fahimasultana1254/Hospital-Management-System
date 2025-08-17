<?php
$page_title = "Payment History";
include 'includes/config.php';
include 'functions.php';
include 'includes/header.php';

// Handle deletion
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $conn->query("DELETE FROM auto_payments WHERE id=$id");
    header('Location: payment_history.php');
    exit;
}

// Fetch payment history
$payments = $conn->query("SELECT * FROM auto_payments ORDER BY created_at DESC");
?>

<div class="container py-5">

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Invoice</th>
                    <th>Patient Name</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Created At</th>
                    <th style="width: 130px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($p = $payments->fetch_assoc()): ?>
                <tr>
                    <td><?= $p['id'] ?></td>
                    <td><?= sanitize($p['invoice']) ?></td>
                    <td><?= sanitize($p['patient_name']) ?></td>
                    <td><?= number_format($p['amount'], 2) ?></td>
                    <td>
                        <?php if($p['status'] == 'completed'): ?>
                            <span class="badge bg-success"><?= $p['status'] ?></span>
                        <?php elseif($p['status'] == 'pending'): ?>
                            <span class="badge bg-warning"><?= $p['status'] ?></span>
                        <?php else: ?>
                            <span class="badge bg-danger"><?= $p['status'] ?></span>
                        <?php endif; ?>
                    </td>
                    <td><?= $p['created_at'] ?></td>
                    <td>                       
                        <?php if (is_logged_in()): ?>
                            <a href="?delete=<?= $p['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this payment?')">Delete</a>
                        <?php else: ?>
                            <span class="text-muted">Login required</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
