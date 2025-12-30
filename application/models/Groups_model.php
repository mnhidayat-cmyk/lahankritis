<?php
class Groups_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    protected $table = 'GROUPS';

    // INSERT 
    public function insert($data)
    {
        // generate uuid
        $uuid = generate_uuid();

        // insert data
        $this->db->insert($this->table, ['ID' => $uuid, 'NAME' => $data['NAME']]);

        $ids = isset($data['POSITIONS']) ? $data['POSITIONS'] : (isset($data['positions']) ? $data['positions'] : []);
        if (is_array($ids) && !empty($ids)) {
            $this->db->where_in('ID', $ids);
            $this->db->update('POSITIONS', ['GROUP_ID' => $uuid]);
        }

        return [
            'uuid' => $uuid,
            'positions' => $data
        ];
    }

    public function update($id, $data)
    {
        // update positions
        /**ambil positions where group_id = $id
         * lalu bandingin dengan $data['positions']
         * jika ada yang berbeda, update positions
         * set group_id = NULL jika tidak ada di $data['positions']
         * jika ada di keduanya, tidak diupdate
         * jika ada di $data['positions'] tapi tidak ada di positions, lakukan update positions
         */

        // get positions where group_id = $id
        $positions = $this->db->where('GROUP_ID', $id)->get('POSITIONS')->result_array();

        $current_ids = array_map(function ($p) {
            return $p['ID'];
        }, $positions);
        $target_ids  = isset($data['POSITIONS']) && is_array($data['POSITIONS']) ? $data['POSITIONS'] : [];

        $to_remove = array_diff($current_ids, $target_ids);
        $to_add    = array_diff($target_ids, $current_ids);

        foreach ($to_remove as $pid) {
            $this->db->where('ID', $pid);
            $this->db->update('POSITIONS', ['GROUP_ID' => NULL]);
        }

        foreach ($to_add as $pid) {
            $this->db->where('ID', $pid);
            $this->db->update('POSITIONS', ['GROUP_ID' => $id]);
        }

        $this->db->where('ID', $id);
        $this->db->update($this->table, ['NAME' => $data['NAME']]);
        // return $this->db->affected_rows();
        return [
            'db_positions' => $positions,
            'update_positions' => $data['POSITIONS'],
        ];
    }

    // SOFT DELETE
    public function soft_delete($id)
    {
        // update POSITIONS.group_id where = $id
        $this->db->where('GROUP_ID', $id);
        $this->db->update('POSITIONS', ['GROUP_ID' => NULL]);

        // update deleted_at
        $this->db->where('ID', $id);
        $this->db->set('DELETED_AT', 'SYSTIMESTAMP', false);
        $this->db->update($this->table);



        return $this->db->affected_rows();
    }

    // GET ALL
    public function get_all()
    {
        // Tentukan semua kolom non-agregat dari GROUPS yang ingin ditampilkan
        // Ganti ini dengan semua nama kolom aktual di tabel GROUPS Anda.
        $group_columns = [
            'GROUPS.ID',
            'GROUPS.NAME',
            'GROUPS.CREATED_AT',
            'GROUPS.UPDATED_AT',
            'GROUPS.DELETED_AT'
            // Tambahkan kolom lain dari GROUPS di sini, jika ada
        ];

        // 1. SELECT: Pilih semua kolom grup dan kolom agregat
        // implode(', ', $group_columns) akan menghasilkan string: GROUPS.ID, GROUPS.NAME, ...
        $this->db->select(implode(', ', $group_columns) . ', COUNT(POSITIONS.ID) AS POSITION_COUNT');

        $this->db->from($this->table);

        // 2. JOIN: Pastikan relasi sudah benar
        $this->db->join('POSITIONS', 'GROUPS.ID = POSITIONS.GROUP_ID', 'LEFT');

        // 3. WHERE: Pastikan menggunakan alias tabel untuk menghilangkan ambiguitas
        $this->db->where('GROUPS.DELETED_AT IS NULL');

        // 4. PERBAIKAN KRUSIAL: GROUP BY
        // Gunakan semua kolom non-agregat (yaitu semua kolom GROUPS) untuk pengelompokan.
        $this->db->group_by($group_columns);

        // ORDER BY
        $this->db->order_by('GROUPS.NAME', 'ASC');

        return $this->db->get()->result();
    }

    // GET BY ID
    public function get_by_id($id)
    {
        $this->db->where('ID', $id);
        return $this->db->get($this->table)->row();
    }
}
