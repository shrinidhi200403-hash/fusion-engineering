<?php
session_start();

require_once __DIR__ . '/../config/db.php';

if (isset($_SESSION['admin_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!hash_equals(
        $_SESSION['csrf_token'],
        $_POST['csrf_token'] ?? ''
    )) {
        $error = "Invalid request. Please try again.";

    } elseif ($username === '' || $password === '') {
        $error = "Please enter username and password.";

    } else {

        $stmt = $pdo->prepare(
            "SELECT id, username, password_hash
             FROM admins WHERE username = ? LIMIT 1"
        );

        $stmt->execute([$username]);
        $admin = $stmt->fetch();

        if ($admin && password_verify(
            $password, $admin['password_hash']
        )) {
            session_regenerate_id(true);

            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];

            header("Location: dashboard.php");
            exit;

        } else {
            $error = "Invalid username or password.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Admin Login | Fusion Engineering</title>

    <link rel="stylesheet"
          href="../assets/css/admin.css">
</head>

<body class="login-page">

    <div class="login-container">

        <div class="admin-brand">
            <img src="../assets/images/logo.png"
                 alt="Fusion Engineering">

            <h1>FUSION ENGINEERING</h1>
            <p>Administration Portal</p>
        </div>

        <div class="login-card">

            <h2>Admin Login</h2>
            <p class="subtitle">
                Sign in to manage your website
            </p>

            <?php if ($error): ?>
                <div class="error-message">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST">

                <input type="hidden"
                       name="csrf_token"
                       value="<?= htmlspecialchars(
                           $_SESSION['csrf_token']
                       ) ?>">

                <label for="username">Username</label>

                <input type="text"
                       id="username"
                       name="username"
                       placeholder="Enter username"
                       autocomplete="username"
                       required>

                <label for="password">Password</label>

                <input type="password"
                       id="password"
                       name="password"
                       placeholder="Enter password"
                       autocomplete="current-password"
                       required>

                <button type="submit">
                    Sign In
                </button>

            </form>

            <p class="security-note">
                Authorized personnel only
            </p>

        </div>

        <p class="admin-footer">
            Fusion Engineering | Administration System
        </p>

    </div>

</body>
</html>