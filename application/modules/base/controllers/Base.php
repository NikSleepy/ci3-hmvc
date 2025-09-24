<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Base extends MX_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Core_model');
    }

    public function index()
    {
        $data['title'] = 'Test Page';

        $data['total_barang'] = $this->Core_model->get_all();
        $data['total_reservation'] = $this->Core_model->get_all_reservation();
        $data['total_pesanan_selesai'] = $this->Core_model->get_all_reservation_done();

        $data['content'] = $this->load->view('base/dasboard', $data, true); // Example content view
        $this->load->view('core', $data);
    }
}