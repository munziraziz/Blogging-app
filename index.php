<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>iDiscuss</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    .carousel-inner img {
        height: 500px;
        object-fit: cover;
    }

    .card-img-top {
        height: 200px;
        object-fit: cover;
    }
    </style>

</head>

<body>
    <?php include "partials/header.php"; ?>
    <?php include "partials/dbconnect.php"; ?>

    <?php
if (isset($_GET['signupsuccess']) && $_GET['signupsuccess'] == 'true') {
    echo '<div class="alert alert-success alert-dismissible fade show my-0" role="alert">
            <strong>Success!</strong> You have signed up successfully.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>';
}

if (isset($_GET['signupsuccess']) && $_GET['signupsuccess'] == 'false') {
    if ($_GET['error'] == 'exists') {
        echo '<div class="alert alert-danger my-0">⚠️ Email already exists.</div>';
    } elseif ($_GET['error'] == 'passwordmismatch') {
        echo '<div class="alert alert-danger my-0">⚠️ Passwords do not match.</div>';
    } elseif ($_GET['error'] == 'dberror') {
        echo '<div class="alert alert-danger my-0">⚠️ Something went wrong. Try again.</div>';
    }
}
?>





<!-- for login notifications -->

<?php
if (isset($_GET['loginsuccess']) && $_GET['loginsuccess'] == 'true') {
    echo '<div class="alert alert-success alert-dismissible fade show my-0" role="alert">
            <strong>Welcome!</strong> You are now logged in.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>';
}

if (isset($_GET['loginsuccess']) && $_GET['loginsuccess'] == 'false') {
    if ($_GET['error'] == 'wrongpassword') {
        echo '<div class="alert alert-danger my-0">⚠️ Incorrect password.</div>';
    } elseif ($_GET['error'] == 'nouser') {
        echo '<div class="alert alert-danger my-0">⚠️ No account found with that email.</div>';
    }
}
?>





    <!--  Bootstrap Carousel -->
    <div id="carouselExampleIndicators" class="carousel slide">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0"
                class="active"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img id="carousel-img-1" src="imgs/1.jpg" class="d-block w-100" alt="Slide 1">
            </div>
            <div class="carousel-item">
                <img id="carousel-img-2" src="imgs/4.jpg" class="d-block w-100" alt="Slide 2">
            </div>
            <div class="carousel-item">
                <img id="carousel-img-3" src="imgs/5.jpg" class="d-block w-100" alt="Slide 3">
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators"
            data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators"
            data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>

    <?php
$sql = "SELECT * FROM `idiscuss`";
$result = mysqli_query($conn , $sql);

echo '<div class="container text-center mt-4">
        <h2>Browse iDiscuss Categories</h2>
        <div class="row justify-content-center">';

while($row = mysqli_fetch_assoc($result)){
    $cat = $row['category-name'];
    $desc = $row['category-description'];
    $id   = $row['category-id']; 
    echo '<div class="col-md-4 mb-4">
            <div class="card" style="width: 18rem;">
                <img class="random-img card-img-top" src="" alt="'.$cat.'">
                <div class="card-body">
                    <h5 class="card-title">'. $cat .'</h5>
                    <p class="card-text">'. substr($desc, 0, 90) .'...</p>
                    <a href="threadslist.php?cat='.$id.'" class="btn btn-primary">Browse</a>
                </div>
            </div>
          </div>';
}
echo '   </div>
      </div>';
?>


    <?php include "partials/footer.php"; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    //  Your Unsplash Access Key
    const accessKey = "FCGPVsKpNWM7ja3MS5dxd3_Cd5N312H2APWp-KzJ1sY";


    //  Fetch random image for each card
    const cards = document.querySelectorAll(".random-img");
    fetch(`https://api.unsplash.com/photos/random?query=code,tech&count=${cards.length}&client_id=${accessKey}`)
        .then(res => res.json())
        .then(data => {
            cards.forEach((imgEl, index) => {
                if (data[index]) {
                    imgEl.src = data[index].urls.regular;

                    // match the "Browse" button in the same card
                    // const photographerBtn = imgEl.closest(".card").querySelector(".photographer");
                    // if (photographerBtn) photographerBtn.href = data[index].links.html;
                }
            });
        })
        .catch(err => console.error("Error fetching Unsplash images for cards:", err));
    </script>

</body>

</html>