<?php
session_start();   // 🔥 Start session immediately
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>iDiscuss</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
 
</head>
<body>
 <?php include "partials/header.php"; ?>

 <?php
include "partials/dbconnect.php";   

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true) {
        $catid = intval($_POST['catid']);
        $title = mysqli_real_escape_string($conn, $_POST['title']);
        $desc  = mysqli_real_escape_string($conn, $_POST['desc']);
        $userid = $_SESSION['user_id']; 

        if (!empty($title) && !empty($desc) && $catid > 0) {
            $sqlInsert = "INSERT INTO `threads` 
                            (`thread_title`, `thread_desc`, `thread_user_id`, `thread_cat_id`, `timestamp`) 
                          VALUES 
                            ('$title', '$desc', '$userid', '$catid', CURRENT_TIMESTAMP())";
            $resInsert = mysqli_query($conn, $sqlInsert);

            if ($resInsert) {
                echo '
                    <div class="alert alert-success alert-dismissible fade show my-0" role="alert">
                    <strong>Success</strong> Your thread has been posted successfully. Please wait for the community to respond!
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>';
            } else {
                echo '<div class="alert alert-danger">❌ Error: ' . mysqli_error($conn) . '</div>';
            }
        }
    } else {
        echo '<div class="alert alert-warning">⚠️ You must be logged in to post a thread.</div>';
    }
}
?>

<div class="container mt-4">
<?php
$id = isset($_GET['cat']) ? intval($_GET['cat']) : 0;

if ($id <= 0) {
    echo '<div class="alert alert-warning">⚠️ No category selected. Please go back and choose a category.</div>';
} else {

    $cat = "Unknown Category";
    $desc = "No description available for this category.";

    $sqlCat = "SELECT `category-name`, `category-description`
               FROM `idiscuss`
               WHERE `category-id` = $id
               LIMIT 1";
    $resCat = mysqli_query($conn, $sqlCat);

    if ($resCat && mysqli_num_rows($resCat) > 0) {
        $rowCat = mysqli_fetch_assoc($resCat);
        $cat  = $rowCat['category-name'];
        $desc = $rowCat['category-description'];
    } else {
        echo '<div class="alert alert-info">Category not found.</div>';
    }

    echo '<div class="p-4 mb-4 bg-light rounded">';
    echo '<h2 class="mb-1">Welcome to ' . htmlspecialchars($cat) . ' forums</h2>';
    echo '<p class="mb-0 text-muted">' . nl2br(htmlspecialchars($desc)) . '</p>';
    echo '</div>';

    $sql = "SELECT t.thread_id, t.thread_title, t.thread_desc, t.timestamp, u.user_email
            FROM threads t
            JOIN users u ON t.thread_user_id = u.user_id
            WHERE t.thread_cat_id = $id
            ORDER BY t.timestamp DESC";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        echo '<h4 class="mb-3">Recent Discussions</h4>';
        while ($thread = mysqli_fetch_assoc($result)) {
            $title = htmlspecialchars($thread['thread_title']);
            $excerpt = htmlspecialchars(substr($thread['thread_desc'], 0, 200));
            $userEmail = htmlspecialchars($thread['user_email']);
            $time = htmlspecialchars($thread['timestamp']);

            echo '
            <div class="card mb-3 shadow-sm">
              <div class="card-body">
                <h5 class="card-title">
                  <a href="thread.php?id=' . $thread['thread_id'] . '" class="text-decoration-none text-primary">
                    ' . $title . '
                  </a>
                </h5>
                <p class="card-text">' . $excerpt . (strlen($thread['thread_desc']) > 200 ? '...' : '') . '</p>
                <div class="d-flex justify-content-between text-muted small">
                  <span>Posted by ' . $userEmail . '</span>
                  <span>' . $time . '</span>
                </div>
              </div>
            </div>';
        }
    } else {
        echo '<div class="alert alert-info">No discussions yet in this category. Be the first to start a thread!</div>';
    }

    if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true) {
        echo '
        <div class="card mt-4">
          <div class="card-header">Start a New Discussion</div>
          <div class="card-body">
            <form action="threadslist.php?cat=' . $id . '" method="POST">
              <input type="hidden" name="catid" value="' . $id . '">
              <div class="mb-3">
                <label class="form-label">Title</label>
                <input name="title" class="form-control" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="desc" class="form-control" rows="4" required></textarea>
              </div>
              <button class="btn btn-success" type="submit">Post Thread</button>
            </form>
          </div>
        </div>';
    } else {
        echo '
        <div class="alert alert-info mt-4">
          ⚠️ You must <a href="#" data-bs-toggle="modal" data-bs-target="#loginModal">log in</a> to start a new discussion.
        </div>';
    }
}
?>
</div>

<?php include "partials/footer.php"; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
