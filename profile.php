<?php
session_start();
require 'Auth.php';

if (!isset($_SESSION['username'])) {
    header("Location: logout.php");
    exit();
}

$auth = new Auth();
$db = $auth->getDb();
$data = $db->read();
$profile = new Profile();

$username = $_SESSION['username'];
$currentUser = $data['users'][$username] ?? [];

if (!isset($currentUser['security_questions'])) {
    $currentUser['security_questions'] = [];
}

$tab = $_GET['tab'] ?? "profile"; 

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'update_profile') {
        $newUsername = $_POST['username'];
        $newEmail = $_POST['email'];
        $profile->editProfile($newUsername, $newEmail, $_FILES['image'] ?? null);
        if ($newUsername !== $username) {
            unset($data['users'][$username]);
            $username = $newUsername;
            $_SESSION['username'] = $newUsername;
        }
        $data = $db->read();
        $currentUser = $data['users'][$username];
    } elseif ($_POST['action'] === 'update_security') {
        $profile->securityQuestions();
    } elseif ($_POST['action'] === 'changepass') {
        $profile->editPassword($username, $_POST['currentpass'], $_POST['newpass'], $_POST['confirmpass']);
    } elseif ($_POST['action'] === 'delete_user') {
        $auth->deleteUser($username);
        session_destroy();
        header("Location: index.php");
        exit();
    }
    $data = $db->read();
    $currentUser = $data['users'][$_SESSION['username']];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Profile</title>
<link href="https://fonts.googleapis.com/css?family=Raleway:400,600,800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/styles.css">
<style>
html {
    overflow: hidden;
}
body {
    font-family: 'Raleway', sans-serif;
    background: linear-gradient(to top, #accbee 0%, #e7f0fd 100%);
    margin: 0;
    padding: 0;
    display: block !important;
    height: auto !important;
}
a { text-decoration: none; }

button {
    padding: 12px 25px;
    border: none;
    border-radius: 10px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    transform: translateY(-3px);
}

button[type="submit"] { background: #006AFF; color: #fff; }
button.red { background: #b71c1c; color: #fff; }
button.grey { background: #6c757d; color: #fff; }
</style>
</head>
<body>
<a href="dashboard.php" class="back-btn">Back to Dashboard</a>
<div class="profile-container">

    <div class="left-card">
        <img src="profile/<?php 
        echo empty($currentUser['profpic']) ? 'defaultprofile.jpg' : $currentUser['profpic'];
        ?>" alt="Profile Picture">

        <h2><?= $_SESSION['username'] ?></h2>
        <p><?= $currentUser['email'] ?></p>

        <div class="tab-menu">
            <a href="?tab=profile" class="<?= ($tab=='profile')?'active':'' ?>">Basic Info</a>
            <a href="?tab=security" class="<?= ($tab=='security')?'active':'' ?>">Security Questions</a>
            <a href="?tab=password" class="<?= ($tab=='password')?'active':'' ?>">Change Password</a>
            <a href="?tab=danger" class="<?= ($tab=='danger')?'active':'' ?>">Danger Zone</a>
        </div>
    </div>

    <div class="right-box">
        <?php if ($tab == "profile"): ?>
            <div class="section-title">Basic Information</div>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="update_profile">
                <div class="input-group">
                    <label>Profile Picture</label>
                    <input type="file" name="image" accept="image/*">
                </div>
                <div class="input-group">
                    <label>Username</label>
                    <input type="text" name="username" value="<?= $_SESSION['username'] ?>" maxlength = "20">
                </div>
                <div class="input-group">
                    <label>Email</label>
                    <input type="text" name="email" value="<?= $currentUser['email'] ?>">
                </div>
                <button type="submit">Save Changes</button>
            </form>
        <?php elseif ($tab == "security"): ?>
        <div class="tab-content security active">
            <div class="section-title">Security Questions</div>
            <form method="POST">
                <input type="hidden" name="action" value="update_security">
                <?php for ($i = 1; $i <= 3; $i++): ?>
                    <div class="input-group">
                        <label>Question <?= $i ?></label>
                        <input type="text" name="security_q<?= $i ?>"
                            value="<?= $currentUser['security_questions'][$i-1]['question'] ?? '' ?>">
                    </div>

                    <div class="input-group">
                        <label>Answer <?= $i ?></label>
                        <input type="text" name="security_a<?= $i ?>"
                            value="<?= isset($currentUser['security_questions'][$i-1]['answer']) && $currentUser['security_questions'][$i-1]['answer'] !== '' ? 'Locked' : '' ?>">
                    </div>
                <?php endfor; ?>
                <button type="submit">Save Security Questions</button>
            </form>
        </div>
        <?php elseif ($tab == "password"): ?>
            <div class="section-title">Change Password</div>
            <form method="POST">
                <input type="hidden" name="action" value="changepass">
                <div class="input-group">
                    <label>Current Password</label>
                    <input type="password" name="currentpass" required>
                </div>
                <div class="input-group">
                    <label>New Password</label>
                    <input type="password" name="newpass" required>
                </div>
                <div class="input-group">
                    <label>Confirm New Password</label>
                    <input type="password" name="confirmpass" required>
                </div>
                <button type="submit">Change Password</button>
            </form>
        <?php elseif ($tab == "danger"): ?>
            <div class="section-title">Danger Zone</div>
            <p style="color:#b71c1c; font-weight:bold;">Permanently delete your account and all associated data.</p>
            <p style="color:#637498; font-size:14px;">
                Warning: This action cannot be undone. You will lose:
                <ul>
                    <li>Your profile and all personal information</li>
                    <li>All saved preferences and settings</li>
                    <li>Your account history and activity</li>
                </ul>
            </p>
            <p style="color:#637498;">Type <code>DELETE</code> to confirm:</p>
            <input type="text" id="deleteInput" placeholder="Type DELETE to confirm" style="padding:8px; width:200px; margin-bottom:15px;">
            <br>
            <button class="red" id="deleteBtn" disabled>Delete Account Permanently</button>
        <?php endif; ?>
    </div>
</div>

<div class="overlay" id="overlay"></div>
<div class="confirm-box" id="confirmBox">
    <h3>Delete Account?</h3>
    <p>This action cannot be undone.</p>
    <form method="POST">
        <input type="hidden" name="action" value="delete_user">
        <button class="red" type="submit">Yes, Delete</button>
        <button type="button" class="grey" onclick="hideDelete()">Cancel</button>
    </form>
</div>

<script>
    const deleteInput = document.getElementById('deleteInput');
    const deleteBtn = document.getElementById('deleteBtn');

    deleteInput.addEventListener('input', function() {
        deleteBtn.disabled = this.value !== 'DELETE';
    });

    deleteBtn.addEventListener('click', function() {
        showDelete(); 
    });

    function showDelete(){
        document.getElementById("overlay").style.display="block";
        document.getElementById("confirmBox").style.display="block";
    }

    function hideDelete(){
        document.getElementById("overlay").style.display="none";
        document.getElementById("confirmBox").style.display="none";
    }
</script>
</body>
</html>
