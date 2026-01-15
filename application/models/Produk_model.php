<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produk_model extends CI_Model {

    // Ambil semua data (Join dengan kategori agar nama kategori muncul)
    public function get_all()
    {
        $this->db->select('produk.*, kategori.nama_kategori');
        $this->db->from('produk');
        $this->db->join('kategori', 'kategori.id_kategori = produk.id_kategori', 'left');
        $this->db->order_by('id_produk', 'DESC');
        return $this->db->get()->result_array();
    }

    // Ambil 1 data berdasarkan ID
    public function get_by_id($id)
    {
        return $this->db->get_where('produk', ['id_produk' => $id])->row_array();
    }

    // Simpan Data Baru
    public function insert($data)
    {
        return $this->db->insert('produk', $data);
    }

    // Update Data (Fungsi ini yang tadi menyebabkan error karena hilang)
    public function update($id, $data)
    {
        $this->db->where('id_produk', $id);
        return $this->db->update('produk', $data);
    }

    // Hapus Data
    public function delete($id)
    {
        $this->db->where('id_produk', $id);
        return $this->db->delete('produk');
    }
}