<?php 
// Ambil status saat ini dari URL untuk menentukan tab aktif
$current_status = $this->input->get('status'); 
?>


    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-body p-2">
            <nav class="nav nav-pills flex-column flex-sm-row gap-2">
                <a class="nav-link <?= empty($current_status) ? 'active bg-primary' : 'bg-light text-secondary' ?>" 
                   href="<?= base_url('pesanan') ?>">
                    <i class="bi bi-layers me-1"></i> Semua
                    <span class="badge bg-white text-primary ms-1 rounded-pill"><?= $count_all ?></span>
                </a>

                <a class="nav-link <?= ($current_status == 'Menunggu Pembayaran') ? 'active bg-warning text-dark' : 'bg-light text-secondary' ?>" 
                   href="<?= base_url('pesanan?status=Menunggu Pembayaran') ?>">
                    <i class="bi bi-hourglass-split me-1"></i> Menunggu
                    <?php if($count_menunggu > 0): ?>
                        <span class="badge bg-danger ms-1 rounded-pill"><?= $count_menunggu ?></span>
                    <?php endif; ?>
                </a>

                <a class="nav-link <?= ($current_status == 'Diproses') ? 'active bg-info text-white' : 'bg-light text-secondary' ?>" 
                   href="<?= base_url('pesanan?status=Diproses') ?>">
                    <i class="bi bi-box-seam me-1"></i> Diproses
                    <span class="badge bg-white text-dark ms-1 rounded-pill"><?= $count_diproses ?></span>
                </a>

                <a class="nav-link <?= ($current_status == 'Dikirim') ? 'active bg-primary' : 'bg-light text-secondary' ?>" 
                   href="<?= base_url('pesanan?status=Dikirim') ?>">
                    <i class="bi bi-truck me-1"></i> Dikirim
                    <span class="badge bg-white text-primary ms-1 rounded-pill"><?= $count_dikirim ?></span>
                </a>

                <a class="nav-link <?= ($current_status == 'Selesai') ? 'active bg-success' : 'bg-light text-secondary' ?>" 
                   href="<?= base_url('pesanan?status=Selesai') ?>">
                    <i class="bi bi-check-circle me-1"></i> Selesai
                    <span class="badge bg-white text-success ms-1 rounded-pill"><?= $count_selesai ?></span>
                </a>

                <a class="nav-link <?= ($current_status == 'Batal') ? 'active bg-danger' : 'bg-light text-secondary' ?>" 
                   href="<?= base_url('pesanan?status=Batal') ?>">
                    <i class="bi bi-x-circle me-1"></i> Batal
                    <span class="badge bg-white text-danger ms-1 rounded-pill"><?= $count_batal ?></span>
                </a>
            </nav>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        
        <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h5 class="m-0 fw-bold">Daftar Transaksi</h5>
                <small class="text-muted">Menampilkan pesanan berdasarkan filter yang dipilih.</small>
            </div>
            <div class="position-relative" style="min-width: 250px;">
                <input type="text" id="searchInput" class="form-control ps-5 bg-light border-0" placeholder="Cari Nama / ID Pesanan..." onkeyup="filterTable()">
                <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
            </div>
        </div>

        <div class="card-body p-0">
            <?php if(empty($pesanan)): ?>
                <div class="text-center py-5">
                    <div class="mb-3">
                        <i class="bi bi-inbox fs-1 text-muted opacity-25"></i>
                    </div>
                    <h6 class="text-muted fw-bold">Tidak ada data pesanan ditemukan.</h6>
                    <p class="text-muted small">Coba ubah filter status di atas.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="orderTable">
                        <thead class="bg-light text-secondary">
                            <tr>
                                <th class="ps-4 py-3">ID Order</th>
                                <th class="py-3">Pelanggan</th>
                                <th class="py-3">Total & Pembayaran</th>
                                <th class="py-3 text-center">Status</th>
                                <th class="py-3">Waktu</th>
                                <th class="py-3 text-end pe-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($pesanan as $row): ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex flex-column">
                                        <span class="fw-bold text-primary">#<?= $row['id_pesanan'] ?></span>
                                        <?php if($row['status'] == 'Menunggu Pembayaran'): ?>
                                            <span class="badge bg-label-danger text-danger bg-opacity-10" style="font-size: 0.65rem;">New</span>
                                        <?php endif; ?>
                                    </div>
                                </td>

                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="rounded-circle bg-primary bg-opacity-10 text-primary fw-bold d-flex align-items-center justify-content-center me-3" 
                                             style="width: 40px; height: 40px; font-size: 1rem;">
                                            <?= strtoupper(substr($row['nama_penerima'], 0, 1)) ?>
                                        </div>
                                        <div>
                                            <span class="d-block fw-semibold text-dark"><?= $row['nama_penerima'] ?></span>
                                            <small class="text-muted"><i class="bi bi-whatsapp me-1"></i><?= $row['no_hp'] ?></small>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <span class="fw-bold text-success">Rp <?= number_format($row['total_bayar'], 0, ',', '.') ?></span>
                                    <div class="small text-muted">Metode: Transfer Bank</div>
                                </td>

                                <td class="text-center">
                                    <?php 
                                        $s = $row['status'];
                                        $badgeClass = 'bg-secondary';
                                        $icon = '';

                                        switch($s) {
                                            case 'Menunggu Pembayaran': 
                                                $badgeClass = 'bg-warning text-dark border border-warning'; 
                                                $icon = '<i class="bi bi-hourglass-split me-1"></i>'; 
                                                break;
                                            case 'Diproses': 
                                                $badgeClass = 'bg-info text-dark border border-info'; 
                                                $icon = '<i class="bi bi-box-seam me-1"></i>'; 
                                                break;
                                            case 'Dikirim': 
                                                $badgeClass = 'bg-primary border border-primary'; 
                                                $icon = '<i class="bi bi-truck me-1"></i>'; 
                                                break;
                                            case 'Selesai': 
                                                $badgeClass = 'bg-success border border-success'; 
                                                $icon = '<i class="bi bi-check-all me-1"></i>'; 
                                                break;
                                            case 'Batal': 
                                                $badgeClass = 'bg-danger border border-danger'; 
                                                $icon = '<i class="bi bi-x-circle me-1"></i>'; 
                                                break;
                                        }
                                    ?>
                                    <span class="badge <?= $badgeClass ?> rounded-pill px-3 py-2 fw-normal">
                                        <?= $icon . $s ?>
                                    </span>
                                </td>

                                <td>
                                    <div class="d-flex flex-column">
                                        <span class="fw-medium text-dark"><?= date('d M Y', strtotime($row['created_at'])) ?></span>
                                        <small class="text-muted"><?= date('H:i', strtotime($row['created_at'])) ?> WIB</small>
                                    </div>
                                </td>

                                <td class="text-end pe-4">
                                    <a href="<?= base_url('pesanan/detail/'.$row['id_pesanan']) ?>" 
                                       class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-bold hover-shadow">
                                        Detail <i class="bi bi-arrow-right ms-1"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="card-footer bg-white py-3 border-top">
            <small class="text-muted">Total Data: <strong><?= count($pesanan) ?></strong> transaksi ditampilkan.</small>
        </div>
    </div>
