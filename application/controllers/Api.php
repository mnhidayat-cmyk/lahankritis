<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * REST API Controller for Lahan Kritis
 * Provides API endpoints for mobile apps and integrations
 */
class Api extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Lahan_kritis_model');
        $this->load->model('Real_solo_model');
        $this->load->model('Konservasi_roadmap_model');
        $this->load->model('Wilayah_sungai_model');
        $this->load->library('Auth_lib');
    }

    /**
     * Set JSON response header
     */
    private function _set_json_response()
    {
        header('Content-Type: application/json');
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization');
    }

    /**
     * Send JSON response
     */
    private function _response($data, $status_code = 200)
    {
        http_response_code($status_code);
        echo json_encode($data);
    }

    /**
     * GET /api/v1/lahan-kritis
     * Get all lahan kritis data
     * Query params: ws_id, kategori_id, limit, offset
     */
    public function lahan_kritis_list()
    {
        $this->_set_json_response();

        $ws_id = $this->input->get('ws_id', TRUE);
        $kategori_id = $this->input->get('kategori_id', TRUE);
        $limit = (int) $this->input->get('limit', TRUE) ?: 50;
        $offset = (int) $this->input->get('offset', TRUE) ?: 0;

        // Limit max 500
        if ($limit > 500) {
            $limit = 500;
        }

        $filters = [
            'ws_id' => $ws_id,
            'kategori_id' => $kategori_id,
            'verified' => 1
        ];

        $data = $this->Lahan_kritis_model->get_all($filters);
        $total = count($data);
        $data = array_slice($data, $offset, $limit);

        $response = [
            'success' => true,
            'data' => $data,
            'pagination' => [
                'total' => $total,
                'limit' => $limit,
                'offset' => $offset,
                'returned' => count($data)
            ]
        ];

        $this->_response($response);
    }

    /**
     * GET /api/v1/lahan-kritis/:id
     * Get single lahan kritis detail
     */
    public function lahan_kritis_detail($id)
    {
        $this->_set_json_response();

        $lahan = $this->Lahan_kritis_model->get_by_id($id);

        if (!$lahan) {
            $this->_response(['error' => 'Lahan kritis not found'], 404);
            return;
        }

        $this->_response(['success' => true, 'data' => $lahan]);
    }

    /**
     * GET /api/v1/lahan-kritis/geojson
     * Get lahan kritis as GeoJSON FeatureCollection
     */
    public function lahan_kritis_geojson()
    {
        $this->_set_json_response();

        $ws_id = $this->input->get('ws_id', TRUE);

        $filters = [
            'ws_id' => $ws_id,
            'verified' => 1
        ];

        $data = $this->Lahan_kritis_model->get_all($filters);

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
                        'ws' => $item['ws_nama'],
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

        $this->_response(['success' => true, 'data' => $geojson]);
    }

    /**
     * GET /api/v1/real-solo
     * Get all real solo (conservation areas)
     */
    public function real_solo_list()
    {
        $this->_set_json_response();

        $ws_id = $this->input->get('ws_id', TRUE);
        $limit = (int) $this->input->get('limit', TRUE) ?: 50;
        $offset = (int) $this->input->get('offset', TRUE) ?: 0;

        if ($limit > 500) {
            $limit = 500;
        }

        $data = $this->Real_solo_model->get_all($ws_id);
        $total = count($data);
        $data = array_slice($data, $offset, $limit);

        $response = [
            'success' => true,
            'data' => $data,
            'pagination' => [
                'total' => $total,
                'limit' => $limit,
                'offset' => $offset,
                'returned' => count($data)
            ]
        ];

        $this->_response($response);
    }

    /**
     * GET /api/v1/konservasi-roadmap
     * Get conservation roadmap
     */
    public function konservasi_roadmap_list()
    {
        $this->_set_json_response();

        $ws_id = $this->input->get('ws_id', TRUE);
        $year = $this->input->get('year', TRUE);

        $filters = ['ws_id' => $ws_id];
        if ($year) {
            $filters['tahun'] = $year;
        }

        $data = $this->Konservasi_roadmap_model->get_all($filters);

        $this->_response(['success' => true, 'data' => $data]);
    }

    /**
     * GET /api/v1/watersheds
     * Get all watersheds
     */
    public function watersheds_list()
    {
        $this->_set_json_response();

        $watersheds = $this->Wilayah_sungai_model->get_all();

        $this->_response(['success' => true, 'data' => $watersheds]);
    }

    /**
     * GET /api/v1/wilayah-sungai/:ws_id
     * Get single watershed by ID (with details)
     */
    public function wilayah_sungai()
    {
        $this->_set_json_response();

        $ws_id = $this->uri->segment(4);

        if (!$ws_id) {
            $this->_response([
                'success' => false,
                'message' => 'Parameter ws_id is required',
                'code' => 400
            ], 400);
            return;
        }

        $watershed = $this->Wilayah_sungai_model->get_with_boundary($ws_id);

        if (!$watershed) {
            $this->_response([
                'success' => false,
                'message' => 'Watershed not found',
                'code' => 404
            ], 404);
            return;
        }

        $this->_response([
            'success' => true,
            'data' => $watershed
        ]);
    }

    /**
     * GET /api/v1/wilayah-sungai/:ws_id/boundary
     * Get watershed boundary (GeoJSON only)
     */
    public function wilayah_sungai_boundary()
    {
        $this->_set_json_response();

        $ws_id = $this->uri->segment(4);

        if (!$ws_id) {
            $this->_response([
                'success' => false,
                'message' => 'Parameter ws_id is required',
                'code' => 400
            ], 400);
            return;
        }

        $boundary = $this->Wilayah_sungai_model->get_boundary_by_id($ws_id);

        if (!$boundary || !$boundary['geom']) {
            $this->_response([
                'success' => false,
                'message' => 'Boundary data not found for this watershed',
                'code' => 404
            ], 404);
            return;
        }

        // Return only the GeoJSON geometry
        $this->_response([
            'success' => true,
            'data' => $boundary['geom']
        ]);
    }

    /**
     * GET /api/v1/wilayah-sungai/all/boundaries
     * Get all watershed boundaries (for map display)
     */
    public function wilayah_sungai_all_boundaries()
    {
        $this->_set_json_response();

        $boundaries = $this->Wilayah_sungai_model->get_all_boundaries();

        if (empty($boundaries)) {
            $this->_response([
                'success' => false,
                'message' => 'No boundary data available',
                'code' => 404
            ], 404);
            return;
        }

        $this->_response([
            'success' => true,
            'data' => $boundaries,
            'count' => count($boundaries)
        ]);
    }

    /**
     * GET /api/v1/wilayah-sungai/:ws_id/boundary-info
     * Get boundary metadata (size, source, import date)
     */
    public function wilayah_sungai_boundary_info()
    {
        $this->_set_json_response();

        $ws_id = $this->uri->segment(4);

        if (!$ws_id) {
            $this->_response([
                'success' => false,
                'message' => 'Parameter ws_id is required',
                'code' => 400
            ], 400);
            return;
        }

        $info = $this->Wilayah_sungai_model->get_boundary_info($ws_id);

        if (!$info) {
            $this->_response([
                'success' => false,
                'message' => 'Watershed not found',
                'code' => 404
            ], 404);
            return;
        }

        $this->_response([
            'success' => true,
            'data' => $info
        ]);
    }

    /**
     * GET /api/v1/statistics
     * Get statistics by watershed
     */
    public function statistics()
    {
        $this->_set_json_response();

        $ws_id = $this->input->get('ws_id', TRUE);

        $stats = $this->Lahan_kritis_model->get_statistics($ws_id);

        $this->_response(['success' => true, 'data' => $stats]);
    }

    /**
     * Convert WKT to GeoJSON geometry
     */
    private function _wkt_to_geometry($wkt)
    {
        if (!$wkt) {
            return null;
        }

        // POINT
        if (stripos($wkt, 'POINT') === 0) {
            preg_match('/POINT\s*\(\s*([^ ]+)\s+([^ ]+)\s*\)/', $wkt, $matches);
            if ($matches) {
                return [
                    'type' => 'Point',
                    'coordinates' => [floatval($matches[1]), floatval($matches[2])]
                ];
            }
        }

        // POLYGON
        if (stripos($wkt, 'POLYGON') === 0) {
            preg_match_all('/\(\s*(.+?)\s*\)/', $wkt, $matches);
            $rings = [];
            if ($matches[1]) {
                foreach ($matches[1] as $ring) {
                    $coords = [];
                    $parts = preg_split('/\s*,\s*/', trim($ring));
                    foreach ($parts as $part) {
                        $xy = preg_split('/\s+/', trim($part));
                        if (count($xy) >= 2) {
                            $coords[] = [floatval($xy[0]), floatval($xy[1])];
                        }
                    }
                    $rings[] = $coords;
                }
            }
            return [
                'type' => 'Polygon',
                'coordinates' => $rings
            ];
        }

        return null;
    }
}
