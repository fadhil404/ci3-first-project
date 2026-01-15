<div class="container py-5" style="margin-top: 10px;">
    
    <div class="row mb-5 align-items-center">
        <div class="col-lg-6 mb-3 mb-lg-0">
            <h2 class="fw-bold text-success mb-1"><?= $title ?></h2>
            <p class="text-muted m-0 small">Temukan berbagai jajanan lezat khas Dapu Utsrah 5.</p>
        </div>
        <div class="col-lg-6">
            <form action="<?= base_url('home/katalog') ?>" method="GET">
                <div class="input-group shadow-sm rounded-pill overflow-hidden bg-white border">
                    <span class="input-group-text bg-white border-0 ps-3 text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" name="keyword" class="form-control border-0 shadow-none" placeholder="Mau cari cemilan apa hari ini?" value="<?= $this->input->get('keyword') ?>">
                    <button class="btn btn-warning text-dark fw-bold px-4 rounded-pill m-1" type="submit">Cari</button>
                </div>
            </form>
        </div>
    </div>

    <div class="mb-5">
        <div class="d-flex gap-2 overflow-auto pb-2 scroll-hide">
            <a href="<?= base_url('home/katalog') ?>" 
               class="btn btn-sm rounded-pill px-4 fw-bold text-nowrap <?= empty($this->input->get('kategori')) ? 'btn-success' : 'btn-outline-secondary border-0 bg-light text-muted' ?>">
               <i class="bi bi-grid-fill me-1"></i> Semua
            </a>
            
            <?php foreach($kategori_list as $k): ?>
                <?php $isActive = ($this->input->get('kategori') == $k['id_kategori']); ?>
                <a href="<?= base_url('home/katalog?kategori='.$k['id_kategori']) ?>" 
                   class="btn btn-sm rounded-pill px-4 fw-bold text-nowrap <?= $isActive ? 'btn-success shadow' : 'btn-outline-secondary border-0 bg-light text-muted' ?>">
                   <?= $k['nama_kategori'] ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="row g-4">
        <?php if(empty($produk)): ?>
            <div class="col-12 text-center py-5 my-5">
                <div class="mb-3">
                    <i class="bi bi-bag-x display-1 text-muted opacity-25"></i>
                </div>
                <h4 class="fw-bold text-dark">Yah, Produk Tidak Ditemukan...</h4>
                <p class="text-muted mb-4">Coba cari dengan kata kunci lain atau pilih kategori berbeda.</p>
                <a href="<?= base_url('home/katalog') ?>" class="btn btn-outline-success rounded-pill px-4">Lihat Semua Menu</a>
            </div>
        <?php else: ?>
            <?php foreach($produk as $p): ?>
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card card-product h-100 border-0 shadow-sm">
                    
                    <div class="position-absolute top-0 start-0 m-2 z-2">
                        <span class="badge bg-warning text-dark shadow-sm" style="font-size: 0.65rem;">
                            <?= isset($p['nama_kategori']) ? $p['nama_kategori'] : 'Umum' ?>
                        </span>
                    </div>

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
                        <p class="small text-muted mb-3 text-truncate"><?= strip_tags($p['deskripsi']) ?></p>
                        
                        <div class="mt-auto d-flex justify-content-between align-items-center">
                            <span class="fw-bold text-success">Rp <?= number_format($p['harga'], 0, ',', '.') ?></span>
                            
                            <a href="<?= base_url('home/tambah_keranjang/'.$p['id_produk']) ?>" class="btn btn-success btn-sm rounded-circle shadow-sm position-relative z-3 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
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

<style>
    /* CSS Tambahan: Sembunyikan Scrollbar tapi tetap bisa discroll */
    .scroll-hide::-webkit-scrollbar {
        display: none;
    }
    .scroll-hide {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }
    
    /* Efek Hover pada Card */
    .card-product {
        transition: transform 0.2s, box-shadow 0.2s;
        border-radius: 16px;
    }
    .card-product:hover {
        transform: translateY(-5px);
        box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
    }
    
    /* Ukuran Gambar Konsisten */
    .img-product {
        height: 180px;
        object-fit: cover;
        width: 100%;
        transition: transform 0.3s;
    }
    .card-product:hover .img-product {
        transform: scale(1.05);
    }

    /* Responsif untuk HP */
    @media (max-width: 576px) {
        .img-product { height: 140px; }
        .card-body { padding: 0.75rem; }
        .btn-sm { width: 28px; height: 28px; font-size: 0.75rem; }
    }
    
    /* Z-Index Fix */
    .z-2 { z-index: 2; }
    .z-3 { z-index: 3; }
</style>