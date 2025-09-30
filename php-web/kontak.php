<?php
include "cek-session.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Beranda - Mamoo</title>
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Custom CSS -->
  <link href="style.css" rel="stylesheet">
</head>

<body>
  <?php include "menu.php"; ?>

  <div class="container mt-5">
    <div class="text-center">
      <h1 class="fw-bold text-pink">Login Sukses 🎉</h1>
      <p class="lead">Selamat datang di Mamoo, <?php echo $_SESSION['user_session']; ?>!</p>
    </div>

    <div class="mt-4">
      <p class="text-center">Silakan pilih menu di atas untuk mulai mencari resep sesuai mood kamu 💖</p>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
