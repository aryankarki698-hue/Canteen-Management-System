<!DOCTYPE html>
<html lang="en">
<head>
    <?php session_start(); include("conn_db.php"); include('head.php'); ?>
    <meta charset="UTF-8">
    <link href="css/login.css" rel="stylesheet">
    <title>Create Account | UniCanteen</title>
</head>

<body class="login-body">

    <!-- SIMPLE HEADER (NOT FIXED) -->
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

    <!-- CENTER SECTION -->
    <div class="login-center">

        <div class="signup-card">

            <h3 class="mb-4 text-center">
                <i class="bi bi-person-plus me-2"></i>Create Your Account
            </h3>

            <form method="POST" action="add_cust.php">

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" class="form-control modern-input" name="username"
                               minlength="5" maxlength="45" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">E-mail</label>
                        <input type="email" class="form-control modern-input" name="email" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" class="form-control modern-input" name="pwd"
                               minlength="8" maxlength="45" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Confirm Password</label>
                        <input type="password" class="form-control modern-input" name="cfpwd"
                               minlength="8" maxlength="45" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">First Name</label>
                        <input type="text" class="form-control modern-input" name="firstname" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Last Name</label>
                        <input type="text" class="form-control modern-input" name="lastname" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Gender</label>
                        <select class="form-select modern-input" name="gender">
                            <option value="-">---</option>
                            <option value="M">Male</option>
                            <option value="F">Female</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Your Role</label>
                        <select class="form-select modern-input" name="type">
                            <option value="-">---</option>
                            <option value="STD">Student</option>
                            <option value="STF">Faculty Staff</option>
                            <option value="GUE">Visitor</option>
                            <option value="OTH">Other</option>
                        </select>
                    </div>
                </div>

                <div class="form-check mb-3">
                    <input type="checkbox" class="form-check-input" id="tandc" name="tandc" required>
                    <label class="form-check-label small" for="tandc">
                        I agree to the terms and privacy policy
                    </label>
                </div>

                <button class="btn btn-modern w-100 mb-3" type="submit">
                    Create Account
                </button>

                <div class="text-center small">
                    Already have an account?
                    <a href="cust_login.php">Log in</a>
                </div>

            </form>

        </div>

    </div>
</body>
</html>