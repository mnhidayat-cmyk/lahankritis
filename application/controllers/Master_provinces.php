<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Master_provinces extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->library('auth');
        $this->load->model('Provinces_model');
        $this->load->model('User_model');

        if(!$this->auth->is_logged_in()){
            redirect('auth/login');
            return;
        }
    }

    public function index()
    {
        $user = $this->User_model->get_user('EMPLOYEE_ID',$this->session->userdata('user')['employee_id']); 
        $data = [
            'title' => 'Pengaturan Provinsi dan Kota/Kabupaten',
            'user' => $user,
            'content' => 'admin/master/provinces',
            'provinces' => $this->Provinces_model->get_provinces(),
            'css' => [
                base_url('assets/plugins/custom/datatables/datatables.bundle.css')
            ],
            'js_vendors' => [
                base_url('assets/plugins/custom/datatables/datatables.bundle.js')
            ],
            'js_custom' => [
                base_url('assets/js/pages/master/provinces.js')
            ]
        ];

        $this->load->view('templates/main', $data);
    }

    public function cities($province_code)
    {
        $user = $this->User_model->get_user('EMPLOYEE_ID',$this->session->userdata('user')['employee_id']); 
        $data = [
            'title' => 'Pengaturan Kota/Kabupaten',
            'user' => $user,
            'content' => 'admin/master/provinces-cities',
            'province' => $this->Provinces_model->get_province('code', $province_code),
            'cities' => $this->Provinces_model->get_cities($province_code),
            'css' => [
                base_url('assets/plugins/custom/datatables/datatables.bundle.css')
            ],
            'js_vendors' => [
                base_url('assets/plugins/custom/datatables/datatables.bundle.js')
            ],
            'js_custom' => [
                base_url('assets/js/pages/master/provinces-cities.js')
            ]
        ];

        $this->load->view('templates/main', $data);
    }
}