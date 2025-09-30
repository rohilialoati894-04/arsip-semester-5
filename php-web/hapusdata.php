<?php
// Baca data resep dari file
$ceritalist = [];
if (file_exists('data-resep.php')) {
    include 'data-resep.php';
}

if (isset($_GET['id'])) {
    $idToDelete = (int)$_GET['id'];
    
    // Cari index yang cocok dengan id
    foreach ($ceritalist as $index => $cerita) {
        if ($cerita['id'] == $idToDelete) {
            unset($ceritalist[$index]);
            $ceritalist = array_values($ceritalist); // Reindex array

            // Simpan ulang ke file data-resep.php
            $dataString = "<?php\n\$reseplist = " . var_export($ceritalist, true) . ";\n?>";
            file_put_contents('data-resep.php', $dataString);

            // Redirect kembali ke admin
            header("Location: admin.php?menu=beranda");
            exit;
        }
    }

    // Kalau id tidak ditemukan
    echo "Data dengan ID $idToDelete tidak ditemukan.";
} else {
    echo "ID tidak diberikan.";
}
?>
