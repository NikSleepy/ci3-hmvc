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
}
