<!DOCTYPE html>
<html lang="en">
<head>
    <?php session_start(); include("conn_db.php"); include('head.php'); ?>
    <meta charset="UTF-8">
    <link href="css/login.css" rel="stylesheet">
    <title>Forgot Password | UniCanteen</title>
</head>

<body class="login-body">

    <!-- SIMPLE HEADER (NOT FIXED) -->
    <header class="login-header">
        <div class="container d-flex justify-content-between align-items-center py-3">
            <a href="index.php">
                <img src="img/UniCanteen.png" width="120" alt="UniCanteen Logo">
            </a>
            <a href="cust_login.php" class="back-home">
                <i class="bi bi-arrow-left me-1"></i> Back to Login
            </a>
        </div>
    </header>

    <!-- CENTER SECTION -->
    <div class="login-center">

        <div class="login-card">

            <h3 class="mb-3 text-center">
                <i class="bi bi-key me-2"></i>Reset Your Password
            </h3>

            <p class="text-center text-muted mb-4">
                Enter your account details below to continue.
            </p>

            <form method="POST" action="cust_reset_pwd.php">

                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" class="form-control modern-input"
                           name="fp_username" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control modern-input"
                           name="fp_email" required>
                </div>

                <button class="btn btn-modern w-100 mb-3" type="submit">
                    Continue
                </button>

                <div class="text-center small">
                    Remember your password?
                    <a href="cust_login.php">Log in</a>
                </div>

            </form>

        </div>

    </div>
</body>
</html>