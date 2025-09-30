<?php
// Ambil data dari file
$reseplist = [];
if (file_exists('data-resep.php')) {
    include 'data-resep.php';
}

// Ambil keyword pencarian
$keyword = isset($_GET['keyword']) ? strtolower(trim($_GET['keyword'])) : '';
$mood = isset($_GET['mood']) ? strtolower(trim($_GET['mood'])) : '';

// Filter hasil
$filtered = array_filter($reseplist, function($resep) use ($keyword, $mood) {
    // Jika keyword dimasukkan
    if ($keyword !== '') {
        return strpos(strtolower($resep['judul']), $keyword) !== false ||
               strpos(strtolower($resep['deskripsi']), $keyword) !== false;
    }
    // Jika mood dimasukkan
    if ($mood !== '') {
        return isset($resep['mood']) && strtolower($resep['mood']) === $mood;
    }

    return false;
});
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Hasil Pencarian</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: #ffe6f0;">
<div class="container py-5">
  <h2 class="mb-4 text-center">Hasil Pencarian Resep</h2>

  <?php if (empty($filtered)): ?>
    <p class="text-center text-muted">Resep tidak ditemukan untuk keyword atau mood yang dimasukkan.</p>
  <?php endif; ?>

  <div class="row">
    <?php foreach ($filtered as $resep): ?>
      <div class="col-md-4 mb-4">
        <div class="card shadow-sm h-100">
          <img src="img/<?php echo $resep['gambar']; ?>" class="card-img-top" alt="<?php echo $resep['judul']; ?>" style="height: 200px; object-fit: cover;">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title"><?php echo $resep['judul']; ?></h5>
            <p class="card-text"><?php echo $resep['deskripsi']; ?></p>
            <a href="detail-resep.php?id=<?php echo $resep['id']; ?>" class="btn btn-outline-primary mt-auto">Lihat Resep</a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <div class="text-center mt-4">
    <a href="admin.php?menu=beranda" class="btn btn-secondary">← Kembali ke Beranda</a>
  </div>
</div>
</body>
</html>
