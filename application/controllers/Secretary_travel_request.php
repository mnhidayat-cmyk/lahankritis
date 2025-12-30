<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Secretary_travel_request extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->library('auth');
        $this->load->model('Employee_model');
        $this->load->model('Provinces_model');
        $this->load->model('Transport_model');
        $this->load->model('Travel_request_model');
        $this->load->model('Secretary_position_model');
        $this->load->model('User_model');

        if (!$this->auth->is_logged_in()) {
            redirect('auth/login');
            return;
        }
    }

    public function index()
    {
        $user = $this->User_model->get_user('EMPLOYEE_ID', $this->session->userdata('user')['employee_id']);
        $employee_ids = $this->Secretary_position_model->get_employee_id_by_positions($user->REF_ID);
        $params = [
            'employee_id' => $employee_ids
        ];
        $data = [
            'title' => 'Pengajuan Perjalanan Dinas',
            'user' => $user,
            'content' => 'secretary/travel-request',
            'travel_requests' => $this->Travel_request_model->get_all($params),
            'statistic' => $this->Travel_request_model->statistic($params),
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

    public function detail($id = null)
    {
        $user = $this->User_model->get_user('EMPLOYEE_ID', $this->session->userdata('user')['employee_id']);
        $detail = $this->Travel_request_model->get_detail($id);
        $data = [
            'title' => 'Detail Pengajuan Perjalanan Dinas',
            'user' => $user,
            'detail' => $detail,
            'content' => 'secretary/travel-request-detail',
            'css' => [
                base_url('assets/plugins/custom/datatables/datatables.bundle.css')
            ],
            'js_vendors' => [
                base_url('assets/plugins/custom/datatables/datatables.bundle.js')
            ],
            'js_custom' => [
                base_url('assets/js/pages/secretary/travel-request-detail.js?ver=' . time())
            ]
        ];
        $this->load->view('templates/main', $data);
    }

    public function cancel()
    {
        // post method only
        if ($this->input->server('REQUEST_METHOD') !== 'POST') {
            $this->output
                ->set_status_header(405)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'Metode tidak diizinkan',
                ]));
            return;
        }

        $post = $this->input->post();
        $type = 'pre';
        $travel_request_id = isset($post['id']) ? $post['id'] : null;
        $employee_id = isset($post['employee_id']) ? $post['employee_id'] : null;
        $action = 'CANCELED';
        $notes = isset($post['notes']) ? $post['notes'] : null;
        $actor_id = $this->session->userdata('user')['employee_id'];

        if ($travel_request_id === null || $employee_id === null) {
            $this->output
                ->set_status_header(405)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'variabel tidak ditemukan',
                ]));
            return;
        }

        // get travel request data
        $travel_request = $this->Travel_request_model->get_detail($travel_request_id);

        // cek jika status pre sudah canceled
        if ($travel_request['PRE_STATUS'] == 'CANCELED') {
            $this->output
                ->set_status_header(200)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'Pengajuan perjalanan dinas sudah dibatalkan',
                ]));
            return;
        }

        // cek apakah sekretaris berhak melakukan cancel
        $is_secretary = $this->Secretary_position_model->travel_request_check($actor_id, $travel_request_id);
        if (!$is_secretary) {
            $this->output
                ->set_status_header(200)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'Aksi tidak diizinkan',
                ]));
            return;
        }

        $log_note = 'Melakukan pembatan perjalanan dinas. Catatan: ' . $notes;

        // update status
        $update = $this->Travel_request_model->update_status($travel_request_id, $type, $action);

        // create log
        $log = $this->Travel_request_model->create_log($travel_request_id, $employee_id, $actor_id, $action, $log_note);
        $this->output
            ->set_status_header(200)
            ->set_content_type('application/json')
            ->set_output(json_encode([
                'success' => true,
                'message' => 'Data berhasil disimpan'
            ]));
        return;
    }

    public function create()
    {
        $user = $this->User_model->get_user('EMPLOYEE_ID', $this->session->userdata('user')['employee_id']);
        $data = [
            'title' => 'Buat Pengajuan Perjalanan Dinas',
            'user' => $user,
            'content' => 'secretary/travel-request-new',
            'employees' => $this->Employee_model->get_all(),
            'cities' => $this->Provinces_model->get_cities(),
            'transport_types' => $this->Transport_model->get_transport_types(),
            'js_vendors' => [
                base_url('assets/plugins/custom/formrepeater/formrepeater.bundle.js')
            ],
            'js_custom' => [
                base_url('assets/js/pages/secretary-travel-request-new.js?ver=' . time())
            ]
        ];
        $this->load->view('templates/main', $data);
    }

    public function ajax()
    {
        $user = $this->User_model->get_user('EMPLOYEE_ID', $this->session->userdata('user')['employee_id']);
        $data = $this->input->post();
        $data['created_by'] = $this->session->userdata('user')['employee_id'];
        $data['employee_id'] = $data['requestor_id'];
        $insert = $this->Travel_request_model->insert($data);

        if ($insert === false) {
            $db_error = $this->db->error();
            $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'Gagal menyimpan data',
                    'error' => [
                        'code' => isset($db_error['code']) ? $db_error['code'] : null,
                        'message' => isset($db_error['message']) ? $db_error['message'] : null,
                    ],
                ]));
        } else {
            $this->output
                ->set_status_header(201)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => true,
                    'message' => 'Data berhasil disimpan',
                    'data' => ['id' => $insert],
                ]));
        }
    }

    public function finance($id)
    {
        $user = $this->User_model->get_user('EMPLOYEE_ID', $this->session->userdata('user')['employee_id']);
        $detail = $this->Travel_request_model->get_detail($id);
        $employees = $this->Employee_model->get_all();
        $data = [
            'title' => 'Detail Pengajuan Perjalanan Dinas',
            'user' => $user,
            'detail' => $detail,
            'employees' => $employees,
            'content' => 'secretary/travel-request-finance',
            'css' => [
                base_url('assets/plugins/custom/datatables/datatables.bundle.css')
            ],
            'js_vendors' => [
                base_url('assets/plugins/custom/datatables/datatables.bundle.js'),
                base_url('assets/plugins/custom/formrepeater/formrepeater.bundle.js')
            ],
            'js_custom' => [
                base_url('assets/js/pages/secretary/travel-request-detail.js?ver=' . time()),
                base_url('assets/js/pages/expense-repeater-init.js?ver=' . time())
            ]
        ];
        $this->load->view('templates/main', $data);
    }

    public function upload_documents()
    {
        if ($this->input->method() !== 'post') {
            $this->output
                ->set_status_header(405)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'Metode tidak diizinkan',
                ]));
            return;
        }

        if (empty($_FILES['file'])) {
            $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'Tidak ada file yang diunggah',
                ]));
            return;
        }

        $upload_dir = FCPATH . 'public' . DIRECTORY_SEPARATOR . 'travel_request_documents' . DIRECTORY_SEPARATOR;
        if (!is_dir($upload_dir)) {
            @mkdir($upload_dir, 0755, true);
        }

        $config = [
            'upload_path'   => $upload_dir,
            'allowed_types' => 'pdf|jpg|jpeg|png',
            'max_size'      => 10240,
            'encrypt_name'  => true,
            'remove_spaces' => true,
        ];

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('file')) {
            $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => false,
                    'message' => strip_tags($this->upload->display_errors('', '')),
                ]));
            return;
        }

        $data = $this->upload->data();
        $file_url = base_url('public/travel_request_documents/' . $data['file_name']);

        $this->output
            ->set_status_header(201)
            ->set_content_type('application/json')
            ->set_output(json_encode([
                'success' => true,
                'message' => 'File berhasil diunggah',
                'data' => [
                    'stored_name' => $data['file_name'],
                    'original_name' => $data['orig_name'],
                    'file_url' => $file_url,
                    'file_type' => $data['file_type'],
                    'file_size' => $data['file_size'],
                ],
            ]));
    }

    public function generate_claims($travel_request_id)
    {
        $this->load->model('Travel_expense_model');

        $user = $this->User_model->get_user('EMPLOYEE_ID', $this->session->userdata('user')['employee_id']);

        try {
            // Get travel request dengan destinasinya
            $travel_request = $this->Travel_request_model->get_detail($travel_request_id);

            if (!$travel_request) {
                $this->output
                    ->set_status_header(404)
                    ->set_content_type('application/json')
                    ->set_output(json_encode([
                        'success' => false,
                        'message' => 'Travel request tidak ditemukan',
                    ]));
                return;
            }

            $generated_claims = [];

            // Get destinations for this travel request
            $destinations = $this->db->query("SELECT ID FROM TRAVEL_REQUEST_DESTINATIONS WHERE TRAVEL_REQUEST_ID = " . $this->db->escape($travel_request_id))->result();

            // Generate untuk setiap destinasi
            foreach ($destinations as $destination) {
                // Generate transportation
                $transport_claim_id = $this->Travel_expense_model->generate_transport($destination->ID, $user->REF_ID);
                $generated_claims[] = [
                    'id' => $transport_claim_id,
                    'type' => 'TRANSPORTASI'
                ];

                // Generate accommodation
                $accommodation_claim_id = $this->Travel_expense_model->generate_accommodation($destination->ID, $user->REF_ID);
                $generated_claims[] = [
                    'id' => $accommodation_claim_id,
                    'type' => 'AKOMODASI'
                ];

                // Generate daily allowance
                $daily_allowance_claim_id = $this->Travel_expense_model->generate_daily_allowance($destination->ID, $user->REF_ID);
                $generated_claims[] = [
                    'id' => $daily_allowance_claim_id,
                    'type' => 'HARIAN'
                ];
            }

            // Get semua expense claims yang sudah di-generate
            $all_expense_claims = $this->db->query("
                SELECT * FROM TRAVEL_EXPENSE_CLAIM_ITEMS 
                WHERE TRAVEL_REQUEST_ID = " . $this->db->escape($travel_request_id) . "
                ORDER BY CREATED_AT DESC
            ")->result_array();

            $this->output
                ->set_status_header(200)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => true,
                    'message' => 'Claims berhasil di-generate',
                    'data' => $all_expense_claims,
                    'generated_count' => count($generated_claims),
                ]));
        } catch (Exception $e) {
            $this->output
                ->set_status_header(500)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'Error: ' . $e->getMessage(),
                ]));
        }
    }
}
