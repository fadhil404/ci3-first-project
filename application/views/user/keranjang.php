<div class="container py-5">
    <h3 class="fw-bold mb-4" style="color: var(--warna-utama);">Keranjang Belanja</h3>

    <form action="<?= base_url('home/checkout') ?>" method="POST" id="form-keranjang">
        
        <div class="row">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm p-3 mb-4">
                    <?php if(empty($items)): ?>
                        <div class="text-center py-5">
                            <div class="fs-1 text-muted mb-3"><i class="bi bi-cart-x"></i></div>
                            <h5>Keranjang Anda kosong.</h5>
                            <a href="<?= base_url('home/katalog') ?>" class="btn btn-primary mt-3">Mulai Belanja</a>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead class="bg-light">
                                    <tr>
                                        <th style="width: 50px;">
                                            <input type="checkbox" class="form-check-input" id="check-all" style="cursor: pointer;">
                                        </th>
                                        <th>Produk</th>
                                        <th>Harga</th>
                                        <th>Qty</th>
                                        <th>Subtotal</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($items as $item): 
                                        $subtotal = $item['harga'] * $item['qty'];
                                    ?>
                                    <tr>
                                        <td>
                                            <input type="checkbox" name="selected_items[]" 
                                                   class="form-check-input check-item" 
                                                   value="<?= $item['id_keranjang'] ?>"
                                                   data-subtotal="<?= $subtotal ?>"
                                                   style="cursor: pointer;">
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="<?= base_url('assets/uploads/produk/'.$item['gambar']) ?>" width="60" class="rounded me-3 border">
                                                <span class="fw-bold text-dark"><?= $item['nama_produk'] ?></span>
                                            </div>
                                        </td>
                                        <td>Rp <?= number_format($item['harga'], 0, ',', '.') ?></td>
                                        <td>
                                            <span class="badge bg-light text-dark border px-3"><?= $item['qty'] ?></span>
                                        </td>
                                        <td class="fw-bold text-primary">Rp <?= number_format($subtotal, 0, ',', '.') ?></td>
                                        <td>
                                            <a href="<?= base_url('home/hapus_item/'.$item['id_keranjang']) ?>" class="btn btn-sm btn-outline-danger border-0" onclick="return confirm('Hapus item ini?')">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <?php if(!empty($items)): ?>
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm p-4 bg-white sticky-top" style="top: 90px;">
                    <h5 class="fw-bold mb-3">Ringkasan Belanja</h5>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Total Barang</span>
                        <span class="fw-bold" id="total-qty-display">0</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-4">
                        <span class="fw-bold fs-5 text-dark">Total Bayar</span>
                        <span class="fw-bold fs-5 text-primary" id="total-bayar-display">Rp 0</span>
                    </div>
                    
                    <button type="button" class="btn btn-success w-100 btn-lg shadow-sm" id="btn-checkout" data-bs-toggle="modal" data-bs-target="#modalCheckout" disabled>
                        <i class="bi bi-whatsapp me-2"></i> Lanjut Checkout
                    </button>
                    <p class="text-muted small text-center mt-3 mb-0">
                        Pilih minimal 1 barang untuk checkout.
                    </p>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <div class="modal fade" id="modalCheckout" tabindex="-1">
            <div class="modal-dialog modal-lg"> <div class="modal-content">
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title fw-bold">Lengkapi Data Pengiriman</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        
                        <?php 
                            // Ambil data user terbaru untuk auto-fill form
                            $user = $this->db->get_where('users', ['id_user' => $this->session->userdata('id_user')])->row_array();
                        ?>

                        <div class="row">
                            <div class="col-md-6 border-end">
                                <h6 class="fw-bold text-success mb-3">1. Informasi Penerima</h6>
                                
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Nama Penerima</label>
                                    <input type="text" name="nama_penerima" class="form-control" value="<?= $user['nama'] ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Nomor WhatsApp</label>
                                    <input type="number" name="no_hp" class="form-control" value="<?= $user['no_hp'] ?>" placeholder="628..." required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Alamat Lengkap</label>
                                    <textarea name="alamat_lengkap" class="form-control" rows="3" required placeholder="Alamat lengkap pengiriman..."><?= $user['alamat_lengkap'] ?></textarea>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <h6 class="fw-bold text-success mb-3">2. Pengiriman & Pembayaran</h6>

                                <div class="mb-3">
                                    <label class="form-label fw-bold small">Ekspedisi / Pengiriman</label>
                                    <select name="ekspedisi" class="form-select" required>
                                        <option value="Ambil Sendiri">Ambil Sendiri di Toko</option>
                                        <option value="Kurir Toko">Kurir Toko (Lhokseumawe)</option>
                                        <option value="JNE">JNE</option>
                                        <option value="J&T">J&T</option>
                                        <option value="Pos Indonesia">Pos Indonesia</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-bold small">Metode Pembayaran</label>
                                    <select name="metode_pembayaran" class="form-select" required>
                                        <option value="Transfer Bank">Transfer Bank</option>
                                        <option value="COD">COD (Bayar di Tempat)</option>
                                    </select>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">Catatan (Opsional)</label>
                                    <textarea name="catatan" class="form-control" rows="2" placeholder="Contoh: Jangan pedas..."></textarea>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success fw-bold px-4">
                            <i class="bi bi-whatsapp me-2"></i> Buat Pesanan
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </form> </div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const checkAll = document.getElementById('check-all');
    const checkItems = document.querySelectorAll('.check-item');
    const totalDisplay = document.getElementById('total-bayar-display');
    const totalQtyDisplay = document.getElementById('total-qty-display');
    const btnCheckout = document.getElementById('btn-checkout');

    // Fungsi Hitung Total
    function hitungTotal() {
        let total = 0;
        let qty = 0;
        let anyChecked = false;

        checkItems.forEach(item => {
            if(item.checked) {
                total += parseInt(item.getAttribute('data-subtotal'));
                qty++;
                anyChecked = true;
            }
        });

        // Update Text HTML (Format Rupiah)
        totalDisplay.innerText = "Rp " + total.toLocaleString('id-ID');
        totalQtyDisplay.innerText = qty + " Item";

        // Enable/Disable Tombol Checkout
        if(anyChecked) {
            btnCheckout.removeAttribute('disabled');
        } else {
            btnCheckout.setAttribute('disabled', 'true');
        }
    }

    // Event Listener: Klik "Pilih Semua"
    if(checkAll) {
        checkAll.addEventListener('change', function() {
            checkItems.forEach(item => {
                item.checked = this.checked;
            });
            hitungTotal();
        });
    }

    // Event Listener: Klik Item Satu per Satu
    checkItems.forEach(item => {
        item.addEventListener('change', function() {
            // Jika ada satu yang tidak dicentang, uncheck "Pilih Semua"
            if(!this.checked) {
                checkAll.checked = false;
            }
            // Jika semua dicentang manual, check "Pilih Semua"
            if(document.querySelectorAll('.check-item:checked').length === checkItems.length) {
                checkAll.checked = true;
            }
            hitungTotal();
        });
    });
});
</script>