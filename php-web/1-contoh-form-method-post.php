<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>

<body>
  <form action="" method="post">
    nama : <input type="text" name="nama" id="nama" /><br />
    usia : <input type="number" name="usia" id="usia" /><br />
    <input type="submit" name="kirim" value="SIMPAN" />
  </form>
  <?php
  if (isset($_POST['kirim'])) {
    //TANGKAP INPUTAN DARI FORM INPUT
    $nm = $_POST['nama'];
    $us = $_POST['usia'];
    echo "$nm | $us";
  }
  ?>
</body>

</html>