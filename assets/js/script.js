// Navbar shadow saat scroll
const navbar = document.querySelector(".navbar");

window.addEventListener("scroll", function () {
  if (window.scrollY > 40) {
    navbar.classList.add("scrolled");
  } else {
    navbar.classList.remove("scrolled");
  }
});


// GSAP parallax brownies
if (typeof gsap !== "undefined") {
  gsap.registerPlugin(ScrollTrigger);

  // Animasi gambar brownies utama
  gsap.to(".brownies-hero-img", {
    y: 90,
    scale: 1.08,
    rotate: 2,
    ease: "none",
    scrollTrigger: {
      trigger: ".hero-section",
      start: "top top",
      end: "bottom top",
      scrub: true
    }
  });

  // Animasi shape belakang brownies
  gsap.to(".brownies-shape", {
    y: -60,
    scale: 1.12,
    rotate: -8,
    ease: "none",
    scrollTrigger: {
      trigger: ".hero-section",
      start: "top top",
      end: "bottom top",
      scrub: true
    }
  });

  // Floating card bergerak halus
  gsap.to(".card-one", {
    y: -45,
    x: 25,
    ease: "none",
    scrollTrigger: {
      trigger: ".hero-section",
      start: "top top",
      end: "bottom top",
      scrub: true
    }
  });

  gsap.to(".card-two", {
    y: 45,
    x: -25,
    ease: "none",
    scrollTrigger: {
      trigger: ".hero-section",
      start: "top top",
      end: "bottom top",
      scrub: true
    }
  });

  // Reveal animation tiap section
  const revealItems = document.querySelectorAll(
    ".feature-card, .product-card, .testimonial-card, .order-card, .highlight-img, .highlight-content, .faq-accordion"
  );

  revealItems.forEach((item) => {
    item.classList.add("reveal");

    gsap.to(item, {
      opacity: 1,
      y: 0,
      duration: 0.9,
      ease: "power3.out",
      scrollTrigger: {
        trigger: item,
        start: "top 85%"
      }
    });
  });
}


// Format rupiah
function formatRupiah(angka) {
  return new Intl.NumberFormat("id-ID", {
    style: "currency",
    currency: "IDR",
    minimumFractionDigits: 0
  }).format(angka);
}


// Ambil elemen form
const orderForm = document.getElementById("orderForm");
const produkOrder = document.getElementById("produkOrder");
const jumlahInput = document.getElementById("jumlah");
const totalHarga = document.getElementById("totalHarga");
const minusBtn = document.getElementById("minusBtn");
const plusBtn = document.getElementById("plusBtn");
const addToCartBtn = document.getElementById("addToCartBtn");
const cartItems = document.getElementById("cartItems");
const cartTotal = document.getElementById("cartTotal");
const cartCount = document.getElementById("cartCount");

// Data keranjang
let cart = [];

// Update subtotal produk
function updateTotalHarga() {
  const selectedOption = produkOrder.options[produkOrder.selectedIndex];
  const harga = parseInt(selectedOption.getAttribute("data-price"));
  let jumlah = parseInt(jumlahInput.value) || 1;

  if (jumlah < 1) {
    jumlah = 1;
    jumlahInput.value = 1;
  }

  const total = harga * jumlah;
  totalHarga.textContent = formatRupiah(total);
}

// Hitung total keranjang
function getCartTotal() {
  return cart.reduce((total, item) => total + item.subtotal, 0);
}

// Render keranjang
function renderCart() {
  cartItems.innerHTML = "";

  if (cart.length === 0) {
    cartItems.innerHTML = `<p class="cart-empty">Keranjang masih kosong.</p>`;
  } else {
    cart.forEach((item, index) => {
      const cartItem = document.createElement("div");
      cartItem.classList.add("cart-item");

      cartItem.innerHTML = `
        <div class="cart-item-info">
          <h6>${item.product}</h6>
          <p>${item.qty} x ${formatRupiah(item.price)} = ${formatRupiah(item.subtotal)}</p>
        </div>

        <button type="button" class="cart-remove" data-index="${index}" title="Hapus item">
          <i class="bi bi-trash3-fill"></i>
        </button>
      `;

      cartItems.appendChild(cartItem);
    });
  }

  cartTotal.textContent = formatRupiah(getCartTotal());
  cartCount.textContent = `${cart.length} item`;
}

