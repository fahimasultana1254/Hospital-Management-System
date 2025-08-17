<?php
$page_title = "Patients";
include 'includes/config.php';
include 'functions.php';
include 'includes/header.php';

// Handle deletion
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $conn->query("DELETE FROM patients WHERE id=$id");
    header('Location: patients.php');
    exit;
}

$patients = $conn->query("SELECT * FROM patients ORDER BY id DESC");
?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Patient List</h2>
        <?php if (is_logged_in()): ?>
        <a href="patient_form.php" class="btn btn-success">+ Add Patient</a>
    <?php else: ?>
        <a href="login.php" class="btn btn-success">+ Add Patient</a>
    <?php endif; ?>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Gender</th>
                    <th>Age</th>
                    <th>Phone</th>
                    <th style="width: 130px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($p = $patients->fetch_assoc()): ?>
                <tr>
                    <td><?= $p['id'] ?></td>
                    <td><?= sanitize($p['name']) ?></td>
                    <td><?= $p['gender'] ?></td>
                    <td><?= $p['age'] ?></td>
                    <td><?= sanitize($p['phone']) ?></td>
<td>
    <?php if (is_logged_in()): ?>
        <a href="patient_form.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-primary">Edit</a>
        <a href="?delete=<?= $p['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete patient?')">Delete</a>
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
