<?php
include "cek-session.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Resep - Mamoo</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: #ffe6f0;">

<?php include 'menu-admin.php'; ?>

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
      <h2 class="mb-4 text-center fw-bold">Tambah Resep Baru 🍽️</h2>

      <form action="simpan-resep.php" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
          <label for="judul" class="form-label">Judul Resep</label>
          <input type="text" class="form-control" id="judul" name="judul" placeholder="Contoh: Nasi Goreng Spesial" required>
        </div>

        <div class="mb-3">
          <label for="deskripsi" class="form-label">Deskripsi</label>
          <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4" placeholder="Tuliskan deskripsi singkat resep..." required></textarea>
        </div>

        <div class="mb-3">
          <label for="gambar" class="form-label">Upload Gambar</label>
          <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*" required>
        </div>

        <div class="text-center">
          <button type="submit" class="btn btn-primary px-4">Simpan Resep</button>
        </div>
      </form>
    </div>
  </div>
</div>

</body>
</html>
