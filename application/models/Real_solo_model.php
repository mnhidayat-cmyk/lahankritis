<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Real_solo_model
 * Model untuk data Real Solo (Existing Conservation Areas)
 */
class Real_solo_model extends CI_Model
{

    private $table = 'TBL_REAL_SOLO';

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Get all conservation areas
     */
    public function get_all($active_only = TRUE)
    {
        $sql = "SELECT rs.*, m.NAMA_WS FROM TBL_REAL_SOLO rs LEFT JOIN M_WILAYAH_SUNGAI m ON rs.WS_ID = m.WS_ID";
        if ($active_only) {
            $sql .= " WHERE rs.IS_ACTIVE = 1";
        }
        $sql .= " ORDER BY rs.CREATED_AT DESC";

        $query = $this->db->query($sql);
        $result = $query->result_array();

        // Normalize keys to lowercase
        return array_map(function ($row) {
            return array_change_key_case($row, CASE_LOWER);
        }, $result);
    }

    /**
     * Get by ID
     */
    public function get_by_id($real_solo_id)
    {
        $sql = "SELECT rs.*, m.NAMA_WS FROM TBL_REAL_SOLO rs LEFT JOIN M_WILAYAH_SUNGAI m ON rs.WS_ID = m.WS_ID WHERE rs.REAL_SOLO_ID = " . $this->db->escape($real_solo_id);
        $query = $this->db->query($sql);
        $result = $query->row_array();

        if ($result) {
            $result = array_change_key_case($result, CASE_LOWER);
        }
        return $result;
    }

    /**
     * Get by watershed
     */
    public function get_by_watershed($ws_id)
    {
        $sql = "SELECT * FROM TBL_REAL_SOLO WHERE WS_ID = " . $this->db->escape($ws_id) . " AND IS_ACTIVE = 1 ORDER BY NAMA_AREA ASC";
        $query = $this->db->query($sql);
        $result = $query->result_array();

        // Normalize keys to lowercase
        return array_map(function ($row) {
            return array_change_key_case($row, CASE_LOWER);
        }, $result);
    }

    /**
     * Insert
     */
    public function insert($data)
    {
        if (!isset($data['created_by'])) {
            $data['created_by'] = $this->session->userdata('username') ?: 'SYSTEM';
        }
        if (!isset($data['updated_by'])) {
            $data['updated_by'] = $this->session->userdata('username') ?: 'SYSTEM';
        }

        try {
            // Build INSERT query with UPPERCASE column names
            $columns = array_keys($data);
            // Add ID column if not present
            if (!in_array('real_solo_id', $columns) && !in_array('REAL_SOLO_ID', $columns)) {
                $columns = array_merge(['REAL_SOLO_ID'], $columns);
            }
            $columns = array_map(function ($col) {
                return strtoupper($col);
            }, $columns);

            // Build values part
            $valueParts = [];
            if (!isset($data['real_solo_id']) && !isset($data['REAL_SOLO_ID'])) {
                $valueParts[] = 'seq_real_solo_id.NEXTVAL';
            }

            $values = array_values($data);
            foreach ($values as $value) {
                $valueParts[] = $this->db->escape($value);
            }

            $sql = "INSERT INTO TBL_REAL_SOLO (" . implode(", ", $columns) . ") VALUES (" . implode(", ", $valueParts) . ")";

            $this->db->query($sql);
            return true;
        } catch (Exception $e) {
            log_message('error', 'Real_solo_model insert error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Update
     */
    public function update($real_solo_id, $data)
    {
        $data['updated_at'] = date('Y-m-d H:i:s');
        $data['updated_by'] = $this->session->userdata('username') ?: 'SYSTEM';

        try {
            // Build UPDATE query with UPPERCASE column names
            $set_clause = [];
            foreach ($data as $col => $val) {
                $set_clause[] = strtoupper($col) . " = " . $this->db->escape($val);
            }

            $sql = "UPDATE TBL_REAL_SOLO SET " . implode(", ", $set_clause) . " WHERE REAL_SOLO_ID = " . $this->db->escape($real_solo_id);

            $this->db->query($sql);
            return true;
        } catch (Exception $e) {
            log_message('error', 'Real_solo_model update error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get statistics
     */
    public function get_statistics($ws_id = NULL)
    {
        $result = [
            'total_area_hektar' => 0,
            'total_areas' => 0
        ];

        $sql = "SELECT SUM(LUAS_HEKTAR) as TOTAL_HEKTAR, COUNT(*) as TOTAL_AREAS FROM TBL_REAL_SOLO WHERE IS_ACTIVE = 1";

        if ($ws_id) {
            $sql .= " AND WS_ID = " . $this->db->escape($ws_id);
        }

        $query = $this->db->query($sql)->row_array();
        if ($query) {
            $query = array_change_key_case($query, CASE_LOWER);
            $result['total_area_hektar'] = (float)($query['total_hektar'] ?? 0);
            $result['total_areas'] = (int)($query['total_areas'] ?? 0);
        }

        return $result;
    }
}
