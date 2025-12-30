<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Wilayah_sungai_model
 * Model untuk master data Wilayah Sungai
 */
class Wilayah_sungai_model extends CI_Model
{

    private $table = 'M_WILAYAH_SUNGAI';

    public function __construct()
    {
        parent::__construct();
    }

    // ===============================
    // GET ALL WILAYAH SUNGAI
    // ===============================
    public function get_all()
    {
        $query = $this->db->query("SELECT WS_ID, NAMA_WS, SINGKATAN, DESKRIPSI, LOKASI_UTAMA, LUAS_KM2 FROM m_wilayah_sungai");
        $result = $query->result();

        // Map to lowercase for JavaScript
        $mapped_result = [];
        foreach ($result as $row) {
            $mapped_result[] = [
                'ws_id' => $row->WS_ID,
                'nama_ws' => $row->NAMA_WS,
                'singkatan' => $row->SINGKATAN,
                'deskripsi' => $row->DESKRIPSI,
                'lokasi_utama' => $row->LOKASI_UTAMA,
                'luas_km2' => $row->LUAS_KM2
            ];
        }

        return $mapped_result;
    }

    // ===============================
    // GET WILAYAH SUNGAI BY ID
    // ===============================
    public function get_by_id($ws_id)
    {
        // Query untuk mendapatkan data berdasarkan WS_ID
        $sql = "SELECT * FROM M_WILAYAH_SUNGAI WHERE WS_ID = " . $this->db->escape($ws_id);
        $query = $this->db->query($sql);
        $row = $query->row();

        if (!$row) {
            return null; // Jika tidak ditemukan, kembalikan null
        }

        // Inisialisasi variabel untuk GeoJSON
        $geojson_obj = null;
        // Proses konversi BLOB ke String
        if (!empty($row->GEOM)) {
            if (is_object($row->GEOM)) {
                // Membaca isi BLOB
                $geojson_str = $row->GEOM->load();
                // Mengubah string JSON dari database menjadi array PHP
                $geojson_obj = json_decode($geojson_str, true);
            } else if (is_string($row->GEOM)) {
                // Jika sudah string, langsung decode
                $geojson_obj = json_decode($row->GEOM, true);
            }
        }
        // Kembalikan data sebagai array
        return [
            'ws_id'   => $row->WS_ID,
            'nama_ws' => $row->NAMA_WS,
            'geojson' => $geojson_obj
        ];
    }

    /**
     * Get watershed by singkatan (code)
     */
    public function get_by_code($singkatan)
    {
        $sql = "SELECT * FROM M_WILAYAH_SUNGAI WHERE SINGKATAN = " . $this->db->escape($singkatan) . " AND IS_ACTIVE = 1";
        $query = $this->db->query($sql);
        $result = $query->row_array();

        if ($result) {
            $result = array_change_key_case($result, CASE_LOWER);
        }
        return $result;
    }

