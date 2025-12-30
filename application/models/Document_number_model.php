<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Document_number_model extends CI_Model {

    // Ganti nama tabel ke nama yang baru dan standar
    private $table = 'DOCUMENT_NUMBERS';
 

    /**
     * Mengambil dan mengupdate nomor urut untuk bulan dan tahun saat ini.
     * @param int $year
     * @param int $month
     * @return int|false Nomor urut yang baru atau FALSE jika transaksi gagal.
     */
    public function get_next($year, $month)
    {
        $this->db->trans_begin();
        
        // 1. Cek apakah sudah ada nomor urut untuk Bulan dan Tahun ini
        // Menggunakan raw query untuk menghindari masalah type casting Oracle
        $sql = "SELECT * FROM DOCUMENT_NUMBERS WHERE DOC_YEAR = ? AND DOC_MONTH = ?";
        $query = $this->db->query($sql, array((int)$year, (int)$month));
        
        $nomor_urut_baru = 1; // Default
        
        if ($query->num_rows() > 0) {
            // Data sudah ada, tingkatkan nomor urut
            $row = $query->row();
            // Menggunakan CURRENT_SEQUENCE
            $nomor_urut_baru = $row->CURRENT_SEQUENCE + 1; 
            
            // Update nomor urut menggunakan raw query
            $update_sql = "UPDATE DOCUMENT_NUMBERS 
                          SET CURRENT_SEQUENCE = ?, UPDATED_AT = CURRENT_TIMESTAMP 
                          WHERE ID = ?";
            $this->db->query($update_sql, array((int)$nomor_urut_baru, $row->ID));
        } else {
            // Data belum ada (awal bulan baru/tahun baru), mulai dari 1
            $insert_sql = "INSERT INTO DOCUMENT_NUMBERS (DOC_YEAR, DOC_MONTH, CURRENT_SEQUENCE, CREATED_AT, UPDATED_AT) 
                          VALUES (?, ?, ?, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP)";
            $this->db->query($insert_sql, array((int)$year, (int)$month, (int)$nomor_urut_baru));
        }

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return false;
        } else {
            $this->db->trans_commit();
            return $nomor_urut_baru;
        }
    }

}