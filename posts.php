<?php
session_start();
require 'Auth.php';

$post = new Posts();
$db = new Database();

$username = $_SESSION['username'] ?? null;
if (!$username) header("Location: logout.php");

$data = $db->read();
$postsArr = $data['users'][$username]['posts'] ?? [];


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $editIndex = $_POST['edit_index'] ?? null;
    $image = !empty($_FILES['image']['name']) ? $post->saveImage() : null;

    if (isset($_POST['delete_post']) && isset($_POST['post_index'])) {
        $post->deletePost($db, $username, $_POST['post_index']);
    } elseif ($editIndex !== null && $editIndex !== '') {
        $post->editPost($db, $username, $editIndex, $_POST['title'], $_POST['content'], $image);
    } else {
        $post->addPost($db, $username, $_POST['title'], $_POST['content'], $image);
    }

    $data = $db->read();
    $postsArr = $data['users'][$username]['posts'] ?? [];
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="css/posts.css">
<meta charset="utf-8">
<title>My Blogs</title>
<style>

</style>
<script src="js/script.js"></script>
</head>
<body>

<a href="dashboard.php" class="dashboard-btn">Dashboard</a>


<div class="page-container">
    <h2>My Blogs</h2>

    <div class="posts-grid">
    <?php if (empty($postsArr)): ?>
        <p style="text-align:center; color:#555; font-size:18px; width:100%;">No posts added yet.</p>
    <?php else: ?>
        <?php foreach ($postsArr as $idx => $p): 
        $postId = $p['id']; 
        ?>
        <div class="post-card" onclick="openBlogModal('<?= $postId ?>')">
            <img class="post-image" src="<?= !empty($p['image']) ? 'headers/'.htmlspecialchars($p['image']) : 'headers/default.png' ?>">
            <div class="post-content">
                <h5><?= htmlspecialchars($p['title']) ?></h5>

                <div class="date-row">
                    <span>🗒 <?php echo $p['date created']; ?></span>
                    <div class="post-card-actions">
                        <button class="action-btn edit-btn" onclick="event.stopPropagation(); openModal('editModal<?= $idx ?>')">&#9998;</button>
                        <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this post?');">
                            <input type="hidden" name="post_index" value="<?= $idx ?>">
                            <button type="submit" class="action-btn delete-btn" name="delete_post" onclick="event.stopPropagation();">
                                &#128465;
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal" id="editModal<?= $idx ?>">
            <div class="modal-content">
                <span class="close-btn" onclick="closeModal('editModal<?= $idx ?>')">&times;</span>
                <h2 style="margin-top:0; color:#2e3a57; font-size:22px; text-align:center; font-weight:600;">
                    Edit Blog Post
                </h2>
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="edit_index" value="<?= $idx ?>">
                    <label>Title</label>
                    <input type="text" name="title" value="<?= htmlspecialchars($p['title']) ?>" required maxlength="60">
                    <label>Header Image</label>
                    <input type="file" name="image" accept="image/*">
                    <label>Content</label>
                    <textarea name="content"><?= htmlspecialchars($p['content']) ?></textarea>
                    <button type="submit" class="btn">Save Changes</button>
                </form>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

    <?php foreach ($postsArr as $idx => $p): 
    $postId = $p['id'];
    ?>

    <div id="blogViewContainer<?= $postId ?>">
    <?php 
        $post = $p;
        $user = $username;
        $userPic = $data['users'][$username]['profpic'] ?? "";
    ?>
    <?php include 'viewblog.php'; ?>
    </div>

<?php endforeach; ?>
    </div>
</div>

<button class="btn new-blog-btn" onclick="openModal('addModal')">+ New Blog</button>
<div class="modal" id="addModal">
    <div class="modal-content">
        <span class="close-btn" onclick="closeModal('addModal')">&times;</span>

        <h2 style="margin-top:0; color:#2e3a57; font-size:22px; text-align:center; font-weight:600;">
            Create New Blog
        </h2>

        <form method="POST" enctype="multipart/form-data">
            <label>Title</label>
            <input type="text" name="title" required maxlength="60" placeholder="Enter blog title">

            <label>Header Image</label>
            <input type="file" name="image" accept="image/*">

            <label>Content</label>
            <textarea name="content" placeholder="Write your story..."></textarea>

            <button type="submit" class="btn">Publish</button>
        </form>
    </div>
</div>

</body>
</html>
