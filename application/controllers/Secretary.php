<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Secretary extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->library('auth');
        $this->load->model('User_model');
        $this->load->model('Employee_model');
        $this->load->model('Provinces_model');
        $this->load->model('Transport_model');
        $this->load->model('Travel_request_model');

        if (!$this->auth->is_logged_in()) {
            redirect('auth/login');
            return;
        }
    }

    public function index()
    {
        $user = $this->User_model->get_user('EMPLOYEE_ID', $this->session->userdata('user')['employee_id']);
        $data = [
            'title' => 'Dashboard',
            'user' => $user,
            'content' => 'secretary/dashboard',
            'js_custom' => [
                base_url('assets/js/pages/secretary-dashboard.js')
            ]
        ];
        $this->load->view('templates/main', $data);
    }

    public function dashboard()
    {
        $user = $this->User_model->get_user('EMPLOYEE_ID', $this->session->userdata('user')['employee_id']);
        $data = [
            'title' => 'Dashboard',
            'user' => $user,
            'content' => 'secretary/dashboard',
            'js_custom' => [
                base_url('assets/js/pages/secretary-dashboard.js')
            ]
        ];
        $this->load->view('templates/main', $data);
    }

    public function employee()
    {
        $user = $this->User_model->get_user('EMPLOYEE_ID', $this->session->userdata('user')['employee_id']);
        $data = [
            'title' => 'Data Pegawai',
            'content' => 'admin/employee',
            'user' => $user,
            'css' => [
                base_url('assets/plugins/custom/datatables/datatables.bundle.css')
            ],
            'js_vendors' => [
                base_url('assets/plugins/custom/datatables/datatables.bundle.js')
            ],
            'js_custom' => [
                base_url('assets/js/pages/admin-employee.js')
            ]
        ];

        $employee_file = 'json/employee.json';
        if (file_exists($employee_file)) {
            $employee_json = file_get_contents($employee_file);
            $data['employees'] = json_decode($employee_json, true);
        } else {
            $data['employees'] = [];
        }

        $this->load->view('templates/main', $data);
    }
}
