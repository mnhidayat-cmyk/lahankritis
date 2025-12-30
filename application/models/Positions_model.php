<?php
class Positions_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    protected $table = 'POSITIONS';

    // INSERT 
    public function insert($data)
    {
        $uuid = generate_uuid();
        $this->db->insert($this->table, ['PARENT_ID' => $data['PARENT_ID'], 'NAME' => $data['NAME']]);
        return $uuid;
    }

    public function update($id, $data)
    {
        $this->db->where('ID', $id);
        $this->db->update($this->table, ['PARENT_ID' => $data['PARENT_ID'], 'NAME' => $data['NAME']]);
        return $this->db->affected_rows();
    }

    // SOFT DELETE
    public function soft_delete($id)
    {
        $this->db->where('ID', $id);
        $this->db->set('DELETED_AT', 'SYSTIMESTAMP', false);
        $this->db->update($this->table);
        return $this->db->affected_rows();
    }

    /**
     * Mengambil semua data posisi secara hierarkis (bertingkat).
     *
     * @param string|null $start_id ID posisi untuk memulai hierarki (NULL untuk level tertinggi).
     * @return array
     */
    public function get_hierarchical_positions($start_id = NULL)
    {
        // 1. Tentukan kondisi START WITH (gunakan alias p untuk kolom)
        $start_condition_sql = 'p.PARENT_ID IS NULL';

        if ($start_id !== NULL) {
            $start_condition_sql = 'p.ID = ' . $this->db->escape($start_id);
        }

        // 2. Tulis Query CONNECT BY
        // Oracle memerlukan SELECT klausa LEVEL dan klausa ORDER SIBLINGS BY
        // LEVEL menunjukkan tingkat hierarki (1 untuk root, 2 untuk child, dst.)
        // SYS_CONNECT_BY_PATH menghasilkan path dari root ke posisi saat ini (misal: 'A -> B -> C')
        // CONNECT_BY_ISLEAF menunjukkan apakah posisi tersebut adalah leaf (tidak memiliki child)
        // JOIN dengan tabel GROUPS untuk mendapatkan GROUPS.NAME jika GROUP_ID tidak NULL
        $sql = "
            SELECT 
                p.ID,
                p.PARENT_ID,
                p.NAME,
                p.GROUP_ID,
                LEVEL AS POSITION_LEVEL,
                SYS_CONNECT_BY_PATH(p.NAME, ' -> ') AS PATH_NAME,
                CONNECT_BY_ISLEAF AS IS_LEAF,
                NVL(g.NAME, 'Tidak') AS GROUP_NAME
            FROM 
                {$this->table} p
                LEFT JOIN GROUPS g ON g.ID = p.GROUP_ID
            START WITH 
                {$start_condition_sql}
            CONNECT BY 
                PRIOR p.ID = p.PARENT_ID
            ORDER SIBLINGS BY 
                p.NAME ASC
        ";

        // 3. Jalankan Query
        $query = $this->db->query($sql);

        // 4. Kembalikan hasil dalam bentuk array
        return $query->result_array();
    }

    // GET BY ID
    public function get_by_id($id)
    {
        $this->db->where('ID', $id);
        return $this->db->get($this->table)->row();
    }
}
