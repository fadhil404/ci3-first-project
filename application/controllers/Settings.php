<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Settings extends CI_Controller {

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
        $data['title'] = 'Pengaturan Toko';
        
        // Ambil data settings (hanya 1 baris pertama)
        $data['s'] = $this->db->get('settings')->row_array();

        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/settings/index', $data);
        $this->load->view('admin/layout/footer');
    }

    public function update()
    {
        // 1. Konfigurasi Data Teks Biasa
        $data = [
            'nama_toko'       => $this->input->post('nama_toko'),
            'alamat_toko'     => $this->input->post('alamat_toko'),
            'admin_wa_number' => $this->input->post('admin_wa_number'),
            'nama_bank'       => $this->input->post('nama_bank'),
            'no_rekening'     => $this->input->post('no_rekening'),
            'atas_nama'       => $this->input->post('atas_nama'),
            'link_google_maps'=> $this->input->post('link_google_maps')
        ];

        // 2. Cek Apakah Ada Gambar Baru Diupload?
        if (!empty($_FILES['gambar_tentang']['name'])) {
            $config['upload_path']   = './assets/uploads/settings/'; // Pastikan folder ini ada
            $config['allowed_types'] = 'gif|jpg|png|jpeg|webp';
            $config['file_name']     = 'about_' . time();

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('gambar_tentang')) {
                // Upload Berhasil
                $upload_data = $this->upload->data();
                $data['gambar_tentang'] = $upload_data['file_name'];

                // Hapus gambar lama (Opsional, agar hemat storage)
                $old_setting = $this->db->get_where('settings', ['id' => 1])->row_array();
                $old_img = $old_setting['gambar_tentang'];
                if ($old_img != 'default_about.jpg' && file_exists('./assets/uploads/settings/'.$old_img)) {
                    unlink('./assets/uploads/settings/'.$old_img);
                }
            } else {
                // Jika gagal upload, tampilkan error (Opsional)
                $this->session->set_flashdata('error', $this->upload->display_errors());
                redirect('settings');
            }
        }

        // 3. Simpan ke Database
        $this->db->where('id', 1);
        $this->db->update('settings', $data);

        $this->session->set_flashdata('success', 'Pengaturan toko berhasil diperbarui!');
        redirect('settings');
    }
}