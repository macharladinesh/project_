<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!-- Bootstrap CSS for button styling -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .fixed-header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            background-color: #343a40; /* Adjust as needed */
            color: white;
            padding: 10px;
            display: flex;
            justify-content: space-between;
        }
        .fixed-header div {
            margin-right: 10px;
        }
        .fixed-header a {
            text-decoration: none;
        }
    </style>
</head>
<body>
    <?php
    session_start();

    if(!isset($_SESSION['login_status'])){
        echo "Login attempt is skipped, please login again";
        die;
    }

    if($_SESSION['login_status']==false){
        echo "UNAUTHORIZED ATTEMPT 401";
        die;
    }

    if($_SESSION['usertype']!='Customer'){
        echo "FORBIDDEN ACCESS 403";
        die;
    }
    ?>

    <!-- Fixed Header -->
    <div class="fixed-header">
        <div>Id: <?php echo $_SESSION['userid']; ?></div>
        <div>Name: <?php echo $_SESSION['username']; ?></div>
        <div>Type: <?php echo $_SESSION['usertype']; ?></div>
        <div class="ms-5">
            <a href="../shared/logout.php">
                <button class="btn btn-danger">Logout</button>
            </a>
        </div>
    </div>

    <!-- Rest of your content -->
    <div class="container mt-5">
        <!-- Your main content here -->
    </div>

    <!-- Bootstrap JS and other scripts -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
</body>
</html>
