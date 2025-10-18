<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $username = trim($_POST['username']);
  $comment = trim($_POST['comment']);

  if ($username !== "" && $comment !== "") {
    $stmt = $conn->prepare("INSERT INTO comments (username, user_comment) VALUES (?, ?)");
    $stmt->bind_param("ss", $username, $comment);
    $stmt->execute();
    $stmt->close();
  }
}

$conn->close();
header("Location: index.php"); // redirect back
exit();
