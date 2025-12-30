<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Lahan_kritis_model
 * Model untuk data Lahan Kritis (Critical Land Areas)
 */
class Lahan_kritis_model extends CI_Model
{

    private $table = 'TBL_LAHAN_KRITIS';

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Get all critical land areas
     */
    public function get_all($filters = [])
    {
        $sql = "SELECT lk.*, m.NAMA_WS, k.NAMA_KATEGORI, v.NAMA_VEGETASI FROM TBL_LAHAN_KRITIS lk 
                LEFT JOIN M_WILAYAH_SUNGAI m ON lk.WS_ID = m.WS_ID 
                LEFT JOIN M_KATEGORI_KRITIS k ON lk.KATEGORI_ID = k.KATEGORI_ID 
                LEFT JOIN M_JENIS_VEGETASI v ON lk.VEGETASI_ID = v.VEGETASI_ID 
                WHERE lk.IS_ACTIVE = 1";

        // Apply filters
        if (!empty($filters['ws_id'])) {
            $sql .= " AND lk.WS_ID = " . $this->db->escape($filters['ws_id']);
        }
        if (!empty($filters['kategori_id'])) {
            $sql .= " AND lk.KATEGORI_ID = " . $this->db->escape($filters['kategori_id']);
        }
        if (!empty($filters['is_verified'])) {
            $sql .= " AND lk.IS_VERIFIED = " . $this->db->escape($filters['is_verified']);
        }
        if (isset($filters['is_active'])) {
            $sql .= " AND lk.IS_ACTIVE = " . $this->db->escape($filters['is_active']);
        }

        $sql .= " ORDER BY lk.CREATED_AT DESC";

        $query = $this->db->query($sql);
        $result = $query->result_array();

        return array_map(function ($row) {
            return array_change_key_case($row, CASE_LOWER);
        }, $result);
    }

    /**
     * Get critical land by ID
     */
    public function get_by_id($lahan_kritis_id)
    {
        $sql = "SELECT lk.*, m.NAMA_WS, k.NAMA_KATEGORI, v.NAMA_VEGETASI FROM TBL_LAHAN_KRITIS lk 
                LEFT JOIN M_WILAYAH_SUNGAI m ON lk.WS_ID = m.WS_ID 
                LEFT JOIN M_KATEGORI_KRITIS k ON lk.KATEGORI_ID = k.KATEGORI_ID 
                LEFT JOIN M_JENIS_VEGETASI v ON lk.VEGETASI_ID = v.VEGETASI_ID 
                WHERE lk.LAHAN_KRITIS_ID = " . $this->db->escape($lahan_kritis_id);

        $query = $this->db->query($sql);
        $result = $query->row_array();

        if ($result) {
            $result = array_change_key_case($result, CASE_LOWER);
        }
        return $result;
    }

    /**
     * Get critical lands by watershed
     */
    public function get_by_watershed($ws_id, $active_only = TRUE)
    {
        $sql = "SELECT lk.*, k.NAMA_KATEGORI, v.NAMA_VEGETASI FROM TBL_LAHAN_KRITIS lk 
                LEFT JOIN M_KATEGORI_KRITIS k ON lk.KATEGORI_ID = k.KATEGORI_ID 
                LEFT JOIN M_JENIS_VEGETASI v ON lk.VEGETASI_ID = v.VEGETASI_ID 
                WHERE lk.WS_ID = " . $this->db->escape($ws_id);

        if ($active_only) {
            $sql .= " AND lk.IS_ACTIVE = 1";
        }

        $sql .= " ORDER BY lk.CREATED_AT DESC";

        $query = $this->db->query($sql);
        $result = $query->result_array();

        return array_map(function ($row) {
            return array_change_key_case($row, CASE_LOWER);
        }, $result);
    }