    /**
     * Insert new watershed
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
            if (!in_array('ws_id', $columns) && !in_array('WS_ID', $columns)) {
                $columns = array_merge(['WS_ID'], $columns);
            }
            $columns = array_map(function ($col) {
                return strtoupper($col);
            }, $columns);

            // Build values part
            $valueParts = [];
            if (!isset($data['ws_id']) && !isset($data['WS_ID'])) {
                $valueParts[] = 'seq_wilayah_sungai_id.NEXTVAL';
            }

            $values = array_values($data);
            foreach ($values as $value) {
                $valueParts[] = $this->db->escape($value);
            }

            $sql = "INSERT INTO M_WILAYAH_SUNGAI (" . implode(", ", $columns) . ") VALUES (" . implode(", ", $valueParts) . ")";

            $this->db->query($sql);
            return true;
        } catch (Exception $e) {
            log_message('error', 'Wilayah_sungai_model insert error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Update watershed
     */
    public function update($ws_id, $data)
    {
        $data['updated_at'] = date('Y-m-d H:i:s');
        $data['updated_by'] = $this->session->userdata('username') ?: 'SYSTEM';

        try {
            $set_clause = [];
            foreach ($data as $col => $val) {
                $set_clause[] = strtoupper($col) . " = " . $this->db->escape($val);
            }

            $sql = "UPDATE M_WILAYAH_SUNGAI SET " . implode(", ", $set_clause) . " WHERE WS_ID = " . $this->db->escape($ws_id);

            $this->db->query($sql);
            return true;
        } catch (Exception $e) {
            log_message('error', 'Wilayah_sungai_model update error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Deactivate watershed
     */
    public function deactivate($ws_id)
    {
        return $this->update($ws_id, ['is_active' => 0]);
    }

    /**
     * Get total watersheds
     */
    public function count_all()
    {
        $sql = "SELECT COUNT(*) as COUNT FROM M_WILAYAH_SUNGAI";
        $result = $this->db->query($sql)->row_array();
        if ($result) {
            $result = array_change_key_case($result, CASE_LOWER);
            return (int)($result['count'] ?? 0);
        }
        return 0;
    }

    /**
     * Get total active watersheds
     */
    public function count_active()
    {
        $sql = "SELECT COUNT(*) as COUNT FROM M_WILAYAH_SUNGAI WHERE IS_ACTIVE = 1";
        $result = $this->db->query($sql)->row_array();
        if ($result) {
            $result = array_change_key_case($result, CASE_LOWER);
            return (int)($result['count'] ?? 0);
        }
        return 0;
    }

    /**
     * Get dropdown list for forms
     */
    public function get_dropdown()
    {
        $result = [];
        $sql = "SELECT WS_ID, NAMA_WS, SINGKATAN FROM M_WILAYAH_SUNGAI WHERE IS_ACTIVE = 1 ORDER BY NAMA_WS ASC";
        $data = $this->db->query($sql)->result_array();

        foreach ($data as $row) {
            $row = array_change_key_case($row, CASE_LOWER);
            $result[$row['ws_id']] = $row['nama_ws'] . ' (' . $row['singkatan'] . ')';
        }

        return $result;
    }

    /**
     * Get watershed with boundary (BLOB as GeoJSON)
     */
    public function get_with_boundary($ws_id)
    {
        $sql = "SELECT WS_ID, NAMA_WS, SINGKATAN, DESKRIPSI, LOKASI_UTAMA, LUAS_KM2, 
                       CONVERT(GEOM, 'AL32UTF8') as geom, BOUNDARY_SOURCE, BOUNDARY_IMPORTED_AT, IS_ACTIVE
                FROM M_WILAYAH_SUNGAI 
                WHERE WS_ID = " . $this->db->escape($ws_id);

        $query = $this->db->query($sql);
        $result = $query->row_array();

        if ($result) {
            $result = array_change_key_case($result, CASE_LOWER);

            // Parse BLOB GEOM to JSON object
            if (!empty($result['geom'])) {
                $result['geom'] = json_decode($result['geom'], true);
            }
        }
        return $result;
    }

    /**
     * Get boundary BLOB by watershed ID
     */
    public function get_boundary_by_id($ws_id)
    {
        $sql = "SELECT WS_ID, CONVERT(GEOM, 'AL32UTF8') as geom 
                FROM M_WILAYAH_SUNGAI 
                WHERE WS_ID = " . $this->db->escape($ws_id) . " AND GEOM IS NOT NULL";

        $query = $this->db->query($sql);
        $result = $query->row_array();

        if ($result) {
            $result = array_change_key_case($result, CASE_LOWER);

            // Parse BLOB GEOM to JSON
            if (!empty($result['geom'])) {
                $result['geom'] = json_decode($result['geom'], true);
            }
        }
        return $result;
    }

    /**
     * Get all boundaries for map display
     */
    public function get_all_boundaries()
    {
        $sql = "SELECT WS_ID, NAMA_WS, SINGKATAN, CONVERT(GEOM, 'AL32UTF8') as geom 
                FROM M_WILAYAH_SUNGAI 
                WHERE GEOM IS NOT NULL AND IS_ACTIVE = 1
                ORDER BY WS_ID ASC";

        $query = $this->db->query($sql);
        $results = $query->result_array();

        if ($results) {
            $results = array_map(function ($row) {
                $row = array_change_key_case($row, CASE_LOWER);
                if (!empty($row['geom'])) {
                    $row['geom'] = json_decode($row['geom'], true);
                }
                return $row;
            }, $results);
        }
        return $results;
    }

    /**
     * Get boundary info (size, source, import date)
     */
    public function get_boundary_info($ws_id)
    {
        $sql = "SELECT WS_ID, NAMA_WS, 
                       DBMS_LOB.GETLENGTH(GEOM) as geom_size_bytes,
                       BOUNDARY_SOURCE, BOUNDARY_IMPORTED_AT
                FROM M_WILAYAH_SUNGAI 
                WHERE WS_ID = " . $this->db->escape($ws_id);

        $query = $this->db->query($sql);
        $result = $query->row_array();

        if ($result) {
            $result = array_change_key_case($result, CASE_LOWER);
            // Convert bytes to KB
            if ($result['geom_size_bytes']) {
                $result['geom_size_kb'] = round($result['geom_size_bytes'] / 1024, 2);
            }
        }
        return $result;
    }
}
