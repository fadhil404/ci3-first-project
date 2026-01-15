<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produk extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        // Cek Login Admin
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') != 1) {
            redirect('auth');
        }
        $this->load->model('Produk_model');
        // Load model kategori untuk dropdown
        $this->load->model('Kategori_model'); 
    }

    public function index()
    {
        // 1. Ambil Data Kategori untuk Dropdown Filter
        $data['kategori_list'] = $this->db->get('kategori')->result_array();

        // 2. Cek apakah ada filter kategori yang dipilih
        $filter_kategori = $this->input->get('kategori');

        // 3. Query Produk dengan Join Kategori
        $this->db->select('produk.*, kategori.nama_kategori');
        $this->db->from('produk');
        $this->db->join('kategori', 'kategori.id_kategori = produk.id_kategori', 'left');

        // Jika ada filter, tambahkan WHERE
        if (!empty($filter_kategori)) {
            $this->db->where('produk.id_kategori', $filter_kategori);
        }

        $this->db->order_by('id_produk', 'DESC');
        $data['produk'] = $this->db->get()->result_array();

        $data['title'] = 'Data Produk';
        
        // Load View
        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/produk/index', $data);
        $this->load->view('admin/layout/footer');
    }

    public function tambah()
    {
        $this->form_validation->set_rules('nama_produk', 'Nama Produk', 'required');
        $this->form_validation->set_rules('harga', 'Harga', 'required|numeric');

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = 'Tambah Produk';
            $data['kategori'] = $this->Kategori_model->get_all(); // Ambil data kategori

            $this->load->view('admin/layout/header', $data);
            $this->load->view('admin/produk/tambah', $data);
            $this->load->view('admin/layout/footer');
        } else {
            // Config Upload
            $config['upload_path']   = './assets/uploads/produk/';
            $config['allowed_types'] = 'gif|jpg|png|jpeg|webp';
            $config['max_size']      = 5048; // 5MB
            $config['file_name']     = 'produk_' . time(); 

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('gambar')) {
                $upload_data = $this->upload->data();
                $gambar = $upload_data['file_name'];
            } else {
                $gambar = 'default.jpg';
            }

            $data = [
                'nama_produk' => $this->input->post('nama_produk'),
                'id_kategori' => $this->input->post('id_kategori'),
                'harga'       => $this->input->post('harga'),
                'stok'        => $this->input->post('stok'),
                'deskripsi'   => $this->input->post('deskripsi'),
                'gambar'      => $gambar,
                'created_at'  => date('Y-m-d H:i:s')
            ];

            $this->Produk_model->insert($data);
            $this->session->set_flashdata('success', 'Produk berhasil ditambahkan!');
            redirect('produk');
        }
    }

    public function edit($id)
    {
        $this->form_validation->set_rules('nama_produk', 'Nama Produk', 'required');

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = 'Edit Produk';
            $data['p'] = $this->Produk_model->get_by_id($id);
            $data['kategori'] = $this->Kategori_model->get_all();

            $this->load->view('admin/layout/header', $data);
            $this->load->view('admin/produk/edit', $data);
            $this->load->view('admin/layout/footer');
        } else {
            $id_produk = $this->input->post('id_produk');
            
            // Cek jika ada gambar baru
            if (!empty($_FILES['gambar']['name'])) {
                $config['upload_path']   = './assets/uploads/produk/';
                $config['allowed_types'] = 'gif|jpg|png|jpeg|webp';
                $config['file_name']     = 'produk_' . time();

                $this->load->library('upload', $config);

                if ($this->upload->do_upload('gambar')) {
                    $upload_data = $this->upload->data();
                    $gambar = $upload_data['file_name'];
                    
                    // Hapus gambar lama (opsional, biar hemat storage)
                    $old_img = $this->input->post('gambar_lama');
                    if($old_img != 'default.jpg' && file_exists('./assets/uploads/produk/'.$old_img)){
                        unlink('./assets/uploads/produk/'.$old_img);
                    }
                } else {
                    $gambar = $this->input->post('gambar_lama'); // Pakai lama jika gagal upload
                }
            } else {
                $gambar = $this->input->post('gambar_lama'); // Pakai lama jika tidak upload
            }

            $data = [
                'nama_produk' => $this->input->post('nama_produk'),
                'id_kategori' => $this->input->post('id_kategori'),
                'harga'       => $this->input->post('harga'),
                'stok'        => $this->input->post('stok'),
                'deskripsi'   => $this->input->post('deskripsi'),
                'gambar'      => $gambar
            ];

            $this->Produk_model->update($id_produk, $data);
            $this->session->set_flashdata('success', 'Produk berhasil diupdate!');
            redirect('produk');
        }
    }

    public function hapus($id)
    {
        $produk = $this->Produk_model->get_by_id($id);
        if ($produk['gambar'] != 'default.jpg') {
            $path = './assets/uploads/produk/' . $produk['gambar'];
            if (file_exists($path)) unlink($path);
        }
        $this->Produk_model->delete($id);
        $this->session->set_flashdata('success', 'Produk dihapus!');
        redirect('produk');
    }
}