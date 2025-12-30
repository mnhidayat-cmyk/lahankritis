<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Master_accomodations extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->library('auth');
        $this->load->model('Accomodation_model');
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
            'title' => 'Master Data - Akomodasi',
            'user' => $user,
            'groups' => $this->Accomodation_model->get_by_group(),
            'content' => 'admin/master/accommodations',
            'css' => [
                base_url('assets/plugins/custom/datatables/datatables.bundle.css')
            ],
            'js_vendors' => [
                base_url('assets/plugins/custom/datatables/datatables.bundle.js')
            ],
            'js_custom' => [
                base_url('assets/js/pages/master/accommodations.js?ver=' . time())
            ]
        ];
        $this->load->view('templates/main', $data);
    }

    public function ajax_bulk_update()
    {
        // METHOD POST
        if ($this->input->method() == 'post') {
            $accommodation_data = $this->input->post('accommodation_data');
            $accommodation_data = json_decode($accommodation_data, true);
            $updated_rows = $this->Accomodation_model->bulk_update($accommodation_data);
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => (bool)$updated_rows,
                'message' => 'Data berhasil diupdate',
                'data' => $accommodation_data,
                'updated' => $updated_rows
            ]));
        }
    }
}
