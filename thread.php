<?php
include "partials/dbconnect.php";
session_start();   


$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$sql = "SELECT t.*, u.user_email 
        FROM threads t 
        JOIN users u ON t.thread_user_id = u.user_id 
        WHERE t.thread_id = $id 
        LIMIT 1";
$result = mysqli_query($conn, $sql);
$thread = $result && mysqli_num_rows($result) > 0 ? mysqli_fetch_assoc($result) : null;

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['comment'])) {
    if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {

        $userId = $_SESSION['user_id'];   
        $comment = mysqli_real_escape_string($conn, $_POST['comment']);

        $sqlInsert = "INSERT INTO comments (comment_text, thread_id, comment_user_id, timestamp) 
                      VALUES ('$comment', '$id', '$userId', NOW())";
        if (mysqli_query($conn, $sqlInsert)) {
            header("Location: thread.php?id=$id"); 
            exit;
        } else {
            echo '<div class="alert alert-danger">❌ Insert failed: ' . mysqli_error($conn) . '</div>';
        }

    } else {
        echo '<div class="alert alert-warning text-center">⚠️ Please login to post a comment.</div>';
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Thread</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
   <?php include "partials/header.php"; ?>
<div class="container mt-4">

  <?php if ($thread): ?>

    <div class="card shadow-sm mb-4">
      <div class="card-body">
        <h3 class="card-title"><?= htmlspecialchars($thread['thread_title']) ?></h3>
        <p class="card-text"><?= nl2br(htmlspecialchars($thread['thread_desc'])) ?></p>
        <div class="text-muted small">
          Posted by <?= htmlspecialchars($thread['user_email']) ?> on <?= $thread['timestamp'] ?>
        </div>
      </div>
    </div>

    <div class="card mb-4">
      <div class="card-header">💬 Post a Comment</div>
      <div class="card-body">
        <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true): ?>
          <form method="POST">
            <div class="mb-3">
              <textarea name="comment" class="form-control" rows="3" required></textarea>
            </div>
            <button class="btn btn-success" type="submit">Submit</button>
          </form>
        <?php else: ?>
          <p class="text-muted">⚠️ Please <a href="#" data-bs-toggle="modal" data-bs-target="#loginModal">login</a> to post a comment.</p>
        <?php endif; ?>
      </div>
    </div>

    <h5>All Comments</h5>
    <?php
    $sqlComments = "SELECT c.*, u.user_email 
                    FROM comments c 
                    JOIN users u ON c.comment_user_id = u.user_id 
                    WHERE c.thread_id = $id 
                    ORDER BY c.timestamp DESC";
    $resComments = mysqli_query($conn, $sqlComments);

    if ($resComments && mysqli_num_rows($resComments) > 0) {
        while ($c = mysqli_fetch_assoc($resComments)) {
            echo '
            <div class="card mb-2">
              <div class="card-body">
                <p class="mb-1">'. nl2br(htmlspecialchars($c['comment_text'])) .'</p>
                <div class="text-muted small">
                  Comment by '. htmlspecialchars($c['user_email']) .' on '. $c['timestamp'] .'
                </div>
              </div>
            </div>';
        }
    } else {
        echo '<div class="alert alert-info">No comments yet. Be the first to reply!</div>';
    }
    ?>
  <?php else: ?>
    <div class="alert alert-danger">⚠️ Thread not found.</div>
  <?php endif; ?>

</div>
</body>
</html>
