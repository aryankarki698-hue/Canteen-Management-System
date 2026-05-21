<!DOCTYPE html>
<html lang="en">
<head>
    <?php include('../head.php'); ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="../css/main.css" rel="stylesheet">
    <title>About Us | UniCanteen</title>
</head>

<body class="admin-login-body d-flex flex-column min-vh-100">

    <!-- ADMIN HEADER -->
    <header class="admin-header fixed-top">
        <div class="container d-flex justify-content-between align-items-center py-3">
            <a href="admin_home.php">
                <img src="../img/UniCanteen.png" width="110" alt="UniCanteen Logo">
            </a>
            <span class="admin-badge">
                Admin Panel
            </span>
        </div>
    </header>

    <!-- MAIN CONTENT -->
    <main class="flex-grow-1 d-flex align-items-center justify-content-center">

        <div class="admin-login-card text-center">

            <h3 class="mb-3">About UniCanteen</h3>

            <p class="text-muted mb-2">Developed by</p>

            <h5 class="mb-1">Aryan Karki</h5>
            <h5 class="mb-4">Salin Shrestha</h5>

            <a href="admin_home.php" class="btn btn-admin w-100">
                Return To Dashboard
            </a>

        </div>

    </main>

    <?php include('admin_footer.php'); ?>

</body>
</html>