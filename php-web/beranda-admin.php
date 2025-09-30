<?php
// Muat data cerita dari file data-resep.php
if (file_exists('data-resep.php')) {
    include 'data-resep.php';
} else {
    $ceritalist = [];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Beranda - Cerita Mamoo</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet" />
  <style>
    body {
      background: linear-gradient(to bottom right, #ffd9b3, #ffb366);
      font-family: 'Poppins', sans-serif;
      color: #333;
    }

    .card {
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      border: none;
      border-radius: 20px;
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
    }

    .card-img-top {
      border-top-left-radius: 20px;
      border-top-right-radius: 20px;
    }

    .btn-primary {
      background-color: #ff80aa;
      border: none;
    }

    .btn-primary:hover {
      background-color: #e56b99;
    }

    .btn-outline-primary {
      border-color: #ff80aa;
      color: #ff80aa;
    }

    .btn-outline-primary:hover {
      background-color: #ff80aa;
      color: white;
    }

    .mood-buttons a {
      border-radius: 30px;
    }

    h1, p.lead {
      color: #8b1c50;
    }
  </style>
</head>

<body>

<div class="container py-5 text-center">
  <h1 class="fw-bold mb-3">Selamat datang, Rohil! 📚</h1>
  <p class="lead mb-4">Nikmati cerita sesuai mood kamu hari ini. Temukan dunia baru lewat kata-kata~ ✨</p>

  <form action="cari-resep.php" method="get" class="my-4">
    <input type="text" name="keyword" placeholder="Cari cerita berdasarkan judul atau mood..."
           class="form-control w-50 mx-auto border border-warning rounded-pill px-4" />
    <button type="submit" class="btn btn-primary mt-3 rounded-pill px-4">Cari Cerita 🔍</button>
  </form>

  <div class="row mt-4">
    <?php foreach ($ceritalist as $cerita): ?>
      <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm">
          <img src="img/<?php echo $cerita['gambar']; ?>" class="card-img-top" alt="<?php echo $cerita['judul']; ?>" style="height: 220px; object-fit: cover;" />
          <div class="card-body d-flex flex-column text-start">
            <h5 class="card-title fw-semibold"><?php echo $cerita['judul']; ?></h5>
            <p class="card-text text-muted" style="font-size: 0.9rem;"><?php echo $cerita['deskripsi']; ?></p>
            <div class="mt-auto">
              <a href="detail-resep.php?id=<?php echo $cerita['id']; ?>" class="btn btn-outline-primary btn-sm rounded-pill">Baca Cerita</a>
              <a href="edit.php?id=<?php echo $cerita['id']; ?>" class="btn btn-warning btn-sm rounded-pill">Edit</a>
              <a href="hapusdata.php?id=<?php echo $cerita['id']; ?>" onclick="return confirm('Yakin ingin menghapus cerita ini?');" class="btn btn-danger btn-sm rounded-pill">Hapus</a>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <div class="mt-5 mood-buttons">
    <p class="mb-3 fw-semibold">Baca cerita sesuai suasana hatimu:</p>
    <a href="cari-resep.php?mood=romantis" class="btn btn-danger m-1 px-4">Romantis 💘</a>
    <a href="cari-resep.php?mood=sedih" class="btn btn-secondary m-1 px-4">Sedih 😢</a>
    <a href="cari-resep.php?mood=komedi" class="btn btn-success m-1 px-4">Komedi 😂</a>
    <a href="cari-resep.php?mood=horor" class="btn btn-dark m-1 px-4">Horor 👻</a>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
