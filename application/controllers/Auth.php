<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Auth Controller
 * Mengelola login, logout, registrasi, dan password reset
 */
class Auth extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->library('Auth_lib');
        $this->load->library('form_validation');
    }

    /**
     * Login form
     */
    public function login()
    {
        // Redirect jika sudah login
        if ($this->session->has_userdata('user_id')) {
            redirect('map');
        }

        if ($this->input->method() === 'post') {
            $this->form_validation->set_rules('username', 'Username', 'required|trim');
            $this->form_validation->set_rules('password', 'Password', 'required');
            $this->form_validation->set_error_delimiters('<small class="text-danger">', '</small>');

            if ($this->form_validation->run() === FALSE) {
                $this->load->view('auth/login');
            } else {
                $username = $this->input->post('username', TRUE);
                $password = $this->input->post('password');

                $user = $this->auth_lib->verify_credentials($username, $password);

                if ($user) {
                    // Setup session data
                    $session_data = [
                        'user_id' => $user['user_id'],
                        'username' => $user['username'],
                        'nama_lengkap' => $user['nama_lengkap'],
                        'email' => $user['email'],
                        'role_id' => $user['role_id'],
                        'ws_id' => $user['ws_id'],
                        'is_logged_in' => TRUE
                    ];

                    $this->session->set_userdata($session_data);
                    $this->User_model->update_last_login($user['user_id']);

                    // Log aktivitas
                    $this->load->model('Audit_log_model');
                    $this->Audit_log_model->log_activity([
                        'aktivitas' => 'LOGIN',
                        'modul' => 'AUTH',
                        'status_aksi' => 'SUCCESS'
                    ]);

                    $this->session->set_flashdata('success', 'Selamat datang ' . $user['nama_lengkap'] . '!');
                    redirect('map');
                } else {
                    $this->load->model('Audit_log_model');
                    $this->Audit_log_model->log_activity([
                        'aktivitas' => 'LOGIN_FAILED',
                        'modul' => 'AUTH',
                        'status_aksi' => 'FAILED',
                        'catatan' => 'Username/password tidak valid'
                    ]);

                    $this->session->set_flashdata('error', 'Username atau password salah!');
                    redirect('auth/login');
                }
            }
        } else {
            $this->load->view('auth/login');
        }
    }

    /**
     * Logout
     */
    public function logout()
    {
        // Log aktivitas
        $this->load->model('Audit_log_model');
        $this->Audit_log_model->log_activity([
            'aktivitas' => 'LOGOUT',
            'modul' => 'AUTH',
            'status_aksi' => 'SUCCESS'
        ]);

        $this->session->sess_destroy();
        $this->session->set_flashdata('success', 'Anda telah logout.');
        redirect('auth/login');
    }

    /**
     * Register user (Admin only)
     */
    public function register()
    {
        // Check permission
        if (!$this->session->has_userdata('user_id') || !$this->auth_lib->is_admin()) {
            redirect('auth/login');
        }

        if ($this->input->method() === 'post') {
            $this->form_validation->set_rules('username', 'Username', 'required|trim|min_length[5]|max_length[50]|is_unique[tbl_user.username]');
            $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email|is_unique[tbl_user.email]');
            $this->form_validation->set_rules('nama_lengkap', 'Nama Lengkap', 'required|trim|min_length[5]');
            $this->form_validation->set_rules('password', 'Password', 'required|trim|min_length[8]|matches[password_confirm]');
            $this->form_validation->set_rules('password_confirm', 'Konfirmasi Password', 'required|trim|matches[password]');
            $this->form_validation->set_rules('role_id', 'Role', 'required|numeric');
            $this->form_validation->set_rules('ws_id', 'Wilayah Sungai', 'numeric');
            $this->form_validation->set_error_delimiters('<small class="text-danger">', '</small>');

            if ($this->form_validation->run() === FALSE) {
                $this->load->view('auth/register');
            } else {
                $data = [
                    'username' => $this->input->post('username', TRUE),
                    'email' => $this->input->post('email', TRUE),
                    'nama_lengkap' => $this->input->post('nama_lengkap', TRUE),
                    'password' => $this->auth_lib->hash_password($this->input->post('password')),
                    'role_id' => $this->input->post('role_id'),
                    'ws_id' => $this->input->post('ws_id'),
                    'is_active' => 1
                ];

                if ($this->User_model->register($data)) {
                    $this->load->model('Audit_log_model');
                    $this->Audit_log_model->log_activity([
                        'aktivitas' => 'REGISTER_USER',
                        'modul' => 'AUTH',
                        'catatan' => 'User ' . $data['username'] . ' terdaftar',
                        'status_aksi' => 'SUCCESS'
                    ]);

                    $this->session->set_flashdata('success', 'User berhasil didaftarkan!');
                    redirect('auth/register');
                } else {
                    $this->session->set_flashdata('error', 'Gagal mendaftarkan user!');
                }
            }
        } else {
            // Persiapkan data untuk view
            $data = [];
            $this->load->model('Wilayah_sungai_model');
            $data['watersheds'] = $this->Wilayah_sungai_model->get_dropdown();

            $this->load->view('auth/register', $data);
        }
    }

    /**
     * Forgot password
     */
    public function forgot_password()
    {
        if ($this->session->has_userdata('user_id')) {
            redirect('map');
        }

        if ($this->input->method() === 'post') {
            $email = $this->input->post('email', TRUE);

            if (empty($email)) {
                $this->session->set_flashdata('error', 'Email tidak boleh kosong!');
                redirect('auth/forgot_password');
            }

            $user = $this->User_model->get_by_email($email);

            if (!$user) {
                // Jangan beri tahu bahwa email tidak terdaftar untuk keamanan
                $this->session->set_flashdata('info', 'Jika email terdaftar, instruksi reset password akan dikirim.');
                redirect('auth/forgot_password');
            }

            // Generate reset token
            $token = $this->auth_lib->generate_reset_token();
            $expires = date('Y-m-d H:i:s', time() + (3600 * 24)); // 24 jam

            $this->User_model->set_reset_token($user['user_id'], $token, $expires);

            // Kirim email (perlu implementasi email service)
            $reset_url = base_url('auth/reset_password/' . $token);
            $email_message = "Klik link ini untuk reset password Anda: " . $reset_url . "\n\nLink berlaku 24 jam.";

            // TODO: Implementasi email sending
            // $this->email->send();

            $this->load->model('Audit_log_model');
            $this->Audit_log_model->log_activity([
                'aktivitas' => 'FORGOT_PASSWORD',
                'modul' => 'AUTH',
                'status_aksi' => 'SUCCESS',
                'catatan' => 'Reset token digenerate untuk ' . $email
            ]);

            $this->session->set_flashdata('info', 'Jika email terdaftar, instruksi reset password akan dikirim.');
            redirect('auth/forgot_password');
        } else {
            $this->load->view('auth/forgot_password');
        }
    }

    /**
     * Reset password dengan token
     */
    public function reset_password($token = null)
    {
        if ($this->session->has_userdata('user_id')) {
            redirect('map');
        }

        if (empty($token)) {
            $this->session->set_flashdata('error', 'Token tidak valid!');
            redirect('auth/forgot_password');
        }

        $user = $this->User_model->verify_reset_token($token);

        if (!$user) {
            $this->session->set_flashdata('error', 'Token tidak valid atau sudah expired!');
            redirect('auth/forgot_password');
        }

        if ($this->input->method() === 'post') {
            $this->form_validation->set_rules('password', 'Password', 'required|min_length[8]|matches[password_confirm]');
            $this->form_validation->set_rules('password_confirm', 'Konfirmasi Password', 'required|matches[password]');
            $this->form_validation->set_error_delimiters('<small class="text-danger">', '</small>');

            if ($this->form_validation->run() === FALSE) {
                $this->load->view('auth/reset_password', ['token' => $token]);
            } else {
                $password_hash = $this->auth_lib->hash_password($this->input->post('password'));

                if ($this->User_model->update_password($user['user_id'], $password_hash)) {
                    $this->load->model('Audit_log_model');
                    $this->Audit_log_model->log_activity([
                        'aktivitas' => 'RESET_PASSWORD',
                        'modul' => 'AUTH',
                        'status_aksi' => 'SUCCESS',
                        'catatan' => 'Password reset untuk user ' . $user['username']
                    ]);

                    $this->session->set_flashdata('success', 'Password berhasil direset! Silakan login dengan password baru Anda.');
                    redirect('auth/login');
                } else {
                    $this->session->set_flashdata('error', 'Gagal mereset password!');
                }
            }
        } else {
            $this->load->view('auth/reset_password', ['token' => $token]);
        }
    }
}
