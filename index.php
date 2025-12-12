<?php
$page = isset($_GET['page']) ? $_GET['page'] : 'login';
require 'Auth.php';

$auth = new Auth();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {

    if ($_POST['action'] === 'register') {
        $username = $_POST['username'];
        $email    = $_POST['email'];
        $password = $_POST['password'];

        $auth->register($username, $email, $password);

    } elseif ($_POST['action'] === 'login') {
        $usernameOrEmail = $_POST['username'];
        $password = $_POST['password'];

        $auth->login($usernameOrEmail, $password);
    }
}

?>
<!DOCTYPE html>
<html lang="en">
    <head>
    <title><?php echo ($page == 'register') ? "Register" : "Login"; ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/styles.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    </head>
    <style>
        .logo {
            text-align: center;
        }
            .logo img {
            height: 100px;
            width: auto;
            object-fit: contain;
            margin-top: -20px;
            margin-bottom: -15px;
        }
    </style>
<body class="page-bg <?php echo $page == 'register' ? 'bg-register' : 'bg-login'; ?>">
    <div class="index-container">
    <div class="index-card">
        <?php if ($page == 'register'): ?>
        <div class="logo"><img src="images/logo.png" alt=""></div>
        <h3 class="text-center">Register</h3>
        <form action="index.php?page=register" method="post">
            <input type="hidden" name="action" value="register">
            <div class="mb-3">
                <label>Username: </label>
                <input type="text" name="username" class="form-control" required maxlength = 20 autocomplete ="off"/>
            </div>
            <div class="mb-3">
                <label>Email: </label>
                <input type="email" name="email" class="form-control" required autocomplete ="off"/>
            </div>
            <div class="mb-3">
                <label>Password: </label>
                <input type="password" name="password" class="form-control" required autocomplete ="off"/>
            </div>
            <button class="btn btn-primary w-100" type="submit">Register</button>
        </form>
        
            <p class="text-center mt-3">
                Already have an account?
                <a href="index.php?page=login">Log in here</a>
            </p>
        <?php endif; ?>

        <?php if ($page == 'login'): ?>
        <div class="logo"><img src="images/logo.png" alt=""></div>
        <h3 class="text-center">Login</h3>
        <form action="index.php?page=login" method="post">
            <input type="hidden" name="action" value="login">
            <div class="mb-3">
                <label class="form-label">Email or Username</label>
                <input type="text" name="username" class="form-control" autocomplete ="off" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" autocomplete ="off" required>
            </div>
            <button class="btn btn-success w-100"type="submit">Login</button>
        </form>
            <p class="text-center mt-3">
                Don't have an account?
                <a href="index.php?page=register">Register here</a>
            </p>
            <p class="text-center mt-3">
                <a href="forgotpass.php">Forgot Password?</a>
            </p>
        <?php endif; ?>
    </div>
    </div>

</body>