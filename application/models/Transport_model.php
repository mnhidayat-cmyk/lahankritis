<?php
class Transport_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    protected $table = 'TRANSPORT_RATE_LIMITS';

    // Ambil list GROUPS lalu join TRANSPORT_RATE_LIMITS dan ambil ID,FIXED_AMOUNT,MAXIMUM_AMOUNT
    // Jika tidak ada data rate untuk suatu GROUP, kembalikan 0,0,0
    public function get_by_group($transport_type = NULL)
    {
        if ($transport_type !== NULL) {
            $this->db->select("GROUPS.ID AS ID, GROUPS.NAME AS NAME, NVL(TRANSPORT_RATE_LIMITS.ID, 0) AS TRANSPORT_ID, NVL(TRANSPORT_RATE_LIMITS.TRANSPORT_TYPE_ID, $transport_type) AS TRANSPORT_TYPE, NVL(TRANSPORT_RATE_LIMITS.FIXED_AMOUNT, 0) AS FIXED_AMOUNT, NVL(TRANSPORT_RATE_LIMITS.MAXIMUM_AMOUNT, 0) AS MAXIMUM_AMOUNT", false);
            $this->db->from('GROUPS');

            $this->db->join(
                $this->table,
                'TRANSPORT_RATE_LIMITS.GROUP_ID = GROUPS.ID AND TRANSPORT_RATE_LIMITS.TRANSPORT_TYPE_ID = ' . $this->db->escape($transport_type),
                'LEFT'
            );
        } else {
            $this->db->select("GROUPS.ID AS ID, GROUPS.NAME AS NAME, NVL(TRANSPORT_RATE_LIMITS.ID, 0) AS TRANSPORT_ID, NVL(TRANSPORT_RATE_LIMITS.TRANSPORT_TYPE_ID, 0) AS TRANSPORT_TYPE, NVL(TRANSPORT_RATE_LIMITS.FIXED_AMOUNT, 0) AS FIXED_AMOUNT, NVL(TRANSPORT_RATE_LIMITS.MAXIMUM_AMOUNT, 0) AS MAXIMUM_AMOUNT", false);
            $this->db->from('GROUPS');

            $this->db->join(
                $this->table,
                'TRANSPORT_RATE_LIMITS.GROUP_ID = GROUPS.ID',
                'LEFT'
            );
        }

        $this->db->where('GROUPS.DELETED_AT IS NULL', null, false);
        $this->db->order_by('GROUPS.CREATED_AT', 'ASC');
        return $this->db->get()->result_array();
    }

    // Bulk update transport rate limits
    public function bulk_update($data)
    {
        // 1. Cek id jika == 0 maka insert
        // 2. Jika != 0 maka lakukan pengecekan nilai FIXED_AMOUNT dan MAXIMUM_AMOUNT
        // 3. Jika nilai FIXED_AMOUNT atau MAXIMUM_AMOUNT berbeda, update
        // 4. Jika tidak ada perubahan, tidak lakukan update

        $updated_rows = 0;
        foreach ($data as $transport) {
            if ($transport['id'] == 0) {
                $this->insert($transport);
                $updated_rows++;
            } else {
                // cek apakah ada perubahan nilai FIXED_AMOUNT atau MAXIMUM_AMOUNT
                if ($transport['new_fixed_amount'] != $transport['old_fixed_amount'] || $transport['new_maximum_amount'] != $transport['old_maximum_amount']) {
                    $this->update($transport['id'], $transport);
                    $updated_rows++;
                }
            }
        }

        // 5. Return jumlah data yang diupdate
        return $updated_rows;
    }

    // INSERT 
    public function insert($data)
    {
        // insert data
        $this->db->insert($this->table, [
            'TRANSPORT_TYPE_ID' => $data['transport_type'],
            'GROUP_ID' => $data['group_id'],
            'FIXED_AMOUNT' => $data['new_fixed_amount'],
            'MAXIMUM_AMOUNT' => $data['new_maximum_amount'],
        ]);

        return $this->db->affected_rows();
    }

    public function update($id, $data)
    {
        // update positions
        $this->db->where('ID', $id);
        $this->db->update($this->table, [
            'FIXED_AMOUNT' => $data['new_fixed_amount'],
            'MAXIMUM_AMOUNT' => $data['new_maximum_amount'],
        ]);

        return $this->db->affected_rows();
    }

    public function get_transport_types()
    {
        $this->db->select('ID, NAME');
        $this->db->from('TRANSPORT_TYPES');
        $this->db->where('DELETED_AT IS NULL', null, false);
        return $this->db->get()->result_array();
    }

    // get transport type name by id
    public function get_transport_type_name($id)
    {
        $this->db->select('NAME');
        $this->db->from('TRANSPORT_TYPES');
        $this->db->where('ID', $id);
        $this->db->where('DELETED_AT IS NULL', null, false);
        $result = $this->db->get()->row();
        if ($result) {
            return $result->NAME;
        } else {
            return null;
        }
    }
}
