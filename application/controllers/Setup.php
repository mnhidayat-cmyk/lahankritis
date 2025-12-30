<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Setup extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
    }

    public function create_sequences()
    {
        $sequences = [
            'SEQ_TRAVEL_REQUESTS_ID',
            'SEQ_TRAVEL_REQUEST_DESTINATION_ID',
            'SEQ_TRAVEL_REQUEST_DOCUMENT_ID'
        ];

        $result = [];

        foreach ($sequences as $seq_name) {
            $sql = "CREATE SEQUENCE $seq_name
                      MINVALUE 1
                      MAXVALUE 9999999999
                      INCREMENT BY 1
                      START WITH 1
                      NOCACHE";

            try {
                $this->db->query($sql);
                $result[$seq_name] = ['status' => 'created'];
            } catch (Exception $e) {
                $error = $this->db->error();
                $result[$seq_name] = [
                    'status' => 'error',
                    'message' => isset($error['message']) ? $error['message'] : 'Unknown error'
                ];
            }
        }

        echo json_encode($result, JSON_PRETTY_PRINT);
    }
}
