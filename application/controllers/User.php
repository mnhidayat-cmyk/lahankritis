<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->library('auth');

        if (!$this->auth->is_logged_in()) {
            redirect('auth/login');
            return;
        }
    }

    public function index()
    {
        redirect('user/travel_request');
    }

    public function travel_request()
    {
        $data = [
            'title' => 'Pengajuan Perjalanan Dinas',
            'content' => 'user/travel-request',
            'css' => [
                base_url('assets/plugins/custom/datatables/datatables.bundle.css')
            ],
            'js_vendors' => [
                base_url('assets/plugins/custom/datatables/datatables.bundle.js')
            ],
            'js_custom' => [
                base_url('assets/js/pages/secretary-travel-request.js')
            ]
        ];
        $this->load->view('templates/main', $data);
    }

    public function approval()
    {
        $data = [
            'title' => 'Persetujuan Perjalanan Dinas',
            'content' => 'user/approval',
            'css' => [
                base_url('assets/plugins/custom/datatables/datatables.bundle.css')
            ],
            'js_vendors' => [
                base_url('assets/plugins/custom/datatables/datatables.bundle.js')
            ],
            'js_custom' => [
                base_url('assets/js/pages/secretary-travel-request.js')
            ]
        ];
        $this->load->view('templates/main', $data);
    }

    public function approval_detail($id = null)
    {
        $data = [
            'title' => 'Detail Persetujuan Perjalanan Dinas',
            'content' => 'user/pre-approval-detail',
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

    public function create_travel_request()
    {
        $data = [
            'title' => 'Buat Pengajuan Perjalanan Dinas',
            'content' => 'user/travel-request',
            'css' => [
                base_url('assets/plugins/custom/datatables/datatables.bundle.css')
            ],
            'js_vendors' => [
                base_url('assets/plugins/custom/datatables/datatables.bundle.js')
            ],
            'js_custom' => [
                base_url('assets/js/pages/secretary-travel-request.js')
            ]
        ];
        $this->load->view('templates/main', $data);
    }
}