    /**
     * Get all critical land areas with geometry as WKT
     */
    public function get_all_with_geometry($filters = [])
    {
        $sql = "SELECT lk.LAHAN_KRITIS_ID, lk.WS_ID, lk.KATEGORI_ID, lk.VEGETASI_ID,
                       lk.NAMA_AREA, lk.DESKRIPSI, lk.LUAS_HEKTAR, lk.LUAS_M2,
                       lk.TANGGAL_SURVEY, lk.IS_VERIFIED, lk.IS_ACTIVE,
                       SDO_UTIL.TO_WKTGEOMETRY(lk.GEOM) as GEOM_WKT,
                       m.NAMA_WS, k.NAMA_KATEGORI, v.NAMA_VEGETASI 
                FROM TBL_LAHAN_KRITIS lk 
                LEFT JOIN M_WILAYAH_SUNGAI m ON lk.WS_ID = m.WS_ID 
                LEFT JOIN M_KATEGORI_KRITIS k ON lk.KATEGORI_ID = k.KATEGORI_ID 
                LEFT JOIN M_JENIS_VEGETASI v ON lk.VEGETASI_ID = v.VEGETASI_ID 
                WHERE lk.IS_ACTIVE = 1 AND lk.GEOM IS NOT NULL";

        // Apply filters
        if (!empty($filters['ws_id'])) {
            $sql .= " AND lk.WS_ID = " . $this->db->escape($filters['ws_id']);
        }
        if (!empty($filters['kategori_id'])) {
            $sql .= " AND lk.KATEGORI_ID = " . $this->db->escape($filters['kategori_id']);
        }

        $sql .= " ORDER BY lk.CREATED_AT DESC";

        $query = $this->db->query($sql);
        $result = $query->result_array();

        return array_map(function ($row) {
            return array_change_key_case($row, CASE_LOWER);
        }, $result);
    }

    /**
     * Get critical lands by category
     */
    public function get_by_category($kategori_id)
    {
        $sql = "SELECT lk.*, m.NAMA_WS, v.NAMA_VEGETASI FROM TBL_LAHAN_KRITIS lk 
                LEFT JOIN M_WILAYAH_SUNGAI m ON lk.WS_ID = m.WS_ID 
                LEFT JOIN M_JENIS_VEGETASI v ON lk.VEGETASI_ID = v.VEGETASI_ID 
                WHERE lk.KATEGORI_ID = " . $this->db->escape($kategori_id) . " AND lk.IS_ACTIVE = 1 
                ORDER BY lk.CREATED_AT DESC";

        $query = $this->db->query($sql);
        $result = $query->result_array();

        return array_map(function ($row) {
            return array_change_key_case($row, CASE_LOWER);
        }, $result);
    }