// Tambah produk ke keranjang
function addToCart() {
  const selectedOption = produkOrder.options[produkOrder.selectedIndex];
  const product = selectedOption.value;
  const price = parseInt(selectedOption.getAttribute("data-price"));
  const qty = parseInt(jumlahInput.value) || 1;

  if (qty < 1) {
    alert("Jumlah produk minimal 1.");
    jumlahInput.value = 1;
    updateTotalHarga();
    return;
  }

  const existingItem = cart.find((item) => item.product === product);

  if (existingItem) {
    existingItem.qty += qty;
    existingItem.subtotal = existingItem.qty * existingItem.price;
  } else {
    cart.push({
      product: product,
      price: price,
      qty: qty,
      subtotal: price * qty
    });
  }

  jumlahInput.value = 1;
  updateTotalHarga();
  renderCart();
}

// Hapus item dari keranjang
cartItems.addEventListener("click", function (e) {
  const removeButton = e.target.closest(".cart-remove");

  if (removeButton) {
    const index = parseInt(removeButton.getAttribute("data-index"));
    cart.splice(index, 1);
    renderCart();
  }
});

// Tombol kurang jumlah
minusBtn.addEventListener("click", function () {
  let jumlah = parseInt(jumlahInput.value) || 1;

  if (jumlah > 1) {
    jumlah--;
    jumlahInput.value = jumlah;
    updateTotalHarga();
  }
});

// Tombol tambah jumlah
plusBtn.addEventListener("click", function () {
  let jumlah = parseInt(jumlahInput.value) || 1;

  jumlah++;
  jumlahInput.value = jumlah;
  updateTotalHarga();
});

// Update subtotal saat produk berubah
produkOrder.addEventListener("change", updateTotalHarga);

// Update subtotal saat jumlah diketik manual
jumlahInput.addEventListener("input", function () {
  if (jumlahInput.value < 1 || jumlahInput.value === "") {
    jumlahInput.value = 1;
  }

  updateTotalHarga();
});

// Klik tombol tambah ke keranjang
addToCartBtn.addEventListener("click", addToCart);

// Klik tombol pesan di card produk
const productButtons = document.querySelectorAll(".btn-product");

productButtons.forEach((button) => {
  button.addEventListener("click", function () {
    const productName = this.getAttribute("data-product");

    for (let i = 0; i < produkOrder.options.length; i++) {
      if (produkOrder.options[i].value === productName) {
        produkOrder.selectedIndex = i;
        break;
      }
    }

    jumlahInput.value = 1;
    updateTotalHarga();
  });
});

// Kirim pesanan ke WhatsApp
orderForm.addEventListener("submit", function (e) {
  e.preventDefault();

  const nama = document.getElementById("nama").value.trim();
  const whatsapp = document.getElementById("whatsapp").value.trim();
  const alamat = document.getElementById("alamat").value.trim();
  const catatan = document.getElementById("catatan").value.trim();

  if (nama === "" || whatsapp === "" || alamat === "") {
    alert("Mohon isi nama, nomor WhatsApp, dan alamat terlebih dahulu.");
    return;
  }

  if (cart.length === 0) {
    alert("Keranjang masih kosong. Tambahkan produk terlebih dahulu.");
    return;
  }

  const nomorAdmin = "6281234567890";

  const listPesanan = cart
    .map((item, index) => {
      return `${index + 1}. ${item.product}
   Jumlah: ${item.qty}
   Harga: ${formatRupiah(item.price)}
   Subtotal: ${formatRupiah(item.subtotal)}`;
    })
    .join("\n\n");

  const pesan =
`Halo kak, saya mau pesan brownis.

Nama: ${nama}
No. WhatsApp: ${whatsapp}

Detail Pesanan:
${listPesanan}

Total Pesanan: ${formatRupiah(getCartTotal())}

Alamat:
${alamat}

Catatan:
${catatan || "-"}

Terima kasih.`;

  const encodedPesan = encodeURIComponent(pesan);
  const whatsappURL = `https://wa.me/${nomorAdmin}?text=${encodedPesan}`;

  window.open(whatsappURL, "_blank");
});

// Set total awal
updateTotalHarga();
renderCart();