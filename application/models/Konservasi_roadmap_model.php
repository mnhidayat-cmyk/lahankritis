<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Konservasi_roadmap_model
 * Model untuk Konservasi Roadmap
 */
class Konservasi_roadmap_model extends CI_Model
{

    private $table = 'TBL_KONSERVASI_ROADMAP';

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Get all roadmaps
     */
    public function get_all($active_only = TRUE)
    {
        $sql = "SELECT kr.*, m.NAMA_WS, lk.NAMA_AREA FROM TBL_KONSERVASI_ROADMAP kr 
                LEFT JOIN M_WILAYAH_SUNGAI m ON kr.WS_ID = m.WS_ID 
                LEFT JOIN TBL_LAHAN_KRITIS lk ON kr.LAHAN_KRITIS_ID = lk.LAHAN_KRITIS_ID";

        if ($active_only) {
            $sql .= " WHERE kr.IS_ACTIVE = 1";
        }

        $sql .= " ORDER BY kr.TAHUN_TARGET DESC";

        $query = $this->db->query($sql);
        $result = $query->result_array();

        return array_map(function ($row) {
            return array_change_key_case($row, CASE_LOWER);
        }, $result);
    }

    /**
     * Get by ID
     */
    public function get_by_id($roadmap_id)
    {
        $sql = "SELECT kr.*, m.NAMA_WS, lk.NAMA_AREA FROM TBL_KONSERVASI_ROADMAP kr 
                LEFT JOIN M_WILAYAH_SUNGAI m ON kr.WS_ID = m.WS_ID 
                LEFT JOIN TBL_LAHAN_KRITIS lk ON kr.LAHAN_KRITIS_ID = lk.LAHAN_KRITIS_ID 
                WHERE kr.ROADMAP_ID = " . $this->db->escape($roadmap_id);

        $query = $this->db->query($sql);
        $result = $query->row_array();

        if ($result) {
            $result = array_change_key_case($result, CASE_LOWER);
        }
        return $result;
    }

    /**
     * Get roadmaps for critical land
     */
    public function get_by_lahan_kritis($lahan_kritis_id)
    {
        $sql = "SELECT * FROM TBL_KONSERVASI_ROADMAP WHERE LAHAN_KRITIS_ID = " . $this->db->escape($lahan_kritis_id) . " AND IS_ACTIVE = 1 ORDER BY TAHUN_TARGET ASC";

        $query = $this->db->query($sql);
        $result = $query->result_array();

        return array_map(function ($row) {
            return array_change_key_case($row, CASE_LOWER);
        }, $result);
    }

    /**
     * Get roadmaps by watershed
     */
    public function get_by_watershed($ws_id, $tahun = NULL)
    {
        $sql = "SELECT kr.*, lk.NAMA_AREA, lk.LUAS_HEKTAR FROM TBL_KONSERVASI_ROADMAP kr 
                LEFT JOIN TBL_LAHAN_KRITIS lk ON kr.LAHAN_KRITIS_ID = lk.LAHAN_KRITIS_ID 
                WHERE kr.WS_ID = " . $this->db->escape($ws_id) . " AND kr.IS_ACTIVE = 1";

        if ($tahun) {
            $sql .= " AND kr.TAHUN_TARGET = " . $this->db->escape($tahun);
        }

        $sql .= " ORDER BY kr.TAHUN_TARGET ASC";

        $query = $this->db->query($sql);
        $result = $query->result_array();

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
            $columns = array_keys($data);
            // Add ID column if not present
            if (!in_array('roadmap_id', $columns) && !in_array('ROADMAP_ID', $columns)) {
                $columns = array_merge(['ROADMAP_ID'], $columns);
            }
            $columns = array_map(function ($col) {
                return strtoupper($col);
            }, $columns);

            // Build values part
            $valueParts = [];
            if (!isset($data['roadmap_id']) && !isset($data['ROADMAP_ID'])) {
                $valueParts[] = 'seq_roadmap_id.NEXTVAL';
            }

            $values = array_values($data);
            foreach ($values as $value) {
                $valueParts[] = $this->db->escape($value);
            }

            $sql = "INSERT INTO TBL_KONSERVASI_ROADMAP (" . implode(", ", $columns) . ") VALUES (" . implode(", ", $valueParts) . ")";

            $this->db->query($sql);
            return true;
        } catch (Exception $e) {
            log_message('error', 'Konservasi_roadmap_model insert error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Update
     */
    public function update($roadmap_id, $data)
    {
        $data['updated_at'] = date('Y-m-d H:i:s');
        $data['updated_by'] = $this->session->userdata('username') ?: 'SYSTEM';

        try {
            $set_clause = [];
            foreach ($data as $col => $val) {
                $set_clause[] = strtoupper($col) . " = " . $this->db->escape($val);
            }

            $sql = "UPDATE TBL_KONSERVASI_ROADMAP SET " . implode(", ", $set_clause) . " WHERE ROADMAP_ID = " . $this->db->escape($roadmap_id);

            $this->db->query($sql);
            return true;
        } catch (Exception $e) {
            log_message('error', 'Konservasi_roadmap_model update error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get roadmap summary
     */
    public function get_summary($ws_id = NULL)
    {
        $sql = "SELECT TAHUN_TARGET, SUM(TARGET_LUAS_HEKTAR) as TOTAL_LUAS, SUM(TARGET_PENANAMAN) as TOTAL_PENANAMAN, COUNT(*) as JUMLAH_AREA 
                FROM TBL_KONSERVASI_ROADMAP WHERE IS_ACTIVE = 1";

        if ($ws_id) {
            $sql .= " AND WS_ID = " . $this->db->escape($ws_id);
        }

        $sql .= " GROUP BY TAHUN_TARGET ORDER BY TAHUN_TARGET ASC";

        $query = $this->db->query($sql);
        $result = $query->result_array();

        return array_map(function ($row) {
            return array_change_key_case($row, CASE_LOWER);
        }, $result);
    }
}
