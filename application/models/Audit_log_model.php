<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Audit_log_model
 * Model untuk Audit Log
 */
class Audit_log_model extends CI_Model
{

    private $table = 'TBL_AUDIT_LOG';

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Log activity
     * Using raw SQL to avoid identifier quoting issue with Oracle
     * 
     * @param mixed $data - can be array or positional params for backwards compatibility
     * @param string $aktivitas
     * @param string $modul
     * @param string $aksi_tipe
     * @param mixed $data_lama
     * @param mixed $data_baru
     * @param string $ip_address
     * @param string $user_agent
     */
    public function log_activity($data = null, $aktivitas = null, $modul = null, $aksi_tipe = null, $data_lama = null, $data_baru = null, $ip_address = null, $user_agent = null)
    {
        // Support both array and positional parameters
        if (is_array($data)) {
            $user_id = $this->session->userdata('user_id');
            $ws_id = $this->session->userdata('ws_id');
            $aktivitas = $data['aktivitas'] ?? NULL;
            $modul = $data['modul'] ?? NULL;
            $table_name = $data['table_name'] ?? NULL;
            $record_id = $data['record_id'] ?? NULL;
            $aksi_tipe = $data['aksi_tipe'] ?? NULL;
            $data_lama = $data['data_lama'] ?? NULL;
            $data_baru = $data['data_baru'] ?? NULL;
            $ip_address_log = $data['ip_address'] ?? $this->input->ip_address();
            $user_agent_log = $data['user_agent'] ?? $this->input->user_agent();
            $status_aksi = $data['status_aksi'] ?? 'SUCCESS';
            $catatan = $data['catatan'] ?? NULL;
        } else {
            // Positional parameters: log_activity($user_id, $aktivitas, $table_name, $aksi_tipe, $data_lama, $data_baru, $ip_address, $user_agent)
            $user_id = $data;
            $table_name = $modul;
            $aksi_tipe = $aksi_tipe;
            $data_lama = $data_lama;
            $data_baru = $data_baru;
            $ip_address_log = $ip_address ?? $this->input->ip_address();
            $user_agent_log = $user_agent ?? $this->input->user_agent();
            $ws_id = $this->session->userdata('ws_id');
            $status_aksi = 'SUCCESS';
            $modul = null;
            $record_id = null;
            $catatan = null;
        }

        // Use raw SQL with UPPERCASE column names and sequence for AUDIT_ID
        $sql = "INSERT INTO TBL_AUDIT_LOG (
            AUDIT_ID, USER_ID, WS_ID, AKTIVITAS, MODUL, TABLE_NAME, RECORD_ID, AKSI_TIPE,
            DATA_LAMA, DATA_BARU, IP_ADDRESS, USER_AGENT, STATUS_AKSI, CATATAN
        ) VALUES (
            seq_audit_id.NEXTVAL,
            {$this->db->escape($user_id)},
            {$this->db->escape($ws_id)},
            {$this->db->escape($aktivitas)},
            {$this->db->escape($modul)},
            {$this->db->escape($table_name)},
            {$this->db->escape($record_id)},
            {$this->db->escape($aksi_tipe)},
            {$this->db->escape($data_lama)},
            {$this->db->escape($data_baru)},
            {$this->db->escape($ip_address_log)},
            {$this->db->escape($user_agent_log)},
            {$this->db->escape($status_aksi)},
            {$this->db->escape($catatan)}
        )";

        try {
            $this->db->query($sql);
            return TRUE;
        } catch (Exception $e) {
            log_message('error', 'Audit log insert failed: ' . $e->getMessage());
            return FALSE;
        }
    }

    /**
     * Get all logs
     */
    public function get_all($limit = 100, $offset = 0)
    {
        $sql = "SELECT AL.*, U.NAMA_LENGKAP FROM TBL_AUDIT_LOG AL LEFT JOIN TBL_USER U ON AL.USER_ID = U.USER_ID ORDER BY AL.CREATED_AT DESC";
        $query = $this->db->query($sql . " LIMIT " . $limit . " OFFSET " . $offset);
        $result = $query->result_array();

        // Normalize keys to lowercase
        return array_map(function ($row) {
            return array_change_key_case($row, CASE_LOWER);
        }, $result);
    }

    /**
     * Get logs by user
     */
    public function get_by_user($user_id, $limit = 50)
    {
        $sql = "SELECT * FROM TBL_AUDIT_LOG WHERE USER_ID = " . $this->db->escape($user_id) . " ORDER BY CREATED_AT DESC LIMIT " . $limit;
        $query = $this->db->query($sql);
        $result = $query->result_array();

        // Normalize keys to lowercase
        return array_map(function ($row) {
            return array_change_key_case($row, CASE_LOWER);
        }, $result);
    }

    /**
     * Get logs by activity
     */
    public function get_by_activity($aktivitas, $limit = 50)
    {
        $sql = "SELECT * FROM TBL_AUDIT_LOG WHERE AKTIVITAS = " . $this->db->escape($aktivitas) . " ORDER BY CREATED_AT DESC LIMIT " . $limit;
        $query = $this->db->query($sql);
        $result = $query->result_array();

        // Normalize keys to lowercase
        return array_map(function ($row) {
            return array_change_key_case($row, CASE_LOWER);
        }, $result);
    }

    /**
     * Get logs by table
     */
    public function get_by_table($table_name, $record_id = NULL)
    {
        $this->db->where('table_name', $table_name);
        if ($record_id) {
            $this->db->where('record_id', $record_id);
        }
        $this->db->order_by('created_at', 'DESC');
        return $this->db->get($this->table)->result_array();
    }

    /**
     * Get logs by date range
     */
    public function get_by_date_range($start_date, $end_date)
    {
        $this->db->where('created_at >=', $start_date . ' 00:00:00');
        $this->db->where('created_at <=', $end_date . ' 23:59:59');
        $this->db->order_by('created_at', 'DESC');
        return $this->db->get($this->table)->result_array();
    }

    /**
     * Get activity statistics
     */
    public function get_statistics($days = 30)
    {
        $start_date = date('Y-m-d', strtotime('-' . $days . ' days'));

        $this->db->select('aktivitas, aksi_tipe, COUNT(*) as jumlah');
        $this->db->from($this->table);
        $this->db->where('created_at >=', $start_date);
        $this->db->group_by('aktivitas, aksi_tipe');
        $this->db->order_by('jumlah', 'DESC');

        return $this->db->get()->result_array();
    }

    /**
     * Count total logs
     */
    public function count_all()
    {
        return $this->db->count_all($this->table);
    }
}
