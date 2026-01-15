<div class="row">
    <div class="col-12">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold m-0"><span class="text-muted fw-light">Admin /</span> Data Produk</h4>
            <a href="<?= base_url('produk/tambah') ?>" class="btn btn-primary rounded-pill fw-bold shadow-sm">
                <i class="bi bi-plus-lg me-1"></i> Tambah Produk
            </a>
        </div>

        <?php if($this->session->flashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> <?= $this->session->flashdata('success'); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="card border-0 shadow-sm rounded-4">
            
            <div class="card-header bg-white py-3 border-bottom-0">
                <div class="row g-3 align-items-center">
                    
                    <div class="col-md-4">
                        <form action="" method="GET">
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-funnel"></i></span>
                                <select name="kategori" class="form-select bg-light border-start-0 ps-0" onchange="this.form.submit()">
                                    <option value="">- Semua Kategori -</option>
                                    <?php foreach($kategori_list as $kat): ?>
                                        <option value="<?= $kat['id_kategori'] ?>" <?= ($this->input->get('kategori') == $kat['id_kategori']) ? 'selected' : '' ?>>
                                            <?= $kat['nama_kategori'] ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </form>
                    </div>

                    <div class="col-md-4 ms-auto">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                            <input type="text" id="searchProduct" class="form-control border-start-0 ps-0" placeholder="Cari nama produk..." onkeyup="searchTable()">
                        </div>
                    </div>

                </div>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="productTable">
                        <thead class="bg-light text-secondary small text-uppercase">
                            <tr>
                                <th class="ps-4 py-3" width="5%">No</th>
                                <th class="py-3" width="10%">Gambar</th>
                                <th class="py-3" width="25%">Info Produk</th>
                                <th class="py-3" width="15%">Kategori</th>
                                <th class="py-3" width="15%">Harga</th>
                                <th class="py-3 text-center" width="10%">Stok</th>
                                <th class="text-end pe-4 py-3" width="15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="border-top-0">
                            <?php if(empty($produk)): ?>
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted">
                                        <i class="bi bi-box-seam display-4 d-block mb-3 opacity-25"></i>
                                        Tidak ada produk ditemukan pada kategori ini.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php $no=1; foreach($produk as $p): ?>
                                <tr>
                                    <td class="ps-4 text-muted fw-bold"><?= $no++ ?></td>
                                    <td>
                                        <div class="position-relative">
                                            <img src="<?= base_url('assets/uploads/produk/'.$p['gambar']) ?>" 
                                                 class="rounded-3 shadow-sm object-fit-cover bg-light" 
                                                 width="60" height="60" 
                                                 alt="<?= $p['nama_produk'] ?>"
                                                 onerror="this.src='https://via.placeholder.com/60?text=IMG'">
                                        </div>
                                    </td>
                                    <td>
                                        <span class="fw-bold d-block text-dark mb-1 text-truncate" style="max-width: 200px;"><?= $p['nama_produk'] ?></span>
                                        <small class="text-muted d-block text-truncate" style="max-width: 200px; font-size: 0.75rem;">
                                            <?= strip_tags($p['deskripsi']) ?>
                                        </small>
                                    </td>
                                    <td>
                                        <span class="badge bg-label-primary text-primary bg-opacity-10 rounded-pill px-3">
                                            <?= $p['nama_kategori'] ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="fw-bold text-success">Rp <?= number_format($p['harga'], 0, ',', '.') ?></span>
                                    </td>
                                    <td class="text-center">
                                        <?php if($p['stok'] > 10): ?>
                                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill"><?= $p['stok'] ?></span>
                                        <?php elseif($p['stok'] > 0): ?>
                                            <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill"><?= $p['stok'] ?></span>
                                        <?php else: ?>
                                            <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill">Habis</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end pe-4">
                                        <a href="<?= base_url('produk/edit/'.$p['id_produk']) ?>" class="btn btn-icon btn-sm btn-light text-info me-2" title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <a href="<?= base_url('produk/hapus/'.$p['id_produk']) ?>" class="btn btn-icon btn-sm btn-light text-danger" title="Hapus" onclick="return confirm('Yakin hapus produk ini? Data tidak bisa dikembalikan.')">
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
                Total Produk: <strong><?= count($produk) ?></strong> item ditampilkan.
            </div>
        </div>
    </div>
</div>

<script>
// Script Sederhana untuk Pencarian Nama Produk Tanpa Reload
function searchTable() {
    var input, filter, table, tr, td, i, txtValue;
    input = document.getElementById("searchProduct");
    filter = input.value.toUpperCase();
    table = document.getElementById("productTable");
    tr = table.getElementsByTagName("tr");

    for (i = 0; i < tr.length; i++) {
        // Index 2 adalah kolom Nama Produk
        td = tr[i].getElementsByTagName("td")[2];
        if (td) {
            txtValue = td.textContent || td.innerText;
            if (txtValue.toUpperCase().indexOf(filter) > -1) {
                tr[i].style.display = "";
            } else {
                tr[i].style.display = "none";
            }
        }       
    }
}
</script>

<style>
    /* Styling Tambahan agar tombol aksi bulat rapi */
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
    }
    .object-fit-cover {
        object-fit: cover;
    }
</style>