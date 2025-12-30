<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Penghijauan Controller
 * Mengelola input data area penghijauan (Real Solo) via gambar polygon di peta
 */
class Penghijauan extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();

        // Check login
        if (!$this->session->has_userdata('user_id')) {
            redirect('auth/login');
        }

        $this->load->model('Penghijauan_model');
        $this->load->model('Wilayah_sungai_model');
        $this->load->library('Auth_lib');
    }

    /**
     * Display draw polygon interface for penghijauan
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
            'title' => 'Input Area Penghijauan',
            'content' => 'penghijauan/draw',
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
                base_url('assets/js/pages/penghijauan-draw.js?ver=' . time())
            ]
        ];
        $this->load->view('templates/maps', $data);
    }

    /**
     * Display list of penghijauan areas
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
            'title' => 'Daftar Area Penghijauan',
            'content' => 'penghijauan/list',
            'penghijauan' => $this->Penghijauan_model->get_all($filters),
            'wilayah_sungai' => $this->Wilayah_sungai_model->get_all(),
            'user' => $user
        ];
        $this->load->view('templates/main', $data);
    }

    /**
     * View single penghijauan detail
     */
    public function view($id)
    {
        $user_data = $this->session->userdata();
        $user = (object) [
            'user_id' => $user_data['user_id'] ?? null,
            'username' => $user_data['username'] ?? '',
            'email' => $user_data['email'] ?? '',
            'full_name' => $user_data['full_name'] ?? $user_data['username'] ?? 'User',
            'role_id' => $user_data['role_id'] ?? null
        ];

        $penghijauan = $this->Penghijauan_model->get_by_id($id);

        if (!$penghijauan) {
            show_404();
        }

        // Get lahan kritis summary for comparison
        $lahan_kritis_summary = $this->Penghijauan_model->get_lahan_kritis_summary($penghijauan['ws_id']);
        $total_lahan_kritis = $this->Penghijauan_model->get_total_lahan_kritis($penghijauan['ws_id']);

        $data = [
            'title' => 'Detail Area Penghijauan',
            'content' => 'penghijauan/view',
            'penghijauan' => $penghijauan,
            'lahan_kritis_summary' => $lahan_kritis_summary,
            'total_lahan_kritis' => $total_lahan_kritis,
            'user' => $user
        ];
        $this->load->view('templates/main', $data);
    }
}
