<div id="heroCarousel" class="carousel slide shadow-sm" data-bs-ride="carousel">
    <div class="carousel-indicators">
        <?php if(!empty($banners)): foreach($banners as $key => $b): ?>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="<?= $key ?>" class="<?= ($key == 0) ? 'active' : '' ?>" aria-current="true"></button>
        <?php endforeach; endif; ?>
    </div>

    <div class="carousel-inner">
        <?php if(empty($banners)): ?>
            <div class="carousel-item active">
                <div style="height: 500px; background: linear-gradient(rgba(20, 66, 23, 0.8), rgba(20, 66, 23, 0.6)), url('https://img.freepik.com/free-photo/bakpia-pathok-indonesian-traditional-snack-dessert_1150-38437.jpg'); background-size: cover; background-position: center; display: flex; align-items: center; justify-content: center; text-align: center;">
                    <div class="text-white p-4">
                        <h1 class="display-4 fw-bold mb-3">Selamat Datang di Dapu Utsrah 5</h1>
                        <p class="lead mb-4">Pusat oleh-oleh khas daerah terlengkap dan terpercaya.</p>
                        <a href="<?= base_url('home/katalog') ?>" class="btn btn-warning btn-lg rounded-pill px-5 fw-bold">Belanja Sekarang</a>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <?php foreach($banners as $key => $b): ?>
            <div class="carousel-item <?= ($key == 0) ? 'active' : '' ?>">
                <div class="position-relative">
                    <img src="<?= base_url('assets/uploads/banners/'.$b['gambar']) ?>" class="d-block w-100" style="height: 500px; object-fit: cover; object-position: center;" alt="<?= $b['judul'] ?>" onerror="this.src='https://via.placeholder.com/1200x500'">
                    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.3);"></div>
                    <div class="carousel-caption d-none d-md-block pb-5">
                        <h2 class="display-5 fw-bold text-white text-shadow"><?= $b['judul'] ?></h2>
                        <a href="<?= base_url('home/katalog') ?>" class="btn btn-success mt-3 px-4 rounded-pill shadow">Lihat Menu</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    
    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
    </button>
</div>

<section class="container" style="margin-top: -50px; position: relative; z-index: 10;">
    <div class="row g-4 justify-content-center">
        <div class="col-md-4">
            <div class="p-4 border-0 rounded-4 h-100 text-center shadow-sm card-hover-effect" style="background: white;">
                <div class="fs-1 text-warning mb-3"><i class="bi bi-fire"></i></div>
                <h5 class="fw-bold text-success">Fresh From Oven</h5>
                <p class="text-muted small mb-0">Diproduksi setiap hari untuk menjamin kesegaran dan cita rasa terbaik saat Anda terima.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4 border-0 rounded-4 h-100 text-center shadow-sm card-hover-effect" style="background: white;">
                <div class="fs-1 text-warning mb-3"><i class="bi bi-star-fill"></i></div>
                <h5 class="fw-bold text-success">Rasa Otentik</h5>
                <p class="text-muted small mb-0">Menggunakan resep turun temurun yang menjaga keaslian rasa khas daerah.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4 border-0 rounded-4 h-100 text-center shadow-sm card-hover-effect" style="background: white;">
                <div class="fs-1 text-warning mb-3"><i class="bi bi-box2-heart-fill"></i></div>
                <h5 class="fw-bold text-success">Kemasan Aman</h5>
                <p class="text-muted small mb-0">Dikemas secara higienis dan rapi, sangat cocok untuk dijadikan oleh-oleh keluarga.</p>
            </div>
        </div>
    </div>
</section>

