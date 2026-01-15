<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pesanan extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        // Cek Login Admin
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') != 1) {
            redirect('auth');
        }
    }

    public function index()
    {
        // 1. Ambil Status dari URL (jika ada)
        $status = $this->input->get('status', TRUE); // TRUE untuk XSS filtering

        // 2. Query Data Pesanan
        $this->db->select('*');
        $this->db->from('pesanan');
        
        // Jika ada filter status, tambahkan WHERE
        if (!empty($status)) {
            $this->db->where('status', $status);
        }

        // Urutkan dari yang terbaru
        $this->db->order_by('created_at', 'DESC');
        
        $data['pesanan'] = $this->db->get()->result_array();
        
        // 3. Hitung Jumlah untuk Badge di Tab (Agar admin tau ada berapa orderan di tiap status)
        $data['count_all']      = $this->db->count_all('pesanan');
        $data['count_menunggu'] = $this->db->where('status', 'Menunggu Pembayaran')->count_all_results('pesanan');
        $data['count_diproses'] = $this->db->where('status', 'Diproses')->count_all_results('pesanan');
        $data['count_dikirim']  = $this->db->where('status', 'Dikirim')->count_all_results('pesanan');
        $data['count_selesai']  = $this->db->where('status', 'Selesai')->count_all_results('pesanan');
        $data['count_batal']    = $this->db->where('status', 'Batal')->count_all_results('pesanan');

        $data['title'] = 'Kelola Pesanan';
        
        // Load View (Sesuaikan dengan struktur template Anda)
        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/pesanan/index', $data);
        $this->load->view('admin/layout/footer');
    }

    public function detail($id_pesanan)
    {
        $data['title'] = 'Detail Pesanan #' . $id_pesanan;

        // Ambil Data Header Pesanan
        $data['p'] = $this->db->get_where('pesanan', ['id_pesanan' => $id_pesanan])->row_array();

        // Ambil Data Item Barang (Join dengan Produk untuk ambil nama/gambar)
        $this->db->select('detail_pesanan.*, produk.nama_produk, produk.gambar');
        $this->db->from('detail_pesanan');
        $this->db->join('produk', 'produk.id_produk = detail_pesanan.id_produk');
        $this->db->where('id_pesanan', $id_pesanan);
        $data['items'] = $this->db->get()->result_array();

        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/pesanan/detail', $data);
        $this->load->view('admin/layout/footer');
    }

    public function update_status($id_pesanan)
    {
        $status_baru = $this->input->post('status');
        
        // Update ke Database
        $this->db->where('id_pesanan', $id_pesanan);
        $this->db->update('pesanan', ['status' => $status_baru]);

        $this->session->set_flashdata('success', 'Status pesanan berhasil diubah menjadi: <b>'.$status_baru.'</b>');
        redirect('pesanan/detail/'.$id_pesanan);
    }
}