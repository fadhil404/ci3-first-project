<div class="row">
    <div class="col-12">
        
        <?php if($this->session->flashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= $this->session->flashdata('success'); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 fw-bold">Daftar Banner Slider</h6>
                <a href="<?= base_url('banner/tambah') ?>" class="btn btn-primary btn-sm rounded-pill px-3">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Banner
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-secondary">
                            <tr>
                                <th class="ps-4">No</th>
                                <th>Preview Gambar</th>
                                <th>Judul Banner</th>
                                <th>Status</th>
                                <th class="text-end pe-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no=1; foreach($banners as $b): ?>
                            <tr>
                                <td class="ps-4 text-muted"><?= $no++ ?></td>
                                <td>
                                    <img src="<?= base_url('assets/uploads/banners/'.$b['gambar']) ?>" 
                                         class="rounded-3 border shadow-sm" width="120" height="60" style="object-fit: cover;"
                                         onerror="this.src='https://via.placeholder.com/120x60?text=No+Img'">
                                </td>
                                <td class="fw-bold"><?= $b['judul'] ?></td>
                                <td>
                                    <?php if($b['aktif'] == 1): ?>
                                        <span class="badge bg-success bg-opacity-10 text-success">Aktif</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary">Tidak Aktif</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end pe-4">
                                    <a href="<?= base_url('banner/edit/'.$b['id_banner']) ?>" class="btn btn-sm btn-outline-info border-0"><i class="bi bi-pencil-square"></i></a>
                                    <a href="<?= base_url('banner/hapus/'.$b['id_banner']) ?>" class="btn btn-sm btn-outline-danger border-0" onclick="return confirm('Yakin hapus banner ini?')"><i class="bi bi-trash"></i></a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>