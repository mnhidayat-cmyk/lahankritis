<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Master_positions extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->library('auth');
        $this->load->model('Positions_model');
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
            'title' => 'Manajemen Divisi & Jabatan',
            'user' => $user,
            'content' => 'admin/master/positions',
            'position' => $this->Positions_model->get_hierarchical_positions(),
            'css' => [
                base_url('assets/plugins/custom/datatables/datatables.bundle.css')
            ],
            'js_vendors' => [
                base_url('assets/plugins/custom/datatables/datatables.bundle.js')
            ],
            'js_custom' => [
                base_url('assets/js/pages/master/positions.js')
            ]
        ];

        $this->load->view('templates/main', $data);
    }

    public function ajax()
    {
        // MANAGE POST
        if ($this->input->method() == 'post') {
            $data = array(
                'PARENT_ID' => $this->input->post('parent_id'),
                'NAME' => $this->input->post('position_name')
            );
            $insert = $this->Positions_model->insert($data);

            // return json
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => true,
                'message' => 'Data berhasil disimpan',
                'data' => $insert
            ]));
        }
    }
}
