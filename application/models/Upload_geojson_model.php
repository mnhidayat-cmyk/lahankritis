<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Upload_geojson_model
 * Model untuk Upload GeoJSON
 */
class Upload_geojson_model extends CI_Model
{

    private $table = 'TBL_UPLOAD_GEOJSON';

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Get all uploads
     */
    public function get_all($filters = [])
    {
        $sql = "SELECT ug.*, u.NAMA_LENGKAP, m.NAMA_WS FROM TBL_UPLOAD_GEOJSON ug 
                LEFT JOIN TBL_USER u ON ug.USER_ID = u.USER_ID 
                LEFT JOIN M_WILAYAH_SUNGAI m ON ug.WS_ID = m.WS_ID 
                WHERE ug.IS_ACTIVE = 1";

        if (!empty($filters['ws_id'])) {
            $sql .= " AND ug.WS_ID = " . $this->db->escape($filters['ws_id']);
        }
        if (!empty($filters['status'])) {
            $sql .= " AND ug.STATUS_PROSES = " . $this->db->escape($filters['status']);
        }

        $sql .= " ORDER BY ug.CREATED_AT DESC";

        $query = $this->db->query($sql);
        $result = $query->result_array();

        return array_map(function ($row) {
            return array_change_key_case($row, CASE_LOWER);
        }, $result);
    }

    /**
     * Get by ID
     */
    public function get_by_id($upload_id)
    {
        $sql = "SELECT ug.*, u.NAMA_LENGKAP, m.NAMA_WS FROM TBL_UPLOAD_GEOJSON ug 
                LEFT JOIN TBL_USER u ON ug.USER_ID = u.USER_ID 
                LEFT JOIN M_WILAYAH_SUNGAI m ON ug.WS_ID = m.WS_ID 
                WHERE ug.UPLOAD_ID = " . $this->db->escape($upload_id);

        $query = $this->db->query($sql);
        $result = $query->row_array();

        if ($result) {
            $result = array_change_key_case($result, CASE_LOWER);
        }
        return $result;
    }

    /**
     * Get uploads by user
     */
    public function get_by_user($user_id)
    {
        $sql = "SELECT * FROM TBL_UPLOAD_GEOJSON WHERE USER_ID = " . $this->db->escape($user_id) . " ORDER BY CREATED_AT DESC";

        $query = $this->db->query($sql);
        $result = $query->result_array();

        return array_map(function ($row) {
            return array_change_key_case($row, CASE_LOWER);
        }, $result);
    }

    /**
     * Get uploads by watershed
     */
    public function get_by_watershed($ws_id)
    {
        $sql = "SELECT * FROM TBL_UPLOAD_GEOJSON WHERE WS_ID = " . $this->db->escape($ws_id) . " ORDER BY CREATED_AT DESC";

        $query = $this->db->query($sql);
        $result = $query->result_array();

        return array_map(function ($row) {
            return array_change_key_case($row, CASE_LOWER);
        }, $result);
    }

    /**
     * Insert upload record
     */
    public function insert($data)
    {
        try {
            $columns = array_keys($data);
            // Add ID column if not present
            if (!in_array('upload_id', $columns) && !in_array('UPLOAD_ID', $columns)) {
                $columns = array_merge(['UPLOAD_ID'], $columns);
            }
            $columns = array_map(function ($col) {
                return strtoupper($col);
            }, $columns);

            // Build values part
            $valueParts = [];
            if (!isset($data['upload_id']) && !isset($data['UPLOAD_ID'])) {
                $valueParts[] = 'seq_upload_id.NEXTVAL';
            }

            $values = array_values($data);
            foreach ($values as $value) {
                $valueParts[] = $this->db->escape($value);
            }

            $sql = "INSERT INTO TBL_UPLOAD_GEOJSON (" . implode(", ", $columns) . ") VALUES (" . implode(", ", $valueParts) . ")";

            $this->db->query($sql);
            return true;
        } catch (Exception $e) {
            log_message('error', 'Upload_geojson_model insert error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Update upload status
     */
    public function update_status($upload_id, $status_proses, $pesan_error = NULL)
    {
        try {
            $set_clause = [
                "STATUS_PROSES = " . $this->db->escape($status_proses),
                "UPDATED_AT = " . $this->db->escape(date('Y-m-d H:i:s')),
                "TANGGAL_PROSES = " . $this->db->escape(date('Y-m-d H:i:s')),
                "DIPROSES_OLEH = " . $this->db->escape($this->session->userdata('user_id'))
            ];

            if ($pesan_error) {
                $set_clause[] = "PESAN_ERROR = " . $this->db->escape($pesan_error);
            }

            $sql = "UPDATE TBL_UPLOAD_GEOJSON SET " . implode(", ", $set_clause) . " WHERE UPLOAD_ID = " . $this->db->escape($upload_id);

            $this->db->query($sql);
            return true;
        } catch (Exception $e) {
            log_message('error', 'Upload_geojson_model update_status error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Update full record
     */
    public function update($upload_id, $data)
    {
        $data['updated_at'] = date('Y-m-d H:i:s');

        try {
            $set_clause = [];
            foreach ($data as $col => $val) {
                $set_clause[] = strtoupper($col) . " = " . $this->db->escape($val);
            }

            $sql = "UPDATE TBL_UPLOAD_GEOJSON SET " . implode(", ", $set_clause) . " WHERE UPLOAD_ID = " . $this->db->escape($upload_id);

            $this->db->query($sql);
            return true;
        } catch (Exception $e) {
            log_message('error', 'Upload_geojson_model update error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get pending uploads
     */
    public function get_pending()
    {
        $sql = "SELECT * FROM TBL_UPLOAD_GEOJSON WHERE STATUS_PROSES IN ('pending', 'processing') ORDER BY CREATED_AT ASC";

        $query = $this->db->query($sql);
        $result = $query->result_array();

        return array_map(function ($row) {
            return array_change_key_case($row, CASE_LOWER);
        }, $result);
    }

    /**
     * Get upload statistics
     */
    public function get_statistics($ws_id = NULL)
    {
        $result = [
            'total_uploads' => 0,
            'total_features' => 0,
            'success' => 0,
            'failed' => 0,
            'pending' => 0
        ];

        // Total uploads
        $sql = "SELECT COUNT(*) as COUNT FROM TBL_UPLOAD_GEOJSON WHERE IS_ACTIVE = 1";
        if ($ws_id) {
            $sql .= " AND WS_ID = " . $this->db->escape($ws_id);
        }
        $res = $this->db->query($sql)->row_array();
        if ($res) {
            $res = array_change_key_case($res, CASE_LOWER);
            $result['total_uploads'] = (int)($res['count'] ?? 0);
        }

        // Total features
        $sql = "SELECT SUM(JUMLAH_FEATURES) as TOTAL FROM TBL_UPLOAD_GEOJSON WHERE IS_ACTIVE = 1 AND STATUS_PROSES = 'success'";
        if ($ws_id) {
            $sql .= " AND WS_ID = " . $this->db->escape($ws_id);
        }
        $res = $this->db->query($sql)->row_array();
        if ($res) {
            $res = array_change_key_case($res, CASE_LOWER);
            $result['total_features'] = (int)($res['total'] ?? 0);
        }

        return $result;
    }
}
