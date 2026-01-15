<style>
    /* Styling Khusus Dashboard */
    .card-stat {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border: none;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        overflow: hidden;
        position: relative;
    }
    .card-stat:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 15px rgba(0,0,0,0.1);
    }
    .icon-box {
        width: 50px;
        height: 50px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }
    .decoration-circle {
        position: absolute;
        top: -10px;
        right: -10px;
        width: 80px;
        height: 80px;
        border-radius: 50%;
        opacity: 0.1;
    }
</style>

<div class="row g-4 mb-4">
    
    <div class="col-md-6 col-lg-3">
        <div class="card-stat p-4 h-100">
            <div class="decoration-circle bg-success"></div>
            <div class="d-flex justify-content-between align-items-center mb-2">
                <div class="icon-box bg-success bg-opacity-10 text-success">
                    <i class="bi bi-box-seam"></i>
                </div>
                <div class="dropdown">
                    <button class="btn p-0" type="button" id="cardOpt1" data-bs-toggle="dropdown"><i class="bi bi-three-dots-vertical text-muted"></i></button>
                    <div class="dropdown-menu dropdown-menu-end">
                        <a class="dropdown-item" href="<?= base_url('produk') ?>">Lihat Semua</a>
                    </div>
                </div>
            </div>
            <h3 class="fw-bold mb-1"><?= $this->db->count_all('produk'); ?></h3>
            <span class="text-muted fw-semibold d-block mb-1">Total Produk</span>
            <small class="text-success fw-semibold"><i class="bi bi-check-circle me-1"></i>Aktif</small>
        </div>
    </div>

    <div class="col-md-6 col-lg-3">
        <div class="card-stat p-4 h-100">
            <div class="decoration-circle bg-warning"></div>
            <div class="d-flex justify-content-between align-items-center mb-2">
                <div class="icon-box bg-warning bg-opacity-10 text-warning">
                    <i class="bi bi-cart-plus"></i>
                </div>
                <span class="badge bg-label-warning rounded-pill">Perlu Proses</span>
            </div>
            <?php $new_orders = $this->db->where('status', 'Menunggu Pembayaran')->count_all_results('pesanan'); ?>
            <h3 class="fw-bold mb-1 text-warning"><?= $new_orders ?></h3>
            <span class="text-muted fw-semibold d-block mb-1">Pesanan Baru</span>
            <small class="text-muted">Menunggu pembayaran</small>
        </div>
    </div>

    <div class="col-md-6 col-lg-3">
        <div class="card-stat p-4 h-100">
            <div class="decoration-circle bg-primary"></div>
            <div class="d-flex justify-content-between align-items-center mb-2">
                <div class="icon-box bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-receipt"></i>
                </div>
            </div>
            <h3 class="fw-bold mb-1"><?= $this->db->count_all('pesanan'); ?></h3>
            <span class="text-muted fw-semibold d-block mb-1">Total Transaksi</span>
            <small class="text-primary fw-semibold"><i class="bi bi-graph-up-arrow me-1"></i>Lifetime</small>
        </div>
    </div>

    <div class="col-md-6 col-lg-3">
        <div class="card-stat p-4 h-100">
            <div class="decoration-circle bg-info"></div>
            <div class="d-flex justify-content-between align-items-center mb-2">
                <div class="icon-box bg-info bg-opacity-10 text-info">
                    <i class="bi bi-people"></i>
                </div>
            </div>
            <h3 class="fw-bold mb-1"><?= $this->db->where('role', 2)->count_all_results('users'); ?></h3>
            <span class="text-muted fw-semibold d-block mb-1">Pelanggan</span>
            <small class="text-muted">User Terdaftar</small>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="m-0 fw-bold text-primary"><i class="bi bi-clock-history me-2"></i>5 Pesanan Terakhir</h5>
                <a href="<?= base_url('pesanan') ?>" class="btn btn-sm btn-outline-primary rounded-pill">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-secondary">
                            <tr>
                                <th class="ps-4 py-3">ID Order</th>
                                <th class="py-3">Pelanggan</th>
                                <th class="py-3">Total Belanja</th>
                                <th class="py-3 text-center">Status</th>
                                <th class="py-3">Tanggal</th>
                                <th class="py-3 text-end pe-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $latest_orders = $this->db->order_by('created_at', 'DESC')->limit(5)->get('pesanan')->result_array();
                            if(empty($latest_orders)):
                            ?>
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">
                                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                        Belum ada pesanan masuk.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach($latest_orders as $order): ?>
                                <tr>
                                    <td class="ps-4 fw-bold text-primary">
                                        #<?= $order['id_pesanan'] ?>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-initial rounded-circle bg-label-primary me-2 fw-bold d-flex align-items-center justify-content-center" style="width:35px; height:35px; font-size: 0.8rem;">
                                                <?= strtoupper(substr($order['nama_penerima'], 0, 1)) ?>
                                            </div>
                                            <div>
                                                <span class="fw-semibold d-block"><?= $order['nama_penerima'] ?></span>
                                                <small class="text-muted" style="font-size: 0.75rem;"><?= $order['no_hp'] ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="fw-bold text-success">Rp <?= number_format($order['total_bayar'], 0, ',', '.') ?></td>
                                    <td class="text-center">
                                        <?php 
                                            $badge_class = 'bg-secondary';
                                            $icon = '';
                                            
                                            if($order['status'] == 'Menunggu Pembayaran') { 
                                                $badge_class = 'bg-warning text-dark'; 
                                                $icon = '<i class="bi bi-hourglass-split me-1"></i>';
                                            }
                                            elseif($order['status'] == 'Selesai') { 
                                                $badge_class = 'bg-success'; 
                                                $icon = '<i class="bi bi-check-all me-1"></i>';
                                            }
                                            elseif($order['status'] == 'Dikirim') { 
                                                $badge_class = 'bg-info text-dark'; 
                                                $icon = '<i class="bi bi-truck me-1"></i>';
                                            }
                                            elseif($order['status'] == 'Batal') { 
                                                $badge_class = 'bg-danger'; 
                                                $icon = '<i class="bi bi-x-circle me-1"></i>';
                                            }
                                        ?>
                                        <span class="badge <?= $badge_class ?> rounded-pill px-3 py-2">
                                            <?= $icon . $order['status'] ?>
                                        </span>
                                    </td>
                                    <td class="text-muted small">
                                        <i class="bi bi-calendar-event me-1"></i>
                                        <?= date('d M Y', strtotime($order['created_at'])) ?>
                                        <br>
                                        <small><?= date('H:i', strtotime($order['created_at'])) ?> WIB</small>
                                    </td>
                                    <td class="text-end pe-4">
                                        <a href="<?= base_url('pesanan/detail/'.$order['id_pesanan']) ?>" class="btn btn-sm btn-light text-primary fw-bold shadow-sm">
                                            Detail <i class="bi bi-arrow-right ms-1"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>