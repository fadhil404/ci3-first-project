<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white py-3">
                <h6 class="m-0 fw-bold">Tambah Banner Baru</h6>
            </div>
            <div class="card-body p-4">
                
                <?= form_open_multipart('banner/tambah'); ?>
                
                <div class="mb-3">
                    <label class="form-label small fw-bold">Judul Banner</label>
                    <input type="text" name="judul" class="form-control" required placeholder="Contoh: Diskon Kemerdekaan">
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Upload Gambar</label>
                    <input type="file" name="gambar" class="form-control" required>
                    <div class="form-text text-muted">Disarankan ukuran 1200x500 px. Format JPG/PNG.</div>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-bold">Status</label>
                    <select name="aktif" class="form-select">
                        <option value="1">Aktif (Tampilkan)</option>
                        <option value="0">Tidak Aktif (Sembunyikan)</option>
                    </select>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="<?= base_url('banner') ?>" class="btn btn-light px-4">Batal</a>
                    <button type="submit" class="btn btn-primary px-4">Simpan Banner</button>
                </div>

                <?= form_close(); ?>

            </div>
        </div>
    </div>
</div>