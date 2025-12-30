<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if ( ! function_exists('roman_month'))
{
    function roman_month($month_num)
    {
        $romans = [
            1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI',
            7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII'
        ];
        return $romans[intval($month_num)];
    }
}

if ( ! function_exists('generate_sppd_number'))
{
    function generate_sppd_number()
    {
        $CI =& get_instance();
        
        // Pastikan Model dimuat sebelum dipanggil
        if ( ! isset($CI->Document_number_model)) {
            // Jika Anda menggunakan autoload, ini tidak diperlukan.
            $CI->load->model('Document_number_model'); 
        }
        
        $tahun = date('Y');
        $bulan_angka = date('n'); 
        $bulan_romawi = roman_month($bulan_angka);
        
        // Panggil Model menggunakan variabel tahun dan bulan yang benar
        $nomor_urut = $CI->Document_number_model->get_next($tahun, $bulan_angka);
        
        if ($nomor_urut === false) {
             return null; 
        }
        
        // Format Nomor Urut 5 digit
        $nomor_urut_padded = sprintf("%05d", $nomor_urut); 
        
        $nomor_sppd = "{$tahun}/SPPD/{$bulan_romawi}/{$nomor_urut_padded}";
        
        return $nomor_sppd;
    }
}