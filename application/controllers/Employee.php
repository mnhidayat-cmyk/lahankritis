<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Employee extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->library('auth');
        $this->load->model('Employee_model');
        $this->load->model('User_model');

        if (!$this->auth->is_logged_in()) {
            redirect('auth/login');
            return;
        }
    }

    public function index()
    {
        $user = $this->User_model->get_user('EMPLOYEE_ID',$this->session->userdata('user')['employee_id']);
        $data = [
            'title' => 'Data Pegawai',
            'user' => $user,
            'content' => 'admin/employee',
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

    public function detail($id = null)
    {
        $user = $this->User_model->get_user('EMPLOYEE_ID',$this->session->userdata('user')['employee_id']);
        $data = [
            'title' => 'Detail Pengajuan Perjalanan Dinas',
            'user' => $user,
            'content' => 'admin/employee-detail',
            'css' => [
                base_url('assets/plugins/custom/datatables/datatables.bundle.css')
            ],
            'js_vendors' => [
                base_url('assets/plugins/custom/datatables/datatables.bundle.js')
            ],
            'js_custom' => [
                base_url('assets/js/pages/admin-travel-request.js')
            ]
        ];
        $this->load->view('templates/main', $data);
    }

    public function sync($id = null)
    {
        $result = $this->Employee_model->sync($id);

        $this->output->set_content_type('application/json')->set_output(json_encode([
            'success' => (bool)$result,
            'message' => 'Data berhasil disinkronkan',
            'data' => $result,
        ]));
    }
}
