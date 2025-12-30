<?php
class Travel_request_model extends CI_Model
{
    protected $table = 'TBL_TRAVEL_REQUESTS';
    private $error_msg = null;

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Employee_model');
        $this->load->model('Travel_expense_model');
        $this->load->helper('document_number_helper');
    }

    // Getter untuk error message
    public function get_error()
    {
        return $this->error_msg;
    }

    // Setter untuk error message
    private function set_error($message)
    {
        $this->error_msg = $message;
    }

    // ========================================
    // NEW INSERT FUNCTION (untuk tbl_travel_requests)
    // ======================================== 
    public function insert($data)
    {
        // ========================================
        // 0. VALIDASI DATA REQUIRED
        // ========================================
        $required_fields = array('employee_id', 'created_by', 'travel_type', 'approver1_id', 'approver2_id');
        foreach ($required_fields as $field) {
            if (empty($data[$field])) {
                $this->set_error("Field '{$field}' tidak boleh kosong");
                return false;
            }
        }

        // ========================================
        // 0.2 VALIDASI TRAVEL TYPE
        // ========================================
        $valid_travel_types = array('dinas', 'diklat', 'luar_negeri');
        $travel_type = strtolower(trim($data['travel_type']));
        if (!in_array($travel_type, $valid_travel_types)) {
            $this->set_error("travel_type tidak valid.");
            return false;
        }

        // ========================================
        // 0.3 VALIDASI MINIMAL 2 DESTINASI
        // ========================================
        // Support both 'destination' and 'destinations' key names
        $destinations = isset($data['destinations']) ? $data['destinations'] : (isset($data['destination']) ? $data['destination'] : []);
        if (!is_array($destinations) || count($destinations) < 2) {
            $this->set_error("Minimal 2 destinasi wajib ada (1 keberangkatan, 1 pulang)");
            return false;
        }

        // ========================================
        // 0.5 VALIDASI EMPLOYEE ID DI DATABASE
        // ========================================
        // Validasi employee_id ada di EMPLOYEES.REF_ID
        $employee_exists = $this->Employee_model->get_by_id($data['employee_id']);
        if (!$employee_exists) {
            $this->set_error("employee_id '{$data['employee_id']}' tidak ditemukan di database");
            return false;
        }

        // Validasi created_by ada di EMPLOYEES.REF_ID
        $created_by_exists = $this->Employee_model->get_by_id($data['created_by']);
        if (!$created_by_exists) {
            $this->set_error("created_by '{$data['created_by']}' tidak ditemukan di database");
            return false;
        }

        // Validasi approver1_id ada di EMPLOYEES.REF_ID
        $approver1_exists = $this->Employee_model->get_by_id($data['approver1_id']);
        if (!$approver1_exists) {
            $this->set_error("approver1_id '{$data['approver1_id']}' tidak ditemukan di database");
            return false;
        }

        // Validasi approver2_id ada di EMPLOYEES.REF_ID
        $approver2_exists = $this->Employee_model->get_by_id($data['approver2_id']);
        if (!$approver2_exists) {
            $this->set_error("approver2_id '{$data['approver2_id']}' tidak ditemukan di database");
            return false;
        }

        // ========================================
        // 1. PERSIAPAN DATA STATUS
        // ========================================
        $approver1_status = 'PENDING';
        $approver2_status = 'PENDING';
        $data_type = isset($data['data_type']) ? $data['data_type'] : 'submit';

        // ========================================
        // 2. GENERATE UUID dan DOCUMENT NUMBER
        // ========================================
        $travel_request_uuid = generate_uuid();
        $document_number = null;
        // Document number akan di-generate saat approval pertama

        // ========================================
        // 3. START TRANSACTION
        // ========================================
        $this->db->trans_begin();

        // ========================================
        // 4. INSERT KE TABEL tbl_travel_requests
        // ========================================
        // Get next ID dari sequence
        $seq_result = $this->db->query('SELECT seq_travel_requests_id.NEXTVAL as next_id FROM DUAL');
        if (!$seq_result) {
            $db_error = $this->db->error();
            $this->set_error('Query sequence gagal: ' . (isset($db_error['message']) ? $db_error['message'] : 'Unknown error'));
            $this->db->trans_rollback();
            return false;
        }

        $seq_row = $seq_result->row();
        if (!$seq_row) {
            $this->set_error('Sequence tidak mengembalikan hasil. Pastikan sequence seq_travel_requests_id sudah dibuat di database');
            $this->db->trans_rollback();
            return false;
        }

        // Try both possible property names (case sensitivity issue)
        $travel_request_seq = null;
        if (isset($seq_row->next_id)) {
            $travel_request_seq = $seq_row->next_id;
        } elseif (isset($seq_row->NEXT_ID)) {
            $travel_request_seq = $seq_row->NEXT_ID;
        } else {
            // Debug: tampilkan available properties
            $available = implode(', ', array_keys((array)$seq_row));
            $this->set_error('Column next_id tidak ditemukan dalam query result. Available columns: ' . $available);
            $this->db->trans_rollback();
            return false;
        }

        if (!$travel_request_seq) {
            $this->set_error('ID dari sequence tidak valid (nilai: ' . var_export($travel_request_seq, true) . ')');
            $this->db->trans_rollback();
            return false;
        }

        $travel_request_data = array(
            'ID'                      => $travel_request_seq,
            'UUID'                    => $travel_request_uuid,
            'EMPLOYEE_ID'             => $data['employee_id'],
            'CREATED_BY'              => $data['created_by'],
            'TRAVEL_TYPE'             => $travel_type,
            'DOCUMENT_NUMBER'         => $document_number,
            'NOTE'                    => $data['note'] ?? null,
            'APPROVER1_ID'            => $data['approver1_id'],
            'APPROVER1_STATUS'        => $approver1_status,
            'APPROVER2_ID'            => $data['approver2_id'],
            'APPROVER2_STATUS'        => $approver2_status,
            'VERIFICATOR_ID'          => null,
            'VERIFICATOR_STATUS'      => null,
            'PAYMENT_APPROVER_ID'     => null,
            'PAYMENT_APPROVER_STATUS' => null,
        );

        $this->db->insert($this->table, $travel_request_data);
        $travel_request_id = $travel_request_seq;

        if (!$travel_request_id) {
            $db_error = $this->db->error();
            $this->set_error('Gagal insert travel request: ' . (isset($db_error['message']) ? $db_error['message'] : 'Unknown error'));
            $this->db->trans_rollback();
            return false;
        }

        // ========================================
        // 5. INSERT DESTINATIONS
        // ========================================
        $destination_ids = array();

        if (is_array($destinations)) {
            $no = 0;
            foreach ($destinations as $d) {
                // Step 5.1: Get next sequence ID FIRST (before insert)
                $seq_query = $this->db->query('SELECT SEQ_TRAVEL_REQUEST_DESTINATION_ID.NEXTVAL AS NEXT_ID FROM DUAL');
                if (!$seq_query) {
                    $this->set_error('Gagal get sequence ID untuk destination');
                    $this->db->trans_rollback();
                    return false;
                }

                $seq_result = $seq_query->row();
                $des_id = isset($seq_result->NEXT_ID) ? $seq_result->NEXT_ID : (isset($seq_result->next_id) ? $seq_result->next_id : null);

                if (!$des_id) {
                    $this->set_error('Gagal retrieve sequence ID untuk destination');
                    $this->db->trans_rollback();
                    return false;
                }

                // Step 5.2: Prepare destination data
                $dep = isset($d['departure_date']) ? trim($d['departure_date']) : null;
                $ret = isset($d['return_date']) ? trim($d['return_date']) : (isset($d['arrival_date']) ? trim($d['arrival_date']) : null);
                $sort = $no;

                // Build raw SQL to avoid column identifier quoting issues
                $insert_sql = "INSERT INTO TRAVEL_REQUEST_DESTINATIONS (ID, TRAVEL_REQUEST_ID, DEPARTURE_CITY_CODE, ARRIVAL_CITY_CODE, TRANSPORT_TYPE_ID, DEPARTURE_DATE, RETURN_DATE, SORT_ORDER) VALUES (";
                $insert_sql .= intval($des_id) . ", ";
                $insert_sql .= intval($travel_request_id) . ", ";
                $insert_sql .= $this->db->escape($d['departure_city_code'] ?? null) . ", ";
                $insert_sql .= $this->db->escape($d['arrival_city_code'] ?? null) . ", ";
                $insert_sql .= intval($d['transport_type_id'] ?? 0) . ", ";

                if ($dep) {
                    $insert_sql .= "TO_DATE(" . $this->db->escape($dep) . ",'YYYY-MM-DD'), ";
                } else {
                    $insert_sql .= "NULL, ";
                }

                if ($ret) {
                    $insert_sql .= "TO_DATE(" . $this->db->escape($ret) . ",'YYYY-MM-DD'), ";
                } else {
                    $insert_sql .= "NULL, ";
                }

                $insert_sql .= intval($sort);
                $insert_sql .= ")";

                // Step 5.3: Execute raw insert query
                $query_result = $this->db->query($insert_sql);

                // Step 5.4: Check insert success using affected_rows
                if ($query_result === false) {
                    // Query failed
                    $db_error = $this->db->error();
                    $error_msg = isset($db_error['message']) ? $db_error['message'] : 'Unknown database error';
                    $last_query = $this->db->last_query();
                    $this->set_error('Gagal insert destination: ' . $error_msg . ' [Query: ' . $last_query . ']');
                    $this->db->trans_rollback();
                    return false;
                }

                // Check if any rows were affected
                $affected = $this->db->affected_rows();
                if ($affected <= 0) {
                    $this->set_error('Gagal insert destination: No rows affected');
                    $this->db->trans_rollback();
                    return false;
                }

                $destination_ids[] = $des_id;
                $no++;
            }
        }

        // ========================================
        // 6. INSERT DOCUMENTS
        // ========================================
        $documents = isset($data['documents']) ? $data['documents'] : [];
        $doc_count = is_array($documents) ? count($documents) : 0;

        if ($doc_count > 0 && count($destination_ids) === 0) {
            $this->db->trans_rollback();
            return false;
        }

        for ($i = 0; $i < $doc_count; $i++) {
            $name = $documents[$i]['original_name'] ?? ($documents[$i]['name'] ?? '');
            $type = $documents[$i]['type'] ?? '';
            $size = $documents[$i]['size'] ?? 0;
            $stored = $documents[$i]['stored_name'] ?? null;
            $doc_dest_id = isset($documents[$i]['travel_request_destination_id']) ? $documents[$i]['travel_request_destination_id'] : null;

            if ($doc_dest_id === null && isset($documents[$i]['destination_index'])) {
                $idx = intval($documents[$i]['destination_index']);
                if (isset($destination_ids[$idx])) {
                    $doc_dest_id = $destination_ids[$idx];
                }
            }

            if ($doc_dest_id === null) {
                $this->db->trans_rollback();
                return false;
            }

            // Get next sequence ID for document
            $seq_query = $this->db->query('SELECT SEQ_TRAVEL_REQUEST_DOCUMENT_ID.NEXTVAL AS NEXT_ID FROM DUAL');
            if (!$seq_query) {
                $this->set_error('Gagal get sequence ID untuk document');
                $this->db->trans_rollback();
                return false;
            }

            $seq_result = $seq_query->row();
            $doc_id = isset($seq_result->NEXT_ID) ? $seq_result->NEXT_ID : (isset($seq_result->next_id) ? $seq_result->next_id : null);

            if (!$doc_id) {
                $this->set_error('Gagal retrieve sequence ID untuk document');
                $this->db->trans_rollback();
                return false;
            }

            // Build raw SQL to avoid FK issues and column identifier quoting
            $insert_sql = "INSERT INTO TRAVEL_REQUEST_DOCUMENTS (ID, TRAVEL_REQUEST_ID, TRAVEL_REQUEST_DESTINATION_ID, DOCUMENT_TYPE, FILE_NAME, FILE_RENAME, FILE_SIZE) VALUES (";
            $insert_sql .= intval($doc_id) . ", ";
            $insert_sql .= intval($travel_request_id) . ", ";
            $insert_sql .= intval($doc_dest_id) . ", ";
            $insert_sql .= $this->db->escape($type) . ", ";
            $insert_sql .= $this->db->escape($name) . ", ";
            $insert_sql .= $this->db->escape($stored) . ", ";
            $insert_sql .= intval($size);
            $insert_sql .= ")";

            // Execute raw insert query
            $query_result = $this->db->query($insert_sql);

            if ($query_result === false) {
                $db_error = $this->db->error();
                $error_msg = isset($db_error['message']) ? $db_error['message'] : 'Unknown database error';
                $last_query = $this->db->last_query();
                $this->set_error('Gagal insert document: ' . $error_msg . ' [Query: ' . $last_query . ']');
                $this->db->trans_rollback();
                return false;
            }

            $affected = $this->db->affected_rows();
            if ($affected <= 0) {
                $this->set_error('Gagal insert document: No rows affected');
                $this->db->trans_rollback();
                return false;
            }
        }

        // ========================================
        // 7. CREATE LOG
        // ========================================
        // 7. CREATE LOG
        // ========================================
        $log_action_type = 'submitted';  // Valid action type per constraint CHK_TRLS_ACTION_TYPE (lowercase)
        $log_note = 'Membuat permintaan perjalanan dinas';
        $log_actor_id = $data['created_by'] ?? $data['employee_id'];

        if ($data['employee_id'] != $data['created_by']) {
            $employee = $this->Employee_model->get_by_id($data['created_by']);
            $log_note = 'Membuat permintaan perjalanan dinas untuk ' . ($employee['FULL_NAME'] ?? $data['employee_id']);
        }

        // IMPORTANT: Clear any residual database errors before create_log
        // to prevent confusion between errors from previous operations
        $this->db->error(); // Call without capturing to reset

        $this->create_log($travel_request_id, $data['employee_id'], $log_actor_id, $log_action_type, $log_note);
        // Check if create_log returned error
        $log_error = $this->get_error();
        if (!empty($log_error)) {
            $this->set_error('Gagal insert log: ' . $log_error);
            $this->db->trans_rollback();
            return false;
        }

        // ========================================
        // 8. COMMIT TRANSACTION
        // ========================================
        if ($this->db->trans_status() === false) {
            $this->set_error('Transaction failed due to previous errors');
            $this->db->trans_rollback();
            return false;
        }

        $this->db->trans_commit();
        return $travel_request_id;
    }

    // ========================================
    // UPDATE APPROVER STATUS
    // ========================================
    public function update_approver_status($travel_request_id, $approver_id, $status, $approver_note = null)
    {
        // =======================================
        // UPDATE APPROVER STATUS (Inc. if APPROVER1 and APPROVER2 same person)
        // =======================================
        // Kosongkan note jika status != REJECTED
        if ($status !== 'REJECTED') {
            $approver_note = null;
        }

        // Prepare update data
        $update_data_approver1 = array('APPROVER1_STATUS' => $status);
        $update_data_approver2 = array('APPROVER2_STATUS' => $status);

        // Add approver note if provided
        if (!empty($approver_note)) {
            $update_data_approver1['APPROVER1_NOTE'] = $approver_note;
            $update_data_approver2['APPROVER2_NOTE'] = $approver_note;
        } else {
            // Set note to NULL jika kosong
            $update_data_approver1['APPROVER1_NOTE'] = null;
            $update_data_approver2['APPROVER2_NOTE'] = null;
        }

        $this->db->where('ID', $travel_request_id);
        $this->db->where('APPROVER1_ID', $approver_id);
        $this->db->update($this->table, $update_data_approver1);
        $affected1 = $this->db->affected_rows();

        $this->db->where('ID', $travel_request_id);
        $this->db->where('APPROVER2_ID', $approver_id);
        $this->db->update($this->table, $update_data_approver2);
        $affected2 = $this->db->affected_rows();

        // Total rows affected from both updates
        $total_affected = $affected1 + $affected2;

        // =======================================
        // GENERATE DOCUMENT NUMBER JIKA APPROVER1_STATUS dan APPROVER2_STATUS APPROVED
        // =======================================
        if ($status === 'APPROVED') {
            $this->db->where('ID', $travel_request_id);
            $query = $this->db->get($this->table);
            $row = $query->row();

            if ($row->APPROVER1_STATUS === 'APPROVED' && $row->APPROVER2_STATUS === 'APPROVED' && empty($row->DOCUMENT_NUMBER)) {
                // Generate document number
                $document_number = generate_sppd_number();

                // Update document number di database
                $this->db->where('ID', $travel_request_id);
                $this->db->update($this->table, array('DOCUMENT_NUMBER' => $document_number));
            }
        }

        // =======================================
        // UPDATE OVERALL STATUS
        // =======================================
        $this->update_status($travel_request_id);

        return $total_affected;
    }

    // ========================================
    // UPDATE OVERALL STATUS
    // ========================================
    public function update_status($travel_request_id)
    {
        /**
         * LOGIKA STATUS TRAVEL REQUEST:
         * 
         * PENDING: Saat travel request pertama dibuat
         *          - Status awal ketika travel request baru dibuat
         * 
         * PRE_REJECTED: Saat approver1_status OR approver2_status == REJECTED
         *               - Jika salah satu approver menolak, request langsung ditolak di tahap pre-approval
         * 
         * PRE_APPROVED: Saat approver1_status AND approver2_status == APPROVED
         *               - Ketika kedua approver menyetujui request, tetapi verificator belum set
         * 
         * VERIFICATOR_REVISION: Saat verificator_status == REVISION
         *                        - Verifikator meminta revisi dokumen keuangan
         * 
         * VERIFICATOR_APPROVED: Saat approver1_status AND approver2_status == APPROVED, dan verificator_status == APPROVED
         *                        - Verifikator menyetujui dokumen keuangan, menunggu payment approver
         * 
         * SUBMITTED: Saat payment_approver_status == REVISION
         *            - Payment approver meminta revisi, status kembali ke SUBMITTED
         * 
         * UNPAID: Saat approver1_status AND approver2_status AND verificator_status AND payment_approver_status == APPROVED
         *         - Ketika semua approver menyetujui dokumen keuangan, menunggu pembayaran
         * 
         * PAID: Saat admin mengubah status menjadi PAID
         *       - Status akhir ketika sudah pembayaran selesai
         */

        // Get current travel request data
        $this->db->select('ID, APPROVER1_STATUS, APPROVER2_STATUS, VERIFICATOR_STATUS, PAYMENT_APPROVER_STATUS, STATUS');
        $this->db->from($this->table);
        $this->db->where('ID', $travel_request_id);
        $query = $this->db->get();

        if ($query->num_rows() === 0) {
            $this->set_error('Travel request dengan ID ' . $travel_request_id . ' tidak ditemukan');
            return false;
        }

        $row = $query->row();

        // Determine new status based on current status of approvers and verificators
        $new_status = null;

        // Check PRE_REJECTED: Jika salah satu approver reject
        if ($row->APPROVER1_STATUS === 'REJECTED' || $row->APPROVER2_STATUS === 'REJECTED') {
            $new_status = 'PRE_REJECTED';
        }
        // Check status untuk kedua approver yang sudah APPROVED
        elseif ($row->APPROVER1_STATUS === 'APPROVED' && $row->APPROVER2_STATUS === 'APPROVED') {
            // Cek status verificator
            if (empty($row->VERIFICATOR_STATUS)) {
                // Jika verificator NULL tapi payment_approver request revisi
                if ($row->PAYMENT_APPROVER_STATUS === 'REVISION') {
                    $new_status = 'PAYMENT_APPROVER_REVISION';
                } else {
                    // Verificator belum di-set
                    $new_status = 'PRE_APPROVED';
                }
            } elseif ($row->VERIFICATOR_STATUS === 'REVISION') {
                // Verificator meminta revisi
                $new_status = 'VERIFICATOR_REVISION';
            } elseif ($row->VERIFICATOR_STATUS === 'APPROVED') {
                // Verificator sudah approve, cek payment approver status
                if (empty($row->PAYMENT_APPROVER_STATUS)) {
                    // Payment approver belum di-set
                    $new_status = 'VERIFICATOR_APPROVED';
                } elseif ($row->PAYMENT_APPROVER_STATUS === 'REVISION') {
                    // Payment approver meminta revisi
                    $new_status = 'PAYMENT_APPROVER_REVISION';
                } elseif ($row->PAYMENT_APPROVER_STATUS === 'APPROVED') {
                    // Semua approver sudah approve, status = UNPAID (menunggu pembayaran)
                    $new_status = 'UNPAID';
                } else {
                    // Payment approver status unknown, default to VERIFICATOR_APPROVED
                    $new_status = 'VERIFICATOR_APPROVED';
                }
            } else {
                // Verificator status unknown, stay at PRE_APPROVED
                $new_status = 'PRE_APPROVED';
            }
        }
        // Default to PENDING jika status masih pending
        else {
            $new_status = 'PENDING';
        }

        // Update status jika ada perubahan
        if ($new_status && $new_status !== $row->STATUS) {
            $this->db->where('ID', $travel_request_id);
            $this->db->update($this->table, array('STATUS' => $new_status));
            return $this->db->affected_rows();
        }

        return 0;
    }

    // ========================================
    // SET VERIFICATOR
    // =======================================
    public function set_verificator($travel_request_id, $verificator_id)
    {
        $this->db->where('ID', $travel_request_id);
        $this->db->update($this->table, array('VERIFICATOR_ID' => $verificator_id, 'VERIFICATOR_STATUS' => 'PENDING'));
        return $this->db->affected_rows();
    }

    // ========================================
    // SET PAYMENT APPROVER
    // ========================================
    public function set_payment_approver($travel_request_id, $payment_approver_id)
    {
        $this->db->where('ID', $travel_request_id);
        $this->db->update($this->table, array('PAYMENT_APPROVER_ID' => $payment_approver_id, 'PAYMENT_APPROVER_STATUS' => 'PENDING'));
        return $this->db->affected_rows();
    }

    // =======================================
    // UPDATE VERIFICATOR STATUS
    // =======================================
    public function update_verificator_status($travel_request_id, $status, $revision_notes = null)
    {
        // =======================================
        // 1. UPDATE VERIFICATOR STATUS
        // =======================================
        $this->db->where('ID', $travel_request_id);
        $this->db->update($this->table, array('VERIFICATOR_STATUS' => $status));
        $affected = $this->db->affected_rows();

        // =======================================
        // 2. CREATE REVISION RECORD JIKA STATUS = REVISION
        // =======================================
        if ($status === 'REVISION' && !empty($revision_notes)) {
            // Build raw SQL to avoid identifier quoting issues
            // ID is auto-generated by GENERATED ALWAYS AS IDENTITY
            $insert_sql = "INSERT INTO TBL_TRAVEL_REQUEST_CLAIM_REVISION (TRAVEL_REQUEST_ID, REVISION_TYPE, NOTES) VALUES (";
            $insert_sql .= intval($travel_request_id) . ", ";
            $insert_sql .= $this->db->escape('VERIFICATOR') . ", ";
            $insert_sql .= $this->db->escape($revision_notes);
            $insert_sql .= ")";

            // Execute raw insert query
            $query_result = $this->db->query($insert_sql);

            if ($query_result === false) {
                $db_error = $this->db->error();
                $error_msg = isset($db_error['message']) ? $db_error['message'] : 'Unknown database error';
                $this->set_error('Gagal insert revision record: ' . $error_msg);
                return false;
            }

            $insert_result = $this->db->affected_rows();
            if ($insert_result < 1) {
                $this->set_error('Gagal insert revision record: No rows affected');
                return false;
            }
        }

        // =======================================
        // 3. UPDATE OVERALL STATUS
        // =======================================
        $this->update_status($travel_request_id);

        // Return affected rows count (bisa 0, 1, atau lebih)
        // Hanya return false jika ada error, bukan jika affected rows = 0
        return ($affected >= 0) ? $affected : 0;
    }

    // =======================================
    // UPDATE PAYMENT APPROVER STATUS
    // =======================================
    public function update_payment_approver_status($travel_request_id, $status, $revision_notes = null)
    {
        // =======================================
        // 1. UPDATE PAYMENT APPROVER STATUS
        // =======================================
        $this->db->where('ID', $travel_request_id);
        $this->db->update($this->table, array('PAYMENT_APPROVER_STATUS' => $status));
        $affected = $this->db->affected_rows();

        // =======================================
        // 2. CREATE REVISION RECORD JIKA STATUS = REVISION
        // =======================================
        if ($status === 'REVISION' && !empty($revision_notes)) {
            // Reset VERIFICATOR_STATUS ke NULL dan set STATUS ke PAYMENT_APPROVER_REVISION
            $this->db->where('ID', $travel_request_id);
            $this->db->update($this->table, array(
                'VERIFICATOR_STATUS' => null,
                'STATUS' => 'PAYMENT_APPROVER_REVISION'
            ));

            // Build raw SQL to avoid identifier quoting issues
            // ID is auto-generated by GENERATED ALWAYS AS IDENTITY
            $insert_sql = "INSERT INTO TBL_TRAVEL_REQUEST_CLAIM_REVISION (TRAVEL_REQUEST_ID, REVISION_TYPE, NOTES) VALUES (";
            $insert_sql .= intval($travel_request_id) . ", ";
            $insert_sql .= $this->db->escape('PAYMENT_APPROVER') . ", ";
            $insert_sql .= $this->db->escape($revision_notes);
            $insert_sql .= ")";

            // Execute raw insert query
            $query_result = $this->db->query($insert_sql);

            if ($query_result === false) {
                $db_error = $this->db->error();
                $error_msg = isset($db_error['message']) ? $db_error['message'] : 'Unknown database error';
                $this->set_error('Gagal insert revision record: ' . $error_msg);
                return false;
            }

            $insert_result = $this->db->affected_rows();
            if ($insert_result < 1) {
                $this->set_error('Gagal insert revision record: No rows affected');
                return false;
            }
        }

        // =======================================
        // 3. UPDATE OVERALL STATUS
        // =======================================
        $this->update_status($travel_request_id);

        // Return affected rows count (bisa 0, 1, atau lebih)
        // Hanya return false jika ada error, bukan jika affected rows = 0
        return ($affected >= 0) ? $affected : 0;
    }

    // ========================================
    // GET ID BY UUID
    // ========================================
    public function get_id_by_uuid($uuid)
    {
        $this->db->select('ID');
        $this->db->from($this->table);
        $this->db->where('UUID', $uuid);
        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            $row = $query->row();
            return $row->ID;
        } else {
            return null;
        }
    }

    // ========================================
    // GET UUID BY ID
    // ========================================
    public function get_uuid_by_id($id)
    {
        $this->db->select('UUID');
        $this->db->from($this->table);
        $this->db->where('ID', $id);
        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            $row = $query->row();
            return $row->UUID;
        } else {
            return null;
        }
    }

    // CREATE LOG
    public function create_log($travel_request_id, $travel_request_owner_id, $actor_id, $action_type, $notes)
    {
        // Build INSERT without ID (auto-generated) and without CREATED_AT (let DB default it)
        $insert_sql = "INSERT INTO TRAVEL_REQUEST_LOGS (TRAVEL_REQUEST_ID, TRAVEL_REQUEST_OWNER_ID, ACTOR_ID, ACTION_TYPE, NOTES) VALUES (";
        $insert_sql .= intval($travel_request_id) . ", ";
        $insert_sql .= $this->db->escape($travel_request_owner_id) . ", ";
        $insert_sql .= $this->db->escape($actor_id) . ", ";
        $insert_sql .= $this->db->escape($action_type) . ", ";
        $insert_sql .= $this->db->escape($notes) . ")";

        try {
            // Execute raw insert query
            $result = $this->db->query($insert_sql);

            // Check if query failed
            if ($result === false) {
                $db_error = $this->db->error();
                $this->set_error('Query execution failed: ' . json_encode($db_error));
                return false;
            }

            // Check affected_rows
            $affected = $this->db->affected_rows();
            if ($affected < 1) {
                $db_error = $this->db->error();
                $error_msg = 'INSERT affected 0 rows (constraint violation?). DB Error: ' . json_encode($db_error) . '. Query: ' . substr($insert_sql, 0, 200) . '...';
                $this->set_error($error_msg);
                return false;
            }

            // Success
            return true;
        } catch (Exception $e) {
            $this->set_error('Exception: ' . $e->getMessage());
            return false;
        }
    }

    // GET ALL
    // $params = array(
    //     'employee_id' => $employee_id,
    //     'pre_status' => $pre_status,
    //     'post_status' => $post_status,
    //     'start_date' => $start_date,
    //     'end_date' => $end_date,
    // );
    // Ambil 'travel_requests.id,travel_requests.employee_id,travel_requests.pre_status,travel_requests.post_status,travel_requests.created_at, employees.FULL_NAME as employee_full_name,employees.position_id, positions.NAME as position_name, travel_request_destinations.DEPARTURE_CITY_CODE, travel_request_destinations.ARRIVAL_CITY_CODE, travel_request_destinations.DEPARTURE_DATE, travel_request_destinations.RETURN_DATE(ambil data paling awal dan paling akhir saja), get first destination, and count total destination'
    public function get_all($params = array())
    {
        $where = array();
        $binds = array();

        // Fungsi helper untuk menangani parameter yang bisa berupa string atau array
        $handle_array_param = function ($param_name, $column, &$where, &$binds, $params) {
            if (!empty($params[$param_name])) {
                $values = $params[$param_name];

                // Konversi menjadi array jika input adalah string tunggal
                if (!is_array($values)) {
                    $values = array($values);
                }

                // Jika array kosong setelah konversi, lewati
                if (empty($values)) {
                    return;
                }

                // Buat placeholder (?) sebanyak jumlah elemen array
                $placeholders = implode(', ', array_fill(0, count($values), '?'));

                // Tambahkan klausa WHERE menggunakan operator IN
                $where[] = "$column IN ($placeholders)";

                // Gabungkan semua nilai (values) ke dalam array binds
                $binds = array_merge($binds, $values);
            }
        };

        // --- Implementasi untuk ID yang bisa berupa array (menggunakan helper) ---
        $handle_array_param('employee_id', 'tr.EMPLOYEE_ID', $where, $binds, $params);
        $handle_array_param('approver_a1_id', 'tr.APPROVER_A1_ID', $where, $binds, $params);
        $handle_array_param('approver_a2_id', 'tr.APPROVER_A2_ID', $where, $binds, $params);
        // --------------------------------------------------------------------------

        // --- Filter lain yang tetap menggunakan nilai tunggal ---
        if (!empty($params['approver1_status'])) {
            $where[] = 'tr.approver1_status = ?';
            $binds[] = $params['approver1_status'];
        }
        if (!empty($params['approver2_status'])) {
            $where[] = 'tr.approver2_status = ?';
            $binds[] = $params['approver2_status'];
        }

        // --- Filter Tanggal ---
        if (!empty($params['start_date'])) {
            $where[] = "tr.CREATED_AT >= TO_DATE(?, 'YYYY-MM-DD')";
            $binds[] = $params['start_date'];
        }
        if (!empty($params['end_date'])) {
            $where[] = "tr.CREATED_AT < TO_DATE(?, 'YYYY-MM-DD') + 1";
            $binds[] = $params['end_date'];
        }

        $whereSql = count($where) ? ('WHERE ' . implode(' AND ', $where)) : '';

        $sql = "
            WITH d AS (
                SELECT
                    trd.TRAVEL_REQUEST_ID,
                    trd.DEPARTURE_CITY_CODE,
                    trd.ARRIVAL_CITY_CODE,
                    trd.DEPARTURE_DATE,
                    trd.RETURN_DATE,
                    ROW_NUMBER() OVER (PARTITION BY trd.TRAVEL_REQUEST_ID ORDER BY trd.DEPARTURE_DATE ASC NULLS LAST) AS rn,
                    COUNT(*) OVER (PARTITION BY trd.TRAVEL_REQUEST_ID) AS destination_count
                FROM TRAVEL_REQUEST_DESTINATIONS trd
            ),
            last_ret AS (
                SELECT TRAVEL_REQUEST_ID, MAX(RETURN_DATE) AS RETURN_DATE
                FROM TRAVEL_REQUEST_DESTINATIONS
                GROUP BY TRAVEL_REQUEST_ID
            )
            SELECT
                tr.ID AS id,
                tr.DOCUMENT_NUMBER AS document_number,
                tr.EMPLOYEE_ID AS employee_id,
                tr.CREATED_BY AS created_by,
                tr.APPROVER1_STATUS,
                tr.APPROVER2_STATUS,
                TO_CHAR(tr.CREATED_AT, 'YYYY-MM-DD HH24:MI') AS created_at,
                e.FULL_NAME AS employee_full_name,
                e.POSITION_ID AS position_id,
                p.NAME AS position_name,
                fd.DEPARTURE_CITY_CODE AS departure_city_code,
                fd.ARRIVAL_CITY_CODE AS arrival_city_code,
                c_arr.NAME AS arrival_city_name,
                TO_CHAR(fd.DEPARTURE_DATE, 'YYYY/MM/DD') AS departure_date,
                TO_CHAR(lr.RETURN_DATE, 'YYYY/MM/DD') AS return_date,
                NVL(fd.destination_count, 0) AS destination_count
            FROM TBL_TRAVEL_REQUESTS tr
            LEFT JOIN EMPLOYEES e ON e.REF_ID = tr.EMPLOYEE_ID
            LEFT JOIN POSITIONS p ON p.ID = e.POSITION_ID
            LEFT JOIN d fd ON fd.TRAVEL_REQUEST_ID = tr.ID AND fd.rn = 1
            LEFT JOIN last_ret lr ON lr.TRAVEL_REQUEST_ID = tr.ID
            LEFT JOIN CITIES c_arr ON c_arr.CODE = fd.ARRIVAL_CITY_CODE
            $whereSql
            ORDER BY tr.ID DESC";

        $query = $this->db->query($sql, $binds);
        return $query->result_array();
    }

    // statistik
    public function statistic($params = array())
    {
        $where = array();
        $binds = array();

        // Fungsi helper untuk menangani parameter yang bisa berupa string atau array (mengubah ke IN)
        $handle_array_param = function ($param_name, $column, &$where, &$binds, $params) {
            if (!empty($params[$param_name])) {
                $values = $params[$param_name];

                // Konversi menjadi array jika input adalah string tunggal
                if (!is_array($values)) {
                    $values = array($values);
                }

                // Jika array kosong setelah konversi, lewati
                if (empty($values)) {
                    return;
                }

                // Buat placeholder (?) sebanyak jumlah elemen array
                $placeholders = implode(', ', array_fill(0, count($values), '?'));

                // Tambahkan klausa WHERE menggunakan operator IN
                $where[] = "$column IN ($placeholders)";

                // Gabungkan semua nilai (values) ke dalam array binds
                $binds = array_merge($binds, $values);
            }
        };

        // --- Implementasi untuk ID yang bisa berupa array (menggunakan helper) ---
        // Perbaikan: Jika input adalah array, klausa WHERE akan menjadi: tr.EMPLOYEE_ID IN (?, ?, ...)
        $handle_array_param('employee_id', 'tr.EMPLOYEE_ID', $where, $binds, $params);
        $handle_array_param('approver1_id', 'tr.APPROVER1_ID', $where, $binds, $params);
        $handle_array_param('approver2_id', 'tr.APPROVER2_ID', $where, $binds, $params);
        // --------------------------------------------------------------------------

        // --- Filter lain yang tetap menggunakan nilai tunggal ---
        if (!empty($params['approver1_status'])) {
            $where[] = 'tr.APPROVER1_STATUS = ?';
            $binds[] = $params['approver1_status'];
        }
        if (!empty($params['approver2_status'])) {
            $where[] = 'tr.APPROVER2_STATUS = ?';
            $binds[] = $params['approver2_status'];
        }

        // --- Filter Tanggal ---
        if (!empty($params['start_date'])) {
            $where[] = "tr.CREATED_AT >= TO_DATE(?, 'YYYY-MM-DD')";
            $binds[] = $params['start_date'];
        }
        if (!empty($params['end_date'])) {
            $where[] = "tr.CREATED_AT < TO_DATE(?, 'YYYY-MM-DD') + 1";
            $binds[] = $params['end_date'];
        }

        $whereSql = count($where) ? ('WHERE ' . implode(' AND ', $where)) : '';

        $sql = "
            SELECT
                COUNT(*) AS total,
                NVL(SUM(CASE WHEN tr.STATUS = 'PENDING' THEN 1 ELSE 0 END), 0) AS PENDING,
                NVL(SUM(CASE WHEN tr.STATUS = 'PRE_APPROVED' THEN 1 ELSE 0 END), 0) AS PRE_APPROVED,
                NVL(SUM(CASE WHEN tr.STATUS = 'PRE_REJECTED' THEN 1 ELSE 0 END), 0) AS PRE_REJECTED,
                NVL(SUM(CASE WHEN tr.STATUS = 'CANCELED' THEN 1 ELSE 0 END), 0) AS CANCELED,
                NVL(SUM(CASE WHEN tr.STATUS = 'SUBMITTED' THEN 1 ELSE 0 END), 0) AS SUBMITTED,
                NVL(SUM(CASE WHEN tr.STATUS = 'VERIFICATOR_REVISION' THEN 1 ELSE 0 END), 0) AS VERIFICATOR_REVISION,
                NVL(SUM(CASE WHEN tr.STATUS = 'VERIFICATOR_APPROVED' THEN 1 ELSE 0 END), 0) AS VERIFICATOR_APPROVED,
                NVL(SUM(CASE WHEN tr.STATUS = 'PAYMENT_APPROVER_REVISION' THEN 1 ELSE 0 END), 0) AS PAYMENT_APPROVER_REVISION,
                NVL(SUM(CASE WHEN tr.STATUS = 'UNPAID' THEN 1 ELSE 0 END), 0) AS UNPAID,
                NVL(SUM(CASE WHEN tr.STATUS = 'PAID' THEN 1 ELSE 0 END), 0) AS PAID
            FROM TBL_TRAVEL_REQUESTS tr
            $whereSql
        ";

        $query = $this->db->query($sql, $binds);
        return $query->row_array();
    }

    // get detail
    public function get_detail($id)
    {
        $sql = "
            WITH d AS (
                SELECT
                    trd.TRAVEL_REQUEST_ID,
                    trd.DEPARTURE_CITY_CODE,
                    trd.ARRIVAL_CITY_CODE,
                    trd.DEPARTURE_DATE,
                    trd.RETURN_DATE,
                    ROW_NUMBER() OVER (PARTITION BY trd.TRAVEL_REQUEST_ID ORDER BY trd.DEPARTURE_DATE ASC NULLS LAST) AS rn,
                    COUNT(*) OVER (PARTITION BY trd.TRAVEL_REQUEST_ID) AS destination_count
                FROM TRAVEL_REQUEST_DESTINATIONS trd
            ),
            last_ret AS (
                SELECT TRAVEL_REQUEST_ID, MAX(RETURN_DATE) AS RETURN_DATE
                FROM TRAVEL_REQUEST_DESTINATIONS
                GROUP BY TRAVEL_REQUEST_ID
            )
            SELECT
                tr.ID AS id,
                tr.DOCUMENT_NUMBER AS document_number,
                tr.EMPLOYEE_ID AS employee_id,
                tr.APPROVER1_ID,
                tr.APPROVER2_ID,
                tr.CREATED_BY AS created_by,
                tr.NOTE,
                ea1.FULL_NAME AS approver1_name,
                pa1.NAME AS approver1_position_name,
                ea2.FULL_NAME AS approver2_name,
                pa2.NAME AS approver2_position_name,
                tr.approver1_status,
                tr.approver2_status,
                TO_CHAR(tr.CREATED_AT, 'YYYY/MM/DD HH24:MI') AS created_at,
                e.FULL_NAME AS employee_full_name,
                e.POSITION_ID AS position_id,
                p.NAME AS position_name,
                fd.DEPARTURE_CITY_CODE AS departure_city_code,
                fd.ARRIVAL_CITY_CODE AS arrival_city_code,
                c_arr.NAME AS arrival_city_name,
                TO_CHAR(fd.DEPARTURE_DATE, 'YYYY/MM/DD') AS departure_date,
                TO_CHAR(lr.RETURN_DATE, 'YYYY/MM/DD') AS return_date,
                NVL(fd.destination_count, 0) AS destination_count
            FROM TBL_TRAVEL_REQUESTS tr
            LEFT JOIN EMPLOYEES e ON e.REF_ID = tr.EMPLOYEE_ID
            LEFT JOIN POSITIONS p ON p.ID = e.POSITION_ID
            LEFT JOIN EMPLOYEES ea1 ON ea1.REF_ID = tr.APPROVER1_ID
            LEFT JOIN POSITIONS pa1 ON pa1.ID = ea1.POSITION_ID
            LEFT JOIN EMPLOYEES ea2 ON ea2.REF_ID = tr.APPROVER2_ID
            LEFT JOIN POSITIONS pa2 ON pa2.ID = ea2.POSITION_ID
            LEFT JOIN d fd ON fd.TRAVEL_REQUEST_ID = tr.ID AND fd.rn = 1
            LEFT JOIN last_ret lr ON lr.TRAVEL_REQUEST_ID = tr.ID
            LEFT JOIN CITIES c_arr ON c_arr.CODE = fd.ARRIVAL_CITY_CODE
            WHERE tr.ID = ?
        ";
        $query = $this->db->query($sql, array($id));
        $row = $query->row();

        if (!$row) {
            return false;
        }

        // $authorized = (
        //     $row->EMPLOYEE_ID === $employee_id ||
        //     (isset($row->APPROVER_A1_ID) && $row->APPROVER_A1_ID === $employee_id) ||
        //     (isset($row->APPROVER_A2_ID) && $row->APPROVER_A2_ID === $employee_id) ||
        //     (isset($row->CREATED_BY) && $row->CREATED_BY === $employee_id)
        // );

        $dest_sql = "
            SELECT
                trd.ID AS id,
                trd.DEPARTURE_CITY_CODE AS departure_city_code,
                dep.NAME AS departure_city_name,
                trd.ARRIVAL_CITY_CODE AS arrival_city_code,
                arr.NAME AS arrival_city_name,
                TO_CHAR(trd.DEPARTURE_DATE, 'YYYY-MM-DD') AS departure_date,
                TO_CHAR(trd.RETURN_DATE, 'YYYY-MM-DD') AS return_date,
                trd.TRANSPORT_TYPE_ID AS transport_type_id,
                tt.NAME AS transport_type_name
            FROM TRAVEL_REQUEST_DESTINATIONS trd
            LEFT JOIN CITIES dep ON dep.CODE = trd.DEPARTURE_CITY_CODE
            LEFT JOIN CITIES arr ON arr.CODE = trd.ARRIVAL_CITY_CODE
            LEFT JOIN TRANSPORT_TYPES tt ON tt.ID = trd.TRANSPORT_TYPE_ID
            WHERE trd.TRAVEL_REQUEST_ID = ? AND trd.DELETED_AT IS NULL
            ORDER BY trd.DEPARTURE_DATE ASC NULLS LAST";

        $destinations = $this->db->query($dest_sql, array($id))->result_array();

        $docs_sql = "
            SELECT
                d.ID AS id,
                d.DOCUMENT_TYPE AS document_type,
                d.FILE_NAME AS file_name,
                d.FILE_RENAME AS file_rename,
                d.FILE_SIZE AS file_size
            FROM TRAVEL_REQUEST_DOCUMENTS d
            WHERE d.TRAVEL_REQUEST_ID = ? AND d.DELETED_AT IS NULL
            ORDER BY d.ID ASC";

        $documents = $this->db->query($docs_sql, array($id))->result_array();
        $prefix = base_url('public/travel_request_documents/');
        foreach ($documents as &$d) {
            $rename = isset($d['file_rename']) ? $d['file_rename'] : (isset($d['FILE_RENAME']) ? $d['FILE_RENAME'] : null);
            if ($rename === null || $rename === '') {
                $rename = isset($d['file_name']) ? $d['file_name'] : ($d['FILE_NAME'] ?? '');
            }
            $d['FILE_URL'] = $prefix . $rename;
            $size = isset($d['file_size']) ? floatval($d['file_size']) : (isset($d['FILE_SIZE']) ? floatval($d['FILE_SIZE']) : 0);
            $d['FILE_SIZE'] = round($size / 1048576, 2);
        }
        unset($d);

        $logs_sql = "
            SELECT
                l.ID AS id,
                l.TRAVEL_REQUEST_OWNER_ID AS travel_request_owner_id,
                l.ACTOR_ID AS actor_id,
                e_actor.FULL_NAME AS actor_name,
                l.ACTION_TYPE AS action_type,
                l.NOTES AS notes,
                TO_CHAR(l.CREATED_AT, 'YYYY/MM/DD HH24:MI') AS created_at
            FROM TRAVEL_REQUEST_LOGS l
            LEFT JOIN EMPLOYEES e_actor ON e_actor.REF_ID = l.ACTOR_ID
            WHERE l.TRAVEL_REQUEST_ID = ?
            ORDER BY l.ID DESC";

        $logs = $this->db->query($logs_sql, array($id))->result_array();

        $result = (array) $row;
        $result['destinations'] = $destinations;
        $result['documents'] = $documents;
        $result['logs'] = $logs;
        $result['expense_claim_items'] = $this->Travel_expense_model->get_expense_claim_items($id);
        return $result;
    }

    // ========================================
    // BACKUP FUNCTION INSERT (untuk TRAVEL_REQUESTS - OLD TABLE)
    // ========================================
    // public function insert_old($data)
    // {
    //     $this->db->trans_begin();
    //
    //     $pre_status = $data['data_type'] === 'draft' ? 'DRAFT' : 'SUBMITTED';
    //     $log_action_type = 'PRE_' . $pre_status;
    //     $log_note = 'Mengajukan permohonan perjalanan';
    //     $log_actor_id = $data['employee_id'];
    //     if ($data['employee_id'] != $data['created_by']) {
    //         $employee = $this->Employee_model->get_by_id($data['created_by']);
    //         $log_actor_id = $data['created_by'];
    //         $log_note = 'Membuat permohonan perjalanan untuk ' . $employee['FULL_NAME'];
    //     }
    //     if (isset($data['data_type']) && $data['data_type'] === 'draft') {
    //         $pre_status = 'DRAFT';
    //         $log_action_type = 'PRE_' . $pre_status;
    //         $log_note = 'Membuat Draft permohonan perjalanan';
    //     }
    //
    //     $travel_request_id = generate_uuid();
    //
    //     $travel_requests = array(
    //         'ID' => $travel_request_id,
    //         'EMPLOYEE_ID' => $data['employee_id'] ?? null,
    //         'TRAVEL_TYPE' => $data['travel_type'] ?? null,
    //         'APPROVER_A1_ID' => $data['pre_approver'] ?? null,
    //         'APPROVER_A2_ID' => $data['post_approver'] ?? null,
    //         'PRE_STATUS' => $pre_status,
    //         'POST_STATUS' => 'PENDING',
    //         'NOTES' => $data['note'] ?? null,
    //         'CREATED_BY' => $data['created_by'] ?? null,
    //     );
    //     $this->db->insert('TRAVEL_REQUESTS', $travel_requests);
    //     ... (rest of old function)
    // }
}
