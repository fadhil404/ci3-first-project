<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white py-3">
                <h6 class="m-0 fw-bold">Edit Kategori</h6>
            </div>
            <div class="card-body p-4">
                
                <form action="<?= base_url('kategori/edit/'.$k['id_kategori']) ?>" method="POST">
                    <div class="mb-4">
                        <label class="form-label small fw-bold">Nama Kategori</label>
                        <input type="text" name="nama_kategori" class="form-control" value="<?= $k['nama_kategori'] ?>" required>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="<?= base_url('kategori') ?>" class="btn btn-light px-4">Batal</a>
                        <button type="submit" class="btn btn-primary px-4">Update</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>