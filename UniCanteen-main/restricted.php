<!DOCTYPE html>
<html lang="en">
<head>
    <?php session_start(); include("conn_db.php"); include('head.php'); ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="css/main.css" rel="stylesheet">
    <title>Restricted Access | UniCanteen</title>
</head>

<body class="d-flex flex-column min-vh-100">

    <!-- HEADER -->
    <header class="navbar navbar-expand-md navbar-light fixed-top bg-light shadow-sm">
        <div class="container-fluid mx-4">
            <a href="index.php">
                <img src="img/UniCanteen.png" width="120" class="me-2" alt="UniCanteen Logo">
            </a>
        </div>
    </header>

    <!-- MAIN CONTENT -->
    <main class="flex-grow-1 d-flex align-items-center justify-content-center text-center">

        <div class="restricted-card">

            <i class="bi bi-exclamation-octagon-fill text-danger display-1 mb-4"></i>

            <h2 class="mb-3">Restricted Access</h2>

            <p class="text-muted mb-4">
                You don't have permission to access this page.
            </p>

            <a href="index.php" class="btn btn-modern px-5">
                Return to Home
            </a>

        </div>

    </main>

    <?php include('footer.php'); ?>

</body>
</html>