<?php
// Cek apakah file sudah ada
if (file_exists('data-resep.php')) {
    include 'data-resep.php';
} else {
    $reseplist = [];
}

$judul = $_POST['judul'];
$deskripsi = $_POST['deskripsi'];
$gambar = $_FILES['gambar']['name'];
$tmp = $_FILES['gambar']['tmp_name'];

// Simpan gambar ke folder img/
move_uploaded_file($tmp, "img/" . $gambar);

// Cari ID terakhir
$lastId = 0;
foreach ($ceritalist as $cerita) {
    if ($cerita['id'] > $lastId) $lastId = $cerita['id'];
}
$newId = $lastId + 1;

// Tambah data baru ke array lama
$cerialist[] = [
    'id' => $newId,
    'judul' => $judul,
    'deskripsi' => $deskripsi,
    'gambar' => $gambar
];

// Simpan semua data ke file kembali
$phpContent = "<?php\n\$reseplist = " . var_export($ceritalist, true) . ";\n?>";
file_put_contents('data-resep.php', $phpContent);

header("Location: user.php");
header("Location: admin.php");
exit();
?>
