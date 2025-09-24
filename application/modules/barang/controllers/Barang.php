<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Barang extends MX_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('base/Core_model');
        $this->load->model('barang/Barang_model');
    }

    public function index()
    {
        $data['title'] = 'Test Page';

        $data['total_barang'] = $this->Barang_model->get_all();
      
        $data['content'] = $this->load->view('List_barang', $data, true); // Example content view
        $this->load->view('base/core', $data);
    }

    function getList()
    {
        $data = [];

        $dataList = $this->Barang_model->get_list($_POST);

        // echo '<pre>';
        // print_r($dataList);
        // print_r($_POST);
        // echo '</pre>';
        // exit;

        foreach ($dataList['data'] as $r) {
            $data[] = [
                $r->no,
                $r->nama,
                rupiah($r->harga),
                $r->stok
            ];
        }


        $data = [
            "draw"            => intval($_POST['draw']),
            "recordsTotal"    => $dataList['totalRecords'],
            "recordsFiltered" => $dataList['totalFiltered'],
            "data"            => $data
        ];

        // kirim ke datatables dalam format JSON
        echo json_encode($data);


    }
}
