<!DOCTYPE html>
<html lang="en">
<head>
<?php session_start(); include("../conn_db.php"); include('../head.php'); ?>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login | UniCanteen</title>

<style>

/* BACKGROUND */
.admin-login-body {
    min-height: 100vh;
    margin: 0;
    background: radial-gradient(circle at 30% 20%, #1e293b, #0f172a 70%);
    display: flex;
    flex-direction: column;
}

/* HEADER */
.admin-header {
    background: rgba(255,255,255,0.05);
    backdrop-filter: blur(8px);
}

.admin-logo-wrapper {
    background: rgba(255,255,255,0.08);
    padding: 6px 14px;
    border-radius: 12px;
    display: inline-flex;
    align-items: center;
}

.admin-logo-wrapper img {
    height: 55px;
}

.admin-badge {
    color: #22c55e;
    font-weight: 600;
    letter-spacing: 1px;
}

/* CENTER AREA */
.admin-main {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* LOGIN CARD */
.admin-login-card {
    width: 420px;
    background: white;
    padding: 40px;
    border-radius: 20px;
    box-shadow: 0 30px 60px rgba(0,0,0,0.35);
}

.admin-login-card h3 {
    font-weight: 600;
}

/* INPUTS */
.modern-input {
    border-radius: 12px;
    padding: 12px;
}

.modern-input:focus {
    border-color: #22c55e;
    box-shadow: 0 0 0 0.15rem rgba(34,197,94,0.25);
}

/* BUTTON */
.btn-admin {
    background: #ff7a18;
    color: white;
    border-radius: 999px;
    padding: 12px;
    font-weight: 600;
    transition: 0.2s ease;
}

.btn-admin:hover {
    background: #e86b12;
}

</style>
</head>

<body class="admin-login-body">

<!-- HEADER -->
<header class="admin-header">
    <div class="container d-flex justify-content-between align-items-center py-3">

        <a href="../index.php" class="admin-logo-wrapper text-decoration-none">
            <img src="../img/UniCanteen.png" alt="UniCanteen Logo">
        </a>

        <span class="admin-badge">ADMIN PANEL</span>

    </div>
</header>

<!-- CENTER -->
<main class="admin-main">

    <div class="admin-login-card">

        <h3 class="mb-4 text-center">
            <i class="bi bi-shield-lock me-2"></i>Administrator Access
        </h3>

        <form method="POST" action="check_admin_login.php">

            <div class="mb-3">
                <label class="form-label">Admin Username</label>
                <input type="text" class="form-control modern-input"
                       name="username" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <input type="password" class="form-control modern-input"
                       name="pwd" required>
            </div>

            <button class="btn btn-admin w-100" type="submit">
                Log In
            </button>

        </form>

    </div>

</main>

</body>
</html>