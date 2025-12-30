<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Api_provinces extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Provinces_model');

        // $auth = $this->input->get_request_header('Authorization', true);
        // $valid = false;
        // if (is_string($auth)) {
        //     if (preg_match('/^Bearer\s+(.*)$/i', $auth, $m)) {
        //         $valid = ($m[1] === 'kucing');
        //     }
        // }

        // if (!$valid) {
        //     $this->output
        //         ->set_status_header(401)
        //         ->set_content_type('application/json')
        //         ->set_output(json_encode([
        //             'success' => false,
        //             'message' => 'Unauthorized',
        //         ]));
        //     exit;
        // }
    }

    public function index()
    {
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($this->Provinces_model->get_provinces()));
    }

    public function cities($province_id = null)
    {
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($this->Provinces_model->get_cities($province_id)));
    }
}
