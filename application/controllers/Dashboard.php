<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->library('auth');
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
            'title' => 'Dashboard',
            'user' => $user,
            'content' => 'admin/dashboard',
            'js_custom' => [
                base_url('assets/js/pages/admin-dashboard.js')
            ]
        ];
        $this->load->view('templates/main', $data);
    }
}