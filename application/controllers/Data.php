<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Data Controller
 * Mengelola CRUD operasi data lahan kritis
 */
class Data extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();

        // Check login
        if (!$this->session->has_userdata('user_id')) {
            redirect('auth/login');
        }

        $this->load->model('Lahan_kritis_model');
        $this->load->model('Wilayah_sungai_model');
        $this->load->model('User_model');
        $this->load->library('Auth_lib');
        $this->load->library('form_validation');
        $this->load->library('Spatial_lib');
    }

    /**
     * List all lahan kritis data
     */
    public function index()
    {
        // Check permission
        if (!$this->auth_lib->is_data_entry() && !$this->auth_lib->is_manager() && !$this->auth_lib->is_admin()) {
            $this->session->set_flashdata('error', 'Anda tidak memiliki izin mengakses halaman ini!');
            redirect('map');
        }

        $user_data = $this->session->userdata();
        $user = (object) [
            'user_id' => $user_data['user_id'] ?? null,
            'username' => $user_data['username'] ?? '',
            'email' => $user_data['email'] ?? '',
            'full_name' => $user_data['full_name'] ?? $user_data['username'] ?? 'User',
            'role_id' => $user_data['role_id'] ?? null
        ];

        $data = [];
        $data['title'] = 'Data Lahan Kritis';
        $data['user'] = $user;
        $data['content'] = 'data/list';
        $data['page_title'] = 'Data Lahan Kritis';

        // Get filters from request
        $filters = [
            'ws_id' => $this->input->get('ws_id', TRUE),
            'kategori_id' => $this->input->get('kategori_id', TRUE),
            'verified' => $this->input->get('verified', TRUE)
        ];

        // For non-admin/manager users, only show their own ws
        if (!$this->auth_lib->is_admin()) {
            $filters['ws_id'] = $this->session->userdata('ws_id');
        }

        $lahan_list = $this->Lahan_kritis_model->get_all($filters);

        // Paginate results (simple pagination)
        $page = (int) $this->input->get('page', TRUE) ?: 1;
        $per_page = 20;
        $offset = ($page - 1) * $per_page;

        $data['lahan_list'] = array_slice($lahan_list, $offset, $per_page);
        $data['total_records'] = count($lahan_list);
        $data['total_pages'] = ceil($data['total_records'] / $per_page);
        $data['current_page'] = $page;
        $data['filters'] = $filters;
        $data['watersheds'] = $this->Wilayah_sungai_model->get_all();

        $this->load->view('templates/main', $data);
    }

    /**
     * Create new lahan kritis
     */
    public function create()
    {
        // Check permission
        if (!$this->auth_lib->is_data_entry() && !$this->auth_lib->is_manager() && !$this->auth_lib->is_admin()) {
            http_response_code(403);
            echo json_encode(['error' => 'Forbidden']);
            return;
        }

        if ($this->input->method() === 'post') {
            $this->form_validation->set_rules('nama_lahan_kritis', 'Nama Lahan', 'required|trim|max_length[255]');
            $this->form_validation->set_rules('ws_id', 'Wilayah Sungai', 'required|numeric');
            $this->form_validation->set_rules('kategori_id', 'Kategori Kritis', 'required|numeric');
            $this->form_validation->set_rules('jenis_vegetasi_id', 'Jenis Vegetasi', 'numeric');
            $this->form_validation->set_rules('luas_hektar', 'Luas (Ha)', 'numeric|greater_than[0]');
            $this->form_validation->set_rules('tahun_survei', 'Tahun Survei', 'numeric|greater_than[1990]');
            $this->form_validation->set_rules('geometry_wkt', 'Geometri', 'required');

            if ($this->form_validation->run() === FALSE) {
                // Return validation errors
                header('Content-Type: application/json');
                echo json_encode(['error' => validation_errors()]);
                return;
            }

            // Prepare data
            $insert_data = [
                'nama_lahan_kritis' => $this->input->post('nama_lahan_kritis', TRUE),
                'ws_id' => $this->input->post('ws_id', TRUE),
                'kategori_id' => $this->input->post('kategori_id', TRUE),
                'jenis_vegetasi_id' => $this->input->post('jenis_vegetasi_id', TRUE) ?: NULL,
                'luas_hektar' => $this->input->post('luas_hektar', TRUE) ?: 0,
                'tahun_survei' => $this->input->post('tahun_survei', TRUE) ?: date('Y'),
                'geometry_wkt' => $this->input->post('geometry_wkt', TRUE),
                'created_by' => $this->session->userdata('user_id'),
                'created_date' => date('Y-m-d H:i:s'),
                'is_verified' => 0
            ];

            // Convert WKT to SDO_GEOMETRY
            if ($insert_data['geometry_wkt']) {
                $insert_data['geometry'] = $insert_data['geometry_wkt']; // Will be handled by model
            }

            if ($this->Lahan_kritis_model->insert($insert_data)) {
                // Log activity
                $this->load->model('Audit_log_model');
                $this->Audit_log_model->log_activity([
                    'aktivitas' => 'CREATE_LAHAN_KRITIS',
                    'modul' => 'DATA',
                    'catatan' => 'Create lahan kritis: ' . $insert_data['nama_lahan_kritis'],
                    'status_aksi' => 'SUCCESS'
                ]);

                header('Content-Type: application/json');
                echo json_encode(['success' => true, 'message' => 'Data berhasil disimpan!']);
            } else {
                header('Content-Type: application/json');
                echo json_encode(['error' => 'Gagal menyimpan data!']);
            }
        } else {
            // Show create form
            $user_data = $this->session->userdata();
            $user = (object) [
                'user_id' => $user_data['user_id'] ?? null,
                'username' => $user_data['username'] ?? '',
                'email' => $user_data['email'] ?? '',
                'full_name' => $user_data['full_name'] ?? $user_data['username'] ?? 'User',
                'role_id' => $user_data['role_id'] ?? null
            ];

            $data = [];
            $data['title'] = 'Tambah Lahan Kritis';
            $data['user'] = $user;
            $data['content'] = 'data/form';
            $data['page_title'] = 'Tambah Lahan Kritis';
            $data['watersheds'] = $this->Wilayah_sungai_model->get_all();

            $this->load->view('templates/main', $data);
        }
    }

    /**
     * Edit lahan kritis
     */
    public function edit($id)
    {
        // Check permission
        if (!$this->auth_lib->is_data_entry() && !$this->auth_lib->is_manager() && !$this->auth_lib->is_admin()) {
            redirect('map');
        }

        $lahan = $this->Lahan_kritis_model->get_by_id($id);

        if (!$lahan) {
            $this->session->set_flashdata('error', 'Data tidak ditemukan!');
            redirect('data');
        }

        // Check ownership
        if (!$this->auth_lib->is_admin() && $lahan['created_by'] != $this->session->userdata('user_id')) {
            $this->session->set_flashdata('error', 'Anda hanya bisa mengedit data Anda sendiri!');
            redirect('data');
        }

        if ($this->input->method() === 'post') {
            $this->form_validation->set_rules('nama_lahan_kritis', 'Nama Lahan', 'required|trim|max_length[255]');
            $this->form_validation->set_rules('kategori_id', 'Kategori Kritis', 'required|numeric');
            $this->form_validation->set_rules('jenis_vegetasi_id', 'Jenis Vegetasi', 'numeric');
            $this->form_validation->set_rules('luas_hektar', 'Luas (Ha)', 'numeric|greater_than[0]');
            $this->form_validation->set_rules('tahun_survei', 'Tahun Survei', 'numeric|greater_than[1990]');
            $this->form_validation->set_rules('geometry_wkt', 'Geometri', 'required');

            if ($this->form_validation->run() === FALSE) {
                header('Content-Type: application/json');
                echo json_encode(['error' => validation_errors()]);
                return;
            }

            $update_data = [
                'nama_lahan_kritis' => $this->input->post('nama_lahan_kritis', TRUE),
                'kategori_id' => $this->input->post('kategori_id', TRUE),
                'jenis_vegetasi_id' => $this->input->post('jenis_vegetasi_id', TRUE) ?: NULL,
                'luas_hektar' => $this->input->post('luas_hektar', TRUE) ?: 0,
                'tahun_survei' => $this->input->post('tahun_survei', TRUE),
                'geometry_wkt' => $this->input->post('geometry_wkt', TRUE),
                'modified_date' => date('Y-m-d H:i:s'),
                'modified_by' => $this->session->userdata('user_id')
            ];

            if ($this->Lahan_kritis_model->update($id, $update_data)) {
                $this->load->model('Audit_log_model');
                $this->Audit_log_model->log_activity([
                    'aktivitas' => 'UPDATE_LAHAN_KRITIS',
                    'modul' => 'DATA',
                    'catatan' => 'Update lahan kritis ID: ' . $id,
                    'status_aksi' => 'SUCCESS'
                ]);

                $this->session->set_flashdata('success', 'Data berhasil diupdate!');
                redirect('data');
            } else {
                $this->session->set_flashdata('error', 'Gagal mengupdate data!');
            }
        }

        $user_data = $this->session->userdata();
        $user = (object) [
            'user_id' => $user_data['user_id'] ?? null,
            'username' => $user_data['username'] ?? '',
            'email' => $user_data['email'] ?? '',
            'full_name' => $user_data['full_name'] ?? $user_data['username'] ?? 'User',
            'role_id' => $user_data['role_id'] ?? null
        ];

        $data = [];
        $data['title'] = 'Edit Lahan Kritis';
        $data['user'] = $user;
        $data['content'] = 'data/form';
        $data['page_title'] = 'Edit Lahan Kritis';
        $data['lahan'] = $lahan;
        $data['watersheds'] = $this->Wilayah_sungai_model->get_all();

        $this->load->view('templates/main', $data);
    }

    /**
     * Delete lahan kritis
     */
    public function delete($id)
    {
        // Check permission
        if (!$this->auth_lib->is_manager() && !$this->auth_lib->is_admin()) {
            http_response_code(403);
            echo json_encode(['error' => 'Forbidden']);
            return;
        }

        $lahan = $this->Lahan_kritis_model->get_by_id($id);

        if (!$lahan) {
            http_response_code(404);
            echo json_encode(['error' => 'Data not found']);
            return;
        }

        if ($this->Lahan_kritis_model->delete($id)) {
            $this->load->model('Audit_log_model');
            $this->Audit_log_model->log_activity([
                'aktivitas' => 'DELETE_LAHAN_KRITIS',
                'modul' => 'DATA',
                'catatan' => 'Delete lahan kritis: ' . $lahan['nama_lahan_kritis'],
                'status_aksi' => 'SUCCESS'
            ]);

            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'message' => 'Data berhasil dihapus!']);
        } else {
            header('Content-Type: application/json');
            echo json_encode(['error' => 'Gagal menghapus data!']);
        }
    }

    /**
     * Verify unverified lahan kritis data
     */
    public function verify($id)
    {
        // Check permission - Only manager and admin can verify
        if (!$this->auth_lib->is_manager() && !$this->auth_lib->is_admin()) {
            http_response_code(403);
            echo json_encode(['error' => 'Forbidden']);
            return;
        }

        $lahan = $this->Lahan_kritis_model->get_by_id($id);

        if (!$lahan) {
            http_response_code(404);
            echo json_encode(['error' => 'Data not found']);
            return;
        }

        if ($this->Lahan_kritis_model->verify($id, $this->session->userdata('user_id'))) {
            $this->load->model('Audit_log_model');
            $this->Audit_log_model->log_activity([
                'aktivitas' => 'VERIFY_LAHAN_KRITIS',
                'modul' => 'DATA',
                'catatan' => 'Verify lahan kritis: ' . $lahan['nama_lahan_kritis'],
                'status_aksi' => 'SUCCESS'
            ]);

            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'message' => 'Data berhasil diverifikasi!']);
        } else {
            header('Content-Type: application/json');
            echo json_encode(['error' => 'Gagal memverifikasi data!']);
        }
    }

    /**
     * Get unverified data list
     */
    public function unverified()
    {
        // Check permission
        if (!$this->auth_lib->is_manager() && !$this->auth_lib->is_admin()) {
            redirect('map');
        }

        $user_data = $this->session->userdata();
        $user = (object) [
            'user_id' => $user_data['user_id'] ?? null,
            'username' => $user_data['username'] ?? '',
            'email' => $user_data['email'] ?? '',
            'full_name' => $user_data['full_name'] ?? $user_data['username'] ?? 'User',
            'role_id' => $user_data['role_id'] ?? null
        ];

        $data = [];
        $data['title'] = 'Data Belum Diverifikasi';
        $data['user'] = $user;
        $data['content'] = 'data/unverified';
        $data['page_title'] = 'Data Belum Diverifikasi';
        $data['lahan_list'] = $this->Lahan_kritis_model->get_unverified();
        $data['total_records'] = count($data['lahan_list']);

        $this->load->view('templates/main', $data);
    }
}
