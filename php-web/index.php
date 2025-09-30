<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>aplikasi diary</title>
</head>

<body>
  <form action="" method="post">
    username : <input type="text" name="username" id="username" required /><br />
    password : <input type="password" name="password" id="password" required /><br />
    <input type="submit" name="tombol" value="LOGIN" />
  </form>
  <?php
  include "contoh-include.php";
  ?>
</body>

</html>
