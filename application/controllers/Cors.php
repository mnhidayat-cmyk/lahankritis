<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cors extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Employee_model');
    }

    public function handle_data()
    {
        // 1. PENGATURAN CORS
        // Izinkan request dari domain hris.test
        // Ganti dengan domain yang benar jika berbeda!
        header('Access-Control-Allow-Origin: http://hris.test');

        // Izinkan metode HTTP yang akan digunakan (misalnya POST)
        header('Access-Control-Allow-Methods: POST, GET, OPTIONS');

        // Izinkan header tertentu (penting jika Anda mengirim JSON)
        header('Access-Control-Allow-Headers: Content-Type, X-Requested-With');

        // Handle preflight request (khusus jika menggunakan AJAX yang kompleks/JSON)
        if ($this->input->server('REQUEST_METHOD') === 'OPTIONS') {
            http_response_code(200);
            exit();
        }

        // 2. LOGIKA API (Menerima dan Merespon Data)

        // Ambil data JSON dari body request (jika dikirim via AJAX JSON)
        $input_json = file_get_contents('php://input');
        $data_received = json_decode($input_json, true);

        if ($data_received) {
            $response = [
                'status' => 'success',
                'message' => 'Data diterima di esppd.test!',
                'data_posted' => $data_received
            ];
            $status_code = 200;
        } else {
            $response = [
                'status' => 'error',
                'message' => 'Tidak ada data JSON yang diterima.'
            ];
            $status_code = 400;
        }

        // 3. Kirim Respon JSON
        $this->output
            ->set_content_type('application/json')
            ->set_status_header($status_code)
            ->set_output(json_encode($response));
    }

    public function do_upload_api() // Ganti nama method agar lebih jelas
    {
        // 1. PENGATURAN CORS (SAMA SEPERTI API TEST)
        header('Access-Control-Allow-Origin: http://hris.test');
        header('Access-Control-Allow-Methods: POST, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, X-Requested-With');

        // Handle preflight request OPTIONS
        if ($this->input->server('REQUEST_METHOD') === 'OPTIONS') {
            http_response_code(200);
            exit();
        }

        // 2. Konfigurasi Upload (Sama seperti Langkah 2 awal)
        $config['upload_path']   = './';
        $config['allowed_types'] = 'gif|jpg|png|jpeg|pdf|doc|docx';
        $config['max_size']      = 2048;

        $this->load->library('upload', $config);

        // 3. Proses Upload
        if (! $this->upload->do_upload('userfile')) {
            // Jika GAGAL, kirim response JSON 400
            $error_message = $this->upload->display_errors('', ''); // Hapus tag <p> dari CI3
            $this->output
                ->set_content_type('application/json')
                ->set_status_header(400)
                ->set_output(json_encode(array('status' => 'error', 'message' => $error_message)));
            return;
        } else {
            // Jika BERHASIL, kirim response JSON 200
            $data = $this->upload->data();
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(array(
                    'status' => 'success',
                    'message' => 'File berhasil diupload di esppd.test',
                    'file_name' => $data['file_name'],
                    'file_size' => $data['file_size']
                )));
        }
    }

    public function get()
    {
        $employee = $this->Employee_model->get_by_id($this->input->get('employee_id'));
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($employee));
    }
}
