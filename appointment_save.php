<?php
include 'includes/config.php';
include 'functions.php';

$id = (int) $_POST['id'];
$patient_id = (int) $_POST['patient_id'];
$doctor_id = (int) $_POST['doctor_id'];
$appointment_date = $conn->real_escape_string($_POST['appointment_date']);
$notes = $conn->real_escape_string(sanitize($_POST['notes']));

if ($id) {
    $conn->query("UPDATE appointments SET patient_id=$patient_id, doctor_id=$doctor_id, appointment_date='$appointment_date', notes='$notes' WHERE id=$id");
} else {
    $conn->query("INSERT INTO appointments (patient_id, doctor_id, appointment_date, notes) VALUES ($patient_id, $doctor_id, '$appointment_date', '$notes')");
}
header('Location: appointments.php');
exit;
?>