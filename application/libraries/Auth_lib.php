<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Auth_lib
 * Library untuk Authentication dan JWT Token Management
 */
class Auth_lib
{

    private $CI;
    private $jwt_secret = 'YOUR_JWT_SECRET_KEY_HERE';
    private $token_expiry = 86400 * 7; // 7 days in seconds

    public function __construct()
    {
        $this->CI = &get_instance();
        $this->jwt_secret = $this->CI->config->item('jwt_secret_key') ?: $this->jwt_secret;
        $this->token_expiry = $this->CI->config->item('jwt_expiry') ?: $this->token_expiry;
    }

    /**
     * Encode JWT Token
     */
    public function encode_token($payload)
    {
        // Add expiry time
        $payload['exp'] = time() + $this->token_expiry;
        $payload['iat'] = time();

        // Encode
        $header = ['alg' => 'HS256', 'typ' => 'JWT'];
        $header_encoded = $this->base64_url_encode(json_encode($header));
        $payload_encoded = $this->base64_url_encode(json_encode($payload));

        $signature = hash_hmac(
            'sha256',
            $header_encoded . '.' . $payload_encoded,
            $this->jwt_secret,
            true
        );
        $signature_encoded = $this->base64_url_encode($signature);

        return $header_encoded . '.' . $payload_encoded . '.' . $signature_encoded;
    }

    /**
     * Decode and Verify JWT Token
     */
    public function decode_token($token)
    {
        try {
            $parts = explode('.', $token);

            if (count($parts) !== 3) {
                return FALSE;
            }

            list($header_encoded, $payload_encoded, $signature_encoded) = $parts;

            // Verify signature
            $signature = hash_hmac(
                'sha256',
                $header_encoded . '.' . $payload_encoded,
                $this->jwt_secret,
                true
            );

            if (!hash_equals($this->base64_url_encode($signature), $signature_encoded)) {
                return FALSE;
            }

            // Decode payload
            $payload = json_decode($this->base64_url_decode($payload_encoded), TRUE);

            // Check expiry
            if (isset($payload['exp']) && $payload['exp'] < time()) {
                return FALSE;
            }

            return $payload;
        } catch (Exception $e) {
            return FALSE;
        }
    }

    /**
     * Verify user credentials (supports both username and email)
     */
    public function verify_credentials($username_or_email, $password)
    {
        $this->CI->load->model('User_model');

        // Try to get user by username first
        $user = $this->CI->User_model->get_by_username($username_or_email);

        // If not found by username, try to find by email
        if (!$user) {
            $user = $this->CI->User_model->get_by_email($username_or_email);
        }

        if (!$user || $user['is_active'] != 1) {
            return FALSE;
        }

        // Verify password
        if (!password_verify($password, $user['password'])) {
            return FALSE;
        }

        return $user;
    }

    /**
     * Hash password
     */
    public function hash_password($password)
    {
        return password_hash($password, PASSWORD_BCRYPT, ['cost' => 10]);
    }

    /**
     * Check user permission
     */
    public function check_permission($user_id, $required_role_id = NULL)
    {
        $user_session = $this->CI->session->userdata('user_data');

        if (!$user_session) {
            return FALSE;
        }

        if ($required_role_id !== NULL && $user_session['role_id'] != $required_role_id) {
            return FALSE;
        }

        return TRUE;
    }

    /**
     * Check if user is admin
     */
    public function is_admin()
    {
        $user = $this->CI->session->userdata('user_data');
        return isset($user['role_id']) && $user['role_id'] == 1;
    }

    /**
     * Check if user is manager
     */
    public function is_manager()
    {
        $user = $this->CI->session->userdata('user_data');
        return isset($user['role_id']) && $user['role_id'] == 2;
    }

    /**
     * Check if user is data entry
     */
    public function is_data_entry()
    {
        $user = $this->CI->session->userdata('user_data');
        return isset($user['role_id']) && $user['role_id'] == 3;
    }

    /**
     * Generate password reset token
     */
    public function generate_reset_token()
    {
        return bin2hex(random_bytes(32));
    }

    /**
     * Base64 URL encode
     */
    private function base64_url_encode($data)
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    /**
     * Base64 URL decode
     */
    private function base64_url_decode($data)
    {
        return base64_decode(strtr($data, '-_', '+/') . str_repeat('=', 4 - strlen($data) % 4));
    }
}
