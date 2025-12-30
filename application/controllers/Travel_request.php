<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Travel_request extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->library('auth');
        $this->load->model('Travel_request_model');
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
            'title' => 'Pengajuan Perjalanan Dinas',
            'user' => $user,
            'content' => 'admin/travel-request',
            'travel_requests' => $this->Travel_request_model->get_all(),
            'statistic' => $this->Travel_request_model->statistic(),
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

    public function detail($id = null)
    {
        $user = $this->User_model->get_user('EMPLOYEE_ID',$this->session->userdata('user')['employee_id']);
        $data = [
            'title' => 'Detail Pengajuan Perjalanan Dinas',
            'user' => $user,
            'content' => 'admin/travel-request-detail',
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
}
