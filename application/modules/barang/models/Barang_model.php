<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Barang_model extends CI_Model
{
    private $table = 'barang';

    public function get_all()
    {
        $sql = "SELECT * FROM barang LIMIT 10";
        $query = $this->db->query($sql);

        return $query->result();
    }

   
}
