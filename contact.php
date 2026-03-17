<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Contact Us - iDiscuss</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
  <?php include "partials/header.php"; ?>

  <div class="container my-5">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="card shadow border-0">
          <div class="card-body p-5">
            <h1 class="card-title text-center mb-4">Contact <span class="text-primary">iDiscuss</span></h1>
            <p class="text-center text-muted mb-4">
              Have a question, feedback, or suggestion? We’d love to hear from you.  
              Fill out the form below or reach us directly.
            </p>
            <hr class="my-4">

            <!-- Contact Form -->
            <form method="post" action="">
              <div class="mb-3">
                <label for="name" class="form-label">Your Name</label>
                <input type="text" class="form-control" id="name" name="name" required>
              </div>
              <div class="mb-3">
                <label for="email" class="form-label">Your Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
              </div>
              <div class="mb-3">
                <label for="message" class="form-label">Your Message</label>
                <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
              </div>
              <div class="text-center">
                <button type="submit" class="btn btn-primary px-4">Send Message</button>
              </div>
            </form>

            <!-- Contact Info -->
            <div class="mt-5">
              <h5>📬 Get in Touch</h5>
              <p>Email: <a href="mailto:support@idiscuss.com">support@idiscuss.com</a></p>
              <p>Phone: +92 300 1234567</p>
              <p>Address: iDiscuss HQ, Islamabad, Pakistan</p>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>

  <?php include "partials/footer.php"; ?>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
