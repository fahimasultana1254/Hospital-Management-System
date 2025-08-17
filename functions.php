<?php
function sanitize($data) {
    return htmlspecialchars(trim($data));
}
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function require_login() {
    if (!is_logged_in()) {
        header("Location: login.php");
        exit;
    }
}

?>