</div>

<script>
function filterTable() {
    var input, filter, table, tr, tdName, tdID, i, txtValueName, txtValueID;
    input = document.getElementById("searchInput");
    filter = input.value.toUpperCase();
    table = document.getElementById("orderTable");
    tr = table.getElementsByTagName("tr");

    for (i = 0; i < tr.length; i++) {
        // Cari di kolom ID (index 0) dan Nama Pelanggan (index 1)
        tdID = tr[i].getElementsByTagName("td")[0];
        tdName = tr[i].getElementsByTagName("td")[1];
        
        if (tdID || tdName) {
            txtValueID = tdID.textContent || tdID.innerText;
            txtValueName = tdName.textContent || tdName.innerText;
            
            if (txtValueID.toUpperCase().indexOf(filter) > -1 || txtValueName.toUpperCase().indexOf(filter) > -1) {
                tr[i].style.display = "";
            } else {
                tr[i].style.display = "none";
            }
        }       
    }
}
</script>

<style>
    /* Sedikit CSS Tambahan untuk interaksi */
    .hover-shadow:hover {
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        transform: translateY(-1px);
        transition: all 0.2s;
    }
    .nav-pills .nav-link {
        transition: all 0.2s ease;
        border: 1px solid transparent;
        font-weight: 500;
    }
    .nav-pills .nav-link:hover:not(.active) {
        background-color: #e9ecef !important;
        border-color: #dee2e6;
    }
    .avatar-initial {
        font-size: 14px;
    }
</style>