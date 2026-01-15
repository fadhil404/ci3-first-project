<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Banner extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        // Cek Login Admin
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') != 1) {
            redirect('auth');
        }
        $this->load->model('Banner_model');
    }

    public function index()
    {
        $data['title'] = 'Kelola Banner Slider';
        $data['banners'] = $this->Banner_model->get_all();

        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/banner/index', $data);
        $this->load->view('admin/layout/footer');
    }

    public function tambah()
    {
        $this->form_validation->set_rules('judul', 'Judul Banner', 'required');

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = 'Tambah Banner';
            $this->load->view('admin/layout/header', $data);
            $this->load->view('admin/banner/tambah', $data);
            $this->load->view('admin/layout/footer');
        } else {
            // Konfigurasi Upload Gambar
            $config['upload_path']   = './assets/uploads/banners/';
            $config['allowed_types'] = 'gif|jpg|png|jpeg|webp';
            $config['max_size']      = 5048; // 5MB
            $config['file_name']     = 'banner_' . time(); 

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('gambar')) {
                $upload_data = $this->upload->data();
                $gambar = $upload_data['file_name'];
            } else {
                // Jika gagal upload (misal file tidak ada), set default
                $gambar = 'default.jpg';
                // Opsional: Bisa tampilkan error upload jika wajib
                // $error = $this->upload->display_errors();
            }

            $data = [
                'judul'  => $this->input->post('judul'),
                'gambar' => $gambar,
                'aktif'  => $this->input->post('aktif')
            ];

            $this->Banner_model->insert($data);
            $this->session->set_flashdata('success', 'Banner berhasil ditambahkan!');
            redirect('banner');
        }
    }

    public function edit($id)
    {
        $this->form_validation->set_rules('judul', 'Judul Banner', 'required');

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = 'Edit Banner';
            $data['b'] = $this->Banner_model->get_by_id($id);

            $this->load->view('admin/layout/header', $data);
            $this->load->view('admin/banner/edit', $data);
            $this->load->view('admin/layout/footer');
        } else {
            // Cek jika ada gambar baru yang diupload
            if (!empty($_FILES['gambar']['name'])) {
                $config['upload_path']   = './assets/uploads/banners/';
                $config['allowed_types'] = 'gif|jpg|png|jpeg|webp';
                $config['file_name']     = 'banner_' . time();

                $this->load->library('upload', $config);

                if ($this->upload->do_upload('gambar')) {
                    $upload_data = $this->upload->data();
                    $gambar = $upload_data['file_name'];
                    
                    // Hapus gambar lama agar hemat storage
                    $old_img = $this->input->post('gambar_lama');
                    if($old_img != 'default.jpg' && file_exists('./assets/uploads/banners/'.$old_img)){
                        unlink('./assets/uploads/banners/'.$old_img);
                    }
                } else {
                    $gambar = $this->input->post('gambar_lama');
                }
            } else {
                $gambar = $this->input->post('gambar_lama');
            }

            $data = [
                'judul'  => $this->input->post('judul'),
                'gambar' => $gambar,
                'aktif'  => $this->input->post('aktif')
            ];

            $this->Banner_model->update($id, $data);
            $this->session->set_flashdata('success', 'Banner berhasil diupdate!');
            redirect('banner');
        }
    }

    public function hapus($id)
    {
        $banner = $this->Banner_model->get_by_id($id);
        
        // Hapus file fisik gambar
        if ($banner['gambar'] != 'default.jpg') {
            $path = './assets/uploads/banners/' . $banner['gambar'];
            if (file_exists($path)) unlink($path);
        }

        $this->Banner_model->delete($id);
        $this->session->set_flashdata('success', 'Banner berhasil dihapus!');
        redirect('banner');
    }
}