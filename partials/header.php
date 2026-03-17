<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="/Forum/index.php">iDiscuss</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <!-- Left side menu -->
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="/Forum/index.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="about.php">About</a>
        </li>

        <li class="nav-item dropdown">
  <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
    Top Categories
  </a>
  <ul class="dropdown-menu">
    <?php
      include "partials/dbconnect.php";
      // Fetch top 5 categories 
      $sql = "SELECT `category-id`, `category-name` FROM `idiscuss` LIMIT 5";
      $result = mysqli_query($conn, $sql);

      if ($result && mysqli_num_rows($result) > 0) {
          while ($row = mysqli_fetch_assoc($result)) {
              $catId = $row['category-id'];
              $catName = htmlspecialchars($row['category-name']);
              echo '<li><a class="dropdown-item" href="threadslist.php?cat=' . $catId . '">' . $catName . '</a></li>';
          }
      } else {
          echo '<li><span class="dropdown-item text-muted">No categories found</span></li>';
      }
    ?>
  </ul>
</li>

        <li class="nav-item">
          <a class="nav-link" href="contact.php">Contact</a>
        </li>
      </ul>

      <!-- Search box -->
      <form class="d-flex me-2" role="search" method="get" action = "search.php">
        <input class="form-control me-1" name="search" type="search" placeholder="Search" aria-label="Search">
        <button class="btn btn-success" type="submit">Search</button>
      </form>

      <!-- Right side auth buttons -->
      <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true): ?>
          <span class="text-white mx-2">Welcome, <?php echo $_SESSION['user_email']; ?></span>
          <a href="/Forum/partials/logout.php" class="btn btn-outline-danger mx-2">Logout</a>
      <?php else: ?>
          <button type="button" class="btn btn-outline-success mx-2" data-bs-toggle="modal" data-bs-target="#loginModal">
            LogIn
          </button>
          <button type="button" class="btn btn-outline-success mx-2" data-bs-toggle="modal" data-bs-target="#signupModal">
            Signup
          </button>
      <?php endif; ?>
    </div>
  </div>
</nav>

<?php
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] != true) {
  include "loginModal.php";
  include "signupModal.php";
}
?>
