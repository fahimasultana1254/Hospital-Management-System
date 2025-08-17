<?php
session_start();
include 'includes/config.php';
include 'functions.php';

$id      = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$name    = sanitize($_POST['name'] ?? '');
$gender  = $_POST['gender'] ?? '';
$age     = isset($_POST['age']) ? (int) $_POST['age'] : 0;
$address = sanitize($_POST['address'] ?? '');
$phone   = sanitize($_POST['phone'] ?? '');

// Basic Validation
$errors = [];

if ($name === '')     $errors[] = "Name is required.";
if ($gender === '')   $errors[] = "Gender is required.";
if ($age <= 0)        $errors[] = "Age must be greater than 0.";

// If errors found, return to form
if (!empty($errors)) {
    $_SESSION['form_errors'] = $errors;
    $_SESSION['old_inputs'] = $_POST;
    header("Location: patient_form.php" . ($id ? "?id=$id" : ""));
    exit;
}

// Escape values before query
$name    = $conn->real_escape_string($name);
$gender  = $conn->real_escape_string($gender);
$address = $conn->real_escape_string($address);
$phone   = $conn->real_escape_string($phone);

// Save data
if ($id) {
    $conn->query("UPDATE patients SET name='$name', gender='$gender', age=$age, address='$address', phone='$phone' WHERE id=$id");
} else {
    $conn->query("INSERT INTO patients (name, gender, age, address, phone) VALUES ('$name','$gender',$age,'$address','$phone')");
}

$_SESSION['success'] = $id ? 'Patient updated successfully.' : 'Patient added successfully.';
header('Location: patients.php');
exit;
?>
