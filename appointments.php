<?php
$page_title = "Appointments";
include 'includes/config.php';
include 'functions.php';
include 'includes/header.php';

// Handle deletion
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $conn->query("DELETE FROM appointments WHERE id=$id");
    header('Location: appointments.php');
    exit;
}

// Fetch appointments with joins
$query = "SELECT a.id, p.name AS patient, d.name AS doctor, a.appointment_date, a.notes
          FROM appointments a
          JOIN patients p ON p.id = a.patient_id
          JOIN doctors d ON d.id = a.doctor_id
          ORDER BY a.appointment_date DESC";
$appointments = $conn->query($query);
?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Appointments</h2>
        <?php if (is_logged_in()): ?>
        <a href="appointment_form.php" class="btn btn-success">+ Schedule Appointment</a>
    <?php else: ?>
        <a href="login.php" class="btn btn-success">+ Schedule Appointment</a>
    <?php endif; ?>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Patient</th>
                    <th>Doctor</th>
                    <th>Date & Time</th>
                    <th>Notes</th>
                    <th style="width: 130px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($a = $appointments->fetch_assoc()): ?>
                <tr>
                    <td><?= $a['id'] ?></td>
                    <td><?= sanitize($a['patient']) ?></td>
                    <td><?= sanitize($a['doctor']) ?></td>
                    <td><?= date('Y-m-d H:i', strtotime($a['appointment_date'])) ?></td>
                    <td><?= sanitize($a['notes']) ?></td>
<td>
    <?php if (is_logged_in()): ?>
                        <a href="appointment_form.php?id=<?= $a['id'] ?>" class="btn btn-sm btn-primary">Edit</a>
                        <a href="?delete=<?= $a['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete appointment?')">Delete</a>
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
