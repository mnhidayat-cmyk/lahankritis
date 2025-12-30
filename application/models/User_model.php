<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * User_model
 * Model untuk User dan Authentication
 */
class User_model extends CI_Model
{

    private $table = 'TBL_USER';

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Get user by username
     * Using raw SQL to avoid identifier quoting issue
     */
    public function get_by_username($username)
    {
        // Escape username to prevent SQL injection
        $username = $this->db->escape_str($username);

        // Use raw SQL without quote identifiers - Oracle default case-insensitive
        $query = $this->db->query("SELECT * FROM TBL_USER WHERE username = '$username'");
        $user = $query->row_array();

        // OCI8 returns column names in UPPERCASE, so normalize to lowercase for consistency
        if ($user) {
            $user = array_change_key_case($user, CASE_LOWER);
        }

        return $user;
    }

    /**
     * Get user by email
     * Using raw SQL to avoid identifier quoting issue
     */
    public function get_by_email($email)
    {
        // Trim and escape
        $email = trim($email);
        $email_safe = $this->db->escape_str($email);

        // Use raw SQL without quote identifiers
        $query = $this->db->query("SELECT * FROM TBL_USER WHERE LOWER(email) = LOWER('" . $email_safe . "')");
        $user = $query->row_array();

        // OCI8 returns column names in UPPERCASE, so normalize to lowercase for consistency
        if ($user) {
            $user = array_change_key_case($user, CASE_LOWER);
        }

        return $user;
    }

    /**
     * Get user by ID
     */
    public function get_by_id($user_id)
    {
        $this->db->select('u.*, r.nama_role, w.nama_ws');
        $this->db->from($this->table . ' u');
        $this->db->join('m_role r', 'u.role_id = r.role_id', 'left');
        $this->db->join('m_wilayah_sungai w', 'u.ws_id = w.ws_id', 'left');
        $this->db->where('u.user_id', $user_id);
        return $this->db->get()->row_array();
    }

    /**
     * Get all users
     */
    public function get_all($active_only = TRUE)
    {
        $this->db->select('u.*, r.nama_role, w.nama_ws');
        $this->db->from($this->table . ' u');
        $this->db->join('m_role r', 'u.role_id = r.role_id', 'left');
        $this->db->join('m_wilayah_sungai w', 'u.ws_id = w.ws_id', 'left');

        if ($active_only) {
            $this->db->where('u.is_active', 1);
        }

        $this->db->order_by('u.nama_lengkap', 'ASC');
        return $this->db->get()->result_array();
    }

    /**
     * Get users by role
     */
    public function get_by_role($role_id, $active_only = TRUE)
    {
        $this->db->select('u.*, r.nama_role, w.nama_ws');
        $this->db->from($this->table . ' u');
        $this->db->join('m_role r', 'u.role_id = r.role_id', 'left');
        $this->db->join('m_wilayah_sungai w', 'u.ws_id = w.ws_id', 'left');
        $this->db->where('u.role_id', $role_id);

        if ($active_only) {
            $this->db->where('u.is_active', 1);
        }

        return $this->db->get()->result_array();
    }

    /**
     * Get users by watershed
     */
    public function get_by_watershed($ws_id, $active_only = TRUE)
    {
        $this->db->select('u.*, r.nama_role, w.nama_ws');
        $this->db->from($this->table . ' u');
        $this->db->join('m_role r', 'u.role_id = r.role_id', 'left');
        $this->db->join('m_wilayah_sungai w', 'u.ws_id = w.ws_id', 'left');
        $this->db->where('u.ws_id', $ws_id);

        if ($active_only) {
            $this->db->where('u.is_active', 1);
        }

        return $this->db->get()->result_array();
    }

    /**
     * Register new user
     */
    public function register($data)
    {
        $data['created_by'] = 'SYSTEM';
        $data['updated_by'] = 'SYSTEM';
        return $this->db->insert($this->table, $data);
    }

    /**
     * Update user
     */
    public function update($user_id, $data)
    {
        $data['updated_at'] = date('Y-m-d H:i:s');
        $data['updated_by'] = $this->session->userdata('username') ?: 'SYSTEM';
        $this->db->where('user_id', $user_id);
        return $this->db->update($this->table, $data);
    }

    /**
     * Update password
     */
    public function update_password($user_id, $password_hash)
    {
        $data = [
            'password' => $password_hash,
            'updated_at' => date('Y-m-d H:i:s'),
            'updated_by' => $this->session->userdata('username') ?: 'SYSTEM',
            'password_reset_token' => NULL,
            'password_reset_expires' => NULL
        ];
        $this->db->where('user_id', $user_id);
        return $this->db->update($this->table, $data);
    }

    /**
     * Update last login
     */
    public function update_last_login($user_id)
    {
        $data = ['last_login' => date('Y-m-d H:i:s')];
        $this->db->where('user_id', $user_id);
        return $this->db->update($this->table, $data);
    }

    /**
     * Deactivate user
     */
    public function deactivate($user_id)
    {
        return $this->update($user_id, ['is_active' => 0]);
    }

    /**
     * Activate user
     */
    public function activate($user_id)
    {
        return $this->update($user_id, ['is_active' => 1]);
    }

    /**
     * Set password reset token
     */
    public function set_reset_token($user_id, $token, $expires)
    {
        $data = [
            'password_reset_token' => $token,
            'password_reset_expires' => $expires
        ];
        $this->db->where('user_id', $user_id);
        return $this->db->update($this->table, $data);
    }

    /**
     * Verify reset token
     */
    public function verify_reset_token($token)
    {
        $this->db->where('password_reset_token', $token);
        $this->db->where('password_reset_expires >=', date('Y-m-d H:i:s'));
        return $this->db->get($this->table)->row_array();
    }

    /**
     * Count total users
     */
    public function count_all()
    {
        return $this->db->count_all($this->table);
    }

    /**
     * Count active users
     */
    public function count_active()
    {
        $this->db->where('is_active', 1);
        return $this->db->count_all_results($this->table);
    }
}
