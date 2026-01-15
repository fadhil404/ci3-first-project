<style>
    /* 1. CSS AGAR ELEMENT MENEMPEL SAAT SCROLL (STICKY) */
    /* Hanya aktif di layar Laptop/Desktop (min-width: 992px) */
    @media (min-width: 992px) {
        .sticky-box {
            position: sticky;
            top: 90px; /* Jarak dari langit-langit browser */
            z-index: 10;
        }
        .sticky-image {
            position: sticky;
            top: 90px; /* Samakan tingginya dengan box kanan */
            z-index: 9;
        }
    }
    
    /* Input Number Custom */
    .input-qty {
        max-width: 60px;
        text-align: center;
        border: none;
        font-weight: bold;
    }

    /* 2. HILANGKAN PANAH INPUT NUMBER */
    input[type=number]::-webkit-outer-spin-button,
    input[type=number]::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
    input[type=number] { -moz-appearance: textfield; }

    /* Style untuk tombol Plus/Minus */
    .btn-qty-action {
        border: none;
        background: transparent;
        color: #198754;
        font-weight: bold;
        width: 30px;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: background 0.2s;
    }
    .btn-qty-action:hover {
        background-color: #e9ecef;
        border-radius: 4px;
    }
</style>

<div class="container py-4" style="margin-top: 20px;">
    
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="<?= base_url() ?>" class="text-decoration-none text-success">Beranda</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('home/katalog') ?>" class="text-decoration-none text-success">Katalog</a></li>
            <li class="breadcrumb-item active text-dark" aria-current="page"><?= $p['nama_produk'] ?></li>
        </ol>
    </nav>

    <div class="row g-4">
        
        <div class="col-lg-5">
            <div class="card border-0 p-2 shadow-sm rounded-4 overflow-hidden sticky-image">
                <div class="position-relative">
                    <img src="<?= base_url('assets/uploads/produk/'.$p['gambar']) ?>" 
                         class="img-fluid rounded-3 w-100 object-fit-cover" 
                         style="max-height: 450px;"
                         alt="<?= $p['nama_produk'] ?>"
                         onerror="this.src='https://via.placeholder.com/600x600?text=No+Image'">
                    
                    <?php if($p['stok'] == 0): ?>
                        <div class="position-absolute top-50 start-50 translate-middle">
                            <span class="badge bg-danger fs-5 px-4 py-2 shadow">HABIS</span>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="d-flex gap-2 mt-2 justify-content-center">
                    <div class="border rounded p-1" style="width: 60px; height: 60px; cursor: pointer;">
                        <img src="<?= base_url('assets/uploads/produk/'.$p['gambar']) ?>" class="w-100 h-100 object-fit-cover rounded" onerror="this.src='https://via.placeholder.com/60'">
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <h1 class="fw-bold fs-4 mb-2"><?= $p['nama_produk'] ?></h1>
            
            <div class="d-flex align-items-center mb-3">
                <span class="fs-4 fw-bold text-dark">Rp <?= number_format($p['harga'], 0, ',', '.') ?></span>
                <span class="badge bg-success bg-opacity-10 text-success ms-3 border border-success border-opacity-25 px-2">
                    <?= $p['nama_kategori'] ?>
                </span>
            </div>

            <hr class="opacity-25 my-4">

            <div class="mb-4">
                <h6 class="fw-bold text-success mb-2">Detail Produk</h6>
                <p class="text-secondary small mb-1">Kondisi: <span class="text-dark fw-medium">Baru</span></p>
                <p class="text-secondary small mb-1">Min. Pemesanan: <span class="text-dark fw-medium">1 Buah</span></p>
                <p class="text-secondary small mb-0">Etalase: <span class="text-success fw-bold text-decoration-underline pointer"><?= $p['nama_kategori'] ?></span></p>
            </div>

            <div class="mb-4">
                <h6 class="fw-bold text-dark mb-2">Deskripsi Produk</h6>
                <div class="text-muted small" style="line-height: 1.7; text-align: justify;">
                    <?= nl2br($p['deskripsi']) ?>
                    <br><br>
                    <p><em>(Catatan: Produk ini dibuat dengan bahan-bahan pilihan yang berkualitas tinggi, tanpa pengawet buatan, dan diproses secara higienis setiap hari.)</em></p>
                </div>
            </div>
            
            <div class="d-flex align-items-start gap-3 p-3 bg-light rounded-3 border border-light">
                <i class="bi bi-truck text-success fs-5"></i>
                <div>
                    <h6 class="fw-bold text-dark mb-1 small">Pengiriman</h6>
                    <p class="text-muted small m-0">Dikirim dari <span class="fw-bold">Toko Pusat</span>. Pastikan alamat Anda sudah benar saat checkout.</p>
                </div>
            </div>
        </div>

        <div class="col-lg-3">
            <div class="card border rounded-4 shadow-sm p-3 sticky-box">
                <h6 class="fw-bold mb-3">Atur jumlah dan catatan</h6>
                
                <form action="<?= base_url('home/tambah_keranjang/'.$p['id_produk']) ?>" method="POST" id="formCart">
                    
                    <div class="d-flex align-items-center justify-content-between mb-3 p-2 border rounded">
                        <div class="d-flex align-items-center border rounded px-1" style="height: 35px;">
                            <button type="button" class="btn-qty-action" id="btn-minus">-</button>
                            
                            <input type="number" name="qty" id="qty_input" class="form-control form-control-sm border-0 text-center p-0" style="width: 40px;" value="1" min="1" max="<?= $p['stok'] ?>" readonly>
                            
                            <button type="button" class="btn-qty-action" id="btn-plus">+</button>
                        </div>
                        <div class="small text-muted">
                            Stok: <span class="fw-bold <?= $p['stok'] > 5 ? 'text-dark' : 'text-danger' ?>"><?= $p['stok'] ?></span>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="text-muted small">Subtotal</span>
                        <h5 class="fw-bold m-0" id="display_subtotal">Rp <?= number_format($p['harga'], 0, ',', '.') ?></h5>
                    </div>

                    <?php if($p['stok'] > 0): ?>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success fw-bold py-2 rounded-3">
                                <i class="bi bi-plus-lg me-1"></i> Keranjang
                            </button>
                            <button type="button" class="btn btn-outline-success fw-bold py-2 rounded-3">
                                Beli Langsung
                            </button>
                        </div>
                    <?php else: ?>
                        <div class="d-grid">
                            <button type="button" class="btn btn-secondary py-2 rounded-3" disabled>Stok Habis</button>
                        </div>
                    <?php endif; ?>
                    
                    <div class="d-flex justify-content-center gap-3 mt-3 pt-3 border-top">
                        <a href="#" class="text-decoration-none text-muted small fw-bold"><i class="bi bi-chat-text me-1"></i> Chat</a>
                        <a href="#" class="text-decoration-none text-muted small fw-bold"><i class="bi bi-heart me-1"></i> Wishlist</a>
                        <a href="#" class="text-decoration-none text-muted small fw-bold"><i class="bi bi-share me-1"></i> Share</a>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // 1. Inisialisasi Variable
    const hargaSatuan = <?= $p['harga'] ?>;
    const maxStok = <?= $p['stok'] ?>;
    
    const inputQty = document.getElementById('qty_input');
    const btnMinus = document.getElementById('btn-minus');
    const btnPlus = document.getElementById('btn-plus');
    const displaySubtotal = document.getElementById('display_subtotal');

    // 2. Fungsi Update Tampilan Harga
    function updateDisplay() {
        let currentQty = parseInt(inputQty.value);
        let total = currentQty * hargaSatuan;
        
        // Format ke Rupiah
        let formatted = new Intl.NumberFormat('id-ID', { 
            style: 'currency', 
            currency: 'IDR', 
            minimumFractionDigits: 0 
        }).format(total);
        
        // Update teks subtotal
        displaySubtotal.innerText = formatted;
    }

    // 3. Event Listener Tombol Minus
    if(btnMinus) {
        btnMinus.addEventListener('click', function() {
            let currentVal = parseInt(inputQty.value);
            if (currentVal > 1) {
                inputQty.value = currentVal - 1;
                updateDisplay();
            }
        });
    }

    // 4. Event Listener Tombol Plus
    if(btnPlus) {
        btnPlus.addEventListener('click', function() {
            let currentVal = parseInt(inputQty.value);
            if (currentVal < maxStok) {
                inputQty.value = currentVal + 1;
                updateDisplay();
            } else {
                alert('Maksimal stok yang tersedia hanya ' + maxStok);
            }
        });
    }
});
</script>