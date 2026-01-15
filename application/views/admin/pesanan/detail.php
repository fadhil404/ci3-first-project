<div class="row">
    <div class="col-lg-4 mb-4">
        
        <?php if($this->session->flashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= $this->session->flashdata('success'); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card border-0 shadow-sm rounded-4 mb-3">
            <div class="card-header bg-white py-3">
                <h6 class="m-0 fw-bold">Update Status Pesanan</h6>
            </div>
            <div class="card-body">
                <form action="<?= base_url('pesanan/update_status/'.$p['id_pesanan']) ?>" method="POST">
                    <label class="form-label small text-muted">Status Saat Ini</label>
                    <select name="status" class="form-select mb-3 fw-bold border-success">
                        <option value="Menunggu Pembayaran" <?= ($p['status'] == 'Menunggu Pembayaran') ? 'selected' : '' ?>>Menunggu Pembayaran</option>
                        <option value="Diproses" <?= ($p['status'] == 'Diproses') ? 'selected' : '' ?>>Diproses (Sedang Disiapkan)</option>
                        <option value="Dikirim" <?= ($p['status'] == 'Dikirim') ? 'selected' : '' ?>>Dikirim (Sedang Diantar)</option>
                        <option value="Selesai" <?= ($p['status'] == 'Selesai') ? 'selected' : '' ?>>Selesai (Diterima)</option>
                        <option value="Batal" <?= ($p['status'] == 'Batal') ? 'selected' : '' ?>>Batalkan Pesanan</option>
                    </select>
                    <button type="submit" class="btn btn-success w-100">Simpan Perubahan</button>
                </form>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Info Penerima</h6>
                <table class="table table-sm table-borderless mb-0">
                    <tr>
                        <td class="text-muted" width="90">Nama</td>
                        <td class="fw-medium">: <?= $p['nama_penerima'] ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted">No. HP</td>
                        <td class="fw-medium">: <?= $p['no_hp'] ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Tanggal</td>
                        <td class="fw-medium">: <?= date('d/m/Y H:i', strtotime($p['created_at'])) ?></td>
                    </tr>
                    <?php if(isset($p['ekspedisi'])): ?>
                    <tr>
                        <td class="text-muted">Ekspedisi</td>
                        <td class="fw-medium">: <?= $p['ekspedisi'] ?></td>
                    </tr>
                    <?php endif; ?>
                    <?php if(isset($p['metode_pembayaran'])): ?>
                    <tr>
                        <td class="text-muted">Bayar Via</td>
                        <td class="fw-medium">: <?= $p['metode_pembayaran'] ?></td>
                    </tr>
                    <?php endif; ?>
                </table>
                <hr class="opacity-10">
                <h6 class="fw-bold mb-2">Alamat Pengiriman</h6>
                <p class="text-secondary small bg-light p-2 rounded mb-0">
                    <?= $p['alamat_lengkap'] ?: '-' ?>
                </p>
                <?php if(isset($p['catatan']) && !empty($p['catatan'])): ?>
                    <div class="mt-3">
                        <h6 class="fw-bold mb-1 text-warning">Catatan Pembeli:</h6>
                        <p class="text-muted small fst-italic">"<?= $p['catatan'] ?>"</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between">
                <h6 class="m-0 fw-bold">Rincian Barang</h6>
                <span class="badge bg-light text-dark border">Order #<?= $p['id_pesanan'] ?></span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">Produk</th>
                                <th>Harga</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end pe-4">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($items as $item): ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <img src="<?= base_url('assets/uploads/produk/'.$item['gambar']) ?>" width="45" height="45" class="rounded border me-3" style="object-fit: cover;" onerror="this.src='https://via.placeholder.com/45'">
                                        <div>
                                            <span class="d-block fw-medium text-dark"><?= $item['nama_produk'] ?></span>
                                        </div>
                                    </div>
                                </td>
                                <td>Rp <?= number_format($item['harga_satuan'], 0, ',', '.') ?></td>
                                <td class="text-center">x<?= $item['qty'] ?></td>
                                <td class="text-end pe-4 fw-bold">Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot class="bg-light">
                            <tr>
                                <td colspan="3" class="text-end py-3"><strong>Total Tagihan</strong></td>
                                <td class="text-end pe-4 py-3"><h5 class="fw-bold text-success m-0">Rp <?= number_format($p['total_bayar'], 0, ',', '.') ?></h5></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white text-end py-3">
                <a href="<?= base_url('pesanan') ?>" class="btn btn-light me-2">Kembali</a>
                <a href="https://wa.me/<?= $p['no_hp'] ?>" target="_blank" class="btn btn-outline-success">
                    <i class="bi bi-whatsapp me-2"></i> Hubungi Pembeli
                </a>
            </div>
        </div> 
        <div class="card border-0 shadow-sm rounded-4 mt-3">
            <div class="card-body">
                <h6 class="fw-bold text-success mb-3"><i class="bi bi-whatsapp me-2"></i>Balas Cepat ke Pelanggan</h6>
                <div class="d-flex gap-2 flex-wrap">
                    
                    <a href="https://wa.me/<?= $p['no_hp'] ?>?text=Halo%20Kak%20<?= urlencode($p['nama_penerima']) ?>%2C%20pesanan%20Kakak%20%23<?= $p['id_pesanan'] ?>%20sudah%20kami%20terima.%20Mohon%20ditunggu%20ya!%20%F0%9F%98%8A" target="_blank" class="btn btn-sm btn-outline-secondary">
                        Pesanan Diterima
                    </a>

                    <a href="https://wa.me/<?= $p['no_hp'] ?>?text=Halo%20Kak%2C%20pembayaran%20untuk%20pesanan%20%23<?= $p['id_pesanan'] ?>%20sudah%20masuk.%20Segera%20kami%20proses.%20Terima%20kasih!%20%F0%9F%99%8F" target="_blank" class="btn btn-sm btn-outline-success">
                        Pembayaran OK
                    </a>

                    <a href="https://wa.me/<?= $p['no_hp'] ?>?text=Halo%20Kak%2C%20pesanan%20%23<?= $p['id_pesanan'] ?>%20sedang%20diantar%20kurir.%20Pastikan%20ada%20orang%20di%20rumah%20ya.%20%F0%9F%9A%9A" target="_blank" class="btn btn-sm btn-outline-primary">
                        Sedang Diantar
                    </a>
                    
                    <?php 
                        // Ambil settings untuk info bank
                        $set = $this->db->get('settings')->row_array(); 
                        if($set):
                    ?>
                    <a href="https://wa.me/<?= $p['no_hp'] ?>?text=Silakan%20transfer%20ke%3A%0A*<?= $set['nama_bank'] ?>*%0ANo.%20<?= $set['no_rekening'] ?>%0Aa.n%20<?= urlencode($set['atas_nama']) ?>%0A%0AJika%20sudah%2C%20mohon%20kirim%20bukti%20transfer%20disini%20ya%20Kak." target="_blank" class="btn btn-sm btn-outline-warning text-dark">
                        Info Rekening
                    </a>
                    <?php endif; ?>

                </div>
            </div>
        </div>

    </div>
</div>