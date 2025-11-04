<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Login Page</title>
    <style>
        .error {
            color: red;
        }
    </style>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="inc/jquery-3.7.1.js"></script>
    <script src="inc/jquery.validate.min.js"></script>
</head>
<?php
session_start();
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Validate credentials (example)
    if ($username === 'admin' && $password === 'admin123') {
        $_SESSION['admin'] = true;
        header('Location: dashboard.php');
        exit();
    } else {
        $error = "Invalid username or password.";
    }
}
?>

<body class="bg-secondary">
    <div class="container">
        <div class="row justify-content-center align-items-center vh-100">
            <div class="col-md-4 col-lg-5">
                <div class="card">
                    <div class="card-body">
                    <h1>Admin Login</h1>
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>                        <form action="login.php" method="POST" id="login">
                            <div class="mb-3">
                                <label for="username" class="form-label">Username</label>
                                <input type="text" class="form-control" id="username" name="username" placeholder="Enter your username">
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password">
                            </div>
                            <button type="submit" class="btn btn-success w-100 fs-3"><a class="text-light text-decoration-none" href="admin_dashbord.php">Login</a></button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function() {
            $("#login").validate({
                rules: {
                    username: {
                        required: true,
                        minlength: 3,
                        maxlength: 20,
                    },
                    password: {
                        required: true,
                        minlength: 6,
                        maxlength: 20,
                    }
                },
                messages: {
                    username: {
                        required: "Please enter your username",
                        minlength: "Your username must be at least 3 characters long",
                        maxlength: "Your username cannot exceed 20 characters",
                    },
                    password: {
                        required: "Please provide your password",
                        minlength: "Your password must be at least 6 characters long",
                        maxlength: "Your password cannot exceed 20 characters",
                    }
                }
            });
        });
    </script>

</body>

</html>