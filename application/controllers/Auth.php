<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model'); // Kita akan buat model ini sebentar lagi
    }

    public function index()
    {
        // Jika sudah login, lempar ke dashboard (Admin) atau home (User)
        if ($this->session->userdata('logged_in')) {
            if ($this->session->userdata('role') == 1) {
                redirect('admin');
            } else {
                redirect('home'); // Nanti kita buat controller Home
            }
        }

        $data['title'] = 'Login';
        $this->load->view('auth/login', $data);
    }

    public function login_process()
    {
        $email = $this->input->post('email', true);
        $password = $this->input->post('password', true);

        $user = $this->db->get_where('users', ['email' => $email])->row_array();

        if ($user) {
            if ($user['is_active'] == 1) {
                if (password_verify($password, $user['password'])) {
                    
                    // --- PERBAIKAN DISINI ---
                    $data = [
                        'id_user'   => $user['id_user'], // Pastikan ini 'id', bukan 'id_user'
                        'nama'      => $user['nama'],
                        'email'     => $user['email'],
                        'role'      => $user['role'],
                        'logged_in' => TRUE
                    ];
                    // ------------------------
                    
                    $this->session->set_userdata($data);

                    if ($user['role'] == 1) {
                        redirect('admin');
                    } else {
                        redirect('home');
                    }

                } else {
                    $this->session->set_flashdata('error', 'Password salah!');
                    redirect('auth');
                }
            } else {
                $this->session->set_flashdata('error', 'Akun ini belum diaktifkan.');
                redirect('auth');
            }
        } else {
            $this->session->set_flashdata('error', 'Email belum terdaftar!');
            redirect('auth');
        }
    }

    // 1. Tampilkan Halaman Register
    public function register()
    {
        if ($this->session->userdata('logged_in')) {
            redirect('home');
        }
        $this->load->view('auth/register');
    }

    // 2. Proses Penyimpanan Data User Baru
    public function register_process()
    {
        // Validasi Input
        $this->form_validation->set_rules('nama', 'Nama Lengkap', 'required|trim');
        $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email|is_unique[users.email]', [
            'is_unique' => 'Email ini sudah terdaftar!'
        ]);
        $this->form_validation->set_rules('password', 'Password', 'required|trim|min_length[3]');

        if ($this->form_validation->run() == false) {
            // Jika Gagal Validasi, kembalikan ke halaman register
            $this->load->view('auth/register');
        } else {
            // Jika Berhasil, Simpan ke Database
            $data = [
                'nama' => htmlspecialchars($this->input->post('nama', true)),
                'email' => htmlspecialchars($this->input->post('email', true)),
                'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
                'role' => 2, // Role 2 = Pelanggan/Visitor
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s')
            ];

            $this->db->insert('users', $data);

            $this->session->set_flashdata('success', 'Selamat! Akun berhasil dibuat. Silakan Login.');
            redirect('auth');
        }
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('home');
    }
}