<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Barang_model extends CI_Model
{
    private $table = 'barang';
    protected $columnOrder = ['b.id', 'b.nama', 'b.harga', 's.stok'];

    public function get_all()
    {
        $sql = "SELECT * FROM barang LEFT JOIN stok ON barang.id = stok.id_barang LIMIT 10";
        $query = $this->db->query($sql);

        return $query->result();
    }

    public function get_list($post)
    {
        $start  = isset($post['start'] )? $post['start'] : 0;
        $length = isset($post['length']) ? $post['length'] : 10;
        $search = isset($post['search']['value']) ? $post['search']['value'] : '';
        $order  = isset($post['order']) ? $post['order'] : [];

        $sql = "SELECT 
                    @rownum := @rownum + 1 AS no,
                    b.id,
                    b.nama,
                    b.harga,
                    s.stok
                FROM barang b
                LEFT JOIN stok s ON b.id = s.id_barang, (SELECT @rownum := 0) r ";


        $totalRecords = $this->db->query($sql)->num_rows();

        // filtering (search)
        if (!empty($search)) {
            $sql .= " WHERE b.nama LIKE '%$search%'
                      OR b.harga LIKE '%$search%'
                      OR s.stok LIKE '%$search%'";
        }

        // total filtered
        $totalFiltered = $this->db->query($sql)->num_rows();

        // ordering
        if (!empty($order)) {
            $colIndex = $order[0]['column']; // index kolom
            $colName  = $this->columnOrder[$colIndex];
            $dir      = $order[0]['dir'];
            $sql .= " ORDER BY $colName $dir";
        } else {
            $sql .= " ORDER BY b.id DESC";
        }

        // pagination
        if ($length != -1) {
            $sql .= " LIMIT $length OFFSET $start";
        }

        echo '<pre>';
        print_r($sql);
        echo '</pre>';
        exit;

        // eksekusi final query
        $query = $this->db->query($sql)->result();

        return [
            'totalRecords'  => $totalRecords,
            'totalFiltered' => $totalFiltered,
            'data'          => $query
        ];
    }

   
}
