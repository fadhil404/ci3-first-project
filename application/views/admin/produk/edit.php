<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white py-3">
                <h6 class="m-0 fw-bold">Edit Produk</h6>
            </div>
            <div class="card-body p-4">
                
                <?= form_open_multipart('produk/edit/'.$p['id_produk']); ?>
                <input type="hidden" name="id_produk" value="<?= $p['id_produk'] ?>">
                <input type="hidden" name="gambar_lama" value="<?= $p['gambar'] ?>">
                
                <div class="mb-3">
                    <label class="form-label small fw-bold">Nama Produk</label>
                    <input type="text" name="nama_produk" class="form-control" value="<?= $p['nama_produk'] ?>" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-bold">Kategori</label>
                        <select name="id_kategori" class="form-select" required>
                            <?php foreach($kategori as $k): ?>
                                <option value="<?= $k['id_kategori'] ?>" <?= ($k['id_kategori'] == $p['id_kategori']) ? 'selected' : '' ?>>
                                    <?= $k['nama_kategori'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-bold">Stok</label>
                        <input type="number" name="stok" class="form-control" value="<?= $p['stok'] ?>">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Harga Satuan (Rp)</label>
                    <input type="number" name="harga" class="form-control" value="<?= $p['harga'] ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Deskripsi Produk</label>
                    <textarea name="deskripsi" class="form-control" rows="4"><?= $p['deskripsi'] ?></textarea>
                </div>

                <div class="mb-4">
                    <div class="row align-items-center">
                        <div class="col-2">
                            <img src="<?= base_url('assets/uploads/produk/'.$p['gambar']) ?>" class="img-fluid rounded border" alt="Lama">
                        </div>
                        <div class="col-10">
                            <label class="form-label small fw-bold">Ganti Foto (Opsional)</label>
                            <input type="file" name="gambar" class="form-control">
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="<?= base_url('produk') ?>" class="btn btn-light px-4">Batal</a>
                    <button type="submit" class="btn btn-primary px-4">Update Produk</button>
                </div>

                <?= form_close(); ?>

            </div>
        </div>
    </div>
</div>