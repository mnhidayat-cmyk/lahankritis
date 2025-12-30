<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Master_transport extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->library('auth');
        $this->load->model('Transport_model');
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
        if (file_exists($user_file)) {
            $user_json = file_get_contents($user_file);
            $data['users'] = json_decode($user_json, true);
        } else {
            $data['users'] = [];
        }

        $this->load->view('templates/main', $data);
    }

    public function airplane()
    {
        $user = $this->User_model->get_user('EMPLOYEE_ID',$this->session->userdata('user')['employee_id']); 
        $data = [
            'title' => 'Master Data - Transportasi - Pesawat',
            'user' => $user,
            'content' => 'admin/master/transport-airplane',
            'groups' => $this->Transport_model->get_by_group(1),
            'css' => [
                base_url('assets/plugins/custom/datatables/datatables.bundle.css')
            ],
            'js_vendors' => [
                base_url('assets/plugins/custom/datatables/datatables.bundle.js')
            ],
            'js_custom' => [
                base_url('assets/js/pages/master/transport-airplane.js?ver=' . time())
            ]
        ];
        $this->load->view('templates/main', $data);
    }

    public function airplane_special_case()
    {
        $user = $this->User_model->get_user('EMPLOYEE_ID',$this->session->userdata('user')['employee_id']); 
        $data = [
            'title' => 'Master Data - Transportasi - Pesawat Khusus',
            'user' => $user,
            'content' => 'admin/master/transport-airplane-special-case',
            'css' => [
                base_url('assets/plugins/custom/datatables/datatables.bundle.css')
            ],
            'js_vendors' => [
                base_url('assets/plugins/custom/datatables/datatables.bundle.js')
            ],
            'js_custom' => [
                base_url('assets/js/pages/master/transport-airplane-special-case.js?ver=' . time())
            ]
        ];
        $this->load->view('templates/main', $data);
    }

    public function train()
    {
        $user = $this->User_model->get_user('EMPLOYEE_ID',$this->session->userdata('user')['employee_id']); 
        $data = [
            'title' => 'Master Data - Transportasi - kereta',
            'user' => $user,
            'content' => 'admin/master/transport-train',
            'groups' => $this->Transport_model->get_by_group(2),
            'css' => [
                base_url('assets/plugins/custom/datatables/datatables.bundle.css')
            ],
            'js_vendors' => [
                base_url('assets/plugins/custom/datatables/datatables.bundle.js')
            ],
            'js_custom' => [
                base_url('assets/js/pages/master/transport-train.js?ver=' . time())
            ]
        ];
        $this->load->view('templates/main', $data);
    }

    public function train_special_case()
    {
        $user = $this->User_model->get_user('EMPLOYEE_ID',$this->session->userdata('user')['employee_id']); 
        $data = [
            'title' => 'Master Data - Transportasi - kereta',
            'user' => $user,
            'content' => 'admin/master/transport-train-special-case',
            'groups' => $this->Transport_model->get_by_group(2),
            'css' => [
                base_url('assets/plugins/custom/datatables/datatables.bundle.css')
            ],
            'js_vendors' => [
                base_url('assets/plugins/custom/datatables/datatables.bundle.js')
            ],
            'js_custom' => [
                base_url('assets/js/pages/master/transport-train-special-case.js?ver=' . time())
            ]
        ];
        $this->load->view('templates/main', $data);
    }

    public function bus()
    {
        $user = $this->User_model->get_user('EMPLOYEE_ID',$this->session->userdata('user')['employee_id']); 
        $data = [
            'title' => 'Master Data - Transportasi - Bus',
            'user' => $user,
            'content' => 'admin/master/transport-bus',
            'groups' => $this->Transport_model->get_by_group(3),
            'css' => [
                base_url('assets/plugins/custom/datatables/datatables.bundle.css')
            ],
            'js_vendors' => [
                base_url('assets/plugins/custom/datatables/datatables.bundle.js')
            ],
            'js_custom' => [
                base_url('assets/js/pages/master/transport-bus.js?ver=' . time())
            ]
        ];
        $this->load->view('templates/main', $data);
    }

    public function bus_special_case()
    {
        $user = $this->User_model->get_user('EMPLOYEE_ID',$this->session->userdata('user')['employee_id']); 
        $data = [
            'title' => 'Master Data - Transportasi - Bus Khusus',
            'user' => $user,
            'content' => 'admin/master/transport-bus-special-case',
            'groups' => $this->Transport_model->get_by_group(3),
            'css' => [
                base_url('assets/plugins/custom/datatables/datatables.bundle.css')
            ],
            'js_vendors' => [
                base_url('assets/plugins/custom/datatables/datatables.bundle.js')
            ],
            'js_custom' => [
                base_url('assets/js/pages/master/transport-bus-special-case.js?ver=' . time())
            ]
        ];
        $this->load->view('templates/main', $data);
    }

    public function ajax_bulk_update()
    {
        // METHOD POST
        if ($this->input->method() == 'post') {
            $transport_data = $this->input->post('transport_data');
            $transport_data = json_decode($transport_data, true);
            $updated_rows = $this->Transport_model->bulk_update($transport_data);
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => (bool)$updated_rows,
                'message' => 'Data berhasil diupdate',
                'data' => $transport_data,
                'updated' => $updated_rows
            ]));
        }
    }
}
