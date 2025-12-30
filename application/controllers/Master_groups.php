<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Master_groups extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->library('auth');
        $this->load->model('Groups_model');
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
            'title' => 'Manajemen Kelompok Pegawai',
            'user' => $user,
            'content' => 'admin/master/groups',
            'groups' => $this->Groups_model->get_all(),
            'css' => [
                base_url('assets/plugins/custom/datatables/datatables.bundle.css')
            ],
            'js_vendors' => [
                base_url('assets/plugins/custom/datatables/datatables.bundle.js')
            ],
            'js_custom' => [
                base_url('assets/js/pages/master/groups.js')
            ]
        ];

        $this->load->view('templates/main', $data);
    }

    public function create()
    {
        $user = $this->User_model->get_user('EMPLOYEE_ID',$this->session->userdata('user')['employee_id']); 
        $data = [
            'title' => 'Tambah Kelompok Pegawai',
            'user' => $user,
            'content' => 'admin/master/group_create',
            'positions' => $this->Positions_model->get_hierarchical_positions(),
            'css' => [
                base_url('assets/plugins/custom/select2/select2.bundle.css')
            ],
            'js_vendors' => [
                base_url('assets/plugins/custom/select2/select2.bundle.js')
            ],
            'js_custom' => [
                base_url('assets/js/pages/master/group-create.js')
            ]
        ];

        $this->load->view('templates/main', $data);
    }

    public function update($id)
    {
        $user = $this->User_model->get_user('EMPLOYEE_ID',$this->session->userdata('user')['employee_id']); 
        $data = [
            'title' => 'Update Kelompok Pegawai',
            'user' => $user,
            'content' => 'admin/master/group_update',
            'group' => $this->Groups_model->get_by_id($id),
            'positions' => $this->Positions_model->get_hierarchical_positions(),
            'css' => [
                base_url('assets/plugins/custom/select2/select2.bundle.css')
            ],
            'js_vendors' => [
                base_url('assets/plugins/custom/select2/select2.bundle.js')
            ],
            'js_custom' => [
                base_url('assets/js/pages/master/group-update.js?ver=' . time())
            ]
        ];

        $this->load->view('templates/main', $data);
    }

    public function ajax()
    {
        // METHOD POST
        if ($this->input->method() == 'post') {
            $data = array(
                'NAME' => $this->input->post('group_name'),
                'POSITIONS' => $this->input->input_stream('position')
            );
            $insert = $this->Groups_model->insert($data);

            // return json
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => true,
                'message' => 'Data berhasil disimpan',
                'data' => $insert
            ]));
        }

        // METHOD PUT
        if ($this->input->method() == 'put') {
            $id = $this->input->input_stream('id');
            $data = array(
                'NAME' => $this->input->input_stream('group_name'),
                'POSITIONS' => $this->input->input_stream('position')
            );
            $updated_rows = $this->Groups_model->update($id, $data);

            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => (bool)$updated_rows,
                'message' => 'Data berhasil diupdate',
                'data' => $this->Groups_model->get_by_id($id),
                'updated' => $updated_rows
            ]));
        }

        // METHOD DELETE
        if ($this->input->method() == 'delete') {
            $id = $this->input->input_stream('id');
            $deleted_rows = $this->Groups_model->soft_delete($id);

            // return json
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => true,
                'message' => 'Data berhasil dihapus',
                'data' => $deleted_rows
            ]));
        }
    }
}
