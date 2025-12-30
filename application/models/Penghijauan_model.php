<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Penghijauan_model
 * Model untuk data Real Solo (Area Penghijauan)
 */
class Penghijauan_model extends CI_Model
{
    private $table = 'TBL_REAL_SOLO';

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Get all penghijauan areas
     */
    public function get_all($filters = [])
    {
        $sql = "SELECT rs.*, m.NAMA_WS 
                FROM TBL_REAL_SOLO rs 
                LEFT JOIN M_WILAYAH_SUNGAI m ON rs.WS_ID = m.WS_ID 
                WHERE rs.IS_ACTIVE = 1";

        // Apply filters
        if (!empty($filters['ws_id'])) {
            $sql .= " AND rs.WS_ID = " . $this->db->escape($filters['ws_id']);
        }

        $sql .= " ORDER BY rs.CREATED_AT DESC";

        $query = $this->db->query($sql);
        $result = $query->result_array();

        return array_map(function ($row) {
            return array_change_key_case($row, CASE_LOWER);
        }, $result);
    }

    /**
     * Get penghijauan by ID
     */
    public function get_by_id($real_solo_id)
    {
        $sql = "SELECT rs.*, m.NAMA_WS 
                FROM TBL_REAL_SOLO rs 
                LEFT JOIN M_WILAYAH_SUNGAI m ON rs.WS_ID = m.WS_ID 
                WHERE rs.REAL_SOLO_ID = " . $this->db->escape($real_solo_id);

        $query = $this->db->query($sql);
        $result = $query->row_array();

        if ($result) {
            $result = array_change_key_case($result, CASE_LOWER);
        }
        return $result;
    }

    /**
     * Get penghijauan areas by watershed
     */
    public function get_by_watershed($ws_id, $active_only = TRUE)
    {
        $sql = "SELECT rs.* FROM TBL_REAL_SOLO rs 
                WHERE rs.WS_ID = " . $this->db->escape($ws_id);

        if ($active_only) {
            $sql .= " AND rs.IS_ACTIVE = 1";
        }

        $sql .= " ORDER BY rs.CREATED_AT DESC";

        $query = $this->db->query($sql);
        $result = $query->result_array();

        return array_map(function ($row) {
            return array_change_key_case($row, CASE_LOWER);
        }, $result);
    }

    /**
     * Get all penghijauan areas with geometry as WKT
     */
    public function get_all_with_geometry($filters = [])
    {
        $sql = "SELECT rs.REAL_SOLO_ID, rs.WS_ID, rs.NAMA_AREA, rs.DESKRIPSI, 
                       rs.LUAS_HEKTAR, rs.LUAS_M2, rs.JUMLAH_BATANG,
                       rs.TAHUN_PENETAPAN, rs.IS_ACTIVE, rs.CREATED_AT,
                       SDO_UTIL.TO_WKTGEOMETRY(rs.GEOM) as GEOM_WKT,
                       m.NAMA_WS 
                FROM TBL_REAL_SOLO rs 
                LEFT JOIN M_WILAYAH_SUNGAI m ON rs.WS_ID = m.WS_ID 
                WHERE rs.IS_ACTIVE = 1 AND rs.GEOM IS NOT NULL";

        // Apply filters
        if (!empty($filters['ws_id'])) {
            $sql .= " AND rs.WS_ID = " . $this->db->escape($filters['ws_id']);
        }

        $sql .= " ORDER BY rs.CREATED_AT DESC";

        $query = $this->db->query($sql);
        $result = $query->result_array();

        return array_map(function ($row) {
            return array_change_key_case($row, CASE_LOWER);
        }, $result);
    }

    /**
     * Get lahan kritis summary for comparison
     */
    public function get_lahan_kritis_summary($ws_id = null)
    {
        // Try to get from M_KATEGORI_KRITIS if exists, otherwise from TBL_LAHAN_KRITIS
        $sql = "SELECT lk.KATEGORI_ID, 
                       CASE lk.KATEGORI_ID 
                           WHEN 1 THEN 'Sangat Kritis'
                           WHEN 2 THEN 'Kritis' 
                           WHEN 3 THEN 'Agak Kritis'
                           WHEN 4 THEN 'Potensial Kritis'
                           WHEN 5 THEN 'Tidak Kritis'
                           ELSE 'Unknown'
                       END as NAMA_KATEGORI,
                       CASE lk.KATEGORI_ID 
                           WHEN 1 THEN 205
                           WHEN 2 THEN 204 
                           WHEN 3 THEN 203
                           WHEN 4 THEN 202
                           WHEN 5 THEN 201
                           ELSE 0
                       END as DN,
                       COALESCE(SUM(lk.LUAS_HEKTAR), 0) as TOTAL_LUAS
                FROM TBL_LAHAN_KRITIS lk
                WHERE lk.IS_ACTIVE = 1";

        if ($ws_id) {
            $sql .= " AND lk.WS_ID = " . $this->db->escape($ws_id);
        }

        $sql .= " GROUP BY lk.KATEGORI_ID
                  ORDER BY lk.KATEGORI_ID";

        $query = $this->db->query($sql);
        $result = $query->result_array();

        return array_map(function ($row) {
            return array_change_key_case($row, CASE_LOWER);
        }, $result);
    }

    /**
     * Get total lahan kritis area
     */
    public function get_total_lahan_kritis($ws_id = null)
    {
        $sql = "SELECT COALESCE(SUM(LUAS_HEKTAR), 0) as TOTAL_LUAS
                FROM TBL_LAHAN_KRITIS 
                WHERE IS_ACTIVE = 1";

        if ($ws_id) {
            $sql .= " AND WS_ID = " . $this->db->escape($ws_id);
        }

        $query = $this->db->query($sql);
        $result = $query->row_array();

        return floatval($result['TOTAL_LUAS'] ?? 0);
    }

    /**
     * Insert new penghijauan (basic - without geometry)
     */
    public function insert($data)
    {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    /**
     * Update penghijauan
     */
    public function update($real_solo_id, $data)
    {
        $this->db->where('REAL_SOLO_ID', $real_solo_id);
        return $this->db->update($this->table, $data);
    }

    /**
     * Soft delete penghijauan
     */
    public function delete($real_solo_id)
    {
        return $this->update($real_solo_id, ['IS_ACTIVE' => 0]);
    }
}
