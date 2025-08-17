<?php
session_start();

require_once 'includes/config.php';
require_once 'functions.php';
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Both fields are required.';
    } else {
        // Use bind_result instead of get_result
        $stmt = $conn->prepare('SELECT id, password_hash FROM users WHERE username = ? LIMIT 1');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 1) {
            $stmt->bind_result($user_id, $password_hash);
            $stmt->fetch();

            if (password_verify($password, $password_hash)) {
                // ✅ Login success
                $_SESSION['user_id'] = $user_id;
                $_SESSION['username'] = $username;
                header('Location: index.php');
                exit;
            } else {
                $error = 'Invalid username or password.';
            }
        } else {
            $error = 'Invalid username or password.';
        }
        $stmt->close();
    }
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login • HMS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background:#f8f9fa; }
        .login-card { max-width:400px; }
    </style>
</head>
<body>
<div class="d-flex justify-content-center align-items-center vh-100">
    <div class="card p-4 shadow login-card">
        <h4 class="mb-3 text-center">HMS Login</h4>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="post" class="needs-validation" novalidate>
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input  name="username"
                        class="form-control"
                        required
                        value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
                <div class="invalid-feedback">Required.</div>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input  type="password"
                        name="password"
                        class="form-control"
                        required>
                <div class="invalid-feedback">Required.</div>
            </div>

            <button class="btn btn-primary w-100">Login</button>
        </form>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.querySelectorAll('.needs-validation').forEach(form=>{
    form.addEventListener('submit',e=>{
        if(!form.checkValidity()){e.preventDefault();e.stopPropagation();}
        form.classList.add('was-validated');
    },false);
});
</script>
</body>
</html>
