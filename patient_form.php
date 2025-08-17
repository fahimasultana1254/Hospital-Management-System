<?php
include 'includes/config.php';
include 'functions.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$patient = [
    'name' => '',
    'gender' => 'Male',
    'age' => '',
    'address' => '',
    'phone' => ''
];

if ($id) {
    $res = $conn->query("SELECT * FROM patients WHERE id=$id LIMIT 1");
    $patient = $res->fetch_assoc();
}

$page_title = $id ? "Edit Patient" : "Add Patient";
include 'includes/header.php';
?>

<div class="container py-5">
    <h2 class="mb-4"><?= $page_title ?></h2>

    <form action="patient_save.php" method="post" class="row g-3 needs-validation" novalidate>
        <input type="hidden" name="id" value="<?= $id ?>">

        <div class="col-md-6">
            <label for="name" class="form-label">Name<span class="text-danger">*</span></label>
            <input type="text" name="name" id="name" class="form-control" value="<?= sanitize($patient['name']) ?>" required>
        </div>

        <div class="col-md-6">
            <label for="gender" class="form-label">Gender<span class="text-danger">*</span></label>
            <select name="gender" id="gender" class="form-select" required>
                <?php foreach(['Male', 'Female', 'Other'] as $g): ?>
                    <option value="<?= $g ?>" <?= $patient['gender'] === $g ? 'selected' : '' ?>><?= $g ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-md-6">
            <label for="age" class="form-label">Age<span class="text-danger">*</span></label>
            <input type="number" name="age" id="age" class="form-control" value="<?= $patient['age'] ?>" required>
        </div>

        <div class="col-md-6">
            <label for="phone" class="form-label">Phone</label>
            <input type="text" name="phone" id="phone" class="form-control" value="<?= sanitize($patient['phone']) ?>">
        </div>

        <div class="col-12">
            <label for="address" class="form-label">Address</label>
            <input type="text" name="address" id="address" class="form-control" value="<?= sanitize($patient['address']) ?>">
        </div>

        <div class="col-12">
            <button type="submit" class="btn btn-primary">Save Patient</button>
            <a href="patients.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
