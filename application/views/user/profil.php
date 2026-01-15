<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            
            <?php if($this->session->flashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i> <?= $this->session->flashdata('success'); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-success text-white py-3">
                    <h5 class="m-0 fw-bold"><i class="bi bi-person-circle me-2"></i> Profil Saya</h5>
                </div>
                <div class="card-body p-4">
                    
                    <form action="<?= base_url('home/profil') ?>" method="POST">
                        
                        <div class="text-center mb-4">
                            <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center text-success fw-bold fs-1" style="width: 80px; height: 80px;">
                                <?= substr($u['nama'], 0, 1) ?>
                            </div>
                            <div class="mt-2 text-muted small"><?= $u['email'] ?></div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" value="<?= $u['nama'] ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-success">Nomor WhatsApp (Aktif)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-whatsapp text-success"></i></span>
                                <input type="number" name="no_hp" class="form-control" value="<?= $u['no_hp'] ?>" placeholder="Contoh: 62812..." required>
                            </div>
                            <div class="form-text text-muted small">Nomor ini akan digunakan Admin untuk konfirmasi pesanan.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Alamat Lengkap Pengiriman</label>
                            <textarea name="alamat_lengkap" class="form-control" rows="3" placeholder="Jalan, No. Rumah, Kecamatan, Kota..." required><?= $u['alamat_lengkap'] ?></textarea>
                        </div>

                        <hr>
                        
                        <div class="mb-4">
                            <label class="form-label small fw-bold">Ganti Password (Opsional)</label>
                            <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin mengganti">
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-success fw-bold">Simpan Perubahan</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>