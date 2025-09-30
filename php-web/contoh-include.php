<?php
if (isset($_POST['tombol'])) {
  //TANGKAP INPUTAN DARI FORM INPUT
  $user = $_POST['username'];
  $pwd = $_POST['password'];
  if ($user == 'rohil' && $pwd == 'unira') {
    //buat session
    $_SESSION['user_session'] = $user;
    //redirect/pindah ke halaman lain
    header('location:user.php');
  } elseif ($user == 'haechan' && $pwd == 'ganteng') {
    $_SESSION['user_session'] = $user;
    header('location:admin.php');
  } else{
    echo "<h1>Login Gagal</h1>";
  }
}


