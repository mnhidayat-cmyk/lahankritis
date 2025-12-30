<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Lahan_kritis Controller
 * Mengelola input data lahan kritis via gambar polygon di peta
 */
class Lahan_kritis extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();

        // Check login
        if (!$this->session->has_userdata('user_id')) {
            redirect('auth/login');
        }

        $this->load->model('Lahan_kritis_model');
        $this->load->model('Wilayah_sungai_model');
        $this->load->library('Auth_lib');
    }

    /**
     * Display draw polygon interface
     */
    public function index()
    {
        $user_data = $this->session->userdata();
        $user = (object) [
            'user_id' => $user_data['user_id'] ?? null,
            'username' => $user_data['username'] ?? '',
            'email' => $user_data['email'] ?? '',
            'full_name' => $user_data['full_name'] ?? $user_data['username'] ?? 'User',
            'role_id' => $user_data['role_id'] ?? null
        ];

        $data = [
            'title' => 'Input Lahan Kritis',
            'content' => 'lahan_kritis/draw',
            'wilayah_sungai' => $this->Wilayah_sungai_model->get_all(),
            'user' => $user,
            'css' => [
                'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css',
                'https://unpkg.com/leaflet-draw@1.0.4/dist/leaflet.draw.css'
            ],
            'js_vendors' => [
                'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js',
                'https://unpkg.com/leaflet-draw@1.0.4/dist/leaflet.draw.js'
            ],
            'js_custom' => [
                base_url('assets/js/pages/lahan-kritis-draw.js?ver=' . time())
            ]
        ];
        $this->load->view('templates/maps', $data);
    }

    /**
     * Display list of lahan kritis
     */
    public function list()
    {
        $user_data = $this->session->userdata();
        $user = (object) [
            'user_id' => $user_data['user_id'] ?? null,
            'username' => $user_data['username'] ?? '',
            'email' => $user_data['email'] ?? '',
            'full_name' => $user_data['full_name'] ?? $user_data['username'] ?? 'User',
            'role_id' => $user_data['role_id'] ?? null
        ];

        $ws_id = $this->input->get('ws_id', TRUE);
        $filters = [];
        if ($ws_id) {
            $filters['ws_id'] = $ws_id;
        }

        $data = [
            'title' => 'Daftar Lahan Kritis',
            'content' => 'lahan_kritis/list',
            'lahan_kritis' => $this->Lahan_kritis_model->get_all($filters),
            'wilayah_sungai' => $this->Wilayah_sungai_model->get_all(),
            'user' => $user
        ];
        $this->load->view('templates/main', $data);
    }

    /**
     * View detail lahan kritis
     */
    public function view($id)
    {
        $lahan = $this->Lahan_kritis_model->get_by_id($id);

        if (!$lahan) {
            show_404();
        }

        $user_data = $this->session->userdata();
        $user = (object) [
            'user_id' => $user_data['user_id'] ?? null,
            'username' => $user_data['username'] ?? '',
            'email' => $user_data['email'] ?? '',
            'full_name' => $user_data['full_name'] ?? $user_data['username'] ?? 'User',
            'role_id' => $user_data['role_id'] ?? null
        ];

        $data = [
            'title' => 'Detail Lahan Kritis',
            'content' => 'lahan_kritis/view',
            'lahan' => $lahan,
            'user' => $user,
            'css' => [
                'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css'
            ],
            'js_vendors' => [
                'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js'
            ],
            'js_custom' => [
                base_url('assets/js/pages/lahan-kritis-view.js?ver=' . time())
            ]
        ];
        $this->load->view('templates/maps', $data);
    }
}
