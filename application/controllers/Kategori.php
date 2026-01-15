<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kategori extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        // Cek Login Admin
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') != 1) {
            redirect('auth');
        }
        $this->load->model('Kategori_model');
    }

    public function index()
    {
        $data['title'] = 'Data Kategori';
        $data['kategori'] = $this->Kategori_model->get_all();

        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/kategori/index', $data);
        $this->load->view('admin/layout/footer');
    }

    public function tambah()
    {
        $this->form_validation->set_rules('nama_kategori', 'Nama Kategori', 'required');

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = 'Tambah Kategori';
            
            $this->load->view('admin/layout/header', $data);
            $this->load->view('admin/kategori/tambah', $data);
            $this->load->view('admin/layout/footer');
        } else {
            $data = ['nama_kategori' => $this->input->post('nama_kategori')];
            $this->Kategori_model->insert($data);
            $this->session->set_flashdata('success', 'Kategori berhasil ditambahkan!');
            redirect('kategori');
        }
    }

    public function edit($id)
    {
        $this->form_validation->set_rules('nama_kategori', 'Nama Kategori', 'required');

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = 'Edit Kategori';
            $data['k'] = $this->Kategori_model->get_by_id($id);

            $this->load->view('admin/layout/header', $data);
            $this->load->view('admin/kategori/edit', $data);
            $this->load->view('admin/layout/footer');
        } else {
            $data = ['nama_kategori' => $this->input->post('nama_kategori')];
            $this->Kategori_model->update($id, $data);
            $this->session->set_flashdata('success', 'Kategori berhasil diupdate!');
            redirect('kategori');
        }
    }

    public function hapus($id)
    {
        // Cek apakah kategori dipakai di produk? (Opsional, untuk keamanan data)
        $cek = $this->db->get_where('produk', ['id_kategori' => $id])->num_rows();
        
        if($cek > 0) {
            $this->session->set_flashdata('error', 'Gagal! Kategori ini sedang digunakan oleh Produk.');
        } else {
            $this->Kategori_model->delete($id);
            $this->session->set_flashdata('success', 'Kategori berhasil dihapus!');
        }
        redirect('kategori');
    }
}