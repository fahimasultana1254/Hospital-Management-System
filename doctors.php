<?php
$page_title = "Doctors";
include 'includes/config.php';
include 'functions.php';
include 'includes/header.php';

if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $conn->query("DELETE FROM doctors WHERE id=$id");
    header('Location: doctors.php');
    exit;
}

$doctors = $conn->query("SELECT * FROM doctors ORDER BY id DESC");
?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Doctors List</h2>
                <?php if (is_logged_in()): ?>
        <a href="doctor_form.php" class="btn btn-success">+ Add Doctor</a>
    <?php else: ?>
        <a href="login.php" class="btn btn-success">+ Add Doctor</a>
    <?php endif; ?>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Specialty</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th style="width: 130px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($d = $doctors->fetch_assoc()): ?>
                <tr>
                    <td><?= $d['id'] ?></td>
                    <td><?= sanitize($d['name']) ?></td>
                    <td><?= sanitize($d['specialty']) ?></td>
                    <td><?= sanitize($d['phone']) ?></td>
                    <td><?= sanitize($d['email']) ?></td>
<td>
    <?php if (is_logged_in()): ?>
                        <a href="doctor_form.php?id=<?= $d['id'] ?>" class="btn btn-sm btn-primary">Edit</a>
                        <a href="?delete=<?= $d['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete doctor?')">Delete</a>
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
