<?php
include "dbconnect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['loginEmail'];
    $password = $_POST['loginPassword'];

    $sql = "SELECT * FROM `users` WHERE user_email = '$email'";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);

        if (password_verify($password, $row['user_pass'])) {

            session_start();
            $_SESSION['loggedin'] = true;
            $_SESSION['user_id'] = $row['user_id'];
            $_SESSION['user_email'] = $row['user_email'];

            header("Location: /Forum/index.php?loginsuccess=true");
            exit;
        } else {
            header("Location: /Forum/index.php?loginsuccess=false&error=wrongpassword");
            exit;
        }
    } else {
        header("Location: /Forum/index.php?loginsuccess=false&error=nouser");
        exit;
    }
}
?>
