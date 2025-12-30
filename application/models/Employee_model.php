<?php
class Employee_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    protected $table = 'EMPLOYEES';

    public function sync($id = null)
    {
        $url = 'https://aremastyle.test/employee.json';
        $response = file_get_contents($url);
        $data = json_decode($response, true);
        if ($id) {
            $data = array_filter($data, function ($item) use ($id) {
                return $item['id'] == $id;
            });
        }

        foreach ($data as $item) {
            // Check if the employee exists in the database
            $this->db->where('REF_ID', $item['nip']);
            $query = $this->db->get($this->table);
            if ($query->num_rows() > 0) {
            } else {
                $new_employee = array(
                    'ID' => generate_uuid(),
                    'REF_ID' => $item['nip'],
                    'FULL_NAME' => $item['name'],
                    'POSITION_ID' => 6,
                    'IS_ACTIVE' => 1,
                );
                // Insert the employee if it doesn't exist
                $this->db->insert($this->table, $new_employee);
            }
        }

        return $this->db->affected_rows();
    }

    public function get_all()
    {
        $this->db->select('ID, REF_ID, FULL_NAME, POSITION_ID');
        $this->db->from($this->table);
        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_by_id($id)
    {
        $this->db->select('ID, REF_ID, FULL_NAME, POSITION_ID');
        $this->db->from($this->table);
        $this->db->where('REF_ID', $id);
        $query = $this->db->get();
        return $query->row_array();
    }
}
