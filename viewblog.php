<?php

if (!isset($post)) {
    die("Blog modal error: Missing \$post data.");
}

$headerImg = !empty($post['image']) ? "headers/" . $post['image'] : "headers/default.png";
$userPic = !empty($userPic) ? "profile/" . $userPic : "profile/defaultprofile.jpg";

$dateCreated  = $post['date created'] ?? "Unknown date";
$dateModified = $post['date modified'] ?? $dateCreated;

$content = nl2br($post['content']);
?>

<style>

div[id^="blogModal"] {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0, 30, 60, 0.35);
    justify-content: center;
    align-items: center;
    z-index: 9999;
    backdrop-filter: blur(4px);
    padding: 20px;
    box-sizing: border-box;
}

div[id^="blogModal"][style*="display: flex"] {
    display: flex !important;
}

.blog-modal-box {
    background: #ffffff;
    width: 92%;
    max-width: 850px;
    max-height: 90vh;
    overflow-y: auto;
    scrollbar-width: none;
    border-radius: 18px;
    box-shadow: 0 6px 30px rgba(0,0,0,0.15);
    animation: fadeUp 0.25s ease-out;
    position: relative;
    border: 1px solid rgba(150,180,255,0.25);
}
.blog-modal-box::-webkit-scrollbar { display: none; }


.floatingCloseBtn {
    position: fixed; 
    top: 18px;
    right: 18px;
    width: 44px;
    height: 44px;
    font-size: 28px;
    font-weight: 600;
    color: #fff;
    background: rgba(0,0,0,0.5);
    border: none;
    border-radius: 50%;
    cursor: pointer;
    z-index: 10001;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: 0.2s;
}
.floatingCloseBtn:hover {
    background: rgba(0,0,0,0.7);
    transform: scale(1.1);
}


.blog-header-img {
    width: 100%;
    height: 260px;
    object-fit: cover;
    border-radius: 18px 18px 0 0;
}


.blog-title {
    font-size: 26px;
    font-weight: 600;
    margin: 20px 25px 10px 25px;
    color: #2e3a57;
    text-align: center;
}

.blog-user-box {
    display: flex;
    align-items: center;
    margin: 0 25px 20px 25px;
    gap: 12px;
}
.blog-user-box img {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    object-fit: cover;
    border: 1px solid rgba(0,0,0,0.1);
}
.blog-user-info {
    font-size: 14px;
    color: #54627a;
}


.blog-content {
    font-size: 16px;
    color: #2e3a57;
    padding: 0 25px 25px 25px;
    line-height: 1.65;
    letter-spacing: 0.2px;
}


.blog-dates {
    font-size: 13px;
    color: #5c6b8d;
    padding: 15px 25px;
    border-top: 1px solid rgba(150,180,255,0.25);
    background: #f5f8ff;
    border-radius: 0 0 18px 18px;
}

@keyframes fadeUp {
    from { opacity: 0; transform: translateY(15px); }
    to   { opacity: 1; transform: translateY(0); }
}
</style>

<div id="blogModal<?= htmlspecialchars($post['id']) ?>">
    <!-- FLOATING CLOSE BUTTON outside modal box -->
    <button class="floatingCloseBtn" onclick="closeBlogModal('<?= htmlspecialchars($post['id']) ?>')">×</button>

    <div class="blog-modal-box">
        <img src="<?= htmlspecialchars($headerImg) ?>" class="blog-header-img" alt="Header image">

        <div class="blog-title"><?= htmlspecialchars($post['title']) ?></div>

        <div class="blog-user-box">
            <img src="<?= htmlspecialchars($userPic) ?>" alt="user picture">
            <div class="blog-user-info">
                <strong><?= htmlspecialchars($user) ?></strong><br>
                Published: <?= htmlspecialchars($dateCreated) ?>
            </div>
        </div>

        <div class="blog-content"><?= $content ?></div>

        <div class="blog-dates">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>Last Modified: <?= htmlspecialchars($dateModified) ?></div>
                <div><?php if (!empty($userEmail)): ?>Contact me at: <a href="mailto:<?= htmlspecialchars($userEmail) ?>" style="color: #4a90e2; text-decoration: none;"><?= htmlspecialchars($userEmail) ?></a><?php endif; ?></div>
            </div>
        </div>
    </div>
</div>

<script>
function openBlogModal(postId) {
    const el = document.getElementById('blogModal' + postId);
    if (el) el.style.display = 'flex';
}

function closeBlogModal(postId) {
    const el = document.getElementById('blogModal' + postId);
    if (el) el.style.display = 'none';
}
</script>
