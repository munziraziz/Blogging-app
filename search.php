<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Search Results - iDiscuss</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .container{
        min-height: 534px;
    }
  </style>
</head>

<body>
  <?php include "partials/header.php"; ?>
  <?php include "partials/dbconnect.php"; ?>

  <div class="container my-4">
    <h2 class="mb-4">🔍 Search Results</h2>

    <?php
    if (isset($_GET['search'])) {
        $query = mysqli_real_escape_string($conn, $_GET['search']);

        // SQL: Search in threads title & description
        $sql = "SELECT t.thread_id, t.thread_title, t.thread_desc, t.timestamp, u.user_email
                FROM threads t
                JOIN users u ON t.thread_user_id = u.user_id
                WHERE t.thread_title LIKE '%$query%' OR t.thread_desc LIKE '%$query%'
                ORDER BY t.timestamp DESC";

        $result = mysqli_query($conn, $sql);

        if ($result && mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $threadId = $row['thread_id'];
                $title = htmlspecialchars($row['thread_title']);
                $desc = htmlspecialchars(substr($row['thread_desc'], 0, 200));
                $user = htmlspecialchars($row['user_email']);
                $time = $row['timestamp'];

                echo '
                <div class="card mb-3 shadow-sm">
                  <div class="card-body">
                    <h5 class="card-title">
                      <a href="thread.php?id=' . $threadId . '" class="text-decoration-none text-primary">'
                        . $title . '
                      </a>
                    </h5>
                    <p class="card-text">' . $desc . '...</p>
                    <div class="d-flex justify-content-between text-muted small">
                      <span>Posted by ' . $user . '</span>
                      <span>' . $time . '</span>
                    </div>
                  </div>
                </div>';
            }
        } else {
            echo '
            <div class="alert alert-warning">
              No results found for <strong>' . htmlspecialchars($query) . '</strong>.
            </div>';
        }
    } else {
        echo '<div class="alert alert-info">Please enter a search term.</div>';
    }
    ?>
  </div>

  <?php include "partials/footer.php"; ?>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
