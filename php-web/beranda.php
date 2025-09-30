<?php
// Muat data cerita dari file data-resep.php, kalau tidak ada buat array kosong
if (file_exists('data-resep.php')) {
    include 'data-resep.php';  // berisi $reseplist, ganti nama variabel jika ingin jadi $ceritalist
} else {
    $ceritalist = [];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Beranda - Mamoo Stories</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="style.css" rel="stylesheet">
</head>

<body style="background-color: #fff9f5;">

<div class="container py-5 text-center">
  <h1 class="fw-bold">Halo, Putri! 📖</h1>
  <p class="lead">Temukan cerita yang menggugah hati sesuai mood kamu hari ini~ ✨</p>

  <form action="cari-resep.php" method="get" class="my-4">
    <input type="text" name="keyword" placeholder="Cari cerita berdasarkan mood atau judul..." class="form-control w-50 mx-auto border border-primary">
    <button type="submit" class="btn btn-dark mt-2">Cari Cerita 🔍</button>
  </form>

  <div class="row mt-4">
    <?php foreach ($ceritalist as $cerita): ?>
      <div class="col-md-4 mb-4">
        <div class="card shadow-sm h-100 border-0">
          <img src="img/<?php echo $cerita['gambar']; ?>" class="card-img-top" alt="<?php echo $cerita['judul']; ?>" style="height: 220px; object-fit: cover;">
          <div class="card-body d-flex flex-column text-start">
            <h5 class="card-title"><?php echo $cerita['judul']; ?></h5>
            <p class="card-text text-muted" style="font-size: 0.9rem;"><?php echo $cerita['deskripsi']; ?></p>
            <a href="detail-resep.php?id=<?php echo $cerita['id']; ?>" class="btn btn-outline-danger mt-auto btn-sm">Baca Cerita</a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <div class="mt-5">
    <p>Baca berdasarkan mood kamu hari ini:</p>
    <a href="cari-resep.php?mood=romantis" class="btn btn-danger m-1">Romantis 💘</a>
    <a href="cari-resep.php?mood=sedih" class="btn btn-secondary m-1">Sedih 😢</a>
    <a href="cari-resep.php?mood=komedi" class="btn btn-warning m-1">Komedi 😂</a>
    <a href="cari-resep.php?mood=horor" class="btn btn-dark m-1">Horor 👻</a>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
