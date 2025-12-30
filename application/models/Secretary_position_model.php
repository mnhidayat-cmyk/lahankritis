<?php
class Secretary_position_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Employee_model');
        $this->load->helper('document_number_helper');
    }

    protected $table = 'SECRETARY_POSITIONS';

    public function get_positions_by_secretary_id($secretary_id)
    {
        // 1. SELECT: Ambil nama posisi, hitungan (COUNT) karyawan, dan LISTAGG (Daftar ID)
        $this->db->select("
            T2.NAME, 
            COUNT(T3.ref_id) AS total_employees_in_position,
            -- Menggunakan fungsi agregat LISTAGG untuk menggabungkan semua ref_id 
            LISTAGG(T3.ref_id, ',') WITHIN GROUP (ORDER BY T3.ref_id) AS employee_ref_ids
        ", FALSE); // FALSE agar LISTAGG tidak di-quote oleh Query Builder
        
        // 2. FROM: Mulai dari tabel penghubung (SECRETARY_POSITIONS)
        $this->db->from('SECRETARY_POSITIONS T1'); 
        
        // 3. JOIN ke POSITIONS: Dapatkan detail posisi
        $this->db->join('POSITIONS T2', 'T1.POSITION_ID = T2.ID');
        
        // 4. LEFT JOIN ke EMPLOYEES: Hitung dan kumpulkan ID karyawan per posisi. 
        //    T3 adalah alias untuk EMPLOYEES.
        $this->db->join('EMPLOYEES T3', 'T2.ID = T3.POSITION_ID', 'left');
        
        // 5. WHERE: Filter hanya posisi yang diurus oleh sekretaris ini
        $this->db->where('T1.SECRETARY_ID', $secretary_id);
        
        // 6. GROUP BY: Wajib digunakan karena ada fungsi agregat (COUNT dan LISTAGG)
        //    Semua kolom non-agregat harus ada di sini.
        //    LISTAGG adalah fungsi agregat sehingga tidak perlu dimasukkan ke dalam GROUP BY.
        $this->db->group_by('T2.NAME');
        
        return $this->db->get()->result();
    }

    public function get_employee_id_by_positions($secretary_id)
    {
        $sql = "
            SELECT DISTINCT
                T3.REF_ID
            FROM
                SECRETARY_POSITIONS T1
            JOIN
                POSITIONS T2 ON T1.POSITION_ID = T2.ID
            JOIN
                EMPLOYEES T3 ON T2.ID = T3.POSITION_ID
            WHERE
                T1.SECRETARY_ID = ?
        ";

        // Gunakan query murni dan bind parameter
        $query = $this->db->query($sql, array($secretary_id));

        // Mengubah hasil ke array sederhana berisi ref_id
        $result_array = [];
        foreach ($query->result_array() as $row) {
            // Pastikan nama kolom 'REF_ID' (uppercase) sudah benar
            $result_array[] = $row['REF_ID']; 
        }

        return $result_array;
    }

    public function travel_request_check($secretary_id, $travel_request_id)
    {
        // Query untuk mengambil EMPLOYEE_ID dari permintaan perjalanan
        $employee_id_query = "
            SELECT
                EMPLOYEE_ID
            FROM
                TRAVEL_REQUESTS
            WHERE
                ID = ?
        ";

        // Query untuk mendapatkan daftar ID karyawan yang diurus oleh sekretaris
        // Ini sama dengan query get_employee_id_by_positions
        $managed_employees_subquery = "
            SELECT
                T3.REF_ID
            FROM
                SECRETARY_POSITIONS T1
            JOIN
                POSITIONS T2 ON T1.POSITION_ID = T2.ID
            JOIN
                EMPLOYEES T3 ON T2.ID = T3.POSITION_ID
            WHERE
                T1.SECRETARY_ID = ?
        ";

        // Gabungkan kedua query: Cari apakah EMPLOYEE_ID dari permintaan perjalanan
        // ada dalam daftar karyawan yang diurus sekretaris (menggunakan operator IN)
        $sql = "
            SELECT
                1
            FROM
                TRAVEL_REQUESTS tr
            WHERE
                tr.ID = ?
            AND
                tr.EMPLOYEE_ID IN ({$managed_employees_subquery})
        ";

        // Binds array:
        // 1. tr.ID (untuk klausa WHERE utama)
        // 2. T1.SECRETARY_ID (untuk subquery)
        $binds = array($travel_request_id, $secretary_id);

        $query = $this->db->query($sql, $binds);

        // Jika query mengembalikan 1 baris (count > 0), berarti pengecekan berhasil
        return $query->num_rows() > 0;
    }

}
