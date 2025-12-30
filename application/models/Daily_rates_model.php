<?php
class Daily_rates_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    protected $table = 'DAILY_RATES';


    public function get_daily_rate_data($groups,$trip_category)
    {
        if (empty($groups)) {
            return [];
        }

        if($trip_category != 'DINAS' && $trip_category != 'DIKLAT') {
            return [];
        }

        // --- Langkah 2: Bangun String Ekspresi Pivot ---
        $pivotExpressions = [];
        foreach ($groups as $group) {
            $groupName = $group->NAME;
            // Ekspresi tetap sama
            $expression = "MAX(CASE WHEN G.NAME = '" . $groupName . "' THEN DR.DAILY_AMOUNT ELSE 0 END) AS \"" . $groupName . "\"";
            $pivotExpressions[] = $expression;
        }
        $pivotString = implode(", \n\t\t\t", $pivotExpressions);

        // --- Langkah 3: Gabungkan Query dan Eksekusi ---
        $sql = "SELECT P.ID AS PROVINCE_ID, P.NAME AS WILAYAH, 
                    " . $pivotString . "
                FROM
                    PROVINCES P
                LEFT JOIN
                    DAILY_RATES DR ON DR.PROVINCE_ID = P.ID AND DR.TRIP_CATEGORY = '$trip_category'
                LEFT JOIN
                    GROUPS G ON DR.GROUP_ID = G.ID AND G.DELETED_AT IS NULL
                GROUP BY
                    P.ID, P.NAME
                ORDER BY
                    P.NAME";
                    
        $query = $this->db->query($sql);
        return $query->result_array();
    }

    /**
     * Melakukan Bulk Upsert (Update atau Insert) data tarif harian.
     * @param array $data_array Array data yang dikirim dari frontend.
     * @param string $trip_category Kategori perjalanan (misalnya 'DINAS', 'NON-DINAS').
     * @return bool True jika transaksi berhasil, False jika gagal.
     */
    public function bulk_upsert_rates(array $data_array, string $trip_category) // 🎯 Menerima $trip_category
    {
        if (empty($data_array)) {
            return true;
        }

        if($trip_category != 'DINAS' && $trip_category != 'DIKLAT') {
            return false;
        }

        $this->db->trans_start();
        // $trip_category sekarang menggunakan parameter yang diterima

        foreach ($data_array as $item) {
            
            // ... (validasi data tetap sama) ...
            
            $province_id = $item['province_id'];
            $group_id = $item['group_id'];
            $daily_amount = (int)preg_replace('/[^0-9]/', '', $item['daily_amount']); 

            // 1. Cek Kriteria Pencarian
            $where_condition = [
                'PROVINCE_ID' => $province_id,
                'GROUP_ID' => $group_id,
                'TRIP_CATEGORY' => $trip_category // 🎯 Menggunakan variabel parameter
            ];
            
            // ... (Logika SELECT, UPDATE, dan INSERT tetap sama) ...

            $this->db->where($where_condition);
            $query = $this->db->get('DAILY_RATES');

            if ($query->num_rows() > 0) {
                // UPDATE: Baris sudah ada
                $update_data = [
                    'DAILY_AMOUNT' => $daily_amount,
                ];
                $this->db->where($where_condition)->update('DAILY_RATES', $update_data);
            } else {
                // INSERT: Baris belum ada
                $insert_data = array_merge($where_condition, [
                    'DAILY_AMOUNT' => $daily_amount,
                ]);
                $this->db->insert('DAILY_RATES', $insert_data);
            }
        }

        $this->db->trans_complete();

        return $this->db->trans_status();
    }
}
