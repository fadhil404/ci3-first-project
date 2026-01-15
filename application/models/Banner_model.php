<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Banner_model extends CI_Model {

    public function get_all()
    {
        return $this->db->get('banners')->result_array();
    }

    public function get_by_id($id)
    {
        return $this->db->get_where('banners', ['id_banner' => $id])->row_array();
    }

    public function insert($data)
    {
        return $this->db->insert('banners', $data);
    }

    public function update($id, $data)
    {
        $this->db->where('id_banner', $id);
        return $this->db->update('banners', $data);
    }

    public function delete($id)
    {
        $this->db->where('id_banner', $id);
        return $this->db->delete('banners');
    }
}