<section id="tentang-kami" class="container py-5 mt-4">
    <div class="row align-items-center">
        <div class="col-lg-6 mb-4 mb-lg-0">
            <?php 
                // Ambil data settings
                $set = $this->db->get('settings')->row_array();
                
                // Cek apakah admin sudah upload gambar? Jika belum, pakai gambar default Freepik
                $img_about = (!empty($set['gambar_tentang'])) 
                    ? base_url('assets/uploads/settings/'.$set['gambar_tentang']) 
                    : 'https://img.freepik.com/free-photo/female-baker-holding-tray-with-freshly-baked-croissants_23-2147864195.jpg';
            ?>
            <img src="<?= $img_about ?>" class="img-fluid rounded-4 shadow" alt="Tentang Kami" style="width: 100%; object-fit: cover;">
        </div>
        <div class="col-lg-6 ps-lg-5">
            <span class="text-warning fw-bold text-uppercase small">Sekilas Tentang Kami</span>
            <h2 class="fw-bold text-success mb-3">Dapu Utsrah 5</h2>
            <p class="text-muted" style="line-height: 1.8;">
                Kami adalah pusat oleh-oleh yang berkomitmen menghadirkan cita rasa tradisional dengan kualitas premium. 
                Berdiri sejak lama, Dapu Utsrah 5 menjadi pilihan utama wisatawan dan warga lokal untuk mendapatkan Bakpia, Bolu, dan aneka jajanan pasar yang nikmat.
            </p>
            <ul class="list-unstyled mt-3">
                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> 100% Halal & Higienis</li>
                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Bahan Baku Pilihan</li>
                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Harga Terjangkau</li>
            </ul>
        </div>
    </div>
</section>

<section id="produk-terbaru" class="py-5" style="background-color: #f8f9fa;">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <span class="text-warning fw-bold text-uppercase small">Katalog Pilihan</span>
                <h3 class="fw-bold m-0 text-success">Menu Favorit Pelanggan</h3>
            </div>
            <a href="<?= base_url('home/katalog') ?>" class="btn btn-outline-success btn-sm rounded-pill px-3">Lihat Semua <i class="bi bi-arrow-right"></i></a>
        </div>

        <?php if($this->session->flashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                <i class="bi bi-check-circle me-2"></i> <?= $this->session->flashdata('success'); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <?php if(empty($produk)): ?>
                <div class="col-12 text-center py-5">
                    <div class="text-muted fs-1 mb-3"><i class="bi bi-bag-x"></i></div>
                    <h5>Produk belum tersedia saat ini.</h5>
                </div>
            <?php else: ?>
                <?php 
                // Batasi hanya tampilkan 8 produk di home
                $limit_produk = array_slice($produk, 0, 8);
                foreach($limit_produk as $p): 
                ?>
                <div class="col-6 col-md-3">
                    <div class="card card-product h-100 border-0 shadow-sm">
                        <?php if(isset($p['nama_kategori'])): ?>
                        <div class="position-absolute top-0 start-0 m-3 z-2">
                            <span class="badge bg-warning text-dark shadow-sm">
                                <?= $p['nama_kategori'] ?>
                            </span>
                        </div>
                        <?php endif; ?>

                        <a href="<?= base_url('home/detail/'.$p['id_produk']) ?>" class="overflow-hidden bg-light" style="border-radius: 16px 16px 0 0;">
                            <img src="<?= base_url('assets/uploads/produk/'.$p['gambar']) ?>" 
                                 class="card-img-top img-product" 
                                 alt="<?= $p['nama_produk'] ?>"
                                 onerror="this.src='https://via.placeholder.com/300x220?text=No+Image'">
                        </a>
                        
                        <div class="card-body p-3 d-flex flex-column">
                            <h6 class="card-title fw-bold text-truncate mb-1">
                                <a href="<?= base_url('home/detail/'.$p['id_produk']) ?>" class="text-dark text-decoration-none stretched-link">
                                    <?= $p['nama_produk'] ?>
                                </a>
                            </h6>
                            <p class="small text-muted mb-3 text-truncate"><?= $p['deskripsi'] ?></p>
                            
                            <div class="mt-auto d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-success">Rp <?= number_format($p['harga'], 0, ',', '.') ?></span>
                                
                                <a href="<?= base_url('home/tambah_keranjang/'.$p['id_produk']) ?>" class="btn btn-success btn-sm rounded-circle shadow-sm position-relative z-3" style="width: 35px; height: 35px; display: flex; align-items: center; justify-content: center;">
                                    <i class="bi bi-cart-plus"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<style>
    .card-hover-effect { transition: transform 0.3s ease; }
    .card-hover-effect:hover { transform: translateY(-10px); }
    .text-shadow { text-shadow: 2px 2px 4px rgba(0,0,0,0.5); }
    
    /* Perbaikan agar tombol cart bisa diklik meski ada stretched-link */
    .z-2 { z-index: 2; }
    .z-3 { z-index: 3; }
</style>