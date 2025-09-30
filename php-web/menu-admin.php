<?php
  $currentPage = basename($_SERVER['PHP_SELF']);
?>

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm px-4 py-3">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="#">
      Mamoo 🍳
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link <?= ($currentPage == 'beranda-admin.php') ? 'active text-primary fw-bold' : '' ?>" href="beranda-admin.php">ResepKu</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= ($currentPage == 'tambahdata.php') ? 'active text-primary fw-bold' : '' ?>" href="tambahdata.php">Tambah</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= ($currentPage == 'kontak.php') ? 'active text-primary fw-bold' : '' ?>" href="kontak.php">Kontak</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-danger fw-bold" href="logout.php">Logout</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
