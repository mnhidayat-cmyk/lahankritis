<?php
class Accomodation_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    protected $table = 'ACCOMMODATION_LIMITS';

    // Ambil list GROUPS lalu join ACCOMMODATION_RATE_LIMITS dan ambil ID,FIXED_AMOUNT,MAXIMUM_AMOUNT
    // Jika tidak ada data rate untuk suatu GROUP, kembalikan 0,0,0
    public function get_by_group()
    {
            $this->db->select("GROUPS.ID AS ID, GROUPS.NAME AS NAME, NVL(ACCOMMODATION_LIMITS.ID, 0) AS ACCOMMODATION_ID, NVL(ACCOMMODATION_LIMITS.MINIMUM_AMOUNT, 0) AS MINIMUM_AMOUNT, NVL(ACCOMMODATION_LIMITS.MAXIMUM_AMOUNT, 0) AS MAXIMUM_AMOUNT", false);
            $this->db->from('GROUPS');

            $this->db->join(
                $this->table,
                'ACCOMMODATION_LIMITS.GROUP_ID = GROUPS.ID',
                'LEFT'
            );

        $this->db->where('GROUPS.DELETED_AT IS NULL', null, false);
        $this->db->order_by('GROUPS.CREATED_AT', 'ASC');
        return $this->db->get()->result_array();
    }

    public function bulk_update($data)
    {
        // 1. Cek id jika == 0 maka insert
        // 2. Jika != 0 maka lakukan pengecekan nilai FIXED_AMOUNT dan MAXIMUM_AMOUNT
        // 3. Jika nilai FIXED_AMOUNT atau MAXIMUM_AMOUNT berbeda, update
        // 4. Jika tidak ada perubahan, tidak lakukan update

        $updated_rows = 0;
        foreach ($data as $accommodation) {
            if ($accommodation['id'] == 0) {
                $this->insert($accommodation);
                $updated_rows++;
            } else {
                // cek apakah ada perubahan nilai FIXED_AMOUNT atau MAXIMUM_AMOUNT
                if ($accommodation['new_minimum_amount'] != $accommodation['old_minimum_amount'] || $accommodation['new_maximum_amount'] != $accommodation['old_maximum_amount']) {
                    $this->update($accommodation['id'], $accommodation);
                    $updated_rows++;
                }
            }
        }

        // 5. Return jumlah data yang diupdate
        return $updated_rows;
    }

    public function insert($data)
    {
        // insert data
        $this->db->insert($this->table, [
            'GROUP_ID' => $data['group_id'],
            'MINIMUM_AMOUNT' => $data['new_minimum_amount'],
            'MAXIMUM_AMOUNT' => $data['new_maximum_amount'],
        ]);

        return $this->db->affected_rows();
    }

    public function update($id, $data)
    {
        // update positions
        $this->db->where('ID', $id);
        $this->db->update($this->table, [
            'MINIMUM_AMOUNT' => $data['new_minimum_amount'],
            'MAXIMUM_AMOUNT' => $data['new_maximum_amount'],
        ]);

        return $this->db->affected_rows();
    }
}
