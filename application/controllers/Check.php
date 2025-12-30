<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Check extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
    }

    public function sequences()
    {
        $sql = "SELECT SEQUENCE_NAME FROM USER_SEQUENCES ORDER BY SEQUENCE_NAME";
        $result = $this->db->query($sql);

        echo "Existing sequences:\n";
        foreach ($result->result_array() as $row) {
            echo "- " . $row['SEQUENCE_NAME'] . "\n";
        }
    }

    public function tables()
    {
        $sql = "SELECT TABLE_NAME FROM USER_TABLES ORDER BY TABLE_NAME";
        $result = $this->db->query($sql);

        echo "Existing tables:\n";
        foreach ($result->result_array() as $row) {
            echo "- " . $row['TABLE_NAME'] . "\n";
        }
    }
}
