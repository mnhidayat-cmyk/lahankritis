<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->library('session');
        header('Content-Type: application/json; charset=utf-8');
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
     * 
     * Response Error (401/400):
     * {
     *   "success": false,
     *   "message": "Username atau password salah"
     * }
     */
    public function login()
    {
        // Hanya allow POST request
        if ($this->input->server('REQUEST_METHOD') != 'POST') {
            $this->output->set_status_header(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            return;
        }

        // Get JSON input
        $input = json_decode(file_get_contents("php://input"), true);

        // Validation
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

        // Check user by username or email
        $user = $this->User_model->get_by_username($username_or_email);

        // If not found by username, try to find by email
        if (!$user) {
            $user = $this->User_model->get_by_email($username_or_email);
            $this->output->set_status_header(401);
            echo json_encode([
                'success' => false,
                'message' => 'Username atau password salah'
            ]);
            return;
        }

        // Verify password (assuming bcrypt)
        if (!password_verify($password, $user['password'])) {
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
            'role_id' => $user['role_id'],
            'logged_in' => true
        ];
        $this->session->set_userdata($session_data);

        // Log audit
        $this->load->model('Audit_log_model');
        $this->Audit_log_model->log_activity(
            $user['user_id'],
            'LOGIN',
            'tbl_user',
            'SELECT',
            null,
            null,
            $this->input->ip_address(),
            $this->input->user_agent()
        );

        // Generate JWT token (optional, if using JWT)
        $token = $this->_generate_token($user);

        // Return success response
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
            'tbl_user',
            'SELECT',
            null,
            null,
            $this->input->ip_address(),
            $this->input->user_agent()
        );

        // Destroy session
        $this->session->sess_destroy();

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
     *   "nama": "John Doe",
     *   "email": "john@example.com",
     *   "username": "johndoe",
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

        // Check if already logged in and is admin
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
            'role_id' => $input['role_id'] ?? 4, // Default to viewer
            'ws_id' => $input['ws_id'] ?? 1,
            'created_date' => date('Y-m-d H:i:s'),
            'created_by' => $this->session->userdata('user_id')
        ];

        $user_id = $this->User_model->insert($user_data);

        if ($user_id) {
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
     * Generate JWT Token (simple implementation)
     * In production, use proper JWT library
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

        $secret = 'your-secret-key-change-this';

        $header_encoded = base64_encode(json_encode($header));
        $payload_encoded = base64_encode(json_encode($payload));
        $signature = hash_hmac('sha256', "$header_encoded.$payload_encoded", $secret, true);
        $signature_encoded = base64_encode($signature);

        return "$header_encoded.$payload_encoded.$signature_encoded";
    }
}
