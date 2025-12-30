<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Import_region extends CI_Controller {

    // base URL API — Wilayah.id
    private $api_provinces_url = 'https://wilayah.id/api/provinces.json';

    public function run()
    {
        // load helper for slug
        $this->load->helper('url');

        // fetch provinsi
        $prov_json = $this->_fetch($this->api_provinces_url);
        if (!$prov_json) {
            exit("Gagal fetch provinsi\n");
        }
        $prov_data = json_decode($prov_json, true);
        if (!isset($prov_data['data']) || !is_array($prov_data['data'])) {
            exit("Format JSON provinsi tidak valid\n");
        }

        $inserted_prov = 0;
        $updated_prov  = 0;
        $inserted_city = 0;
        $updated_city  = 0;

        $this->db->trans_start();

        foreach ($prov_data['data'] as $prov) {
            $prov_code = trim($prov['code']);
            $prov_name = trim($prov['name']);
            $prov_slug = url_title(strtolower($prov_name), '-', TRUE);

            // cek provinsi exist
            $q = $this->db->get_where('PROVINCES', ['CODE' => $prov_code], 1);
            $exist = $q->row_array();

            if ($exist) {
                if ($exist['NAME'] !== $prov_name || $exist['SLUG'] !== $prov_slug) {
                    $this->db->where('ID', $exist['ID'])
                         ->update('PROVINCES', [
                             'NAME' => $prov_name,
                             'SLUG' => $prov_slug
                         ]);
                    $updated_prov++;
                }
            } else {
                // insert
                $this->db->insert('PROVINCES', [
                    'CODE' => $prov_code,
                    'NAME' => $prov_name,
                    'SLUG' => $prov_slug
                ]);
                $inserted_prov++;
            }

            // --- import kabupaten/kota untuk provinsi ini ---
            $cities_url = 'https://wilayah.id/api/regencies/'. $prov_code .'.json';
            $city_json = $this->_fetch($cities_url);
            if (!$city_json) {
                // skip jika API kota gagal
                continue;
            }
            $city_data = json_decode($city_json, true);
            if (!isset($city_data['data']) || !is_array($city_data['data'])) {
                continue;
            }

            foreach ($city_data['data'] as $city) {
                $city_code = trim($city['code']);
                $city_name = trim($city['name']);
                $city_slug = url_title(strtolower($city_name), '-', TRUE);

                // get corresponding province_id
                // re-fetch or reuse: safer fetch again
                $prov_record = $this->db->get_where('PROVINCES', ['CODE' => $prov_code], 1)->row_array();
                if (!$prov_record) {
                    continue; // seharusnya tidak terjadi
                }

                // cek kota exist (kode unik)
                $q2 = $this->db->get_where('CITIES', ['CODE' => $city_code], 1);
                $exist2 = $q2->row_array();

                if ($exist2) {
                    $upd = [];
                    $need = false;
                    if ($exist2['NAME'] !== $city_name) {
                        $upd['NAME'] = $city_name; $need = true;
                    }
                    if ($exist2['SLUG'] !== $city_slug) {
                        $upd['SLUG'] = $city_slug; $need = true;
                    }
                    if ($exist2['PROVINCE_ID'] != $prov_record['ID']) {
                        $upd['PROVINCE_ID'] = $prov_record['ID']; $need = true;
                    }
                    if ($need) {
                        $this->db->where('ID', $exist2['ID'])->update('CITIES', $upd);
                        $updated_city++;
                    }
                } else {
                    // insert baru
                    $this->db->insert('CITIES', [
                        'PROVINCE_ID' => $prov_record['ID'],
                        'CODE'        => $city_code,
                        'NAME'        => $city_name,
                        'SLUG'        => $city_slug
                    ]);
                    $inserted_city++;
                }
            }
        }

        $this->db->trans_complete();

        echo "<pre>
=== Import Region Summary ===

Provinsi — Inserted: {$inserted_prov}, Updated: {$updated_prov}
Kota/Kab — Inserted: {$inserted_city}, Updated: {$updated_city}

============================
</pre>";
    }

    private function _fetch($url)
    {
        if (function_exists('curl_init')) {
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 20);
            $res = curl_exec($ch);
            curl_close($ch);
            return $res;
        } else {
            return @file_get_contents($url);
        }
    }
}
