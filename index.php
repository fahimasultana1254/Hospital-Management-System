<?php
$page_title = "Dashboard";
include 'includes/config.php';
include 'includes/header.php';
?>
<div class="bg-primary text-white text-center py-2 mb-1">
    <div class="container">
        <h1 class="display-4">Welcome to HMS Dashboard</h1>
    </div>
</div>
<div class="container mb-1">
    <div class="row align-items-center">
        <div class="col-md-6 mb-4 mb-md-0">
            <img src="assets/img/hospital.jpg" alt="Hospital Image" class="img-fluid rounded shadow">
        </div>
        <div class="col-md-6">
            <h2>Hospital Overview</h2>
            <p>
                This Hospital Management System (HMS) helps you efficiently manage patient records, doctor profiles,
                and appointments from a centralized dashboard.
            </p>
        </div>
    </div>
</div>

<!-- Card Grid Section -->
<div class="container pb-5">
    <div class="row g-4">
        <div class="col-12 col-md-6 col-lg-3">
            <a href="patients.php" class="card text-decoration-none h-100 shadow-sm">
                <div class="card-body">
                    <h2 class="card-title">Patients</h2>
                    <p class="card-text">Manage patient records</p>
                </div>
            </a>
        </div>
        <div class="col-12 col-md-6 col-lg-3">
            <a href="doctors.php" class="card text-decoration-none h-100 shadow-sm">
                <div class="card-body">
                    <h2 class="card-title">Doctors</h2>
                    <p class="card-text">Manage doctor profiles</p>
                </div>
            </a>
        </div>
        <div class="col-12 col-md-6 col-lg-3">
            <a href="appointments.php" class="card text-decoration-none h-100 shadow-sm">
                <div class="card-body">
                    <h2 class="card-title">Appointments</h2>
                    <p class="card-text">Schedule and view appointments</p>
                </div>
            </a>
        </div>
        <div class="col-12 col-md-6 col-lg-3">
            <a href="payment.php" class="card text-decoration-none h-100 shadow-sm">
                <div class="card-body">
                    <h2 class="card-title">Payment</h2>
                    <p class="card-text">Auto Pay By bKash</p>
                </div>
            </a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
