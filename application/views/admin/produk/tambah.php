<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white py-3">
                <h6 class="m-0 fw-bold">Tambah Produk Baru</h6>
            </div>
            <div class="card-body p-4">
                
                <?= form_open_multipart('produk/tambah'); ?>
                
                <div class="mb-3">
                    <label class="form-label small fw-bold">Nama Produk</label>
                    <input type="text" name="nama_produk" class="form-control" required placeholder="Contoh: Bakpia Pathok Original">
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-bold">Kategori</label>
                        <select name="id_kategori" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach($kategori as $k): ?>
                                <option value="<?= $k['id_kategori'] ?>"><?= $k['nama_kategori'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-bold">Stok Awal</label>
                        <input type="number" name="stok" class="form-control" value="10">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Harga Satuan (Rp)</label>
                    <input type="number" name="harga" class="form-control" required placeholder="0">
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Deskripsi Produk</label>
                    <textarea name="deskripsi" class="form-control" rows="4" placeholder="Jelaskan rasa, tekstur, atau komposisi..."></textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-bold">Foto Produk</label>
                    <input type="file" name="gambar" class="form-control">
                    <small class="text-muted">Format: JPG, PNG, WEBP. Maks 5MB.</small>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="<?= base_url('produk') ?>" class="btn btn-light px-4">Batal</a>
                    <button type="submit" class="btn btn-primary px-4">Simpan Produk</button>
                </div>

                <?= form_close(); ?>

            </div>
        </div>
    </div>
</div>