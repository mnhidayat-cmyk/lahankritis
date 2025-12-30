<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Test_log_insert extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        header('Content-Type: application/json; charset=utf-8');
    }

    /**
     * Test direct log insert
     */
    public function direct()
    {
        $this->load->model('Travel_request_model');

        // First, ensure we have a travel request record
        $tr_check = $this->db->query("SELECT ID FROM TBL_TRAVEL_REQUESTS WHERE ROWNUM <= 1");

        echo json_encode([
            'query_executed' => 'SELECT ID FROM TBL_TRAVEL_REQUESTS WHERE ROWNUM <= 1',
            'num_rows' => $tr_check->num_rows()
        ]);

        $tr_row = $tr_check->row();

        if (!$tr_row) {
            echo json_encode([
                'success' => false,
                'message' => 'No travel request records found. Create one first.'
            ]);
            return;
        }

        $travel_request_id = $tr_row->ID;

        // Try direct insert
        $insert_sql = "INSERT INTO TRAVEL_REQUEST_LOGS (TRAVEL_REQUEST_ID, TRAVEL_REQUEST_OWNER_ID, ACTOR_ID, ACTION_TYPE, NOTES, CREATED_AT) VALUES (";
        $insert_sql .= intval($travel_request_id) . ", ";
        $insert_sql .= $this->db->escape('119028123712440') . ", ";
        $insert_sql .= $this->db->escape('119028123712440') . ", ";
        $insert_sql .= $this->db->escape('submitted') . ", ";
        $insert_sql .= $this->db->escape('Test log insert') . ", ";
        $insert_sql .= "SYSTIMESTAMP)";

        $result = $this->db->query($insert_sql);

        if ($result === false) {
            $db_error = $this->db->error();
            echo json_encode([
                'success' => false,
                'message' => 'Insert failed',
                'error' => $db_error,
                'last_query' => $this->db->last_query()
            ]);
            return;
        }

        $affected = $this->db->affected_rows();

        echo json_encode([
            'success' => true,
            'message' => 'Log inserted successfully',
            'affected_rows' => $affected,
            'travel_request_id' => $travel_request_id
        ]);
    }

    /**
     * Test with alternative approach - without CREATED_AT
     */
    public function without_timestamp()
    {
        $tr_check = $this->db->query("SELECT ID FROM TBL_TRAVEL_REQUESTS WHERE ROWNUM <= 1");
        $tr_row = $tr_check->row();

        if (!$tr_row) {
            echo json_encode([
                'success' => false,
                'message' => 'No travel request records found.'
            ]);
            return;
        }

        $travel_request_id = $tr_row->ID;

        // Try without CREATED_AT - let Oracle default it
        $insert_sql = "INSERT INTO TRAVEL_REQUEST_LOGS (TRAVEL_REQUEST_ID, TRAVEL_REQUEST_OWNER_ID, ACTOR_ID, ACTION_TYPE, NOTES) VALUES (";
        $insert_sql .= intval($travel_request_id) . ", ";
        $insert_sql .= $this->db->escape('119028123712440') . ", ";
        $insert_sql .= $this->db->escape('119028123712440') . ", ";
        $insert_sql .= $this->db->escape('submitted') . ", ";
        $insert_sql .= $this->db->escape('Test log insert without timestamp') . ")";

        $result = $this->db->query($insert_sql);

        if ($result === false) {
            $db_error = $this->db->error();
            echo json_encode([
                'success' => false,
                'message' => 'Insert failed',
                'error' => $db_error,
                'last_query' => $this->db->last_query()
            ]);
            return;
        }

        echo json_encode([
            'success' => true,
            'message' => 'Log inserted (without timestamp)',
            'affected_rows' => $this->db->affected_rows()
        ]);
    }
}
