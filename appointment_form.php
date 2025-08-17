<?php
include 'includes/config.php';
include 'functions.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$appointment = [
    'patient_id' => '',
    'doctor_id' => '',
    'appointment_date' => date('Y-m-d\TH:i'),
    'notes' => ''
];

if ($id) {
    $res = $conn->query("SELECT * FROM appointments WHERE id=$id LIMIT 1");
    $appointment = $res->fetch_assoc();
}

$patients = $conn->query("SELECT id, name FROM patients ORDER BY name");
$doctors = $conn->query("SELECT id, name FROM doctors ORDER BY name");

$page_title = $id ? "Edit Appointment" : "Schedule Appointment";
include 'includes/header.php';
?>

<div class="container py-5">
    <h2 class="mb-4"><?= $page_title ?></h2>

    <form action="appointment_save.php" method="post" class="row g-3 needs-validation" novalidate>
        <input type="hidden" name="id" value="<?= $id ?>">

        <div class="col-md-6">
            <label for="patient_id" class="form-label">Patient <span class="text-danger">*</span></label>
            <select name="patient_id" id="patient_id" class="form-select" required>
                <option value="">-- Select Patient --</option>
                <?php while($p = $patients->fetch_assoc()): ?>
                    <option value="<?= $p['id'] ?>" <?= $appointment['patient_id'] == $p['id'] ? 'selected' : '' ?>>
                        <?= sanitize($p['name']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="col-md-6">
            <label for="doctor_id" class="form-label">Doctor <span class="text-danger">*</span></label>
            <select name="doctor_id" id="doctor_id" class="form-select" required>
                <option value="">-- Select Doctor --</option>
                <?php while($d = $doctors->fetch_assoc()): ?>
                    <option value="<?= $d['id'] ?>" <?= $appointment['doctor_id'] == $d['id'] ? 'selected' : '' ?>>
                        <?= sanitize($d['name']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="col-md-6">
            <label for="appointment_date" class="form-label">Date & Time <span class="text-danger">*</span></label>
            <input type="datetime-local" name="appointment_date" id="appointment_date" class="form-control"
                value="<?= date('Y-m-d\TH:i', strtotime($appointment['appointment_date'])) ?>" required>
        </div>

        <div class="col-12">
            <label for="notes" class="form-label">Notes</label>
            <textarea name="notes" id="notes" class="form-control" rows="3"><?= sanitize($appointment['notes']) ?></textarea>
        </div>

        <div class="col-12">
            <button type="submit" class="btn btn-primary">Save Appointment</button>
            <a href="appointments.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
