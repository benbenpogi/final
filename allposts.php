<?php
session_start();
require 'Auth.php';

if (!isset($_SESSION['username'])) {
    header("Location: logout.php");
    exit();
}

$db = new Database();
$auth = new Auth();
$post = new Posts();

$data = $db->read();
$allPosts = [];

foreach ($data['users'] as $username => $user) {
    if (!isset($user['posts'])) continue;

    foreach ($user['posts'] as $p) {
        $p['username'] = $username;
        $p['profpic'] = $user['profpic'] ?? null;
        $p['email'] = $user['email'] ?? null;
        $allPosts[] = $p;
    }
}

usort($allPosts, function($a, $b) {
    return strtotime($b['date created'] ?? '0') - strtotime($a['date created'] ?? '0');
});
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Blogs</title>
<link rel="stylesheet" href="css/dashstyle.css">
<link rel="stylesheet" href="css/allposts.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
</head>

<body>
<div class="page-container">

    <div class="top-nav">
        <h2>Blogs</h2>
        <a href="dashboard.php"><button class="dashboard-btn">Dashboard</button></a>
    </div>

    <div class="search-wrap">
        <input type="text" id="searchBox" class="search-bar" placeholder="Search articles, users...">
        <button id="sortToggle" class="toggle-btn active" title="Toggle Latest / Oldest">Latest</button>
    </div>

    <div class="row g-4" id="postsGrid">

        <?php if (empty($allPosts)): ?>
            <div class="col-12 text-center mt-4">
                <h4>No blog posts have been added yet.</h4>
            </div>
        <?php endif; ?>
        
        <?php foreach($allPosts as $p):

            $postId = $p['id'];
            $username = $p['username'];
            $pfp = (!empty($p['profpic']) && file_exists("profile/".$p['profpic'])) 
                    ? "profile/".$p['profpic'] 
                    : "profile/defaultprofile.jpg";

            $headerImg = !empty($p['image']) ? "headers/".$p['image'] : "headers/default.png";
            $title     = $p['title'] ?? "Untitled";
            $date      = $p['date created'] ?? "";
            $timestamp = strtotime($date) ?: 0;
        ?>
        
        <div class="col-md-4 post-card-wrapper" data-date="<?= $timestamp ?>">
            <div class="post-card" onclick="openBlogModal('<?= htmlspecialchars($postId) ?>')">
                <img src="<?= htmlspecialchars($headerImg) ?>" class="post-image">
                <div class="post-content">
                    <div class="user-info">
                        <img src="<?= htmlspecialchars($pfp) ?>">
                        <strong><?= htmlspecialchars($username) ?></strong>
                    </div>
                    <h5><?= htmlspecialchars($title) ?></h5>
                    <div class="date-row">🗒 <?= htmlspecialchars($date) ?></div>
                </div>
            </div>
        </div>

        <?php endforeach; ?>
    </div>
</div>

<?php foreach($allPosts as $p):
    $postId = $p['id'];
    $username = $p['username'];
    $pfp = (!empty($p['profpic']) && file_exists("profile/".$p['profpic'])) 
            ? $p['profpic'] 
            : "defaultprofile.jpg";
?>

<?php
    $post = $p;   
    $user = $username;
    $userPic = $pfp;
    $userEmail = $p['email'] ?? '';
    include 'viewblog.php';
?>

<?php endforeach; ?>
<script src="js/script.js"></script>
<script>
setToggleUI();
sortPosts();
</script>

</body>
</html>
