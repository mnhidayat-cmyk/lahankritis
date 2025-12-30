<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Api_travel_request extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Travel_request_model', 'travel_request_model');

        // header('Access-Control-Allow-Origin: http://hris.test');
        // header('Access-Control-Allow-Methods: POST, OPTIONS, GET, PUT, DELETE');
        // header('Access-Control-Allow-Headers: Content-Type, X-Requested-With, Cache-Control, Pragma, Authorization');
        // header('Access-Control-Allow-Credentials: true');
    }

    public function index()
    {

        $params = [];
        $raw_params = $this->input->get();
        $type = isset($raw_params['type']) ? trim($raw_params['type']) : '';
        $id = isset($raw_params['employee_id']) ? trim($raw_params['employee_id']) : '';

        // Type is required
        if ($type === '') {
            $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'Parameter type wajib ada',
                ]));
            return;
        }

        // Validate type parameter
        $valid_types = ['travel_request', 'approver1', 'approver2', 'verificator', 'payment_approver'];
        if (!in_array($type, $valid_types)) {
            $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'Invalid type parameter',
                ]));
            return;
        }

        // Add filter to params only if employee_id is provided
        if ($id !== '') {
            if ($type === 'travel_request') {
                $params['employee_id'] = $id;
            } elseif ($type === 'approver1') {
                $params['approver1_id'] = $id;
            } elseif ($type === 'approver2') {
                $params['approver2_id'] = $id;
            } elseif ($type === 'verificator') {
                $params['verificator_id'] = $id;
            } elseif ($type === 'payment_approver') {
                $params['payment_approver_id'] = $id;
            }
        }

        $data = [
            'statistic' => $this->travel_request_model->statistic($params),
            'travel_requests' => $this->travel_request_model->get_all($params)
        ];
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($data));
    }

    public function detail()
    {
        $id = $this->input->get('id');
        $employee_id = $this->input->get('employee_id');
        if ($id === null || $employee_id === null) {
            $this->output
                ->set_status_header(401)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'Unauthorized',
                ]));
            return;
        }

        // Convert UUID to integer ID
        $travel_request_id = $this->travel_request_model->get_id_by_uuid($id);
        if (!$travel_request_id) {
            $this->output
                ->set_status_header(404)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'Travel request tidak ditemukan',
                ]));
            return;
        }

        $data = $this->travel_request_model->get_detail($travel_request_id);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($data));
    }

    // =======================================
    // CREATE TRAVEL REQUEST
    // ======================================
    public function create()
    {
        // ========================================
        // 1. HANDLE CORS PREFLIGHT (OPTIONS)
        // ========================================
        if ($this->input->server('REQUEST_METHOD') === 'OPTIONS') {
            http_response_code(200);
            exit();
        }

        // ========================================
        // 2. VALIDASI HANYA TERIMA POST
        // ========================================
        if ($this->input->server('REQUEST_METHOD') !== 'POST') {
            return $this->output
                ->set_status_header(405)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'Metode tidak diizinkan. Gunakan POST.',
                ]));
        }

        // ========================================
        // 3. AMBIL DATA INPUT
        // ========================================
        $post = $this->input->post();
        $employee_id = isset($post['employee_id']) ? $post['employee_id'] : (isset($post['requestor_id']) ? $post['requestor_id'] : null);
        $created_by = isset($post['created_by']) ? $post['created_by'] : $employee_id;
        $destinations = $this->input->post('destination') ?: array();

        // ========================================
        // 4. VALIDASI DATA INPUT DASAR
        // ========================================
        if (empty($employee_id)) {
            return $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'employee_id wajib diisi',
                ]));
        }

        if (!is_array($destinations) || count($destinations) === 0) {
            return $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'Minimal 1 destinasi wajib ada',
                ]));
        }

        // ========================================
        // 5. SETUP UPLOAD DIRECTORY
        // ========================================
        $field = 'file';
        if (empty($_FILES[$field])) {
            foreach ($_FILES as $k => $v) {
                if (!empty($v['tmp_name'])) {
                    $field = $k;
                    break;
                }
            }
        }

        $upload_dir = FCPATH . 'public' . DIRECTORY_SEPARATOR . 'travel_request_documents' . DIRECTORY_SEPARATOR;
        if (!is_dir($upload_dir)) {
            if (!mkdir($upload_dir, 0755, true)) {
                return $this->output
                    ->set_status_header(500)
                    ->set_content_type('application/json')
                    ->set_output(json_encode([
                        'success' => false,
                        'message' => 'Gagal membuat direktori unggahan',
                    ]));
            }
        }

        // ========================================
        // 6. KONFIGURASI UPLOAD
        // ========================================
        $config = [
            'upload_path'   => $upload_dir,
            'allowed_types' => 'pdf|jpg|jpeg|png',
            'max_size'      => 12048,
            'encrypt_name'  => true,
            'remove_spaces' => true,
        ];

        $this->load->library('upload', $config);

        // ========================================
        // 7. PROSES UPLOAD FILE
        // ========================================
        $documents = array();
        $errors = array();

        if (!empty($_FILES[$field]) && is_array($_FILES[$field]['name'])) {
            $level1Count = count($_FILES[$field]['name']);
            for ($i = 0; $i < $level1Count; $i++) {
                $n1 = $_FILES[$field]['name'][$i];
                $t1 = $_FILES[$field]['type'][$i];
                $tmp1 = $_FILES[$field]['tmp_name'][$i];
                $e1 = $_FILES[$field]['error'][$i];
                $s1 = $_FILES[$field]['size'][$i];

                // Handle nested array (file[0][0], file[0][1], dst)
                if (is_array($n1)) {
                    $level2Count = count($n1);
                    for ($j = 0; $j < $level2Count; $j++) {
                        $_FILES['__file'] = [
                            'name'     => $n1[$j],
                            'type'     => is_array($t1) ? $t1[$j] : $t1,
                            'tmp_name' => is_array($tmp1) ? $tmp1[$j] : $tmp1,
                            'error'    => is_array($e1) ? $e1[$j] : $e1,
                            'size'     => is_array($s1) ? $s1[$j] : $s1,
                        ];
                        $this->upload->initialize($config);
                        if (!$this->upload->do_upload('__file')) {
                            $err = strip_tags($this->upload->display_errors('', ''));
                            $errors[] = $err;
                            continue;
                        }
                        $data = $this->upload->data();
                        $documents[] = array(
                            'stored_name'   => $data['file_name'],
                            'original_name' => $data['orig_name'],
                            'type'          => $data['file_type'],
                            'size'          => intval(round(($data['file_size'] ?? 0) * 1024)),
                            'destination_index' => $i,
                        );
                    }
                } else {
                    // Handle single file per destination
                    $_FILES['__file'] = [
                        'name'     => $n1,
                        'type'     => $t1,
                        'tmp_name' => $tmp1,
                        'error'    => $e1,
                        'size'     => $s1,
                    ];
                    $this->upload->initialize($config);
                    if (!$this->upload->do_upload('__file')) {
                        $err = strip_tags($this->upload->display_errors('', ''));
                        $errors[] = $err;
                        continue;
                    }
                    $data = $this->upload->data();
                    $documents[] = array(
                        'stored_name'   => $data['file_name'],
                        'original_name' => $data['orig_name'],
                        'type'          => $data['file_type'],
                        'size'          => intval(round(($data['file_size'] ?? 0) * 1024)),
                        'destination_index' => $i,
                    );
                }
            }
        } elseif (!empty($_FILES[$field])) {
            return $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'Dokumen wajib memiliki destinasi. Gunakan format file[<destination_index>][]',
                ]));
        }

        // Fallback: ambil dari POST jika tidak ada file
        if (empty($documents)) {
            $post_docs = $this->input->post('documents');
            if (!empty($post_docs) && is_array($post_docs)) {
                $documents = $post_docs;
            }
        }

        // ========================================
        // 8. VALIDASI DOKUMEN
        // ========================================
        $doc_errors = array();
        if (count($documents) > 0) {
            // Validasi setiap dokumen merujuk ke destinasi yang valid
            $dest_count = count($destinations);
            foreach ($documents as $di => $doc) {
                $idx = isset($doc['destination_index']) ? $doc['destination_index'] : null;
                if (!is_int($idx)) {
                    $doc_errors[] = array('index' => $di, 'message' => 'destination_index tidak valid');
                } elseif ($idx < 0 || $idx >= $dest_count) {
                    $doc_errors[] = array('index' => $di, 'message' => 'destination_index di luar jangkauan');
                }
            }

            if (!empty($doc_errors)) {
                return $this->output
                    ->set_status_header(400)
                    ->set_content_type('application/json')
                    ->set_output(json_encode([
                        'success' => false,
                        'message' => 'Validasi dokumen gagal',
                        'errors' => $doc_errors,
                    ]));
            }

            // ========================================
            // 9. VALIDASI DESTINASI (SETIAP DESTINASI KECUALI TERAKHIR WAJIB ADA FILE)
            // ========================================
            for ($d = 0; $d < $dest_count - 1; $d++) {
                $has_file = false;
                foreach ($documents as $doc) {
                    if (isset($doc['destination_index']) && $doc['destination_index'] == $d) {
                        $has_file = true;
                        break;
                    }
                }
                if (!$has_file) {
                    return $this->output
                        ->set_status_header(400)
                        ->set_content_type('application/json')
                        ->set_output(json_encode([
                            'success' => false,
                            'message' => 'Destinasi ' . ($d + 1) . ' wajib memiliki minimal 1 file',
                        ]));
                }
            }
        }

        // ========================================
        // 10. PERSIAPAN DATA INPUT
        // ========================================
        $input_data = array(
            'data_type' => isset($post['data_type']) ? $post['data_type'] : 'submit',
            'employee_id' => $employee_id,
            'travel_type' => isset($post['travel_type']) ? $post['travel_type'] : null,
            'approver1_id' => isset($post['approver1_id']) ? $post['approver1_id'] : (isset($post['approver1']) ? $post['approver1'] : null),
            'approver2_id' => isset($post['approver2_id']) ? $post['approver2_id'] : (isset($post['approver2']) ? $post['approver2'] : null),
            'note' => isset($post['note']) ? $post['note'] : null,
            'created_by' => $created_by,
            'destination' => $destinations,
            'documents' => $documents,
        );

        // ========================================
        // 11. SIMPAN KE DATABASE
        // ========================================
        $insert = $this->travel_request_model->insert($input_data);
        if ($insert === false) {
            $model_error = $this->travel_request_model->get_error();
            $db_error = $this->db->error();
            return $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'Gagal menyimpan data',
                    'error' => [
                        'model_message' => $model_error ?? 'Unknown model error',
                        'db_code' => isset($db_error['code']) ? $db_error['code'] : null,
                        'db_message' => isset($db_error['message']) ? $db_error['message'] : null,
                    ],
                ]));
        }

        // ========================================
        // 12. RETURN RESPONSE SUKSES
        // ========================================
        return $this->output
            ->set_status_header(201)
            ->set_content_type('application/json')
            ->set_output(json_encode([
                'success' => true,
                'message' => 'Data travel request berhasil disimpan',
                'data' => ['id' => $insert],
                'errors' => $errors,
            ]));
    }

    // =======================================
    // APPROVAL TRAVEL REQUEST
    // ======================================
    public function approval()
    {
        // ========================================
        // 1. HANDLE CORS PREFLIGHT (OPTIONS)
        // ========================================
        if ($this->input->server('REQUEST_METHOD') === 'OPTIONS') {
            http_response_code(200);
            exit();
        }

        // ========================================
        // 2. VALIDASI HANYA TERIMA POST
        // ========================================
        if ($this->input->server('REQUEST_METHOD') !== 'POST') {
            return $this->output
                ->set_status_header(405)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'Metode tidak diizinkan.',
                ]));
        }

        // ========================================
        // 3. AMBIL DATA INPUT
        // ========================================
        // Try to get JSON body if POST is empty
        $post = $this->input->post();
        if (empty($post)) {
            $json_input = json_decode(file_get_contents('php://input'), true);
            $post = is_array($json_input) ? $json_input : [];
        }

        $travel_request_id = isset($post['id']) ? $post['id'] : (isset($post['travel_request_id']) ? $post['travel_request_id'] : null);
        $employee_id = isset($post['employee_id']) ? $post['employee_id'] : null;
        $status = isset($post['status']) ? $post['status'] : null;
        $approver_note = isset($post['note']) ? $post['note'] : null;

        // ========================================
        // 4. VALIDASI DATA INPUT DASAR
        // ========================================
        if (empty($travel_request_id) || empty($employee_id) || empty($status)) {
            return $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'travel_request_id, employee_id, dan status wajib diisi',
                ]));
        }

        // ========================================
        // 6. VALIDASI STATUS VALUE
        // ========================================
        $valid_statuses = array('PENDING', 'APPROVED', 'REJECTED');
        $status_upper = strtoupper(trim($status));
        if (!in_array($status_upper, $valid_statuses)) {
            return $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'Status tidak valid. Gunakan: PENDING, APPROVED, atau REJECTED',
                ]));
        }

        // ========================================
        // 6.5 VALIDASI APPROVER NOTE UNTUK STATUS REJECTED
        // ========================================
        if ($status_upper === 'REJECTED' && empty($approver_note)) {
            return $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'Catatan penolakan (approver_note) wajib diisi saat status REJECTED',
                ]));
        }

        // ========================================
        // 6.6 KOSONGKAN NOTE JIKA STATUS != REJECTED
        // ========================================
        if ($status_upper !== 'REJECTED') {
            $approver_note = null;
        }

        // ========================================
        // 7. PROSES APPROVAL - Update approver status
        // ========================================
        $travel_request_id = $this->travel_request_model->get_id_by_uuid($travel_request_id);
        $result = $this->travel_request_model->update_approver_status($travel_request_id, $employee_id, $status_upper, $approver_note);

        if ($result === 0) {
            return $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'Approver ID tidak ditemukan pada travel request ini',
                ]));
        }

        // ========================================
        // 8. RETURN SUCCESS RESPONSE
        // ========================================
        return $this->output
            ->set_status_header(200)
            ->set_content_type('application/json')
            ->set_output(json_encode([
                'success' => true,
                'message' => 'Approval berhasil diproses',
                'data' => [
                    'travel_request_id' => $travel_request_id,
                    'approver_id' => $employee_id,
                    'new_status' => $status_upper,
                    'updated_rows' => $result
                ]
            ]));
    }

    // =======================================
    // SET VERIFICATOR
    // =======================================
    public function set_verificator()
    {
        // ========================================
        // 1. HANDLE CORS PREFLIGHT (OPTIONS)
        // ========================================
        if ($this->input->server('REQUEST_METHOD') === 'OPTIONS') {
            http_response_code(200);
            exit();
        }

        // ========================================
        // 2. VALIDASI HANYA TERIMA POST
        // ========================================
        if ($this->input->server('REQUEST_METHOD') !== 'POST') {
            return $this->output
                ->set_status_header(405)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'Metode tidak diizinkan.',
                ]));
        }

        // ========================================
        // 3. AMBIL DATA INPUT
        // ========================================
        $post = $this->input->post();
        if (empty($post)) {
            $json_input = json_decode(file_get_contents('php://input'), true);
            $post = is_array($json_input) ? $json_input : [];
        }
        $travel_request_id = isset($post['id']) ? $post['id'] : (isset($post['travel_request_id']) ? $post['travel_request_id'] : null);
        $employee_id = isset($post['employee_id']) ? $post['employee_id'] : null;

        // ========================================
        // 4. VALIDASI DATA INPUT DASAR
        // ========================================
        if (empty($travel_request_id) || empty($employee_id)) {
            return $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'travel_request_id dan verificator_id wajib diisi',
                ]));
        }

        // ========================================
        // 5. SET VERIFICATOR
        // ========================================
        $travel_request_id = $this->travel_request_model->get_id_by_uuid($travel_request_id);
        $result = $this->travel_request_model->set_verificator($travel_request_id, $employee_id);

        // ========================================
        // 6. RETURN RESPONSE
        // ========================================
        if ($result === 0) {
            return $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'Gagal menyetel verificator. Periksa kembali data yang diberikan.',
                ]));
        }

        return $this->output
            ->set_status_header(200)
            ->set_content_type('application/json')
            ->set_output(json_encode([
                'success' => true,
                'message' => 'Verificator berhasil disetel'
            ]));
    }

    // =======================================
    // SET PAYMENT APPROVER
    // =======================================
    public function set_payment_approver()
    {
        // ========================================
        // 1. HANDLE CORS PREFLIGHT (OPTIONS)
        // ========================================
        if ($this->input->server('REQUEST_METHOD') === 'OPTIONS') {
            http_response_code(200);
            exit();
        }

        // ========================================
        // 2. VALIDASI HANYA TERIMA POST
        // ========================================
        if ($this->input->server('REQUEST_METHOD') !== 'POST') {
            return $this->output
                ->set_status_header(405)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'Metode tidak diizinkan.',
                ]));
        }

        // ========================================
        // 3. AMBIL DATA INPUT
        // ========================================
        $post = $this->input->post();
        if (empty($post)) {
            $json_input = json_decode(file_get_contents('php://input'), true);
            $post = is_array($json_input) ? $json_input : [];
        }
        $travel_request_id = isset($post['id']) ? $post['id'] : (isset($post['travel_request_id']) ? $post['travel_request_id'] : null);
        $employee_id = isset($post['employee_id']) ? $post['employee_id'] : null;

        // ========================================
        // 4. VALIDASI DATA INPUT DASAR
        // ========================================
        if (empty($travel_request_id) || empty($employee_id)) {
            return $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'travel_request_id dan payment_approver_id wajib diisi',
                ]));
        }

        // ========================================
        // 5. SET PAYMENT APPROVER
        // ========================================
        $travel_request_id = $this->travel_request_model->get_id_by_uuid($travel_request_id);
        $result = $this->travel_request_model->set_payment_approver($travel_request_id, $employee_id);

        // ========================================
        // 6. RETURN RESPONSE
        // ========================================
        if ($result === 0) {
            return $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'Gagal menyetel payment approver. Periksa kembali data yang diberikan.',
                ]));
        } else {
            return $this->output
                ->set_status_header(200)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => true,
                    'message' => 'Payment approver berhasil disetel'
                ]));
        }
    }

    // =======================================
    // UPDATE VERIFICATOR STATUS
    // =======================================
    public function update_verificator_status()
    {
        // ========================================
        // 1. HANDLE CORS PREFLIGHT (OPTIONS)
        // ========================================
        if ($this->input->server('REQUEST_METHOD') === 'OPTIONS') {
            http_response_code(200);
            exit();
        }

        // ========================================
        // 2. VALIDASI HANYA TERIMA POST
        // ========================================
        if ($this->input->server('REQUEST_METHOD') !== 'POST') {
            return $this->output
                ->set_status_header(405)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'Metode tidak diizinkan.',
                ]));
        }

        // ========================================
        // 3. AMBIL DATA INPUT
        // ========================================
        $post = $this->input->post();
        if (empty($post)) {
            $json_input = json_decode(file_get_contents('php://input'), true);
            $post = is_array($json_input) ? $json_input : [];
        }

        $travel_request_id = isset($post['id']) ? $post['id'] : (isset($post['travel_request_id']) ? $post['travel_request_id'] : null);
        $employee_id = isset($post['employee_id']) ? $post['employee_id'] : null;
        $status = isset($post['status']) ? $post['status'] : null;
        $revision_notes = isset($post['notes']) ? $post['notes'] : null;

        // ========================================
        // 4. VALIDASI DATA INPUT DASAR
        // ========================================
        if (empty($travel_request_id) || empty($employee_id) || empty($status)) {
            return $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'travel_request_id, employee_id, dan status wajib diisi',
                ]));
        }

        // ========================================
        // 5. VALIDASI STATUS VALUE
        // ========================================
        $valid_statuses = array('PENDING', 'APPROVED', 'REVISION');
        $status_upper = strtoupper(trim($status));
        if (!in_array($status_upper, $valid_statuses)) {
            return $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'Status tidak valid. Gunakan: PENDING, APPROVED, atau REVISION',
                ]));
        }

        // ========================================
        // 6. VALIDASI EMPLOYEE_ID == VERIFICATOR_ID
        // ========================================
        $travel_request_id_num = $this->travel_request_model->get_id_by_uuid($travel_request_id);
        $this->db->select('VERIFICATOR_ID');
        $this->db->from('TBL_TRAVEL_REQUESTS');
        $this->db->where('ID', $travel_request_id_num);
        $tr_query = $this->db->get();

        if ($tr_query->num_rows() === 0) {
            return $this->output
                ->set_status_header(404)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'Travel request tidak ditemukan',
                ]));
        }

        $tr_row = $tr_query->row();
        if ($tr_row->VERIFICATOR_ID !== $employee_id) {
            return $this->output
                ->set_status_header(403)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'Hanya verificator yang ditunjuk yang dapat melakukan update status',
                ]));
        }

        // ========================================
        // 6.5 VALIDASI REVISION NOTES UNTUK STATUS REVISION
        // ========================================
        if ($status_upper === 'REVISION' && empty($revision_notes)) {
            return $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'Catatan revisi (notes) wajib diisi saat status REVISION',
                ]));
        }

        // ========================================
        // 7. UPDATE VERIFICATOR STATUS
        // ========================================
        $result = $this->travel_request_model->update_verificator_status($travel_request_id_num, $status_upper, $revision_notes);

        if ($result === false) {
            $error_message = $this->travel_request_model->get_error();
            return $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'Gagal update status verificator. ' . $error_message,
                ]));
        }

        // ========================================
        // 8. RETURN SUCCESS RESPONSE
        // ========================================
        return $this->output
            ->set_status_header(200)
            ->set_content_type('application/json')
            ->set_output(json_encode([
                'success' => true,
                'message' => 'Status verificator berhasil diupdate',
                'data' => [
                    'travel_request_id' => $travel_request_id_num,
                    'new_status' => $status_upper,
                    'updated_rows' => $result
                ]
            ]));
    }

    // =======================================
    // UPDATE PAYMENT APPROVER STATUS
    // =======================================
    public function update_payment_approver_status()
    {
        // ========================================
        // 1. HANDLE CORS PREFLIGHT (OPTIONS)
        // ========================================
        if ($this->input->server('REQUEST_METHOD') === 'OPTIONS') {
            http_response_code(200);
            exit();
        }

        // ========================================
        // 2. VALIDASI HANYA TERIMA POST
        // ========================================
        if ($this->input->server('REQUEST_METHOD') !== 'POST') {
            return $this->output
                ->set_status_header(405)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'Metode tidak diizinkan.',
                ]));
        }

        // ========================================
        // 3. AMBIL DATA INPUT
        // ========================================
        $post = $this->input->post();
        if (empty($post)) {
            $json_input = json_decode(file_get_contents('php://input'), true);
            $post = is_array($json_input) ? $json_input : [];
        }

        $travel_request_id = isset($post['id']) ? $post['id'] : (isset($post['travel_request_id']) ? $post['travel_request_id'] : null);
        $employee_id = isset($post['employee_id']) ? $post['employee_id'] : null;
        $status = isset($post['status']) ? $post['status'] : null;
        $revision_notes = isset($post['notes']) ? $post['notes'] : null;

        // ========================================
        // 4. VALIDASI DATA INPUT DASAR
        // ========================================
        if (empty($travel_request_id) || empty($employee_id) || empty($status)) {
            return $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'travel_request_id, employee_id, dan status wajib diisi',
                ]));
        }

        // ========================================
        // 5. VALIDASI STATUS VALUE
        // ========================================
        $valid_statuses = array('PENDING', 'APPROVED', 'REVISION');
        $status_upper = strtoupper(trim($status));
        if (!in_array($status_upper, $valid_statuses)) {
            return $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'Status tidak valid. Gunakan: PENDING, APPROVED, atau REVISION',
                ]));
        }

        // ========================================
        // 6. VALIDASI EMPLOYEE_ID == PAYMENT_APPROVER_ID
        // ========================================
        $travel_request_id_num = $this->travel_request_model->get_id_by_uuid($travel_request_id);
        $this->db->select('PAYMENT_APPROVER_ID');
        $this->db->from('TBL_TRAVEL_REQUESTS');
        $this->db->where('ID', $travel_request_id_num);
        $tr_query = $this->db->get();

        if ($tr_query->num_rows() === 0) {
            return $this->output
                ->set_status_header(404)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'Travel request tidak ditemukan',
                ]));
        }

        $tr_row = $tr_query->row();
        if ($tr_row->PAYMENT_APPROVER_ID !== $employee_id) {
            return $this->output
                ->set_status_header(403)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'Hanya payment approver yang ditunjuk yang dapat melakukan update status',
                ]));
        }

        // ========================================
        // 6.5 VALIDASI REVISION NOTES UNTUK STATUS REVISION
        // ========================================
        if ($status_upper === 'REVISION' && empty($revision_notes)) {
            return $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'Catatan revisi (notes) wajib diisi saat status REVISION',
                ]));
        }

        // ========================================
        // 7. UPDATE PAYMENT APPROVER STATUS
        // ========================================
        $result = $this->travel_request_model->update_payment_approver_status($travel_request_id_num, $status_upper, $revision_notes);

        if ($result === false) {
            $error_message = $this->travel_request_model->get_error();
            return $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'Gagal update status payment approver. ' . $error_message,
                ]));
        }

        // ========================================
        // 8. RETURN SUCCESS RESPONSE
        // ========================================
        return $this->output
            ->set_status_header(200)
            ->set_content_type('application/json')
            ->set_output(json_encode([
                'success' => true,
                'message' => 'Status payment approver berhasil diupdate',
                'data' => [
                    'travel_request_id' => $travel_request_id_num,
                    'new_status' => $status_upper,
                    'updated_rows' => $result
                ]
            ]));
    }
}
