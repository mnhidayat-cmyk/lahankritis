<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Map Controller
 * Mengelola tampilan peta dan pengambilan data lahan kritis
 */
class Map extends CI_Controller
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
        $this->load->model('Konservasi_roadmap_model');
        $this->load->library('Auth_lib');
    }

    /**
     * Display main map interface
     */
    public function index()
    {
        $user_data = $this->session->userdata();
        $user = (object) [
            'user_id' => $user_data['user_id'] ?? null,
            'username' => $user_data['username'] ?? '',
            'email' => $user_data['email'] ?? '',
            'full_name' => $user_data['full_name'] ?? $user_data['username'] ?? 'User',
            'role_id' => $user_data['role_id'] ?? null
        ];

        $data = [
            'title' => 'Maps',
            'content' => 'map/maps',
            'wilayah_sungai' => $this->Wilayah_sungai_model->get_all(),
            'user' => $user,
            'css' => [
                'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css'
            ],
            'js_vendors' => [
                'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js',
                'https://unpkg.com/leaflet-polylinedecorator'
            ],
            'js_custom' => [
                base_url('assets/js/pages/maps-maps.js?ver=' . time())
            ]
        ];
        $this->load->view('templates/maps', $data);
    }

    /**
     * Get lahan kritis data as GeoJSON (AJAX endpoint)
     */
    public function get_data()
    {
        // Only allow AJAX requests
        if (!$this->input->is_ajax_request()) {
            http_response_code(403);
            echo json_encode(['error' => 'Forbidden']);
            return;
        }

        // Get filter parameters
        $ws_id = $this->input->get('ws_id', TRUE);
        $kategori_id = $this->input->get('kategori_id', TRUE);
        $verified_only = $this->input->get('verified_only', TRUE) === 'true' ? 1 : 0;

        // Build query
        $data = $this->Lahan_kritis_model->get_all(
            [
                'ws_id' => $ws_id,
                'kategori_id' => $kategori_id,
                'verified' => $verified_only ? 1 : NULL
            ]
        );

        // Convert to GeoJSON FeatureCollection
        $features = [];
        foreach ($data as $item) {
            if ($item['geometry_wkt']) {
                $feature = [
                    'type' => 'Feature',
                    'id' => $item['lahan_kritis_id'],
                    'properties' => [
                        'id' => $item['lahan_kritis_id'],
                        'nama' => $item['nama_lahan_kritis'] ?? 'Lahan Kritis ' . $item['lahan_kritis_id'],
                        'luas_hektar' => floatval($item['luas_hektar']),
                        'kategori' => $item['kategori_nama'],
                        'ws_nama' => $item['ws_nama'],
                        'vegetasi' => $item['vegetasi_nama'],
                        'tahun' => $item['tahun_survei'],
                        'verified' => intval($item['is_verified']),
                        'created_by' => $item['created_by'],
                        'created_date' => $item['created_date']
                    ],
                    'geometry' => $this->_wkt_to_geometry($item['geometry_wkt'])
                ];
                $features[] = $feature;
            }
        }

        $geojson = [
            'type' => 'FeatureCollection',
            'features' => $features
        ];

        header('Content-Type: application/json');
        echo json_encode($geojson);
    }

    /**
     * Get single lahan kritis detail
     */
    public function view($id)
    {
        $lahan = $this->Lahan_kritis_model->get_by_id($id);

        if (!$lahan) {
            show_404();
        }

        // Get related conservation roadmaps
        $roadmaps = $this->Konservasi_roadmap_model->get_by_lahan_kritis($id);

        $user_data = $this->session->userdata();
        $user = (object) [
            'user_id' => $user_data['user_id'] ?? null,
            'username' => $user_data['username'] ?? '',
            'email' => $user_data['email'] ?? '',
            'full_name' => $user_data['full_name'] ?? $user_data['username'] ?? 'User',
            'role_id' => $user_data['role_id'] ?? null
        ];

        $data = [];
        $data['title'] = 'Detail Lahan Kritis';
        $data['user'] = $user;
        $data['content'] = 'map/view';
        $data['page_title'] = 'Detail Lahan Kritis';
        $data['lahan'] = $lahan;
        $data['roadmaps'] = $roadmaps;

        $this->load->view('templates/maps', $data);
    }

    /**
     * Get statistics for dashboard
     */
    public function get_statistics()
    {
        if (!$this->input->is_ajax_request()) {
            http_response_code(403);
            return;
        }

        $ws_id = $this->input->get('ws_id', TRUE);

        $stats = $this->Lahan_kritis_model->get_statistics($ws_id);

        header('Content-Type: application/json');
        echo json_encode($stats);
    }

    /**
     * Get watershed-specific data
     */
    public function get_watershed_data($ws_id)
    {
        if (!$this->input->is_ajax_request()) {
            http_response_code(403);
            return;
        }

        $watershed = $this->Wilayah_sungai_model->get_by_id($ws_id);

        if (!$watershed) {
            http_response_code(404);
            echo json_encode(['error' => 'Watershed not found']);
            return;
        }

        $stats = $this->Lahan_kritis_model->get_statistics($ws_id);
        $roadmaps_summary = $this->Konservasi_roadmap_model->get_summary($ws_id);

        $response = [
            'watershed' => $watershed,
            'statistics' => $stats,
            'roadmaps' => $roadmaps_summary
        ];

        header('Content-Type: application/json');
        echo json_encode($response);
    }

    /**
     * Convert WKT geometry to GeoJSON geometry
     * Supports: POINT, LINESTRING, POLYGON, MULTIPOLYGON
     */
    private function _wkt_to_geometry($wkt)
    {
        if (!$wkt) {
            return null;
        }

        // POINT(lon lat)
        if (stripos($wkt, 'POINT') === 0) {
            preg_match('/POINT\s*\(\s*([^ ]+)\s+([^ ]+)\s*\)/', $wkt, $matches);
            if ($matches) {
                return [
                    'type' => 'Point',
                    'coordinates' => [floatval($matches[1]), floatval($matches[2])]
                ];
            }
        }

        // LINESTRING(lon lat, lon lat, ...)
        if (stripos($wkt, 'LINESTRING') === 0) {
            preg_match('/LINESTRING\s*\(\s*(.+)\s*\)/', $wkt, $matches);
            if ($matches) {
                $coords = $this->_parse_wkt_coordinates($matches[1]);
                return [
                    'type' => 'LineString',
                    'coordinates' => $coords
                ];
            }
        }

        // POLYGON((lon lat, ...))
        if (stripos($wkt, 'POLYGON') === 0) {
            preg_match_all('/\(\s*(.+?)\s*\)/', $wkt, $matches);
            $rings = [];
            if ($matches[1]) {
                foreach ($matches[1] as $ring) {
                    $rings[] = $this->_parse_wkt_coordinates($ring);
                }
            }
            return [
                'type' => 'Polygon',
                'coordinates' => $rings
            ];
        }

        // MULTIPOLYGON
        if (stripos($wkt, 'MULTIPOLYGON') === 0) {
            preg_match_all('/\(\s*\(\s*(.+?)\s*\)\s*\)/', $wkt, $matches);
            $polygons = [];
            if ($matches[1]) {
                foreach ($matches[1] as $poly) {
                    $rings = [];
                    preg_match_all('/\(\s*(.+?)\s*\)/', '(' . $poly . ')', $ring_matches);
                    foreach ($ring_matches[1] as $ring) {
                        $rings[] = $this->_parse_wkt_coordinates($ring);
                    }
                    $polygons[] = $rings;
                }
            }
            return [
                'type' => 'MultiPolygon',
                'coordinates' => $polygons
            ];
        }

        return null;
    }

    /**
     * Parse WKT coordinate string
     */
    private function _parse_wkt_coordinates($coord_string)
    {
        $coords = [];
        $parts = preg_split('/\s*,\s*/', trim($coord_string));
        foreach ($parts as $part) {
            $xy = preg_split('/\s+/', trim($part));
            if (count($xy) >= 2) {
                $coords[] = [floatval($xy[0]), floatval($xy[1])];
            }
        }
        return $coords;
    }

    /**
     * Export visible map data as GeoJSON
     */
    public function export_geojson()
    {
        if (!$this->auth_lib->is_manager() && !$this->auth_lib->is_admin()) {
            $this->session->set_flashdata('error', 'Anda tidak memiliki izin untuk export data!');
            redirect('map');
        }

        $ws_id = $this->input->get('ws_id', TRUE);
        $filename = 'lahan-kritis-' . $ws_id . '-' . date('Y-m-d-His') . '.geojson';

        // Get data
        $data = $this->Lahan_kritis_model->get_all(['ws_id' => $ws_id]);

        // Convert to GeoJSON
        $features = [];
        foreach ($data as $item) {
            if ($item['geometry_wkt']) {
                $feature = [
                    'type' => 'Feature',
                    'id' => $item['lahan_kritis_id'],
                    'properties' => [
                        'id' => $item['lahan_kritis_id'],
                        'nama' => $item['nama_lahan_kritis'],
                        'luas_hektar' => floatval($item['luas_hektar']),
                        'kategori' => $item['kategori_nama'],
                        'ws_nama' => $item['ws_nama'],
                        'tahun' => $item['tahun_survei']
                    ],
                    'geometry' => $this->_wkt_to_geometry($item['geometry_wkt'])
                ];
                $features[] = $feature;
            }
        }

        $geojson = [
            'type' => 'FeatureCollection',
            'features' => $features
        ];

        // Send as file download
        header('Content-Type: application/json');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        echo json_encode($geojson, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

        // Log activity
        $this->load->model('Audit_log_model');
        $this->Audit_log_model->log_activity([
            'aktivitas' => 'EXPORT_GEOJSON',
            'modul' => 'MAP',
            'catatan' => 'Export data watershed ' . $ws_id,
            'status_aksi' => 'SUCCESS'
        ]);
    }
}
