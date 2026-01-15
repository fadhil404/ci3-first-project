<div class="row">
    <div class="col-12">
    
        <?php if($this->session->flashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= $this->session->flashdata('success'); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if($this->session->flashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= $this->session->flashdata('error'); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white py-3 border-bottom-0">
                <h6 class="m-0 fw-bold text-dark"><i class="bi bi-gear-fill me-2"></i>Pengaturan Umum</h6>
            </div>
            <div class="card-body p-4">
                
                <form action="<?= base_url('settings/update') ?>" method="POST" enctype="multipart/form-data">
                    
                    <h6 class="fw-bold text-success mb-3"><i class="bi bi-shop me-2"></i>Identitas Toko</h6>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold">Nama Toko</label>
                            <input type="text" name="nama_toko" class="form-control" value="<?= $s['nama_toko'] ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold">No. WhatsApp Admin</label>
                            <div class="input-group">
                                <span class="input-group-text bg-success text-white"><i class="bi bi-whatsapp"></i></span>
                                <input type="number" name="admin_wa_number" class="form-control" value="<?= $s['admin_wa_number'] ?>" required placeholder="628...">
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Alamat Toko</label>
                        <textarea name="alamat_toko" class="form-control" rows="2" required><?= $s['alamat_toko'] ?></textarea>
                    </div>

                    <hr class="my-4">
                    <h6 class="fw-bold text-primary mb-3"><i class="bi bi-credit-card me-2"></i>Info Pembayaran (Transfer)</h6>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label small fw-bold">Nama Bank</label>
                            <input type="text" name="nama_bank" class="form-control" value="<?= $s['nama_bank'] ?>" placeholder="Contoh: BCA">
                        </div>
                        <div class="col-md-5 mb-3">
                            <label class="form-label small fw-bold">Nomor Rekening</label>
                            <input type="text" name="no_rekening" class="form-control" value="<?= $s['no_rekening'] ?>" placeholder="Contoh: 1234567890">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label small fw-bold">Atas Nama</label>
                            <input type="text" name="atas_nama" class="form-control" value="<?= $s['atas_nama'] ?>" placeholder="a.n Pemilik">
                        </div>
                    </div>

                    <hr class="my-4">
                    <h6 class="fw-bold text-danger mb-3"><i class="bi bi-map me-2"></i>Lokasi Toko (Google Maps)</h6>
                    
                    <div class="mb-4">
                        <label class="form-label small fw-bold">Link Embed Map (Iframe src)</label>
                        <textarea name="link_google_maps" class="form-control" rows="3" placeholder='Paste link dari src="..." Google Maps disini'><?= $s['link_google_maps'] ?></textarea>
                        <div class="form-text text-muted small">
                            Cara: Buka Google Maps -> Cari Toko -> Klik Bagikan -> Sematkan Peta -> Copy link di dalam tanda kutip src.
                        </div>
                    </div>

                    <hr class="my-4">
                    <h6 class="fw-bold text-warning mb-3"><i class="bi bi-image me-2"></i>Foto "Tentang Kami" (Home)</h6>
                    
                    <div class="row align-items-center mb-4">
                        <div class="col-md-2">
                            <?php 
                                $img_src = (!empty($s['gambar_tentang'])) ? base_url('assets/uploads/settings/'.$s['gambar_tentang']) : 'https://via.placeholder.com/150';
                            ?>
                            <img src="<?= $img_src ?>" class="img-fluid rounded shadow-sm border" alt="Preview" style="max-height: 100px; width: 100%; object-fit: cover;">
                        </div>
                        <div class="col-md-10">
                            <label class="form-label small fw-bold">Ganti Foto</label>
                            <input type="file" name="gambar_tentang" class="form-control">
                            <div class="form-text text-muted small">
                                Foto ini akan muncul di halaman depan bagian "Sekilas Tentang Kami". <br>
                                Format: JPG/PNG. Biarkan kosong jika tidak ingin mengganti.
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary fw-bold px-4 rounded-pill">
                            <i class="bi bi-save me-1"></i> Simpan Perubahan
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>