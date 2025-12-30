<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Upload Controller
 * Mengelola upload dan import file GeoJSON
 */
class Upload extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();

        // Check login
        if (!$this->session->has_userdata('user_id')) {
            redirect('auth/login');
        }

        $this->load->model('Upload_geojson_model');
        $this->load->model('Lahan_kritis_model');
        $this->load->model('Wilayah_sungai_model');
        $this->load->library('Auth_lib');
        $this->load->library('Geojson_lib');
        $this->load->library('Spatial_lib');
    }

    /**
     * Upload form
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
        $data['title'] = 'Upload File GeoJSON';
        $data['user'] = $user;
        $data['content'] = 'upload/index';
        $data['page_title'] = 'Upload File GeoJSON';
        $data['watersheds'] = $this->Wilayah_sungai_model->get_all();
        $data['upload_history'] = $this->Upload_geojson_model->get_by_user($this->session->userdata('user_id'));

        $this->load->view('templates/main', $data);
    }

    /**
     * Process GeoJSON file upload
     */
    public function process()
    {
        // Only allow AJAX
        if (!$this->input->is_ajax_request()) {
            http_response_code(403);
            return;
        }

        // Check permission
        if (!$this->auth_lib->is_data_entry() && !$this->auth_lib->is_manager() && !$this->auth_lib->is_admin()) {
            http_response_code(403);
            echo json_encode(['error' => 'Unauthorized']);
            return;
        }

        // Validate file upload
        $ws_id = $this->input->post('ws_id', TRUE);

        if (empty($ws_id)) {
            http_response_code(400);
            echo json_encode(['error' => 'Wilayah Sungai harus dipilih']);
            return;
        }

        // Check if file exists
        if (!isset($_FILES['geojson_file']) || $_FILES['geojson_file']['error'] !== UPLOAD_ERR_OK) {
            http_response_code(400);
            echo json_encode(['error' => 'File upload gagal']);
            return;
        }

        $file = $_FILES['geojson_file'];

        // Validate file type
        $allowed_types = ['application/json', 'application/geo+json', 'text/plain'];
        if (!in_array($file['type'], $allowed_types)) {
            http_response_code(400);
            echo json_encode(['error' => 'Tipe file harus JSON/GeoJSON']);
            return;
        }

        // Validate file size (max 10MB)
        $max_size = 10 * 1024 * 1024;
        if ($file['size'] > $max_size) {
            http_response_code(400);
            echo json_encode(['error' => 'Ukuran file terlalu besar (max 10MB)']);
            return;
        }

        // Read file content
        $geojson_content = file_get_contents($file['tmp_name']);

        // Parse GeoJSON
        try {
            $geojson = $this->geojson_lib->parse($geojson_content);

            if (!$this->geojson_lib->validate($geojson)) {
                throw new Exception('Format GeoJSON tidak valid');
            }
        } catch (Exception $e) {
            http_response_code(400);
            echo json_encode(['error' => 'Error parsing GeoJSON: ' . $e->getMessage()]);
            return;
        }

        // Create upload record
        $upload_record = [
            'user_id' => $this->session->userdata('user_id'),
            'ws_id' => $ws_id,
            'filename' => $file['name'],
            'file_size' => $file['size'],
            'total_features' => count($this->geojson_lib->get_features($geojson)),
            'imported_features' => 0,
            'status' => 'PROCESSING',
            'created_date' => date('Y-m-d H:i:s')
        ];

        $upload_id = $this->Upload_geojson_model->insert($upload_record);

        if (!$upload_id) {
            http_response_code(500);
            echo json_encode(['error' => 'Gagal membuat record upload']);
            return;
        }

        // Process features
        $features = $this->geojson_lib->get_features($geojson);
        $imported_count = 0;
        $error_messages = [];

        foreach ($features as $feature) {
            try {
                // Extract properties
                $properties = $feature['properties'] ?? [];
                $geometry = $feature['geometry'] ?? null;

                if (!$geometry) {
                    $error_messages[] = 'Feature tanpa geometry';
                    continue;
                }

                // Convert geometry to WKT
                $wkt = $this->geojson_lib->to_wkt($geometry);

                // Calculate area
                $area_m2 = $this->geojson_lib->calculate_area($geometry);
                $luas_hektar = $area_m2 / 10000;

                // Get centroid
                $centroid = $this->geojson_lib->get_centroid($geometry);

                // Determine category from DN property if available
                $kategori_id = 1; // Default: Sangat Kritis
                if (isset($properties['DN'])) {
                    $dn = intval($properties['DN']);
                    // Map DN value to kategori_id
                    if ($dn <= 50) {
                        $kategori_id = 1; // Sangat Kritis
                    } elseif ($dn <= 100) {
                        $kategori_id = 2; // Kritis
                    } elseif ($dn <= 150) {
                        $kategori_id = 3; // Agak Kritis
                    } else {
                        $kategori_id = 4; // Potensial Kritis
                    }
                }

                // Prepare insert data
                $insert_data = [
                    'ws_id' => $ws_id,
                    'nama_lahan_kritis' => $properties['nama'] ?? 'Lahan Kritis ' . $imported_count,
                    'kategori_id' => $kategori_id,
                    'jenis_vegetasi_id' => null,
                    'geometry_wkt' => $wkt,
                    'luas_hektar' => $luas_hektar,
                    'tahun_survei' => date('Y'),
                    'created_by' => $this->session->userdata('user_id'),
                    'created_date' => date('Y-m-d H:i:s'),
                    'is_verified' => 0,
                    'data_source' => 'GEOJSON_IMPORT'
                ];

                if ($this->Lahan_kritis_model->insert($insert_data)) {
                    $imported_count++;
                }
            } catch (Exception $e) {
                $error_messages[] = 'Error processing feature: ' . $e->getMessage();
            }
        }

        // Update upload record
        $update_data = [
            'imported_features' => $imported_count,
            'status' => $imported_count > 0 ? 'SUCCESS' : 'FAILED',
            'error_message' => !empty($error_messages) ? json_encode($error_messages) : null,
            'completed_date' => date('Y-m-d H:i:s')
        ];

        $this->Upload_geojson_model->update($upload_id, $update_data);

        // Log activity
        $this->load->model('Audit_log_model');
        $this->Audit_log_model->log_activity([
            'aktivitas' => 'UPLOAD_GEOJSON',
            'modul' => 'UPLOAD',
            'catatan' => 'Upload GeoJSON: ' . $file['name'] . ' (' . $imported_count . ' features)',
            'status_aksi' => $imported_count > 0 ? 'SUCCESS' : 'FAILED'
        ]);

        // Return response
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'upload_id' => $upload_id,
            'total_features' => count($features),
            'imported_count' => $imported_count,
            'errors' => $error_messages
        ]);
    }

    /**
     * Get upload status
     */
    public function status($upload_id)
    {
        if (!$this->input->is_ajax_request()) {
            http_response_code(403);
            return;
        }

        $upload = $this->Upload_geojson_model->get_by_id($upload_id);

        if (!$upload) {
            http_response_code(404);
            echo json_encode(['error' => 'Upload record not found']);
            return;
        }

        // Check ownership
        if ($upload['user_id'] != $this->session->userdata('user_id') && !$this->auth_lib->is_admin()) {
            http_response_code(403);
            echo json_encode(['error' => 'Forbidden']);
            return;
        }

        header('Content-Type: application/json');
        echo json_encode($upload);
    }

    /**
     * Get upload history
     */
    public function history()
    {
        if (!$this->input->is_ajax_request()) {
            http_response_code(403);
            return;
        }

        $user_id = $this->session->userdata('user_id');
        $history = $this->Upload_geojson_model->get_by_user($user_id);

        header('Content-Type: application/json');
        echo json_encode($history);
    }

    /**
     * Retry failed upload
     */
    public function retry($upload_id)
    {
        if (!$this->input->is_ajax_request()) {
            http_response_code(403);
            return;
        }

        $upload = $this->Upload_geojson_model->get_by_id($upload_id);

        if (!$upload) {
            http_response_code(404);
            echo json_encode(['error' => 'Upload record not found']);
            return;
        }

        // Check ownership
        if ($upload['user_id'] != $this->session->userdata('user_id') && !$this->auth_lib->is_admin()) {
            http_response_code(403);
            echo json_encode(['error' => 'Forbidden']);
            return;
        }

        // Reset status
        $update_data = [
            'status' => 'PROCESSING',
            'error_message' => null,
            'imported_features' => 0
        ];

        if ($this->Upload_geojson_model->update($upload_id, $update_data)) {
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'message' => 'Upload siap untuk retry']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Gagal mereset upload']);
        }
    }
}
