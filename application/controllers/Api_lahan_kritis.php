<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Api_lahan_kritis Controller
 * REST API untuk data Lahan Kritis
 */
class Api_lahan_kritis extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Lahan_kritis_model');

        // Set JSON header
        $this->output->set_content_type('application/json');
    }

    /**
     * GET /api/v1/lahan_kritis
     * Get all lahan kritis data
     */
    public function index()
    {
        $ws_id = $this->input->get('ws_id', TRUE);
        $kategori_id = $this->input->get('kategori_id', TRUE);

        $filters = [];
        if ($ws_id) $filters['ws_id'] = $ws_id;
        if ($kategori_id) $filters['kategori_id'] = $kategori_id;

        $data = $this->Lahan_kritis_model->get_all($filters);

        $response = [
            'success' => true,
            'data' => $data,
            'count' => count($data)
        ];

        $this->output->set_output(json_encode($response));
    }

    /**
     * GET /api/v1/lahan_kritis/{id}
     * Get single lahan kritis by ID
     */
    public function show($id)
    {
        $data = $this->Lahan_kritis_model->get_by_id($id);

        if (!$data) {
            $this->output
                ->set_status_header(404)
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'Data tidak ditemukan'
                ]));
            return;
        }

        $response = [
            'success' => true,
            'data' => $data
        ];

        $this->output->set_output(json_encode($response));
    }

    /**
     * POST /api/v1/lahan_kritis/insert
     * Insert new lahan kritis data with polygon geometry
     */
    public function insert()
    {
        // Only allow POST method
        if ($this->input->method() !== 'post') {
            $this->output
                ->set_status_header(405)
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'Method not allowed'
                ]));
            return;
        }

        // Check login session
        if (!$this->session->has_userdata('user_id')) {
            $this->output
                ->set_status_header(401)
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'Unauthorized - Please login first'
                ]));
            return;
        }

        // Get JSON input
        $json = file_get_contents('php://input');
        $input = json_decode($json, true);

        if (!$input) {
            // Fallback to POST data
            $input = $this->input->post();
        }

        // Validate required fields
        $required_fields = ['ws_id', 'geometry'];
        $errors = [];

        foreach ($required_fields as $field) {
            if (empty($input[$field])) {
                $errors[] = "Field '$field' is required";
            }
        }

        if (!empty($errors)) {
            $this->output
                ->set_status_header(400)
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'Validation error',
                    'errors' => $errors
                ]));
            return;
        }

        // Convert GeoJSON geometry to WKT
        $geometry = $input['geometry'];
        $wkt = $this->_geojson_to_wkt($geometry);

        if (!$wkt) {
            $this->output
                ->set_status_header(400)
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'Invalid geometry format'
                ]));
            return;
        }

        // Calculate area (approximate)
        $luas_hektar = $input['luas_hektar'] ?? $this->_calculate_area($geometry);

        // Prepare data for insert - using actual table column names
        $data = [
            'ws_id' => $input['ws_id'],
            'nama_area' => $input['nama_lahan_kritis'] ?? 'Lahan Kritis ' . date('Y-m-d H:i:s'),
            'deskripsi' => $input['deskripsi'] ?? null,
            'luas_hektar' => $luas_hektar,
            'luas_m2' => $luas_hektar * 10000,
            'kategori_id' => $input['kategori_id'] ?? 1,
            'vegetasi_id' => $input['vegetasi_id'] ?? null,
            'tanggal_survey' => $input['tahun_survei'] ? $input['tahun_survei'] . '-01-01' : date('Y-m-d'),
            'is_verified' => 0,
            'is_active' => 1,
            'created_by' => $this->session->userdata('username') ?? 'SYSTEM',
            'updated_by' => $this->session->userdata('username') ?? 'SYSTEM'
        ];

        try {
            // Insert with SDO_GEOMETRY
            $result = $this->_insert_with_geometry($data, $wkt);

            if ($result) {
                $this->output
                    ->set_status_header(201)
                    ->set_output(json_encode([
                        'success' => true,
                        'message' => 'Data lahan kritis berhasil disimpan',
                        'data' => [
                            'nama' => $data['nama_area'],
                            'luas_hektar' => $data['luas_hektar'],
                            'ws_id' => $data['ws_id']
                        ]
                    ]));
            } else {
                throw new Exception('Failed to insert data');
            }
        } catch (Exception $e) {
            log_message('error', 'API Lahan Kritis Insert Error: ' . $e->getMessage());
            $this->output
                ->set_status_header(500)
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'Gagal menyimpan data: ' . $e->getMessage()
                ]));
        }
    }

    /**
     * Insert data with SDO_GEOMETRY
     */
    private function _insert_with_geometry($data, $wkt)
    {
        // Build SQL with SDO_GEOMETRY conversion
        $sql = "INSERT INTO TBL_LAHAN_KRITIS (
            LAHAN_KRITIS_ID, WS_ID, NAMA_AREA, DESKRIPSI, LUAS_HEKTAR, LUAS_M2,
            KATEGORI_ID, VEGETASI_ID, TANGGAL_SURVEY, GEOM,
            IS_VERIFIED, IS_ACTIVE, CREATED_BY, UPDATED_BY, CREATED_AT, UPDATED_AT
        ) VALUES (
            seq_lahan_kritis_id.NEXTVAL,
            " . $this->db->escape($data['ws_id']) . ",
            " . $this->db->escape($data['nama_area']) . ",
            " . $this->db->escape($data['deskripsi']) . ",
            " . $this->db->escape($data['luas_hektar']) . ",
            " . $this->db->escape($data['luas_m2']) . ",
            " . $this->db->escape($data['kategori_id']) . ",
            " . ($data['vegetasi_id'] ? $this->db->escape($data['vegetasi_id']) : 'NULL') . ",
            TO_DATE(" . $this->db->escape($data['tanggal_survey']) . ", 'YYYY-MM-DD'),
            SDO_GEOMETRY(" . $this->db->escape($wkt) . ", 4326),
            " . $this->db->escape($data['is_verified']) . ",
            " . $this->db->escape($data['is_active']) . ",
            " . $this->db->escape($data['created_by']) . ",
            " . $this->db->escape($data['updated_by']) . ",
            SYSDATE,
            SYSDATE
        )";

        return $this->db->query($sql);
    }

    /**
     * Convert GeoJSON geometry to WKT format
     */
    private function _geojson_to_wkt($geometry)
    {
        if (is_string($geometry)) {
            $geometry = json_decode($geometry, true);
        }

        if (!isset($geometry['type']) || !isset($geometry['coordinates'])) {
            return null;
        }

        $type = strtoupper($geometry['type']);
        $coords = $geometry['coordinates'];

        switch ($type) {
            case 'POINT':
                return "POINT({$coords[0]} {$coords[1]})";

            case 'LINESTRING':
                $points = [];
                foreach ($coords as $coord) {
                    $points[] = "{$coord[0]} {$coord[1]}";
                }
                return "LINESTRING(" . implode(", ", $points) . ")";

            case 'POLYGON':
                $rings = [];
                foreach ($coords as $ring) {
                    $points = [];
                    foreach ($ring as $coord) {
                        $points[] = "{$coord[0]} {$coord[1]}";
                    }
                    $rings[] = "(" . implode(", ", $points) . ")";
                }
                return "POLYGON(" . implode(", ", $rings) . ")";

            case 'MULTIPOLYGON':
                $polygons = [];
                foreach ($coords as $polygon) {
                    $rings = [];
                    foreach ($polygon as $ring) {
                        $points = [];
                        foreach ($ring as $coord) {
                            $points[] = "{$coord[0]} {$coord[1]}";
                        }
                        $rings[] = "(" . implode(", ", $points) . ")";
                    }
                    $polygons[] = "(" . implode(", ", $rings) . ")";
                }
                return "MULTIPOLYGON(" . implode(", ", $polygons) . ")";

            default:
                return null;
        }
    }

    /**
     * Calculate approximate area in hectares from GeoJSON polygon
     * Uses Shoelace formula for simple approximation
     */
    private function _calculate_area($geometry)
    {
        if (is_string($geometry)) {
            $geometry = json_decode($geometry, true);
        }

        if (!isset($geometry['type']) || $geometry['type'] !== 'Polygon') {
            return 0;
        }

        $coords = $geometry['coordinates'][0]; // Outer ring
        $n = count($coords);

        if ($n < 3) {
            return 0;
        }

        // Shoelace formula
        $area = 0;
        for ($i = 0; $i < $n - 1; $i++) {
            $area += $coords[$i][0] * $coords[$i + 1][1];
            $area -= $coords[$i + 1][0] * $coords[$i][1];
        }
        $area = abs($area) / 2;

        // Convert from degrees squared to hectares (approximate)
        // 1 degree latitude ≈ 111 km, 1 degree longitude varies by latitude
        // Using average for Indonesia latitude (~5°S)
        $km_per_degree = 111;
        $area_km2 = $area * pow($km_per_degree, 2);
        $area_hectares = $area_km2 * 100;

        return round($area_hectares, 2);
    }

    /**
     * GET /api/v1/lahan_kritis/geojson
     * Get lahan kritis as GeoJSON FeatureCollection
     */
    public function geojson()
    {
        $ws_id = $this->input->get('ws_id', TRUE);
        $filters = [];
        if ($ws_id) $filters['ws_id'] = $ws_id;

        // Use method that includes geometry
        $data = $this->Lahan_kritis_model->get_all_with_geometry($filters);

        $features = [];
        foreach ($data as $item) {
            if (!empty($item['geom_wkt'])) {
                $geometry = $this->_wkt_to_geojson($item['geom_wkt']);
                if ($geometry) {
                    $features[] = [
                        'type' => 'Feature',
                        'id' => $item['lahan_kritis_id'],
                        'properties' => [
                            'id' => $item['lahan_kritis_id'],
                            'nama' => $item['nama_area'],
                            'luas_hektar' => floatval($item['luas_hektar'] ?? 0),
                            'luas_m2' => floatval($item['luas_m2'] ?? 0),
                            'kategori_id' => intval($item['kategori_id'] ?? 4),
                            'kategori' => $item['nama_kategori'] ?? 'Potensial Kritis',
                            'ws_nama' => $item['nama_ws'] ?? null,
                            'tanggal_survey' => $item['tanggal_survey'] ?? null,
                            'verified' => intval($item['is_verified'] ?? 0)
                        ],
                        'geometry' => $geometry
                    ];
                }
            }
        }

        $geojson = [
            'type' => 'FeatureCollection',
            'features' => $features
        ];

        $this->output->set_output(json_encode($geojson));
    }

    /**
     * Convert WKT to GeoJSON geometry
     */
    private function _wkt_to_geojson($wkt)
    {
        if (!$wkt) return null;

        // Handle OCILob object from Oracle
        if (is_object($wkt)) {
            $wkt = $wkt->load();
        }

        // Ensure it's a string
        if (!is_string($wkt)) {
            return null;
        }

        // POLYGON
        if (stripos($wkt, 'POLYGON') === 0) {
            preg_match_all('/\(\s*([^()]+)\s*\)/', $wkt, $matches);
            $rings = [];
            if (!empty($matches[1])) {
                foreach ($matches[1] as $ring) {
                    $coords = [];
                    $parts = preg_split('/\s*,\s*/', trim($ring));
                    foreach ($parts as $part) {
                        $xy = preg_split('/\s+/', trim($part));
                        if (count($xy) >= 2) {
                            $coords[] = [floatval($xy[0]), floatval($xy[1])];
                        }
                    }
                    if (!empty($coords)) {
                        $rings[] = $coords;
                    }
                }
            }
            return [
                'type' => 'Polygon',
                'coordinates' => $rings
            ];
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

        return null;
    }
}
