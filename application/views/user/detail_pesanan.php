<div class="container py-5">
    <a href="<?= base_url('home/pesanan') ?>" class="text-decoration-none mb-4 d-inline-block text-muted">
        <i class="bi bi-arrow-left me-2"></i> Kembali ke Riwayat
    </a>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 border-bottom">
                    <h5 class="mb-0 fw-bold">Detail Barang</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">Produk</th>
                                    <th>Harga</th>
                                    <th>Qty</th>
                                    <th class="pe-4 text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($items as $item): ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <img src="<?= base_url('assets/uploads/produk/'.$item['gambar']) ?>" width="50" class="rounded me-3 border">
                                            <span class="fw-medium text-dark"><?= $item['nama_produk'] ?></span>
                                        </div>
                                    </td>
                                    <td>Rp <?= number_format($item['harga_satuan'], 0, ',', '.') ?></td>
                                    <td>x<?= $item['qty'] ?></td>
                                    <td class="pe-4 text-end fw-bold">Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-white text-end py-3">
                    <small class="text-muted me-2">Total Pesanan</small>
                    <span class="fw-bold fs-4 text-primary">Rp <?= number_format($p['total_bayar'], 0, ',', '.') ?></span>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm bg-white mb-4">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Info Pengiriman</h6>
                    <div class="mb-3">
                        <small class="text-muted d-block">Penerima</small>
                        <span class="fw-medium"><?= $p['nama_penerima'] ?></span>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block">No. WhatsApp</small>
                        <span class="fw-medium"><?= $p['no_hp'] ?></span>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block">Alamat</small>
                        <p class="mb-0 small bg-light p-2 rounded"><?= $p['alamat_lengkap'] ?></p>
                    </div>
                    <div class="mb-0">
                        <small class="text-muted d-block">Status Saat Ini</small>
                        <span class="badge bg-success w-100 py-2 mt-1"><?= $p['status'] ?></span>
                    </div>
                </div>
            </div>

            <a href="https://wa.me/628123456789?text=Halo%20Admin%2C%20mau%20tanya%20status%20pesanan%20%23<?= $p['id_pesanan'] ?>" target="_blank" class="btn btn-outline-success w-100">
                <i class="bi bi-whatsapp me-2"></i> Hubungi Admin
            </a>
        </div>
    </div>
</div>