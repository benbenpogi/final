<?php
require 'Auth.php';
$auth = new Auth();

$step = $_POST['step'] ?? 1;
$username = $_POST['username'] ?? '';
$error = '';
$securityQuestions = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if ($step == 1) {
        $result = $auth->startForgotPassword($username);
            if (isset($result['error'])) {
                $error = $result['error'];
            } else {
                $securityQuestions = $result['security_questions'];
                $username = $result['username'];
                $step = 2;
            }
    }

    elseif ($step == 2) {
  
        $data = $auth->getDb()->read();
        $securityQuestions = $data['users'][$username]['security_questions'] ?? [];
    
        $answers = [];
        foreach ($_POST as $key => $value) {
            if (strpos($key, 'answer_') === 0) $answers[] = $value;
        }

        $result = $auth->verifySecurityQuestions($username, $answers);
        if (isset($result['error'])) {
            $error = $result['error'];
        
        } else {
            $step = 3;
        }
    }

    elseif ($step == 3) {
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        $result = $auth->resetPassword($username, $newPassword, $confirmPassword);
        if (isset($result['error'])) {
            $error = $result['error'];
        } else {
            $step = 'success';
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Forgot Password</title>
    <link rel="stylesheet" href="css/frgtpw.css">
</head>
<body>
<div class="container">

<h1>Forgot Password</h1>

<?php if ($error): ?>
    <div class="error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<?php if ($step == 1): ?>
    <div class="step-info">Step 1 of 3: Enter your username or email</div>
    <form method="POST">
        <input type="hidden" name="step" value="1">
        <label>Username or Email</label>
        <input type="text" name="username" required>
        <button>Continue</button>
    </form>
<?php endif; ?>

<?php if ($step == 2): ?>
    <div class="step-info">Step 2 of 3: Answer your security questions</div>
    <form method="POST">
        <input type="hidden" name="step" value="2">
        <input type="hidden" name="username" value="<?= htmlspecialchars($username) ?>">

        <?php foreach ($securityQuestions as $i => $qa): ?>
            <label><?= htmlspecialchars($qa['question']) ?>:</label>
            <input type="text" name="answer_<?= $i ?>" required>
        <?php endforeach; ?>

        <button>Verify Answers</button>
    </form>
<?php endif; ?>

<?php if ($step == 3): ?>
    <div class="step-info">Step 3 of 3: Set new password</div>
    <form method="POST">
        <input type="hidden" name="step" value="3">
        <input type="hidden" name="username" value="<?= htmlspecialchars($username) ?>">

        <label>New Password:</label>
        <input type="password" name="new_password" required>

        <label>Confirm Password:</label>
        <input type="password" name="confirm_password" required>

        <button>Reset Password</button>
    </form>
<?php endif; ?>

<?php if ($step === "success"): ?>
<div class="success-box">
    <h2>Password Reset Successful</h2>
    <p>Your password has been updated. You may now log in using your new credentials.</p>

    <a href="index.php?page=login">
        <button class="success-login">Go to Login</button>
    </a>
</div>
<?php endif; ?>
<?php if ($step !== "success"): ?>
<br>
<a href="index.php?page=login"><button class="login">Back to Login</button></a>
<?php endif; ?>

</div>
</body>
</html>
