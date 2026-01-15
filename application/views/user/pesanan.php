<div class="container py-5">
    <div class="row mb-4">
        <div class="col-12">
            <h3 class="fw-bold" style="color: var(--warna-utama);">Riwayat Pesanan</h3>
            <p class="text-muted">Pantau status pesanan Anda di sini.</p>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-9">
            <?php if(empty($pesanan)): ?>
                <div class="text-center py-5 border rounded bg-white">
                    <div class="fs-1 text-muted mb-3"><i class="bi bi-receipt"></i></div>
                    <h5>Belum ada pesanan.</h5>
                    <a href="<?= base_url('home/katalog') ?>" class="btn btn-primary mt-3">Mulai Belanja</a>
                </div>
            <?php else: ?>
                <?php foreach($pesanan as $row): ?>
                    <div class="card border-0 shadow-sm mb-3 card-product">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <h6 class="fw-bold mb-1">Order ID: #<?= $row['id_pesanan'] ?></h6>
                                    <small class="text-muted"><i class="bi bi-calendar3 me-1"></i> <?= date('d M Y H:i', strtotime($row['created_at'])) ?></small>
                                </div>
                                <?php 
                                    // Logika Badge Status
                                    $status = $row['status'];
                                    $badge_class = 'bg-secondary';
                                    if($status == 'Menunggu Pembayaran') $badge_class = 'bg-warning text-dark';
                                    if($status == 'Proses') $badge_class = 'bg-info text-white';
                                    if($status == 'Dikirim') $badge_class = 'bg-primary';
                                    if($status == 'Selesai') $badge_class = 'bg-success';
                                    if($status == 'Batal') $badge_class = 'bg-danger';
                                ?>
                                <span class="badge rounded-pill <?= $badge_class ?> px-3 py-2">
                                    <?= $status ?>
                                </span>
                            </div>
                            
                            <hr class="opacity-10">
                            
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <small class="text-muted d-block">Total Belanja</small>
                                    <span class="fw-bold fs-5 text-dark">Rp <?= number_format($row['total_bayar'], 0, ',', '.') ?></span>
                                </div>
                                <a href="<?= base_url('home/detail_pesanan/'.$row['id_pesanan']) ?>" class="btn btn-outline-primary btn-sm px-4">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>