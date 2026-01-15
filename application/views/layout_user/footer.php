<footer style="background-color: rgba(20, 66, 23, 0.95); color: white; padding-top: 60px; margin-top: 80px; border-top: 4px solid #ffc107;">
    <div class="container">
        <?php $settings = $this->db->get('settings')->row_array(); ?>

        <div class="row g-4 justify-content-between">
            
            <div class="col-lg-4 col-md-6">
                <div class="mb-3">
                    <h4 class="fw-bold text-warning mb-2" style="letter-spacing: -0.5px;">
                        <i class="bi bi-shop me-2"></i><?= $settings['nama_toko'] ?? 'Dapu Utsrah 5' ?>
                    </h4>
                    <p class="text-white opacity-75 small mb-3" style="line-height: 1.6; text-align: justify;">
                        Pusat oleh-oleh khas daerah dengan cita rasa otentik. Menyediakan Bakpia, Bolu, dan aneka cemilan tradisional yang diproduksi fresh setiap hari untuk menjamin kualitas terbaik.
                    </p>
                </div>
                
                <h6 class="fw-bold text-warning small text-uppercase mb-2">Ikuti Kami</h6>
                <div class="d-flex gap-2">
                    <a href="#" class="btn btn-outline-light btn-sm rounded-circle" style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="btn btn-outline-light btn-sm rounded-circle" style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="btn btn-outline-light btn-sm rounded-circle" style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;"><i class="bi bi-whatsapp"></i></a>
                </div>
            </div>

            <div class="col-lg-4 col-md-12">
                <div class="row">
                    <div class="col-6 ps-lg-5">
                        <h6 class="fw-bold text-warning mb-3">Menu Utama</h6>
                        <ul class="list-unstyled">
                            <li class="mb-2"><a href="<?= base_url() ?>" class="text-white text-decoration-none opacity-75 hover-opacity-100 small">Beranda</a></li>
                            <li class="mb-2"><a href="<?= base_url('home/katalog') ?>" class="text-white text-decoration-none opacity-75 hover-opacity-100 small">Semua Produk</a></li>
                            <li class="mb-2"><a href="<?= base_url('home/keranjang') ?>" class="text-white text-decoration-none opacity-75 hover-opacity-100 small">Keranjang</a></li>
                        </ul>
                    </div>

                    <div class="col-6">
                        <h6 class="fw-bold text-warning mb-3">Kategori</h6>
                        <ul class="list-unstyled">
                            <?php 
                            $kat_footer = $this->db->limit(4)->get('kategori')->result_array();
                            foreach($kat_footer as $kf):
                            ?>
                            <li class="mb-2"><a href="<?= base_url('home/katalog?kategori='.$kf['id_kategori']) ?>" class="text-white text-decoration-none opacity-75 hover-opacity-100 small"><?= $kf['nama_kategori'] ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <h6 class="fw-bold text-warning mb-3">Lokasi & Kontak</h6>
                
                <ul class="list-unstyled mb-3">
                    <li class="d-flex text-white opacity-75 small mb-2 align-items-start">
                        <i class="bi bi-geo-alt me-2 text-warning mt-1"></i>
                        <span><?= $settings['alamat_toko'] ?></span>
                    </li>
                    <li class="d-flex text-white opacity-75 small align-items-center">
                        <i class="bi bi-whatsapp me-2 text-warning"></i>
                        <span>+<?= $settings['admin_wa_number'] ?> (Admin)</span>
                    </li>
                </ul>

                <?php if(!empty($settings['link_google_maps'])): ?>
                    <div class="card border-0 shadow rounded-3 overflow-hidden map-symmetry">
                        <?= $settings['link_google_maps'] ?>
                    </div>
                <?php endif; ?>
            </div>

        </div>

        <hr class="border-white opacity-25 mt-5 mb-4">

        <div class="row pb-4">
            <div class="col-12 text-center">
                <p class="small text-white opacity-50 m-0">
                    &copy; <?= date('Y') ?> <strong><?= $settings['nama_toko'] ?? 'Dapu Utsrah 5' ?></strong>. All Rights Reserved. 
                    <span class="mx-2">|</span> 
                    Dibuat dengan <i class="bi bi-heart-fill text-danger mx-1"></i> untuk UMKM Indonesia.
                </p>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    $(document).ready(function(){
        $('.hover-opacity-100').hover(
            function(){ $(this).removeClass('opacity-75').addClass('opacity-100 fw-bold'); },
            function(){ $(this).addClass('opacity-75').removeClass('opacity-100 fw-bold'); }
        );
    });
</script>

<style>
    /* CSS untuk Map agar simetris tingginya dengan kolom teks di sebelah kiri */
    .map-symmetry iframe {
        width: 100% !important;
        height: 150px !important; /* Tinggi fix agar kotak terlihat rapi */
        border: 0;
        display: block;
    }
</style>
</body>
</html>