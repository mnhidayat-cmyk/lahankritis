<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Api_wilayah_sungai extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Wilayah_sungai_model');
    }

    // ================================
    // SHOW ALL WILAYAH SUNGAI
    // ================================
    public function index()
    {
        $data = $this->Wilayah_sungai_model->get_all();

        $response = [
            'success' => true,
            'data' => $data,
            'count' => count($data)
        ];

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($response));
    }

    // ================================
    // SHOW WILAYAH SUNGAI BY ID
    // ================================
    public function boundary($ws_id)
    {
        $data = $this->Wilayah_sungai_model->get_by_id($ws_id);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($data));
    }
}
