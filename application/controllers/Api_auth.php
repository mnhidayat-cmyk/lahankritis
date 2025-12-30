<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * API Authentication Controller
 * 
 * Handles JSON-based authentication endpoints
 * Routes:
 * - POST /api/v1/auth/login
 * - POST /api/v1/auth/logout
 * - POST /api/v1/auth/register
 */
class Api_auth extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->library('session');
        $this->output->set_content_type('application/json; charset=utf-8');
    }

    /**
     * API Login Endpoint
     * POST /api/v1/auth/login
     * 
     * Request Body (JSON):
     * {
     *   "username": "admin",
     *   "password": "admin123"
     * }
     * 
     * Response Success (200):
     * {
     *   "success": true,
     *   "message": "Login berhasil",
     *   "data": {
     *     "user_id": 1,
     *     "username": "admin",
     *     "email": "admin@example.com",
     *     "role_id": 1
     *   },
     *   "token": "jwt_token_here"
     * }
     */
    public function login()
    {
        // Only allow POST
        if ($this->input->server('REQUEST_METHOD') != 'POST') {
            $this->output->set_status_header(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            return;
        }

        // Get input - support both JSON and form-data
        $content_type = $this->input->server('CONTENT_TYPE');

        if (strpos($content_type, 'application/json') !== false) {
            // JSON input
            $input = json_decode(file_get_contents("php://input"), true);
        } else {
            // Form-data input
            $input = [
                'username' => $this->input->post('username'),
                'password' => $this->input->post('password')
            ];
        }

        // Validate input
        if (empty($input['username']) || empty($input['password'])) {
            $this->output->set_status_header(400);
            echo json_encode([
                'success' => false,
                'message' => 'Username dan password wajib diisi'
            ]);
            return;
        }

        $username_or_email = $input['username'];
        $password = $input['password'];

        try {
            // Get user from database - try username first
            $user = $this->User_model->get_by_username($username_or_email);

            // If not found by username, try to find by email
            if (!$user) {
                $user = $this->User_model->get_by_email($username_or_email);
            }

            // Debug: log hasil query
            log_message('debug', 'Login attempt - Username/Email: ' . $username_or_email . ', User found: ' . ($user ? 'Yes' : 'No'));

            if (!$user) {
                log_message('debug', 'User not found in database: ' . $username_or_email);
                $this->output->set_status_header(401);
                echo json_encode([
                    'success' => false,
                    'message' => 'Username atau password salah'
                ]);
                return;
            }

            // Debug: log password info
            log_message('debug', 'User password hash (first 20 chars): ' . substr($user['password'], 0, 20));
            log_message('debug', 'Password empty: ' . (empty($user['password']) ? 'Yes' : 'No'));

            // Verify password
            $password_match = password_verify($password, $user['password']);
            log_message('debug', 'Password verify result: ' . ($password_match ? 'Match' : 'No Match'));

            if (empty($user['password']) || !$password_match) {
                log_message('debug', 'Login failed - Password mismatch for user: ' . $username);
                $this->output->set_status_header(401);
                echo json_encode([
                    'success' => false,
                    'message' => 'Username atau password salah'
                ]);
                return;
            }

            // Create session
            $session_data = [
                'user_id' => $user['user_id'],
                'username' => $user['username'],
                'email' => $user['email'],
                'full_name' => $user['full_name'] ?? $user['username'],
                'role_id' => $user['role_id'],
                'logged_in' => true
            ];
            $this->session->set_userdata($session_data);

            // Log audit
            $this->load->model('Audit_log_model');
            $this->Audit_log_model->log_activity(
                $user['user_id'],
                'LOGIN',
                'TBL_USER',
                'SELECT',
                null,
                null,
                $this->input->ip_address(),
                $this->input->user_agent()
            );

            // Generate JWT token
            $token = $this->_generate_token($user);

            // Return success response
            $this->output->set_status_header(200);
            echo json_encode([
                'success' => true,
                'message' => 'Login berhasil',
                'data' => [
                    'user_id' => $user['user_id'],
                    'username' => $user['username'],
                    'email' => $user['email'],
                    'role_id' => $user['role_id']
                ],
                'token' => $token
            ]);
        } catch (Exception $e) {
            $this->output->set_status_header(500);
            echo json_encode([
                'success' => false,
                'message' => 'Database error. Database belum disetup. Jalankan migration terlebih dahulu.',
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * API Logout Endpoint
     * POST /api/v1/auth/logout
     */
    public function logout()
    {
        if (!$this->session->userdata('logged_in')) {
            $this->output->set_status_header(401);
            echo json_encode([
                'success' => false,
                'message' => 'Anda belum login'
            ]);
            return;
        }

        $user_id = $this->session->userdata('user_id');

        // Log audit
        $this->load->model('Audit_log_model');
        $this->Audit_log_model->log_activity(
            $user_id,
            'LOGOUT',
            'TBL_USER',
            'SELECT',
            null,
            null,
            $this->input->ip_address(),
            $this->input->user_agent()
        );

        // Destroy session
        $this->session->sess_destroy();

        $this->output->set_status_header(200);
        echo json_encode([
            'success' => true,
            'message' => 'Logout berhasil'
        ]);
    }

    /**
     * API Register Endpoint
     * POST /api/v1/auth/register
     * 
     * Request Body (JSON):
     * {
     *   "username": "newuser",
     *   "email": "user@example.com",
     *   "password": "Password123!",
     *   "ws_id": 1
     * }
     */
    public function register()
    {
        if ($this->input->server('REQUEST_METHOD') != 'POST') {
            $this->output->set_status_header(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            return;
        }

        // Check if user is logged in and is admin
        if (!$this->session->userdata('logged_in')) {
            $this->output->set_status_header(403);
            echo json_encode([
                'success' => false,
                'message' => 'Hanya admin yang bisa membuat user baru'
            ]);
            return;
        }

        $role_id = $this->session->userdata('role_id');
        if ($role_id != 1) { // 1 = Admin
            $this->output->set_status_header(403);
            echo json_encode([
                'success' => false,
                'message' => 'Hanya admin yang bisa membuat user baru'
            ]);
            return;
        }

        // Get input
        $input = json_decode(file_get_contents("php://input"), true);

        // Validate
        if (empty($input['username']) || empty($input['password']) || empty($input['email'])) {
            $this->output->set_status_header(400);
            echo json_encode([
                'success' => false,
                'message' => 'Username, email, dan password wajib diisi'
            ]);
            return;
        }

        // Check if username exists
        $existing = $this->User_model->get_by_username($input['username']);
        if ($existing) {
            $this->output->set_status_header(400);
            echo json_encode([
                'success' => false,
                'message' => 'Username sudah terdaftar'
            ]);
            return;
        }

        // Create user
        $user_data = [
            'username' => $input['username'],
            'email' => $input['email'],
            'password' => password_hash($input['password'], PASSWORD_BCRYPT),
            'role_id' => $input['role_id'] ?? 4,
            'ws_id' => $input['ws_id'] ?? 1,
            'created_date' => date('Y-m-d H:i:s'),
            'created_by' => $this->session->userdata('user_id')
        ];

        $user_id = $this->User_model->insert($user_data);

        if ($user_id) {
            $this->output->set_status_header(201);
            echo json_encode([
                'success' => true,
                'message' => 'User berhasil dibuat',
                'data' => ['user_id' => $user_id]
            ]);
        } else {
            $this->output->set_status_header(500);
            echo json_encode([
                'success' => false,
                'message' => 'Gagal membuat user'
            ]);
        }
    }

    /**
     * Generate JWT Token (basic implementation)
     */
    private function _generate_token($user)
    {
        $header = [
            'alg' => 'HS256',
            'typ' => 'JWT'
        ];

        $payload = [
            'user_id' => $user['user_id'],
            'username' => $user['username'],
            'role_id' => $user['role_id'],
            'iat' => time(),
            'exp' => time() + (7 * 24 * 60 * 60) // 7 days
        ];

        $secret = 'your-secret-key-change-in-production';

        $header_encoded = base64_encode(json_encode($header));
        $payload_encoded = base64_encode(json_encode($payload));
        $signature = hash_hmac('sha256', "$header_encoded.$payload_encoded", $secret, true);
        $signature_encoded = base64_encode($signature);

        return "$header_encoded.$payload_encoded.$signature_encoded";
    }
}
