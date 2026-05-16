<?php
// File utama landing page
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Brownis Premium | Soft & Fudgy</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <!-- Custom CSS -->
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

  <!-- Navbar -->
  <?php include 'components/navbar.php'; ?>

  <!-- Hero Section -->
  <section id="home" class="hero-section">
    <div class="container">
      <div class="row align-items-center min-vh-100">
        
        <div class="col-lg-6 hero-text">
          <span class="hero-badge">Freshly Baked Brownies</span>

          <h1 class="hero-title">
            Brownis Lembut dengan Rasa Coklat yang Bikin Nagih
          </h1>

          <p class="hero-desc">
            Nikmati brownis premium dengan tekstur fudgy, aroma coklat yang kuat,
            dan rasa manis yang pas untuk teman santai, hadiah, atau hampers spesial.
          </p>

          <div class="hero-button">
            <a href="#order" class="btn btn-main">
              Pesan Sekarang
            </a>
            <a href="#produk" class="btn btn-outline-main">
              Lihat Produk
            </a>
          </div>
        </div>

        <div class="col-lg-6 hero-image-wrapper">
          <div class="brownies-shape"></div>

          <!-- Gambar produk utama -->
          <img src="assets/img/brownies-hero.png" alt="Brownis Premium" class="brownies-hero-img">

          <!-- Elemen floating -->
          <div class="floating-card card-one">
            <i class="bi bi-star-fill"></i>
            <span>Best Seller</span>
          </div>

          <div class="floating-card card-two">
            <i class="bi bi-heart-fill"></i>
            <span>Soft & Fudgy</span>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- Keunggulan -->
  <section id="keunggulan" class="section-padding">
    <div class="container">
      <div class="section-heading text-center">
        <span>Kenapa Pilih Kami?</span>
        <h2>Brownis Fresh dengan Kualitas Terbaik</h2>
        <p>
          Dibuat dengan bahan pilihan agar setiap gigitan terasa lembut, manis,
          dan penuh rasa coklat.
        </p>
      </div>

      <div class="row g-4">
        <div class="col-md-6 col-lg-3">
          <div class="feature-card">
            <div class="feature-icon">
              <i class="bi bi-cup-hot-fill"></i>
            </div>
            <h5>Tekstur Fudgy</h5>
            <p>Brownis lembut, padat, dan tidak kering saat dimakan.</p>
          </div>
        </div>

        <div class="col-md-6 col-lg-3">
          <div class="feature-card">
            <div class="feature-icon">
              <i class="bi bi-patch-check-fill"></i>
            </div>
            <h5>Bahan Premium</h5>
            <p>Menggunakan bahan pilihan agar rasa tetap konsisten.</p>
          </div>
        </div>

        <div class="col-md-6 col-lg-3">
          <div class="feature-card">
            <div class="feature-icon">
              <i class="bi bi-box-seam-fill"></i>
            </div>
            <h5>Cocok Hampers</h5>
            <p>Kemasannya rapi dan cocok untuk hadiah spesial.</p>
          </div>
        </div>

        <div class="col-md-6 col-lg-3">
          <div class="feature-card">
            <div class="feature-icon">
              <i class="bi bi-clock-fill"></i>
            </div>
            <h5>Fresh Made</h5>
            <p>Dibuat fresh agar aroma dan teksturnya tetap maksimal.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Produk -->
  <section id="produk" class="section-padding product-section">
    <div class="container">
      <div class="section-heading text-center">
        <span>Varian Brownis</span>
        <h2>Pilih Brownis Favoritmu</h2>
        <p>
          Beberapa varian brownis pilihan yang cocok untuk camilan, acara keluarga,
          atau hadiah untuk orang spesial.
        </p>
      </div>

      <div class="row g-4">

        <div class="col-md-6 col-lg-3">
          <div class="product-card">
            <img src="assets/img/brownies-original.png" alt="Brownis Original">
            <div class="product-body">
              <h5>Brownis Original</h5>
              <p>Rasa coklat klasik dengan tekstur lembut dan fudgy.</p>
              <h6>Rp35.000</h6>
              <a href="#order" class="btn btn-product" data-product="Brownis Original" data-price="35000">
                Pesan
              </a>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-lg-3">
          <div class="product-card">
            <img src="assets/img/brownies-almond.png" alt="Brownis Almond">
            <div class="product-body">
              <h5>Brownis Almond</h5>
              <p>Brownis coklat premium dengan topping almond renyah.</p>
              <h6>Rp45.000</h6>
              <a href="#order" class="btn btn-product" data-product="Brownis Almond" data-price="45000">
                Pesan
              </a>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-lg-3">
          <div class="product-card">
            <img src="assets/img/brownies-cheese.png" alt="Brownis Cheese">
            <div class="product-body">
              <h5>Brownis Cheese</h5>
              <p>Perpaduan coklat lembut dengan topping keju gurih.</p>
              <h6>Rp42.000</h6>
              <a href="#order" class="btn btn-product" data-product="Brownis Cheese" data-price="42000">
                Pesan
              </a>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-lg-3">
          <div class="product-card">
            <img src="assets/img/brownies-lumer.png" alt="Brownis Lumer">
            <div class="product-body">
              <h5>Brownis Lumer</h5>
              <p>Brownis lembut dengan sensasi coklat lumer di dalamnya.</p>
              <h6>Rp48.000</h6>
              <a href="#order" class="btn btn-product" data-product="Brownis Lumer" data-price="48000">
                Pesan
              </a>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- Highlight -->
  <section class="highlight-section">
    <div class="container">
      <div class="row align-items-center g-4">
        <div class="col-lg-6">
          <img src="assets/img/brownies-hampers.png" alt="Brownis Hampers" class="highlight-img">
        </div>

        <div class="col-lg-6">
          <div class="highlight-content">
            <span>Special Package</span>
            <h2>Cocok untuk Hampers dan Hadiah Spesial</h2>
            <p>
              Brownis kami bisa menjadi pilihan hadiah manis untuk ulang tahun,
              acara keluarga, teman kerja, atau orang terdekat.
            </p>

            <a 
              href="#order" 
              class="btn btn-main btn-product" 
              data-product="Brownis Hampers / Special Package" 
              data-price="65000"
            >
              Order Hampers
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Testimoni -->
  <section id="testimoni" class="section-padding">
    <div class="container">
      <div class="section-heading text-center">
        <span>Testimoni</span>
        <h2>Kata Mereka Tentang Brownis Kami</h2>
      </div>

      <div class="row g-4">

        <div class="col-md-4">
          <div class="testimonial-card">
            <div class="stars">
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-fill"></i>
            </div>
            <p>
              “Brownisnya lembut banget, rasa coklatnya kerasa dan nggak bikin eneg.”
            </p>
            <h6>- Rani</h6>
          </div>
        </div>

        <div class="col-md-4">
          <div class="testimonial-card">
            <div class="stars">
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-fill"></i>
            </div>
            <p>
              “Packaging rapi, cocok banget buat hampers. Rasanya juga premium.”
            </p>
            <h6>- Dimas</h6>
          </div>
        </div>

        <div class="col-md-4">
          <div class="testimonial-card">
            <div class="stars">
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-fill"></i>
            </div>
            <p>
              “Pesanan cepat, brownis masih fresh, dan anak-anak di rumah suka.”
            </p>
            <h6>- Sinta</h6>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- FAQ -->
  <section id="faq" class="section-padding">
    <div class="container">
      <div class="section-heading text-center">
        <span>FAQ</span>
        <h2>Pertanyaan yang Sering Ditanyakan</h2>
      </div>

      <div class="row justify-content-center">
        <div class="col-lg-8">
          <div class="accordion faq-accordion" id="faqAccordion">

            <div class="accordion-item">
              <h2 class="accordion-header">
                <button 
                  class="accordion-button" 
                  type="button" 
                  data-bs-toggle="collapse" 
                  data-bs-target="#faqOne"
                >
                  Brownis tahan berapa hari?
                </button>
              </h2>
              <div id="faqOne" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                  Brownis bisa tahan beberapa hari tergantung penyimpanan. Lebih baik disimpan di tempat sejuk atau kulkas.
                </div>
              </div>
            </div>

            <div class="accordion-item">
              <h2 class="accordion-header">
                <button 
                  class="accordion-button collapsed" 
                  type="button" 
                  data-bs-toggle="collapse" 
                  data-bs-target="#faqTwo"
                >
                  Bisa pesan untuk hampers?
                </button>
              </h2>
              <div id="faqTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                  Bisa. Kamu bisa menulis request hampers di bagian catatan pemesanan.
                </div>
              </div>
            </div>

            <div class="accordion-item">
              <h2 class="accordion-header">
                <button 
                  class="accordion-button collapsed" 
                  type="button" 
                  data-bs-toggle="collapse" 
                  data-bs-target="#faqThree"
                >
                  Apakah bisa custom topping?
                </button>
              </h2>
              <div id="faqThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                  Bisa menyesuaikan ketersediaan. Silakan tulis request topping di catatan pesanan.
                </div>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Order Form -->
  <section id="order" class="section-padding order-section">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <div class="order-card">
            <div class="section-heading text-center">
              <span>Pesan Sekarang</span>
              <h2>Form Pemesanan Brownis</h2>
              <p>
                Isi data berikut, lalu pesanan akan langsung masuk ke WhatsApp admin.
              </p>
            </div>

            <form id="orderForm">
              <div class="row g-3">

                <div class="col-md-6">
                  <label for="nama" class="form-label">Nama</label>
                  <input type="text" class="form-control" id="nama" placeholder="Masukkan nama kamu">
                </div>

                <div class="col-md-6">
                  <label for="whatsapp" class="form-label">Nomor WhatsApp</label>
                  <input type="text" class="form-control" id="whatsapp" placeholder="Contoh: 08123456789">
                </div>

                <div class="col-12">
                  <label for="alamat" class="form-label">Alamat</label>
                  <textarea class="form-control" id="alamat" rows="3" placeholder="Masukkan alamat pengiriman"></textarea>
                </div>

                <div class="col-12">
                  <label for="catatan" class="form-label">Catatan</label>
                  <textarea class="form-control" id="catatan" rows="2" placeholder="Opsional: untuk hampers, tanpa kacang, dll"></textarea>
                </div>

                <div class="col-md-6">
                  <label for="produkOrder" class="form-label">Pilih Produk</label>
                  <select class="form-select" id="produkOrder">
                    <option value="Brownis Original" data-price="35000">Brownis Original - Rp35.000</option>
                    <option value="Brownis Almond" data-price="45000">Brownis Almond - Rp45.000</option>
                    <option value="Brownis Cheese" data-price="42000">Brownis Cheese - Rp42.000</option>
                    <option value="Brownis Lumer" data-price="48000">Brownis Lumer - Rp48.000</option>
                    <option value="Brownis Hampers / Special Package" data-price="65000">Brownis Hampers / Special Package - Rp65.000</option>
                  </select>
                </div>

                <div class="col-md-6">
                  <label for="jumlah" class="form-label">Jumlah</label>
                  <div class="quantity-box">
                    <button type="button" class="qty-btn" id="minusBtn">-</button>
                    <input type="number" class="form-control" id="jumlah" value="1" min="1">
                    <button type="button" class="qty-btn" id="plusBtn">+</button>
                  </div>
                </div>

                <div class="col-12">
                  <div class="total-box">
                    <span>Subtotal Produk</span>
                    <h4 id="totalHarga">Rp35.000</h4>
                  </div>
                </div>

                <div class="col-12">
                  <button type="button" class="btn btn-main w-100" id="addToCartBtn">
                    <i class="bi bi-cart-plus me-2"></i>
                    Tambah ke Keranjang
                  </button>
                </div>

                <!-- Keranjang -->
                <div class="col-12">
                  <div class="cart-box">
                    <div class="cart-header">
                      <h5>Keranjang Pesanan</h5>
                      <span id="cartCount">0 item</span>
                    </div>

                    <div id="cartItems" class="cart-items">
                      <p class="cart-empty">Keranjang masih kosong.</p>
                    </div>

                    <div class="cart-total">
                      <span>Total Pesanan</span>
                      <h4 id="cartTotal">Rp0</h4>
                    </div>
                  </div>
                </div>

                <div class="col-12">
                  <button type="submit" class="btn btn-main w-100">
                    <i class="bi bi-bag-check-fill me-2"></i>
                    Checkout Pesanan
                  </button>
                </div>

              </div>
            </form>

          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <?php include 'components/footer.php'; ?>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- GSAP -->
  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>

  <!-- GSAP ScrollTrigger -->
  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>

  <!-- Custom JS -->
  <script src="assets/js/script.js"></script>
</body>
</html>