<?php
include "cek-session.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    include 'menu.php';
    $menu = isset($_GET['menu']) ? $_GET['menu'] : "beranda";
    if ($menu == "beranda") {
        include "beranda.php";
      } else if ($menu == "kontak") {
        include "kontak.php";
      } else { 
        echo "<h1>Menu Tidak Dikenal</h1>";
      }
    
    
    ?>
    
</body>
</html>
