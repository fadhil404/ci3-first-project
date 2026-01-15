<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white py-3">
                <h6 class="m-0 fw-bold">Edit Banner</h6>
            </div>
            <div class="card-body p-4">
                
                <?= form_open_multipart('banner/edit/'.$b['id_banner']); ?>
                <input type="hidden" name="gambar_lama" value="<?= $b['gambar'] ?>">
                
                <div class="mb-3">
                    <label class="form-label small fw-bold">Judul Banner</label>
                    <input type="text" name="judul" class="form-control" value="<?= $b['judul'] ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Ganti Gambar (Opsional)</label>
                    <div class="row align-items-center">
                        <div class="col-3">
                            <img src="<?= base_url('assets/uploads/banners/'.$b['gambar']) ?>" class="img-fluid rounded border shadow-sm">
                        </div>
                        <div class="col-9">
                            <input type="file" name="gambar" class="form-control">
                            <div class="form-text text-muted">Biarkan kosong jika tidak ingin mengganti gambar.</div>
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-bold">Status</label>
                    <select name="aktif" class="form-select">
                        <option value="1" <?= ($b['aktif'] == 1) ? 'selected' : '' ?>>Aktif (Tampilkan)</option>
                        <option value="0" <?= ($b['aktif'] == 0) ? 'selected' : '' ?>>Tidak Aktif (Sembunyikan)</option>
                    </select>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="<?= base_url('banner') ?>" class="btn btn-light px-4">Batal</a>
                    <button type="submit" class="btn btn-primary px-4">Update Banner</button>
                </div>

                <?= form_close(); ?>

            </div>
        </div>
    </div>
</div>