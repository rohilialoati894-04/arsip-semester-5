<?php

session_start();
session_destroy(); //untuk menghapus session
header('location:index.php');
