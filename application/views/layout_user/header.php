<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $title ?? 'Toko Makanan' ?> | Dapu Utsrah 5</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        /* --- TEMA WARNA --- */
        :root {
            --warna-utama: #2E7D32; /* Hijau Daun */
            --warna-aksen: #F9A825; /* Kuning Emas */
            --warna-teks: #333333;
            --warna-bg: #F8F9FA;
        }

        body { 
            font-family: 'Poppins', sans-serif; 
            background-color: var(--warna-bg); 
            color: var(--warna-teks);
            padding-top: 80px; /* Kompensasi Fixed Navbar */
        }

        /* --- NAVBAR --- */
        .navbar {
            background-color: #ffffff;
            border-bottom: 1px solid #eaeaea;
            height: 80px; /* Tinggi Fix */
        }
        
        .navbar-brand { 
            font-weight: 700; /* Dikurangi sedikit dari 800 */
            color: var(--warna-utama) !important;
            font-size: 1.4rem;
            letter-spacing: -0.5px;
            white-space: nowrap; /* Logo jangan sampai turun baris */
        }

        /* --- MENU UTAMA (PERBAIKAN DISINI) --- */
        .nav-link {
            font-weight: 500 !important; /* TIDAK BOLD LAGI (Medium) */
            color: #555 !important;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin: 0 10px;
            transition: all 0.2s;
            position: relative;
            white-space: nowrap; /* PENTING: Agar teks tidak turun baris */
        }
        .nav-link:hover, .nav-link.active {
            color: var(--warna-utama) !important;
        }
        /* Efek Garis Bawah Halus */
        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -2px;
            left: 50%;
            background-color: var(--warna-utama);
            transition: all 0.3s;
            transform: translateX(-50%);
        }
        .nav-link:hover::after { width: 100%; }

        /* --- SEARCH BAR --- */
        .search-wrapper {
            position: relative;
            width: 100%;
            max-width: 300px; /* Maksimal lebar search */
        }
        .form-control-search {
            border-radius: 50px;
            background-color: #f1f3f5;
            border: 1px solid #e9ecef;
            padding: 8px 20px;
            padding-right: 40px;
            font-size: 0.9rem;
            transition: all 0.3s;
            width: 100%;
        }
        .form-control-search:focus {
            background-color: #fff;
            border-color: var(--warna-utama);
            box-shadow: 0 0 0 3px rgba(46, 125, 50, 0.1);
        }
        .btn-search-absolute {
            position: absolute;
            top: 50%;
            right: 12px;
            transform: translateY(-50%);
            border: none;
            background: none;
            color: #777;
            cursor: pointer;
            padding: 0;
        }
        .btn-search-absolute:hover { color: var(--warna-utama); }

        /* --- HASIL SEARCH (DROPDOWN) --- */
        #search-results {
            position: absolute;
            top: 45px;
            left: 0;
            width: 100%;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            z-index: 1050;
            display: none;
            overflow: hidden;
            border: 1px solid #eee;
        }
        .search-item {
            display: flex;
            align-items: center;
            padding: 10px 15px;
            border-bottom: 1px solid #f8f9fa;
            text-decoration: none;
            color: #333;
            transition: 0.2s;
        }
        .search-item:hover { background-color: #f8f9fa; }
        .search-item img { width: 40px; height: 40px; object-fit: cover; border-radius: 6px; margin-right: 12px; }
        
        /* --- ICON NAVIGASI --- */
        .icon-btn {
            position: relative;
            font-size: 1.25rem;
            color: #333;
            margin-left: 12px;
            transition: 0.2s;
            display: flex;
            align-items: center;
            text-decoration: none;
        }
        .icon-btn:hover { color: var(--warna-utama); transform: translateY(-1px); }
        .badge-cart {
            position: absolute;
            top: -5px;
            right: -8px;
            background-color: #dc3545;
            color: white;
            font-size: 0.6rem;
            padding: 2px 5px;
            border-radius: 50%;
            border: 2px solid #fff;
        }

        /* --- USER DROPDOWN --- */
        .user-avatar {
            width: 35px;
            height: 35px;
            background-color: var(--warna-utama);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 500;
            font-size: 0.9rem;
        }
        
        /* --- BUTTONS --- */
        .btn-primary { 
            background-color: var(--warna-utama); 
            border-color: var(--warna-utama); 
            border-radius: 50px; 
            font-weight: 500;
            padding: 6px 20px;
            font-size: 0.9rem;
        }
        .btn-primary:hover { background-color: #1B5E20; border-color: #1B5E20; }
        
        /* Utility Classes */
        .card-product { 
            transition: all 0.3s; border: none; border-radius: 16px; overflow: hidden; background: #fff;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        .card-product:hover { transform: translateY(-8px); box-shadow: 0 10px 25px rgba(46, 125, 50, 0.2); }
        .img-product { height: 200px; object-fit: cover; width: 100%; }
        
        .badge-utama { background-color: var(--warna-utama); color: white; }
        .badge-aksen { background-color: var(--warna-aksen); color: #fff; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg fixed-top shadow-sm">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center me-lg-4" href="<?= base_url() ?>">
                <i class="bi bi-shop me-2 text-success"></i>
                <div class="d-flex flex-column">
                    <span>Dapu Utsrah 5</span>
                    <span style="font-size: 0.6rem; font-weight: 600; color: #999; letter-spacing: 1px; line-height: 0.8;">OLEH-OLEH KHAS</span>
                </div>
            </a>

            <button class="navbar-toggler border-0 p-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarContent">
                
                <ul class="navbar-nav mx-auto align-items-center flex-row justify-content-center my-3 my-lg-0 flex-nowrap">
                    <li class="nav-item">
                        <a class="nav-link <?= ($this->uri->segment(1) == '' || ($this->uri->segment(1) == 'home' && $this->uri->segment(2) == '')) ? 'active' : '' ?>" href="<?= base_url() ?>">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($this->uri->segment(2) == 'katalog') ? 'active' : '' ?>" href="<?= base_url('home/katalog') ?>">Semua Menu</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url() ?>#tentang-kami">Tentang Kami</a>
                    </li>
                </ul>

                <div class="d-flex align-items-center justify-content-center justify-content-lg-end gap-2 w-100 w-lg-auto mt-3 mt-lg-0">
                    
                    <div class="search-wrapper d-none d-lg-block me-1">
                        <form action="<?= base_url('home/katalog') ?>" method="GET" autocomplete="off">
                            <input type="text" name="keyword" id="input-search" class="form-control-search" placeholder="Cari makanan...">
                            <button type="submit" class="btn-search-absolute">
                                <i class="bi bi-search"></i>
                            </button>
                        </form>
                        <div id="search-results"></div>
                    </div>

                    <a href="<?= base_url('home/katalog') ?>" class="icon-btn d-lg-none">
                        <i class="bi bi-search"></i>
                    </a>

                    <a href="<?= base_url('home/keranjang') ?>" class="icon-btn">
                        <i class="bi bi-bag"></i>
                        <?php 
                            $jml = $this->session->userdata('logged_in') ? $this->db->get_where('keranjang', ['id_user' => $this->session->userdata('id_user')])->num_rows() : 0;
                        ?>
                        <?php if($jml > 0): ?>
                            <span class="badge-cart"><?= $jml ?></span>
                        <?php endif; ?>
                    </a>

                    <div class="vr mx-2 d-none d-lg-block text-muted" style="height: 25px;"></div>

                    <?php if($this->session->userdata('logged_in')): ?>
                        <div class="dropdown">
                            <a class="d-flex align-items-center text-decoration-none dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <div class="user-avatar shadow-sm">
                                    <?= substr($this->session->userdata('nama'), 0, 1) ?>
                                </div>
                                <div class="d-none d-lg-block ms-2 text-start" style="line-height: 1.2;">
                                    <div style="font-size: 0.85rem; font-weight: 600; color: #333; white-space: nowrap;"><?= strtok($this->session->userdata('nama'), " ") ?></div>
                                    <div style="font-size: 0.65rem; color: #888;">Pelanggan</div>
                                </div>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-3 p-2 rounded-3">
                                <li><div class="dropdown-header text-muted small">Halo, <?= $this->session->userdata('nama') ?></div></li>
                                <li><a class="dropdown-item" href="<?= base_url('home/profil') ?>"><i class="bi bi-person me-2 text-success"></i> Profil Saya</a></li>
                                <li><a class="dropdown-item" href="<?= base_url('home/pesanan') ?>"><i class="bi bi-receipt me-2 text-success"></i> Pesanan Saya</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-danger" href="<?= base_url('auth/logout') ?>"><i class="bi bi-box-arrow-right me-2"></i> Keluar</a></li></ul>
                        </div>
                    <?php else: ?>
                        <a href="<?= base_url('auth') ?>" class="btn btn-primary rounded-pill px-4 ms-2 shadow-sm">Masuk</a>
                    <?php endif; ?>

                </div>
            </div>
        </div>
    </nav>

    <script>
    $(document).ready(function(){
        $('#input-search').on('keyup', function(){
            var keyword = $(this).val();
            if(keyword.length == 0) { $('#search-results').hide(); return; }

            $.ajax({
                url: "<?= base_url('home/ajax_search') ?>",
                method: "POST",
                data: {keyword: keyword},
                dataType: "json",
                success: function(data){
                    var html = '';
                    if(data.length > 0) {
                        $.each(data, function(index, item){
                            var imgUrl = "<?= base_url('assets/uploads/produk/') ?>" + item.gambar;
                            html += '<a href="<?= base_url('home/detail/') ?>' + item.id_produk + '" class="search-item">';
                            html += '<img src="' + imgUrl + '" onerror="this.src=\'https://via.placeholder.com/50\'">';
                            html += '<div><h6 class="mb-0">' + item.nama_produk + '</h6><small class="text-success fw-bold">Rp ' + new Intl.NumberFormat('id-ID').format(item.harga) + '</small></div>';
                            html += '</a>';
                        });
                        html += '<a href="<?= base_url('home/katalog?keyword=') ?>' + keyword + '" class="search-item justify-content-center text-primary fw-bold small bg-light">Lihat semua...</a>';
                    } else {
                        html += '<div class="p-3 text-center text-muted small">Tidak ditemukan</div>';
                    }
                    $('#search-results').html(html).fadeIn();
                }
            });
        });

        // Klik luar untuk tutup
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.search-wrapper').length) {
                $('#search-results').fadeOut();
            }
        });
    });
    </script>