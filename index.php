<?php include 'db.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Comment Board</title>
  <link rel="stylesheet" href="stylesheet.css"></link>
  <style>
    body { 
      font-family: sans-serif; color: #eee; margin: 0;
      height: 200vh; /* For scrolling effect */
      background-image: url('background.jpg');
      background-size: cover;        /* Covers the entire screen */
      background-repeat: no-repeat;  /* Prevents tiling */
      background-attachment: fixed;  /* Keeps background in place */
      background-position: center;   /* Center the image */
    }
    .comment-box { margin-bottom: 20px; padding: 15px; background: #222; border-radius: 8px; }
    textarea, input[type="text"] { width: 100%; padding: 10px; margin-bottom: 10px; background: #333; color: #fff; border: none; border-radius: 5px; }
    input[type="submit"] { background: #444; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; }
    input[type="submit"]:hover { background: #555; }
  </style>
</head>
<body>
  <div class="top-bar">
    <h1 style="color: white;">MyFancyFolio.com</h1>
      <div style="margin-left: 10px;">
      <button onclick="location.href='about.html'">About</button>
      <button onclick="location.href='skills.html'">Skills</button>
      <button onclick="location.href='services.html'">Services</button>
      <button onclick="location.href='portfolio.html'">Portfolio</button>
      <button onclick="location.href='comment.html'">Comment</button>
      </div>
    <div style="text-align: center; width: 320px;">
     <h1 id="currentUser" style="color:white; margin-left: 10px;">User: None</h1>
    </div>
    <div style="position:absolute; right:10px;">
      <button onclick="localStorage.removeItem('user'); location.reload();">Log Out</button>
    </div>
  </div>
  <div class="creation" style="position: absolute; top: 140px; left: 56%;">
    <button onclick="location.href='homepage.html'">Return To Homepage</button>
  </div>
  <div style="width: 500px; margin: 0 auto;">
  <h1>Leave a Comment</h1>
  <form action="submit_comment.php" method="post">
    <input type="hidden" name="username" id="username">
    <textarea name="comment" placeholder="Write your comment here..." required></textarea>
    <input type="submit" value="Post Comment">
  </form>
  <h2>All Comments</h2>
  <?php
    $result = $conn->query("SELECT * FROM comments ORDER BY created_at DESC");
    while ($row = $result->fetch_assoc()) {
      echo "<div class='comment-box'>";
      echo "<strong>" . htmlspecialchars($row['username']) . "</strong><br>";
      echo "<small>" . $row['created_at'] . "</small><br><br>";
      echo nl2br(htmlspecialchars($row['user_comment']));
      echo "</div>";
    }
    $conn->close();
  ?>
  </div>
  <script>
    const user = localStorage.getItem('user');
    if (user) {
      document.getElementById('username').value = user;
      document.getElementById('currentUser').innerText = "User: " + user;
    } else {
      alert('User is not logged in');
      window.location.href="homepage.html";
    }
  </script>

</body>
</html
