<?php
defined('BASEPATH') or exit('No direct script access allowed');

class SetupUpdate extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Update admin password with valid bcrypt hash
     */
    public function admin_password()
    {
        $password_hash = '$2y$10$07kppSn/NB7rDJq9AWBQru3FIFST2.AvzLymNTjQKuvdsqCDPOiJ6';

        $sql = "UPDATE TBL_USER SET password = :password WHERE username = :username";

        $query = $this->db->query(
            "UPDATE TBL_USER SET password = '" . $this->db->escape_str($password_hash) . "' WHERE username = 'admin'"
        );

        if ($query) {
            echo "✅ Admin password updated successfully!\n";
            echo "Hash: $password_hash\n";

            // Verify
            $verify = $this->db->query("SELECT username, email FROM TBL_USER WHERE username = 'admin'");
            $user = $verify->row();

            if ($user) {
                echo "\n✅ User found:\n";
                echo "Username: " . $user->username . "\n";
                echo "Email: " . $user->email . "\n";
            }
        } else {
            echo "❌ Error: " . $this->db->error()['message'];
        }
    }
}
