<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Api_travel_request_expense extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Travel_request_model', 'travel_request_model');
        $this->load->model('Travel_expense_model', 'travel_expense_model');
        $this->load->model('Destination_model', 'destination_model');

        // header('Access-Control-Allow-Origin: http://hris.test');
        // header('Access-Control-Allow-Methods: POST, OPTIONS, GET, PUT, DELETE');
        // header('Access-Control-Allow-Headers: Content-Type, X-Requested-With, Cache-Control, Pragma, Authorization');
        // header('Access-Control-Allow-Credentials: true');
    }

    //==============================
    // Get travel request expenses by travel request UUID
    //==============================
    public function index()
    {
        // ========================================
        // 1. HANDLE CORS PREFLIGHT (OPTIONS)
        // ========================================
        if ($this->input->server('REQUEST_METHOD') === 'OPTIONS') {
            http_response_code(200);
            exit();
        }

        // ===============================
        // 2. GET INPUT DATA    
        // ==============================
        $travel_request_uuid = $this->input->get('id');
        if (!$travel_request_uuid) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Missing travel request ID parameter'
            ]);
            return;
        }

        // ===============================
        // 3. GET DESTINATIONS BY TRAVEL REQUEST ID
        // =============================
        $id = $this->travel_request_model->get_id_by_uuid($travel_request_uuid);
        if (!$id) {
            http_response_code(404);
            echo json_encode([
                'success' => false,
                'message' => 'Travel request not found'
            ]);
            return;
        }

        $destinations = $this->destination_model->get_by_travel_request_id($id);

        http_response_code(200);
        echo json_encode([
            'success' => true,
            'data' => $destinations
        ], JSON_PRETTY_PRINT);
    }
}
