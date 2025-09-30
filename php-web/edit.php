<?php
// Ambil ID dari URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : -1;

// Muat data dari file
$ceritalist = [];
if (file_exists('data-resep.php')) {
    include 'data-resep.php';
}

// Cari data resep berdasarkan ID
$index = -1;
foreach ($ceritalist as $i => $cerita) {
    if ($cerita['id'] == $id) {
        $index = $i;
        break;
    }
}

if ($index === -1) {
    echo "Data resep tidak ditemukan.";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil data input
    $judul = $_POST['judul'];
    $deskripsi = $_POST['deskripsi'];
    $gambar = $ceritalist[$index]['gambar']; // default gambar lama

    // Jika upload gambar baru
    if (!empty($_FILES['gambar']['name'])) {
        $uploadDir = 'img/';
        $uploadFile = $uploadDir . basename($_FILES['gambar']['name']);
        if (move_uploaded_file($_FILES['gambar']['tmp_name'], $uploadFile)) {
            $gambar = $_FILES['gambar']['name'];
        }
    }

    // Update data
    $ceritalist[$index]['judul'] = $judul;
    $ceritalist[$index]['deskripsi'] = $deskripsi;
    $ceritalist[$index]['gambar'] = $gambar;

    // Simpan ulang ke file
    file_put_contents('data-resep.php', "<?php\n\$reseplist = " . var_export($ceritalist, true) . ";\n?>");

    header("Location: admin.php?menu=beranda");
    exit;
}

$cerita = $ceritalist[$index];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit cerita</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
      <h2 class="mb-4 text-center fw-bold">Edit cerita 🍽️</h2>

      <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $id ?>">

        <div class="mb-3">
          <label for="judul" class="form-label">Judulcerita</label>
          <input type="text" class="form-control" id="judul" name="judul" value="<?= htmlspecialchars($cerita['judul']) ?>" required>
        </div>

        <div class="mb-3">
          <label for="deskripsi" class="form-label">Deskripsi</label>
          <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4" required><?= htmlspecialchars($cerita['deskripsi']) ?></textarea>
        </div>

        <div class="mb-3">
          <label for="gambar" class="form-label">Upload Gambar Baru (Opsional)</label>
          <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*">
          <small class="text-muted">Gambar saat ini: <?= htmlspecialchars($cerita['gambar']) ?></small>
        </div>

        <div class="text-center">
          <button type="submit" class="btn btn-success px-4">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
</div>
</body>
</html>
