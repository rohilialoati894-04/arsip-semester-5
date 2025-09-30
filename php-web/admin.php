<?php
include "cek-session.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mamoo</title>
</head>

<body>



  <?php
  include 'menu-admin.php';
  $menu = isset($_GET['menu']) ? $_GET['menu'] : "beranda";
  // $menu = $_GET['menu'];
  // if (isset($menu)) {
  //   echo $_GET['menu'];
  // } else {
  //   echo "menu tidak di kirim";
  // }

  if ($menu == "beranda") {
    include "beranda-admin.php";
  } else if ($menu == "tambah") {
    include "tambahdata.php";
  } else if ($menu == "kontak") {
    include "kontak.php";
  } else {
    echo "<h1>Menu Tidak Dikenal</h1>";
  }


  ?>


  

</body>

</html>