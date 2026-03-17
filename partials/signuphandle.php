<?php
include "dbconnect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['signupEmail']);
    $password = $_POST['signupPassword'];
    $cpassword = $_POST['signupcPassword'];

    $existsql = "SELECT * FROM `users` WHERE user_email='$email'";
    $result = mysqli_query($conn, $existsql);
    if (mysqli_num_rows($result) > 0) {
        header("Location: /Forum/index.php?signupsuccess=false&error=exists");
        exit;
    }

    if ($password !== $cpassword) {
        header("Location: /Forum/index.php?signupsuccess=false&error=passwordmismatch");
        exit;
    }


    $hash = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO `users` (`user_email`, `user_pass`, `timestamp`) 
            VALUES ('$email', '$hash', current_timestamp())";

    if (mysqli_query($conn, $sql)) {
        header("Location: /Forum/index.php?signupsuccess=true");
        exit;
        echo'<div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Success</strong> You have signed up successfully!
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>';
    } else {
        header("Location: /Forum/index.php?signupsuccess=false&error=dberror");
        exit;
    }
}
?>
