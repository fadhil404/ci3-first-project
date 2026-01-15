<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Keranjang_model extends CI_Model {

    // Ambil semua isi keranjang milik user yang sedang login
    public function get_cart_by_user($id_user)
    {
        $this->db->select('keranjang.*, produk.nama_produk, produk.harga, produk.gambar');
        $this->db->from('keranjang');
        $this->db->join('produk', 'produk.id_produk = keranjang.id_produk');
        $this->db->where('keranjang.id_user', $id_user);
        return $this->db->get()->result_array();
    }

    // Tambah barang (Cek dulu apakah barang sudah ada, jika ada tambah Qty)
    public function add_to_cart($id_user, $id_produk)
    {
        // Cek apakah produk sudah ada di keranjang user ini?
        $cek = $this->db->get_where('keranjang', [
            'id_user' => $id_user, 
            'id_produk' => $id_produk
        ])->row_array();

        if ($cek) {
            // Jika sudah ada, update qty + 1
            $this->db->where('id_keranjang', $cek['id_keranjang']);
            $this->db->update('keranjang', ['qty' => $cek['qty'] + 1]);
        } else {
            // Jika belum ada, insert baru
            $data = [
                'id_user' => $id_user,
                'id_produk' => $id_produk,
                'qty' => 1
            ];
            $this->db->insert('keranjang', $data);
        }
    }

    public function delete($id_keranjang)
    {
        $this->db->where('id_keranjang', $id_keranjang);
        return $this->db->delete('keranjang');
    }

    // Bersihkan keranjang setelah checkout (Opsional, tergantung logika bisnis)
    // Untuk saat ini kita biarkan manual atau hapus setelah kirim WA
    public function clear_cart($id_user)
    {
        $this->db->where('id_user', $id_user);
        $this->db->delete('keranjang');
    }
}