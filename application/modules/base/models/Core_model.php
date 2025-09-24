<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Core_model extends CI_Model
{
    private $table = 'barang';

    public function get_all()
    {
        $sql = "SELECT COUNT(*) AS total FROM barang";
        $query = $this->db->query($sql);

        return $query->row()->total;
    }

    public function get_all_reservation()
    {
        $sql = "SELECT COUNT(*) AS total FROM reservasi";
        $query = $this->db->query($sql);

        return $query->row()->total;
    }
    
    public function get_all_reservation_done()
    {
        $sql = "SELECT COUNT(*) AS total FROM reservasi WHERE status = 1";
        $query = $this->db->query($sql);

        return $query->row()->total;
    }
    
}