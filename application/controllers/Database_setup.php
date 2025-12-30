<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Database_setup extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
    }

    /**     * Check table structure and constraints
     */
    public function check_table_structure($table_name = 'TRAVEL_REQUEST_LOGS')
    {
        header('Content-Type: text/html; charset=utf-8');

        echo "<h2>Table: $table_name</h2>";
        echo "<h3>Columns:</h3>";
        echo "<pre>";

        $query = $this->db->query("SELECT COLUMN_NAME, DATA_TYPE, DATA_LENGTH, NULLABLE FROM USER_TAB_COLUMNS WHERE TABLE_NAME='$table_name' ORDER BY COLUMN_ID");

        foreach ($query->result_array() as $row) {
            echo sprintf(
                "%-20s %-15s %-10s %s\n",
                $row['COLUMN_NAME'],
                $row['DATA_TYPE'],
                $row['DATA_LENGTH'] ?? 'N/A',
                $row['NULLABLE'] == 'Y' ? 'NULL' : 'NOT NULL'
            );
        }

        echo "</pre>";

        echo "<h3>Constraints:</h3>";
        echo "<pre>";

        $query = $this->db->query("SELECT CONSTRAINT_NAME, CONSTRAINT_TYPE, SEARCH_CONDITION FROM USER_CONSTRAINTS WHERE TABLE_NAME='$table_name'");

        foreach ($query->result_array() as $row) {
            echo "Constraint: " . $row['CONSTRAINT_NAME'] . " (" . $row['CONSTRAINT_TYPE'] . ")\n";
            if ($row['SEARCH_CONDITION']) {
                echo "Condition: " . $row['SEARCH_CONDITION'] . "\n";
            }
            echo "\n";
        }

        echo "</pre>";
    }

    /**
     * Check and drop FK constraints from TRAVEL_REQUEST_LOGS
     */
    public function remove_log_fk_constraints()
    {
        header('Content-Type: text/html; charset=utf-8');

        echo "<pre>";
        echo "Removing FK constraints from TRAVEL_REQUEST_LOGS...\n\n";

        // Get all FK constraints
        $query = $this->db->query("SELECT CONSTRAINT_NAME FROM USER_CONSTRAINTS WHERE TABLE_NAME='TRAVEL_REQUEST_LOGS' AND CONSTRAINT_TYPE='R'");

        $constraints = $query->result_array();

        if (empty($constraints)) {
            echo "[~] No FK constraints found\n\n";
        } else {
            foreach ($constraints as $row) {
                $constraint_name = $row['CONSTRAINT_NAME'];
                echo "Dropping constraint: $constraint_name\n";

                try {
                    $this->db->query("ALTER TABLE TRAVEL_REQUEST_LOGS DROP CONSTRAINT $constraint_name");
                    echo "  [✓] Dropped successfully\n";
                } catch (Exception $e) {
                    echo "  [✗] Error: " . $e->getMessage() . "\n";
                }
            }
        }

        echo "\n✓ Done!\n";
        echo "</pre>";
    }

    /**
     * Add GENERATED ALWAYS AS IDENTITY to TRAVEL_REQUEST_LOGS.ID
     */
    public function add_identity_to_logs()
    {
        header('Content-Type: text/html; charset=utf-8');

        echo "<pre>";
        echo "Adding GENERATED ALWAYS AS IDENTITY to TRAVEL_REQUEST_LOGS.ID...\n\n";

        // First, drop primary key
        try {
            $this->db->query("ALTER TABLE TRAVEL_REQUEST_LOGS DROP PRIMARY KEY");
            echo "[✓] Dropped primary key\n";
        } catch (Exception $e) {
            echo "[~] Could not drop PK: " . $e->getMessage() . "\n";
        }

        // Modify column to add GENERATED ALWAYS AS IDENTITY
        try {
            $this->db->query("ALTER TABLE TRAVEL_REQUEST_LOGS MODIFY ID NUMBER GENERATED ALWAYS AS IDENTITY (START WITH 1 INCREMENT BY 1)");
            echo "[✓] Added GENERATED ALWAYS AS IDENTITY to ID column\n";
        } catch (Exception $e) {
            echo "[✗] Error modifying column: " . $e->getMessage() . "\n";
        }

        // Add back primary key
        try {
            $this->db->query("ALTER TABLE TRAVEL_REQUEST_LOGS ADD PRIMARY KEY (ID)");
            echo "[✓] Re-added primary key constraint\n";
        } catch (Exception $e) {
            echo "[✗] Error adding PK back: " . $e->getMessage() . "\n";
        }

        echo "\n✓ Table structure updated!\n";
        echo "</pre>";
    }

    /**
     * Check all constraints on TRAVEL_REQUEST_LOGS
     */
    public function check_log_constraints()
    {
        header('Content-Type: text/html; charset=utf-8');

        echo "<h2>All Constraints on TRAVEL_REQUEST_LOGS</h2>";
        echo "<pre>";

        $query = $this->db->query("SELECT CONSTRAINT_NAME, CONSTRAINT_TYPE, SEARCH_CONDITION FROM USER_CONSTRAINTS WHERE TABLE_NAME='TRAVEL_REQUEST_LOGS' ORDER BY CONSTRAINT_TYPE, CONSTRAINT_NAME");

        foreach ($query->result_array() as $row) {
            echo "Constraint: " . $row['CONSTRAINT_NAME'] . " (Type: " . $row['CONSTRAINT_TYPE'] . ")\n";
            if (!empty($row['SEARCH_CONDITION'])) {
                echo "  Condition: " . $row['SEARCH_CONDITION'] . "\n";
            }
            echo "\n";
        }

        echo "</pre>";
    }

    /**
     * Update ACTION_TYPE constraint in TRAVEL_REQUEST_LOGS
     */
    public function update_action_type_constraint()
    {
        header('Content-Type: text/html; charset=utf-8');

        echo "<pre>";
        echo "Updating ACTION_TYPE constraint...\n\n";

        // First, clear old log data to avoid constraint violation
        echo "[*] Clearing existing TRAVEL_REQUEST_LOGS data...\n";
        try {
            $this->db->query("DELETE FROM TRAVEL_REQUEST_LOGS");
            $affected = $this->db->affected_rows();
            echo "[✓] Cleared TRAVEL_REQUEST_LOGS ($affected rows deleted)\n\n";
        } catch (Exception $e) {
            echo "[✗] Error clearing data: " . $e->getMessage() . "\n";
        }

        // Drop old constraint (ignore error if not exists)
        try {
            $this->db->query("ALTER TABLE TRAVEL_REQUEST_LOGS DROP CONSTRAINT CHK_TRLS_ACTION_TYPE");
            echo "[✓] Dropped old constraint CHK_TRLS_ACTION_TYPE\n";
        } catch (Exception $e) {
            if (strpos($e->getMessage(), 'nonexistent constraint') !== false || strpos($e->getMessage(), 'ORA-02443') !== false) {
                echo "[~] Constraint does not exist (already dropped)\n";
            } else {
                echo "[~] Could not drop constraint: " . $e->getMessage() . "\n";
            }
        }

        // Create new constraint with updated values
        $new_constraint = "ALTER TABLE TRAVEL_REQUEST_LOGS 
            ADD CONSTRAINT CHK_TRLS_ACTION_TYPE 
            CHECK (ACTION_TYPE IN (
                'submitted',
                'approver1_approved',
                'approver2_approved',
                'approver1_rejected',
                'approver2_rejected',
                'verificator_approved',
                'verificator_revision',
                'payment_approver_approved',
                'payment_approver_revision',
                'canceled'
            ))";

        try {
            $this->db->query($new_constraint);
            echo "[✓] Created new constraint with updated values\n";
        } catch (Exception $e) {
            echo "[✗] Error creating constraint: " . $e->getMessage() . "\n";
        }

        echo "\nValid ACTION_TYPE values:\n";
        $values = [
            'submitted',
            'approver1_approved',
            'approver2_approved',
            'approver1_rejected',
            'approver2_rejected',
            'verificator_approved',
            'verificator_revision',
            'payment_approver_approved',
            'payment_approver_revision',
            'canceled'
        ];

        foreach ($values as $val) {
            echo "- $val\n";
        }

        echo "\n✓ Constraint updated!\n";
        echo "</pre>";
    }

    /**     * Fix sequences - reset to start after max existing IDs
     * Access via: http://localhost/esppd/index.php/database_setup/fix_sequences
     */
    public function fix_sequences()
    {
        header('Content-Type: text/html; charset=utf-8');

        echo "<pre>";
        echo "Fixing sequences...\n\n";

        $tables_and_sequences = [
            'TBL_TRAVEL_REQUESTS' => 'SEQ_TRAVEL_REQUESTS_ID',
            'TRAVEL_REQUEST_DESTINATIONS' => 'SEQ_TRAVEL_REQUEST_DESTINATION_ID',
            'TRAVEL_REQUEST_DOCUMENTS' => 'SEQ_TRAVEL_REQUEST_DOCUMENT_ID',
            'TRAVEL_REQUEST_LOGS' => 'SEQ_TRAVEL_REQUEST_LOG_ID'
        ];

        foreach ($tables_and_sequences as $table => $sequence) {
            echo "Processing $table with $sequence:\n";

            // Get max ID from table
            $query = $this->db->query("SELECT MAX(ID) as MAX_ID FROM $table");
            $row = $query->row_array();
            $max_id = (int)($row['MAX_ID'] ?? 0);

            echo "  Current max ID: $max_id\n";

            $next_val = $max_id + 1;

            // Drop old sequence
            try {
                $drop_sql = "DROP SEQUENCE $sequence";
                $this->db->query($drop_sql);
                echo "  [✓] Dropped old sequence\n";
            } catch (Exception $e) {
                echo "  [~] Could not drop: " . $e->getMessage() . "\n";
            }

            // Create new sequence
            try {
                $create_sql = "CREATE SEQUENCE $sequence
                                MINVALUE 1
                                MAXVALUE 9999999999
                                INCREMENT BY 1
                                START WITH $next_val
                                NOCACHE";

                $this->db->query($create_sql);
                echo "  [✓] Created sequence starting at $next_val\n";
            } catch (Exception $e) {
                echo "  [✗] Error: " . $e->getMessage() . "\n";
            }

            echo "\n";
        }

        echo "✓ Sequences fixed!\n";
        echo "</pre>";
    }

    /**
     * Check existing sequences
     * Access via: http://localhost/esppd/index.php/database_setup/check_sequences
     */
    public function check_sequences()
    {
        header('Content-Type: text/html; charset=utf-8');

        echo "<h2>Existing Sequences</h2>";
        echo "<pre>";

        $query = $this->db->query("SELECT SEQUENCE_NAME FROM USER_SEQUENCES ORDER BY SEQUENCE_NAME");

        if ($query->num_rows() > 0) {
            foreach ($query->result_array() as $row) {
                echo $row['SEQUENCE_NAME'] . "\n";
            }
        } else {
            echo "No sequences found\n";
        }

        echo "</pre>";
    }

    /**
     * Check existing tables
     * Access via: http://localhost/esppd/index.php/database_setup/check_tables
     */
    public function check_tables()
    {
        header('Content-Type: text/html; charset=utf-8');

        echo "<h2>Existing Tables</h2>";
        echo "<pre>";

        $query = $this->db->query("SELECT TABLE_NAME FROM USER_TABLES ORDER BY TABLE_NAME");

        if ($query->num_rows() > 0) {
            foreach ($query->result_array() as $row) {
                echo $row['TABLE_NAME'] . "\n";
            }
        } else {
            echo "No tables found\n";
        }

        echo "</pre>";
    }

    /**
     * Clear all travel request related data for testing
     * Access via: http://localhost/esppd/index.php/database_setup/clear_test_data
     */
    public function clear_test_data()
    {
        header('Content-Type: text/html; charset=utf-8');

        echo "<pre>";
        echo "Clearing test data...\n\n";

        $tables = [
            'TRAVEL_REQUEST_DOCUMENTS',
            'TRAVEL_REQUEST_DESTINATIONS',
            'TRAVEL_REQUEST_LOGS',
            'TBL_TRAVEL_REQUESTS'
        ];

        foreach ($tables as $table) {
            try {
                $this->db->query("DELETE FROM $table");
                $affected = $this->db->affected_rows();
                echo "[✓] Cleared $table ($affected rows deleted)\n";
            } catch (Exception $e) {
                echo "[✗] Error clearing $table: " . $e->getMessage() . "\n";
            }
        }

        echo "\n✓ Test data cleared!\n";
        echo "</pre>";
    }

    /**
     * Show database setup menu
     * Access via: http://esppd.test/database_setup
     */
    public function index()
    {
        header('Content-Type: text/html; charset=utf-8');

        $base_url = $this->config->item('base_url');

        echo "
        <h1>Database Setup & Testing</h1>
        <ul>
            <li><a href='" . $base_url . "database_setup/check_sequences'>Check Sequences</a></li>
            <li><a href='" . $base_url . "database_setup/check_tables'>Check Tables</a></li>
            <li><a href='" . $base_url . "database_setup/check_table_structure/TRAVEL_REQUEST_LOGS'>Check TRAVEL_REQUEST_LOGS Structure</a></li>
            <li><a href='" . $base_url . "database_setup/fix_sequences'>Fix Sequences</a></li>
            <li><a href='" . $base_url . "database_setup/clear_test_data'>Clear Test Data</a></li>
        </ul>
        ";
    }
}
