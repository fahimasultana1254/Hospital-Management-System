<?php
session_start();

include 'includes/config.php';
include 'functions.php';

$id        = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$name      = sanitize($_POST['name'] ?? '');
$specialty = sanitize($_POST['specialty'] ?? '');
$phone     = sanitize($_POST['phone'] ?? '');
$email     = sanitize($_POST['email'] ?? '');
$errors = [];

if ($name === '')      $errors[] = 'Name is required.';
if ($specialty === '') $errors[] = 'Specialty is required.';

if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Invalid email address.';
}
if ($errors) {
    $_SESSION['form_errors']  = $errors;
    $_SESSION['old_inputs']   = $_POST;
    header('Location: doctor_form.php' . ($id ? "?id=$id" : ''));
    exit;
}
$stmt = $id
    ? $conn->prepare(
        "UPDATE doctors
            SET name = ?, specialty = ?, phone = ?, email = ?
          WHERE id = ?"
      )
    : $conn->prepare(
        "INSERT INTO doctors (name, specialty, phone, email)
              VALUES (?, ?, ?, ?)"
      );

if ($id) {
    $stmt->bind_param('ssssi', $name, $specialty, $phone, $email, $id);
} else {
    $stmt->bind_param('ssss',  $name, $specialty, $phone, $email);
}

$stmt->execute();
$stmt->close();
$_SESSION['success'] = $id ? 'Doctor updated.' : 'Doctor added.';
header('Location: doctors.php');
exit;
?>
