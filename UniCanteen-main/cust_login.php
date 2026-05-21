<!DOCTYPE html>
<html lang="en">
<head>
    <?php session_start(); include("conn_db.php"); include('head.php'); ?>
    <meta charset="UTF-8">
    <link href="css/login.css" rel="stylesheet">
    <title>Log in | UniCanteen</title>
</head>

<body class="login-body">

    <!-- TOP BAR (NOT FIXED) -->
    <header class="login-header">
        <div class="container d-flex justify-content-between align-items-center py-3">
            <a href="index.php">
                <img src="img/UniCanteen.png" width="120" alt="UniCanteen Logo">
            </a>
            <a href="index.php" class="back-home">
                <i class="bi bi-arrow-left me-1"></i> Back to Home
            </a>
        </div>
    </header>

    <!-- CENTERED LOGIN CARD -->
    <div class="login-center">
        <div class="login-card">

            <h3 class="mb-4 text-center">
                <i class="bi bi-door-open me-2"></i>Welcome Back
            </h3>

            <form method="POST" action="check_login.php">

                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" class="form-control modern-input" name="username" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" class="form-control modern-input" name="pwd" required>
                </div>

                <button class="btn btn-modern w-100 mb-3" type="submit">
                    Log In
                </button>

                <div class="login-links text-center">
                    <a href="cust_forgot_pwd.php">Forgot password?</a><br>
                    <a href="cust_regist.php">Create new account</a><br>
                    <a href="admin/admin_login.php" class="admin-link">
                        Admin Login
                    </a>
                </div>

            </form>
        </div>
    </div>
</body>
</html>