<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pesanan_model extends CI_Model {

    // Ambil semua pesanan (Header saja)
    public function get_all_orders()
    {
        $this->db->order_by('created_at', 'DESC');
        return $this->db->get('pesanan')->result_array();
    }

    // Ambil 1 pesanan spesifik
    public function get_order_by_id($id_pesanan)
    {
        return $this->db->get_where('pesanan', ['id_pesanan' => $id_pesanan])->row_array();
    }

    // Ambil detail barang dalam satu pesanan (JOIN ke tabel Produk)
    public function get_order_items($id_pesanan)
    {
        $this->db->select('detail_pesanan.*, produk.nama_produk, produk.gambar');
        $this->db->from('detail_pesanan');
        $this->db->join('produk', 'produk.id_produk = detail_pesanan.id_produk');
        $this->db->where('id_pesanan', $id_pesanan);
        return $this->db->get()->result_array();
    }

    // Update status pesanan
    public function update_status($id_pesanan, $status)
    {
        $this->db->where('id_pesanan', $id_pesanan);
        return $this->db->update('pesanan', ['status' => $status]);
    }
}