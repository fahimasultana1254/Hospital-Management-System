<?php
include 'includes/config.php';
include 'functions.php';
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$doctor = [
    'name' => '',
    'specialty' => '',
    'phone' => '',
    'email' => ''
];
if ($id) {
    $res = $conn->query("SELECT * FROM doctors WHERE id=$id LIMIT 1");
    $doctor = $res->fetch_assoc();
}
?>

<?php
$page_title = $id ? "Edit Doctor" : "Add Doctor";
include 'includes/header.php';
?>

<div class="container py-5">
    <h2 class="mb-4"><?= $page_title ?></h2>
    <form action="doctor_save.php" method="post" class="row g-3 needs-validation" novalidate>
        <input type="hidden" name="id" value="<?= $id ?>">

        <div class="col-md-6">
            <label for="name" class="form-label">Name<span class="text-danger">*</span></label>
            <input type="text" name="name" id="name" class="form-control" value="<?= sanitize($doctor['name']) ?>" required>
        </div>

        <div class="col-md-6">
            <label for="specialty" class="form-label">Specialty<span class="text-danger">*</span></label>
            <input type="text" name="specialty" id="specialty" class="form-control" value="<?= sanitize($doctor['specialty']) ?>" required>
        </div>

        <div class="col-md-6">
            <label for="phone" class="form-label">Phone</label>
            <input type="text" name="phone" id="phone" class="form-control" value="<?= sanitize($doctor['phone']) ?>">
        </div>

        <div class="col-md-6">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" id="email" class="form-control" value="<?= sanitize($doctor['email']) ?>">
        </div>

        <div class="col-12">
            <button type="submit" class="btn btn-primary">Save Doctor</button>
            <a href="doctors.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
