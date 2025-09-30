<?php
session_start();
if (empty($_SESSION['user_session'])) {
  header('location:index.php');
}
