<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Api_testing extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        header('Content-Type: application/json; charset=utf-8');
    }

    /**
     * Test create travel request
     * POST to: http://localhost/esppd/index.php/api_testing/test_create
     */
    public function test_create()
    {
        $this->load->model('Travel_request_model');

        // Sample data - Using valid employee NIPs from database
        $data = [
            'employee_id' => '119028123712440',  // Jane Smith
            'created_by' => '119028123712440',   // Jane Smith
            'travel_type' => 'dinas',
            'approver1_id' => '119028123712439', // John Doe
            'approver2_id' => '119028123712441', // Next valid employee
            'note' => 'Test travel request',
            'destinations' => [
                [
                    'departure_city_code' => 'CGK',
                    'arrival_city_code' => 'SUB',
                    'departure_date' => '2025-12-30',
                    'return_date' => '2026-01-02',
                    'transport_type_id' => 1
                ],
                [
                    'departure_city_code' => 'SUB',
                    'arrival_city_code' => 'CGK',
                    'departure_date' => '2026-01-02',
                    'return_date' => '2026-01-03',
                    'transport_type_id' => 1
                ]
            ],
            'documents' => [
                [
                    'original_name' => 'test1.pdf',
                    'name' => 'test1.pdf',
                    'type' => 'application/pdf',
                    'size' => 10240,
                    'stored_name' => 'test1_stored.pdf',
                    'destination_index' => 0
                ],
                [
                    'original_name' => 'test2.pdf',
                    'name' => 'test2.pdf',
                    'type' => 'application/pdf',
                    'size' => 20480,
                    'stored_name' => 'test2_stored.pdf',
                    'destination_index' => 1
                ]
            ]
        ];

        $result = $this->Travel_request_model->insert($data);

        if ($result) {
            echo json_encode([
                'success' => true,
                'message' => 'Travel request created successfully',
                'data' => [
                    'id' => $result
                ]
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Failed to create travel request',
                'error' => $this->Travel_request_model->get_error()
            ]);
        }
    }

    /**
     * Test endpoint info
     */
    public function info()
    {
        $base_url = $this->config->item('base_url');

        echo json_encode([
            'endpoints' => [
                'test_create' => 'POST ' . $base_url . 'api_testing/test_create - Test create travel request',
                'db_status' => 'GET ' . $base_url . 'api_testing/db_status - Check database status',
            ],
            'database_setup' => [
                'check_sequences' => 'GET ' . $base_url . 'database_setup/check_sequences',
                'check_tables' => 'GET ' . $base_url . 'database_setup/check_tables',
                'fix_sequences' => 'GET ' . $base_url . 'database_setup/fix_sequences',
                'clear_test_data' => 'GET ' . $base_url . 'database_setup/clear_test_data',
            ]
        ], JSON_PRETTY_PRINT);
    }

    /**
     * Check database status
     */
    public function db_status()
    {
        $status = [
            'database' => 'Connected',
            'tables' => [],
            'sequences' => []
        ];

        // Check tables
        $tables_query = $this->db->query("SELECT TABLE_NAME FROM USER_TABLES WHERE TABLE_NAME LIKE 'TBL_%' OR TABLE_NAME LIKE 'TRAVEL_%' ORDER BY TABLE_NAME");
        foreach ($tables_query->result_array() as $row) {
            $table_name = $row['TABLE_NAME'];
            $count_query = $this->db->query("SELECT COUNT(*) as RECORD_COUNT FROM $table_name");
            $count = $count_query->row_array()['RECORD_COUNT'];
            $status['tables'][$table_name] = $count . ' records';
        }

        // Check sequences
        $seq_query = $this->db->query("SELECT SEQUENCE_NAME FROM USER_SEQUENCES WHERE SEQUENCE_NAME LIKE 'SEQ_TRAVEL%' ORDER BY SEQUENCE_NAME");
        foreach ($seq_query->result_array() as $row) {
            $status['sequences'][] = $row['SEQUENCE_NAME'];
        }

        echo json_encode($status, JSON_PRETTY_PRINT);
    }
}
