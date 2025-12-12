<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: logout.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
   <meta name="viewport" content="width=device-width, initial-scale=1" />
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
   <link rel="stylesheet" href="css/dashstyle.css" /> 
   <title>Dashboard</title>
   <style>
    html {
    overflow: hidden;
    }
    .mainNav__logo img {
    height: 90px;
    width: auto;
    object-fit: contain;
    margin-top: 30px;
    margin-left: -30px;
}
   </style>
</head>
<body>

<nav class="mainNav">
   <div class="mainNav__logo"><img src="images/logo.png" alt=""></div>
   <div class="mainNav__links">
      <a href="allposts.php" class="mainNav__link">Blogs</a>
      <a href="profile.php" class="mainNav__link">Profile</a>
   <a href="logout.php" class="mainNav__link">Logout</a>
   </div>
   <div class="mainNav__icon">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
         <g data-name="Layer 2" fill="#9197AE">
            <g data-name="menu-2">
               <rect
                  width="24"
                  height="24"
                  transform="rotate(180 12 12)"
                  opacity="0"
               />
               <circle cx="4" cy="12" r="1" />
               <rect x="7" y="11" width="14" height="2" rx=".94" ry=".94" />
               <rect x="3" y="16" width="18" height="2" rx=".94" ry=".94" />
               <rect x="3" y="6" width="18" height="2" rx=".94" ry=".94" />
            </g>
         </g>
      </svg>
   </div>
</nav>
<header class="mainHeading">
   <div class="mainHeading__content">
      <article class="mainHeading__text">
         <p class="mainHeading__preTitle">Hello, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>
         <h2 class="mainHeading__title">What's on your mind?</h2>
         <p class="mainHeading__description">
         </p>
         <a href="posts.php"><button class="cta">Add New Blog</button></a>
      </article>

      <figure class="mainHeading__image">
         <img
            src="https://images.unsplash.com/photo-1520856707909-75c4048cc858?ixlib=rb-1.2.1&auto=format&fit=crop&w=1534&q=80"
            alt=""
         />
      </figure>
   </div>
</header>

