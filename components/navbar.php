<?php
// Komponen navbar
?>

<nav class="navbar navbar-expand-lg fixed-top">
  <div class="container">

    <!-- Logo / Brand -->
    <a class="navbar-brand fw-bold" href="#home">
      Brown<span>is</span>
    </a>

    <!-- Tombol menu mobile -->
    <button 
      class="navbar-toggler" 
      type="button" 
      data-bs-toggle="collapse" 
      data-bs-target="#navbarNav" 
      aria-controls="navbarNav" 
      aria-expanded="false" 
      aria-label="Toggle navigation"
    >
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Menu navbar -->
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-lg-center">

        <li class="nav-item">
          <a class="nav-link" href="#home">Beranda</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="#keunggulan">Keunggulan</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="#produk">Produk</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="#testimoni">Testimoni</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="#faq">FAQ</a>
        </li>

        <li class="nav-item ms-lg-3 mt-3 mt-lg-0">
          <a class="btn btn-main btn-navbar" href="#order">
            Pesan Sekarang
          </a>
        </li>

      </ul>
    </div>

  </div>
</nav>