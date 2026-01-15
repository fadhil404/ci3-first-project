<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        // Load library dan helper yang dibutuhkan
        $this->load->library('session');
        $this->load->database();
        $this->load->helper('url');
        $this->load->library('form_validation'); // Pastikan library ini dimuat
        $this->load->library('cart'); // Load library cart jika diperlukan helper
    }

    public function index()
    {
        $data['title'] = 'Beranda';
        
        // Cek apakah tabel produk ada
        if ($this->db->table_exists('produk')) {
            $data['produk'] = $this->db->get('produk')->result_array();
        } else {
            $data['produk'] = [];
        }

        // Cek apakah tabel banners ada
        if ($this->db->table_exists('banners')) {
            $data['banners'] = $this->db->get_where('banners', ['aktif' => 1])->result_array(); 
        } else {
            $data['banners'] = []; // Kosongkan jika tabel belum ada
        }
        
        $this->load->view('layout_user/header', $data);
        $this->load->view('user/home', $data);
        $this->load->view('layout_user/footer', $data);
    }

    // 2. HALAMAN KATALOG (PENCARIAN & FILTER)
    public function katalog()
    {
        $keyword = $this->input->get('keyword');
        $kategori_id = $this->input->get('kategori');

        $data['title'] = 'Katalog Menu';

        // Query Produk dengan Filter
        $this->db->select('produk.*, kategori.nama_kategori');
        $this->db->from('produk');
        $this->db->join('kategori', 'kategori.id_kategori = produk.id_kategori', 'left');

        if($keyword) {
            $this->db->like('nama_produk', $keyword);
            $data['title'] = 'Cari: "' . $keyword . '"';
        }
        if($kategori_id) {
            $this->db->where('produk.id_kategori', $kategori_id);
        }

        $data['produk'] = $this->db->get()->result_array();
        
        // Ambil data kategori untuk sidebar
        $data['kategori_list'] = $this->db->get('kategori')->result_array();

        $this->load->view('layout_user/header', $data);
        $this->load->view('user/katalog', $data); 
        $this->load->view('layout_user/footer');
    }

    // 3. HALAMAN DETAIL PRODUK
    public function detail($id)
    {
        // Ambil data produk spesifik
        $this->db->select('produk.*, kategori.nama_kategori');
        $this->db->join('kategori', 'kategori.id_kategori = produk.id_kategori', 'left');
        $produk = $this->db->get_where('produk', ['id_produk' => $id])->row_array();

        if(!$produk) redirect('home/katalog');

        $data['title'] = $produk['nama_produk'];
        $data['p'] = $produk;

        // Ambil Produk Serupa (Upselling)
        $this->db->limit(4);
        $this->db->where('id_kategori', $produk['id_kategori']);
        $this->db->where('id_produk !=', $id);
        $data['related'] = $this->db->get('produk')->result_array();

        $this->load->view('layout_user/header', $data);
        $this->load->view('user/detail', $data); 
        $this->load->view('layout_user/footer');
    }

    // 4. KERANJANG BELANJA (CART)
    public function keranjang()
    {
        // Cek Login
        if (!$this->session->userdata('logged_in')) {
            $this->session->set_flashdata('error', 'Silakan login dulu untuk melihat keranjang.');
            redirect('auth');
        }

        $id_user = $this->session->userdata('id_user');
        
        // Ambil isi keranjang user
        $this->db->select('keranjang.*, produk.nama_produk, produk.harga, produk.gambar');
        $this->db->from('keranjang');
        $this->db->join('produk', 'produk.id_produk = keranjang.id_produk');
        $this->db->where('keranjang.id_user', $id_user);
        $data['items'] = $this->db->get()->result_array();

        $data['title'] = 'Keranjang Belanja';

        $this->load->view('layout_user/header', $data);
        $this->load->view('user/keranjang', $data); 
        $this->load->view('layout_user/footer');
    }

    // PROSES: TAMBAH KE KERANJANG
    public function tambah_keranjang($id_produk)
    {
        // 1. Cek Login & Cek ID User
        $id_user = $this->session->userdata('id_user');

        // Jika Session User Kosong/Null, Paksa Logout & Login Ulang
        if (!$this->session->userdata('logged_in') || empty($id_user)) {
            $this->session->set_flashdata('error', 'Sesi Anda telah habis atau tidak valid. Silakan login ulang.');
            redirect('auth/logout'); 
        }
        
        // Ambil qty dari input (default 1 jika tidak ada)
        $qty_input = $this->input->post('qty') ? $this->input->post('qty') : 1;

        // 2. Lanjut Proses
        $cek = $this->db->get_where('keranjang', [
            'id_user'   => $id_user,
            'id_produk' => $id_produk
        ])->row_array();

        if ($cek) {
            $this->db->where('id_keranjang', $cek['id_keranjang']);
            $this->db->update('keranjang', ['qty' => $cek['qty'] + $qty_input]);
        } else {
            $data = [
                'id_user'   => $id_user,
                'id_produk' => $id_produk,
                'qty'       => $qty_input
            ];
            $this->db->insert('keranjang', $data);
        }

        $this->session->set_flashdata('success', 'Produk masuk keranjang!');
        redirect($_SERVER['HTTP_REFERER']);
    }

    // PROSES: HAPUS ITEM KERANJANG
    public function hapus_item($id_keranjang)
    {
        $this->db->delete('keranjang', ['id_keranjang' => $id_keranjang]);
        redirect('home/keranjang');
    }

    // ==========================================
    // BAGIAN UTAMA: CHECKOUT & UPDATE STOK
    // ==========================================
    public function checkout()
    {
        $id_user = $this->session->userdata('id_user');
        $selected_items = $this->input->post('selected_items');
        
        // --- INPUT DARI MODAL ---
        $nama_penerima = $this->input->post('nama_penerima');
        $no_hp         = $this->input->post('no_hp');
        $alamat        = $this->input->post('alamat_lengkap');
        $metode        = $this->input->post('metode_pembayaran');
        $ekspedisi     = $this->input->post('ekspedisi');
        $catatan       = $this->input->post('catatan');

        if (empty($selected_items)) {
            $this->session->set_flashdata('error', 'Pilih minimal satu barang!');
            redirect('home/keranjang');
        }

        // Ambil Data Barang
        $this->db->select('keranjang.*, produk.nama_produk, produk.harga, produk.id_produk');
        $this->db->from('keranjang');
        $this->db->join('produk', 'produk.id_produk = keranjang.id_produk');
        $this->db->where('id_user', $id_user);
        $this->db->where_in('id_keranjang', $selected_items);
        $items = $this->db->get()->result_array();

        if(empty($items)) redirect('home/katalog');

        $total_bayar = 0;
        foreach($items as $item) {
            $total_bayar += ($item['harga'] * $item['qty']);
        }

        // --- SIMPAN KE TABEL PESANAN (HEADER) ---
        $data_pesanan = [
            'id_user'           => $id_user,
            'nama_penerima'     => $nama_penerima, 
            'no_hp'             => $no_hp,         
            'alamat_lengkap'    => $alamat,        
            'total_bayar'       => $total_bayar,
            'metode_pembayaran' => $metode,
            'ekspedisi'         => $ekspedisi,
            'status'            => 'Menunggu Pembayaran',
            'created_at'        => date('Y-m-d H:i:s')
        ];
        $this->db->insert('pesanan', $data_pesanan);
        $id_pesanan_baru = $this->db->insert_id();

        // --- UPDATE DATA USER (OPSIONAL) ---
        $cek_user = $this->db->get_where('users', ['id_user' => $id_user])->row_array();
        if(empty($cek_user['no_hp']) || empty($cek_user['alamat_lengkap'])) {
            $this->db->where('id_user', $id_user);
            $this->db->update('users', [
                'no_hp' => $no_hp,
                'alamat_lengkap' => $alamat
            ]);
        }

        // --- FORMAT WA ---
        $settings = $this->db->get('settings')->row_array();
        $admin_wa = $settings['admin_wa_number'];

        $pesan_wa  = "Halo *Dapu Utsrah 5*, saya ingin konfirmasi pesanan baru:%0A";
        $pesan_wa .= "--------------------------------%0A";
        $pesan_wa .= "👤 Penerima: *" . $nama_penerima . "*%0A"; 
        $pesan_wa .= "📱 No. HP: *" . $no_hp . "*%0A";         
        $pesan_wa .= "🧾 No. Order: *#" . $id_pesanan_baru . "*%0A";
        $pesan_wa .= "📍 Alamat: _" . $alamat . "_%0A";         
        $pesan_wa .= "🚚 Pengiriman: *" . $ekspedisi . "*%0A";
        $pesan_wa .= "💰 Pembayaran: *" . $metode . "*%0A";
        $pesan_wa .= "--------------------------------%0A%0A";
        $pesan_wa .= "*Rincian Pesanan:*%0A";

        // LOOPING BARANG & UPDATE STOK
        foreach($items as $item) {
            $subtotal = $item['harga'] * $item['qty'];
            
            // 1. Simpan Detail Pesanan
            $this->db->insert('detail_pesanan', [
                'id_pesanan'   => $id_pesanan_baru,
                'id_produk'    => $item['id_produk'],
                'qty'          => $item['qty'],
                'harga_satuan' => $item['harga'],
                'subtotal'     => $subtotal
            ]);

            // -----------------------------------------------------
            // 2. LOGIKA PENGURANGAN STOK OTOMATIS (BARU)
            // -----------------------------------------------------
            $this->db->set('stok', 'stok - ' . $item['qty'], FALSE);
            $this->db->where('id_produk', $item['id_produk']);
            $this->db->update('produk');
            // -----------------------------------------------------

            $pesan_wa .= "▪ " . $item['nama_produk'] . " (" . $item['qty'] . "x) - Rp " . number_format($item['harga'],0,',','.') . "%0A";
        }

        // Hapus Item dari Keranjang
        $this->db->where_in('id_keranjang', $selected_items);
        $this->db->delete('keranjang');

        $pesan_wa .= "%0A*Total Tagihan: Rp " . number_format($total_bayar, 0, ',', '.') . "*%0A";
        
        if($catatan) {
            $pesan_wa .= "📝 Catatan: _" . $catatan . "_%0A";
        }
        $pesan_wa .= "%0AMohon diproses ya min. Terima kasih! 🙏";

        redirect("https://api.whatsapp.com/send?phone=$admin_wa&text=" . $pesan_wa);
    }

    // 5. HALAMAN RIWAYAT PESANAN
    public function pesanan()
    {
        // Wajib Login
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }

        $id_user = $this->session->userdata('id_user');
        
        $data['title'] = 'Pesanan Saya';
        
        // Ambil semua pesanan milik user ini, urutkan dari yang terbaru
        $this->db->where('id_user', $id_user);
        $this->db->order_by('created_at', 'DESC');
        $data['pesanan'] = $this->db->get('pesanan')->result_array();

        $this->load->view('layout_user/header', $data);
        $this->load->view('user/pesanan', $data);
        $this->load->view('layout_user/footer');
    }

    // 6. DETAIL PESANAN
    public function detail_pesanan($id_pesanan)
    {
        if (!$this->session->userdata('logged_in')) redirect('auth');

        // Ambil Data Pesanan (Header)
        $pesanan = $this->db->get_where('pesanan', ['id_pesanan' => $id_pesanan])->row_array();

        // Security Check: Pastikan pesanan ini milik user yang login
        if ($pesanan['id_user'] != $this->session->userdata('id_user')) {
            redirect('home/pesanan');
        }

        $data['title'] = 'Detail Pesanan #' . $id_pesanan;
        $data['p'] = $pesanan;

        // Ambil Detail Item Barang
        $this->db->select('detail_pesanan.*, produk.nama_produk, produk.gambar');
        $this->db->from('detail_pesanan');
        $this->db->join('produk', 'produk.id_produk = detail_pesanan.id_produk');
        $this->db->where('id_pesanan', $id_pesanan);
        $data['items'] = $this->db->get()->result_array();

        $this->load->view('layout_user/header', $data);
        $this->load->view('user/detail_pesanan', $data);
        $this->load->view('layout_user/footer');
    }

    // FITUR: LIVE SEARCH (AJAX)
    public function ajax_search()
    {
        $keyword = $this->input->post('keyword');
        
        if($keyword) {
            $this->db->like('nama_produk', $keyword);
            $this->db->limit(5); // Batasi cuma 5 hasil biar rapi
            $data = $this->db->get('produk')->result_array();
            
            echo json_encode($data); // Kirim balik data dalam format JSON
        }
    }

    // HALAMAN PROFIL USER
    public function profil()
    {
        // Cek Login
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }

        $this->form_validation->set_rules('nama', 'Nama Lengkap', 'required');
        $this->form_validation->set_rules('no_hp', 'Nomor WhatsApp', 'required|numeric');
        $this->form_validation->set_rules('alamat_lengkap', 'Alamat', 'required');

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = 'Profil Saya';
            // Ambil data user terbaru dari database
            $data['u'] = $this->db->get_where('users', ['id_user' => $this->session->userdata('id_user')])->row_array();
            
            $this->load->view('layout_user/header', $data);
            $this->load->view('user/profil', $data);
            $this->load->view('layout_user/footer');
        } else {
            // Proses Update
            $update_data = [
                'nama'           => $this->input->post('nama'),
                'no_hp'          => $this->input->post('no_hp'),
                'alamat_lengkap' => $this->input->post('alamat_lengkap')
            ];

            // Jika ada password baru diisi
            if ($this->input->post('password')) {
                $update_data['password'] = password_hash($this->input->post('password'), PASSWORD_DEFAULT);
            }

            $this->db->where('id_user', $this->session->userdata('id_user'));
            $this->db->update('users', $update_data);

            // Update Session Nama (agar header berubah)
            $this->session->set_userdata('nama', $this->input->post('nama'));

            $this->session->set_flashdata('success', 'Profil berhasil diperbarui!');
            redirect('home/profil');
        }
    }
}