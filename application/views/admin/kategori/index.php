<div class="row">
    <div class="col-12">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold m-0"><span class="text-muted fw-light">Admin /</span> Data Kategori</h4>
            <a href="<?= base_url('kategori/tambah') ?>" class="btn btn-primary rounded-pill fw-bold shadow-sm">
                <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
            </a>
        </div>

        <?php if($this->session->flashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> <?= $this->session->flashdata('success'); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if($this->session->flashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= $this->session->flashdata('error'); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white py-3 border-bottom-0">
                <div class="d-flex align-items-center text-muted small">
                    <i class="bi bi-info-circle me-2"></i>
                    <span>Kelola kategori untuk mengelompokkan produk di toko Anda.</span>
                </div>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-secondary small text-uppercase">
                            <tr>
                                <th class="ps-4 py-3" width="5%">No</th>
                                <th class="py-3" width="75%">Nama Kategori</th>
                                <th class="text-end pe-4 py-3" width="20%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="border-top-0">
                            <?php if(empty($kategori)): ?>
                                <tr>
                                    <td colspan="3" class="text-center py-5 text-muted">
                                        <i class="bi bi-grid display-4 d-block mb-3 opacity-25"></i>
                                        Belum ada kategori data. Silakan tambah baru.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php $no=1; foreach($kategori as $k): ?>
                                <tr>
                                    <td class="ps-4 text-muted fw-bold"><?= $no++ ?></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-initial rounded bg-label-primary me-3 bg-primary bg-opacity-10 text-primary fw-bold d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <?= strtoupper(substr($k['nama_kategori'], 0, 1)) ?>
                                            </div>
                                            <span class="fw-bold text-dark"><?= $k['nama_kategori'] ?></span>
                                        </div>
                                    </td>
                                    <td class="text-end pe-4">
                                        <a href="<?= base_url('kategori/edit/'.$k['id_kategori']) ?>" class="btn btn-icon btn-sm btn-light text-info me-2" title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <a href="<?= base_url('kategori/hapus/'.$k['id_kategori']) ?>" class="btn btn-icon btn-sm btn-light text-danger" title="Hapus" onclick="return confirm('Hapus kategori ini? Produk dalam kategori ini mungkin akan kehilangan kategorinya.')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div class="card-footer bg-white border-top py-3 text-muted small">
                Total Kategori: <strong><?= count($kategori) ?></strong> data.
            </div>
        </div>
    </div>
</div>

<style>
    /* Custom Style untuk Tombol Aksi Bulat */
    .btn-icon {
        width: 32px;
        height: 32px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        transition: all 0.2s;
    }
    .btn-icon:hover {
        transform: scale(1.1);
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
</style>