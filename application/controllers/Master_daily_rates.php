<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Master_daily_rates extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->library('auth');
        $this->load->model('User_model');
        $this->load->model('Daily_rates_model');
        $this->load->model('Groups_model');

        if (!$this->auth->is_logged_in()) {
            redirect('auth/login');
            return;
        }
    }

    public function index()
    {
        redirect('master/daily_rates/dinas');
    }

    public function dinas()
    {
        $user = $this->User_model->get_user('EMPLOYEE_ID',$this->session->userdata('user')['employee_id']); 
        $groups = $this->Groups_model->get_all();
        $daily_rates = $this->Daily_rates_model->get_daily_rate_data($groups,'DINAS');

        // header table
        if (!empty($daily_rates)) {
            $header = array_keys($daily_rates[0]);
        } else {
            // Jika tidak ada data tarif, set header default dari $groups dan PROVINCE_ID
            $defaultHeaders = ['PROVINCE_ID', 'WILAYAH'];
            foreach ($groups as $g) {
                $defaultHeaders[] = $g['NAME'];
            }
            $header = $defaultHeaders;
        }

        $data = [
            'title' => 'Master Data - Tarif Harian',
            'user' => $user,
            'groups' => $groups,
            'daily_rates' => $daily_rates,
            'headers' => $header,
            'content' => 'admin/master/daily_rates_dinas',
            'css' => [
                base_url('assets/plugins/custom/datatables/datatables.bundle.css'),
                base_url('assets/css/pages/master/daily-rates.css')
            ],
            'js_vendors' => [
                base_url('assets/plugins/custom/datatables/datatables.bundle.js')
            ],
            'js_custom' => [
                base_url('assets/js/pages/master/daily-rates.js?ver=' . time())
            ]
        ];
        $this->load->view('templates/main', $data);
    }

    public function diklat()
    {
        $user = $this->User_model->get_user('EMPLOYEE_ID',$this->session->userdata('user')['employee_id']); 
        $groups = $this->Groups_model->get_all();
        $daily_rates = $this->Daily_rates_model->get_daily_rate_data($groups,'DIKLAT');

        // header table
        if (!empty($daily_rates)) {
            $header = array_keys($daily_rates[0]);
        } else {
            // Jika tidak ada data tarif, set header default dari $groups dan PROVINCE_ID
            $defaultHeaders = ['PROVINCE_ID', 'WILAYAH'];
            foreach ($groups as $g) {
                $defaultHeaders[] = $g['NAME'];
            }
            $header = $defaultHeaders;  
        }

        $data = [
            'title' => 'Master Data - Tarif Harian',
            'user' => $user,
            'groups' => $groups,
            'daily_rates' => $daily_rates,
            'headers' => $header,
            'content' => 'admin/master/daily_rates_diklat',
            'css' => [
                base_url('assets/plugins/custom/datatables/datatables.bundle.css'),
                base_url('assets/css/pages/master/daily-rates.css')
            ],
            'js_vendors' => [
                base_url('assets/plugins/custom/datatables/datatables.bundle.js')
            ],
            'js_custom' => [
                base_url('assets/js/pages/master/daily-rates.js?ver=' . time())
            ]
        ];
        $this->load->view('templates/main', $data);
    }

    public function ajax_bulk_update()
    {
        $json_data = file_get_contents('php://input');
        $payload = json_decode($json_data, true); // Dekode objek payload utama

        // 🎯 1. Ambil trip_category dan rates dari payload
        $trip_category = isset($payload['trip_category']) ? $payload['trip_category'] : NULL;
        $received_data = isset($payload['rates']) ? $payload['rates'] : [];

        // 2. Lakukan Validasi
        if (empty($received_data) || !is_array($received_data) || empty($trip_category)) {
            $this->output->set_status_header(400)
                        ->set_content_type('application/json')
                        ->set_output(json_encode(['success' => false, 'message' => 'Data tidak valid atau kategori perjalanan hilang.']));
            return;
        }
        
        $processed_count = count($received_data);

        // 3. Panggil Model dengan kedua parameter
        // Menggunakan $received_data (array rates) dan $trip_category (string)
        $result = $this->Daily_rates_model->bulk_upsert_rates($received_data, $trip_category);

        // ... (Logika respons tetap sama) ...
        if ($result === FALSE) {
            $this->output->set_status_header(500)
                        ->set_content_type('application/json')
                        ->set_output(json_encode(['success' => false, 'message' => 'Terjadi kesalahan database saat update. Data di-rollback.']));
        } else {
            $this->output->set_content_type('application/json')
                        ->set_output(json_encode(['success' => true, 'message' => "{$processed_count} data berhasil disimpan/diperbarui."]));
        }
    }
}