    /**
     * Insert new critical land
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
            if (!in_array('lahan_kritis_id', $columns) && !in_array('LAHAN_KRITIS_ID', $columns)) {
                $columns = array_merge(['LAHAN_KRITIS_ID'], $columns);
            }
            $columns = array_map(function ($col) {
                return strtoupper($col);
            }, $columns);

            // Build values part
            $valueParts = [];
            if (!isset($data['lahan_kritis_id']) && !isset($data['LAHAN_KRITIS_ID'])) {
                $valueParts[] = 'seq_lahan_kritis_id.NEXTVAL';
            }

            $values = array_values($data);
            foreach ($values as $value) {
                $valueParts[] = $this->db->escape($value);
            }

            $sql = "INSERT INTO TBL_LAHAN_KRITIS (" . implode(", ", $columns) . ") VALUES (" . implode(", ", $valueParts) . ")";

            $this->db->query($sql);
            return true;
        } catch (Exception $e) {
            log_message('error', 'Lahan_kritis_model insert error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Update critical land
     */
    public function update($lahan_kritis_id, $data)
    {
        $data['updated_at'] = date('Y-m-d H:i:s');
        $data['updated_by'] = $this->session->userdata('username') ?: 'SYSTEM';

        try {
            // Build UPDATE query with UPPERCASE column names
            $set_clause = [];
            foreach ($data as $col => $val) {
                $set_clause[] = strtoupper($col) . " = " . $this->db->escape($val);
            }

            $sql = "UPDATE TBL_LAHAN_KRITIS SET " . implode(", ", $set_clause) . " WHERE LAHAN_KRITIS_ID = " . $this->db->escape($lahan_kritis_id);

            $this->db->query($sql);
            return true;
        } catch (Exception $e) {
            log_message('error', 'Lahan_kritis_model update error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Verify critical land
     */
    public function verify($lahan_kritis_id, $verified_by)
    {
        $data = [
            'is_verified' => 1,
            'verified_by' => $verified_by,
            'verified_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
            'updated_by' => $this->session->userdata('username') ?: 'SYSTEM'
        ];

        try {
            $set_clause = [];
            foreach ($data as $col => $val) {
                $set_clause[] = strtoupper($col) . " = " . $this->db->escape($val);
            }

            $sql = "UPDATE TBL_LAHAN_KRITIS SET " . implode(", ", $set_clause) . " WHERE LAHAN_KRITIS_ID = " . $this->db->escape($lahan_kritis_id);

            $this->db->query($sql);
            return true;
        } catch (Exception $e) {
            log_message('error', 'Lahan_kritis_model verify error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get unverified critical lands
     */
    public function get_unverified($ws_id = NULL)
    {
        $sql = "SELECT lk.*, m.NAMA_WS, k.NAMA_KATEGORI FROM TBL_LAHAN_KRITIS lk 
                LEFT JOIN M_WILAYAH_SUNGAI m ON lk.WS_ID = m.WS_ID 
                LEFT JOIN M_KATEGORI_KRITIS k ON lk.KATEGORI_ID = k.KATEGORI_ID 
                WHERE lk.IS_VERIFIED = 0 AND lk.IS_ACTIVE = 1";

        if ($ws_id) {
            $sql .= " AND lk.WS_ID = " . $this->db->escape($ws_id);
        }

        $sql .= " ORDER BY lk.CREATED_AT DESC";

        $query = $this->db->query($sql);
        $result = $query->result_array();

        return array_map(function ($row) {
            return array_change_key_case($row, CASE_LOWER);
        }, $result);
    }

    /**
     * Get total area by category
     */
    public function get_total_area_by_category($ws_id = NULL)
    {
        $sql = "SELECT k.KATEGORI_ID, k.NAMA_KATEGORI, SUM(lk.LUAS_HEKTAR) as TOTAL_HEKTAR, COUNT(lk.LAHAN_KRITIS_ID) as JUMLAH 
                FROM TBL_LAHAN_KRITIS lk 
                JOIN M_KATEGORI_KRITIS k ON lk.KATEGORI_ID = k.KATEGORI_ID 
                WHERE lk.IS_ACTIVE = 1 AND lk.IS_VERIFIED = 1";

        if ($ws_id) {
            $sql .= " AND lk.WS_ID = " . $this->db->escape($ws_id);
        }

        $sql .= " GROUP BY k.KATEGORI_ID, k.NAMA_KATEGORI";

        $query = $this->db->query($sql);
        $result = $query->result_array();

        return array_map(function ($row) {
            return array_change_key_case($row, CASE_LOWER);
        }, $result);
    }

    /**
     * Count total critical lands
     */
    public function count_all()
    {
        $sql = "SELECT COUNT(*) as COUNT FROM TBL_LAHAN_KRITIS WHERE IS_ACTIVE = 1";
        $result = $this->db->query($sql)->row_array();
        if ($result) {
            $result = array_change_key_case($result, CASE_LOWER);
            return (int)($result['count'] ?? 0);
        }
        return 0;
    }

    /**
     * Get statistics
     */
    public function get_statistics($ws_id = NULL)
    {
        $result = [
            'total_area_hektar' => 0,
            'total_features' => 0,
            'total_verified' => 0,
            'total_unverified' => 0,
            'by_category' => []
        ];

        $sql = "SELECT SUM(LUAS_HEKTAR) as TOTAL_HEKTAR, COUNT(*) as TOTAL_FEATURES FROM TBL_LAHAN_KRITIS WHERE IS_ACTIVE = 1";
        if ($ws_id) {
            $sql .= " AND WS_ID = " . $this->db->escape($ws_id);
        }

        $query = $this->db->query($sql)->row_array();
        if ($query) {
            $query = array_change_key_case($query, CASE_LOWER);
            $result['total_area_hektar'] = (float)($query['total_hektar'] ?? 0);
            $result['total_features'] = (int)($query['total_features'] ?? 0);
        }

        // Get verified count
        $sql = "SELECT COUNT(*) as COUNT FROM TBL_LAHAN_KRITIS WHERE IS_ACTIVE = 1 AND IS_VERIFIED = 1";
        if ($ws_id) {
            $sql .= " AND WS_ID = " . $this->db->escape($ws_id);
        }

        $verified = $this->db->query($sql)->row_array();
        if ($verified) {
            $verified = array_change_key_case($verified, CASE_LOWER);
            $result['total_verified'] = (int)($verified['count'] ?? 0);
        }
        $result['total_unverified'] = $result['total_features'] - $result['total_verified'];

        return $result;
    }

    /**
     * Get statistics by category
     */
    public function get_statistics_by_category($ws_id = NULL)
    {
        $sql = "SELECT k.NAMA_KATEGORI, COUNT(*) as TOTAL_COUNT 
                FROM TBL_LAHAN_KRITIS lk 
                LEFT JOIN M_KATEGORI_KRITIS k ON lk.KATEGORI_ID = k.KATEGORI_ID 
                WHERE lk.IS_ACTIVE = 1";

        if ($ws_id) {
            $sql .= " AND lk.WS_ID = " . $this->db->escape($ws_id);
        }

        $sql .= " GROUP BY lk.KATEGORI_ID, k.NAMA_KATEGORI ORDER BY lk.KATEGORI_ID";

        $query = $this->db->query($sql);
        $result = $query->result_array();

        return array_map(function ($row) {
            return array_change_key_case($row, CASE_LOWER);
        }, $result);
    }
}
