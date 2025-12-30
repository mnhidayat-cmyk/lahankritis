<?php
class Destination_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    protected $table = 'TRAVEL_REQUEST_DESTINATIONS';

    // ==============================
    // Get destinations by travel request ID
    // ==============================
    public function get_by_travel_request_id($travel_request_id)
    {
        $this->db->where('TRAVEL_REQUEST_ID', $travel_request_id);
        $this->db->order_by('SORT_ORDER', 'ASC');
        $this->db->order_by('ID', 'ASC');
        $query = $this->db->get($this->table);
        return $query->result_array();
    }
}
