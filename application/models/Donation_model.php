<?php
class Donation_model extends CI_Model {
    public function get_all() {
        return $this->db->get('donations')->result_array();
    }

    public function insert($data) {
        return $this->db->insert('donations', $data);
    }

    public function get_by_id($id) {
        return $this->db->get_where('donations', ['id' => $id])->row_array();
    }

    public function update($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('donations', $data);
    }

    public function delete($id) {
        $this->db->where('id', $id);
        return $this->db->delete('donations');
    }
}