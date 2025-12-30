<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Master_users extends CI_Controller {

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
            'title' => 'Manajemen Pengguna',
            'user' => $user,
            'content' => 'admin/master/users',
            'css' => [
                base_url('assets/plugins/custom/datatables/datatables.bundle.css')
            ],
            'js_vendors' => [
                base_url('assets/plugins/custom/datatables/datatables.bundle.js')
            ],
            'js_custom' => [
                base_url('assets/js/pages/master/users.js')
            ]
        ];

        $user_file = 'json/users.json';
        if(file_exists($user_file)){
            $user_json = file_get_contents($user_file);
            $data['users'] = json_decode($user_json, true);
        } else {
            $data['users'] = [];
        }

        $this->load->view('templates/main', $data);
    }
}