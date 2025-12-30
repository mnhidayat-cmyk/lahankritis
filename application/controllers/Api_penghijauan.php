<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Api_penghijauan Controller
 * REST API untuk data Real Solo (Area Penghijauan)
 */
class Api_penghijauan extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Penghijauan_model');

        // Set JSON header
        $this->output->set_content_type('application/json');
    }

    /**
     * GET /api/v1/penghijauan
     * Get all penghijauan data
     */
    public function index()
    {
        $ws_id = $this->input->get('ws_id', TRUE);

        $filters = [];
        if ($ws_id) $filters['ws_id'] = $ws_id;

        $data = $this->Penghijauan_model->get_all($filters);

        $response = [
            'success' => true,
            'data' => $data,
            'count' => count($data)
        ];

        $this->output->set_output(json_encode($response));
    }

    /**
     * GET /api/v1/penghijauan/{id}
     * Get single penghijauan by ID
     */
    public function show($id)
    {
        $data = $this->Penghijauan_model->get_by_id($id);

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
     * POST /api/v1/penghijauan/insert
     * Insert new penghijauan data with polygon geometry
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
            $this->output
                ->set_status_header(400)
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'Invalid JSON input'
                ]));
            return;
        }

        // Validate required fields
        $required = ['ws_id', 'nama_area', 'geometry'];
        foreach ($required as $field) {
            if (empty($input[$field])) {
                $this->output
                    ->set_status_header(400)
                    ->set_output(json_encode([
                        'success' => false,
                        'message' => "Field '{$field}' is required"
                    ]));
                return;
            }
        }

        // Convert GeoJSON geometry to WKT
        $wkt = $this->_geojson_to_wkt($input['geometry']);

        if (!$wkt) {
            $this->output
                ->set_status_header(400)
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'Invalid geometry format'
                ]));
            return;
        }

        // Calculate area in m2
        $luas_hektar = isset($input['luas_hektar']) ? floatval($input['luas_hektar']) : 0;
        $luas_m2 = $luas_hektar * 10000;

        // Prepare data
        $data = [
            'WS_ID' => $input['ws_id'],
            'NAMA_AREA' => $input['nama_area'],
            'DESKRIPSI' => isset($input['deskripsi']) ? $input['deskripsi'] : null,
            'LUAS_HEKTAR' => $luas_hektar,
            'LUAS_M2' => $luas_m2,
            'JUMLAH_BATANG' => isset($input['jumlah_batang']) ? intval($input['jumlah_batang']) : 0,
            'TAHUN_PENETAPAN' => isset($input['tahun_penetapan']) ? intval($input['tahun_penetapan']) : intval(date('Y')),
            'IS_ACTIVE' => 1,
            'CREATED_AT' => date('Y-m-d H:i:s'),
            'CREATED_BY' => $this->session->userdata('user_id')
        ];

        try {
            // Use custom insert with SDO_GEOMETRY
            $insert_id = $this->_insert_with_geometry($data, $wkt);

            $this->output->set_output(json_encode([
                'success' => true,
                'message' => 'Data penghijauan berhasil disimpan',
                'data' => [
                    'real_solo_id' => $insert_id,
                    'nama_area' => $data['NAMA_AREA'],
                    'luas_hektar' => $data['LUAS_HEKTAR'],
                    'jumlah_batang' => $data['JUMLAH_BATANG']
                ]
            ]));
        } catch (Exception $e) {
            log_message('error', 'Insert penghijauan error: ' . $e->getMessage());
            $this->output
                ->set_status_header(500)
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'Database error: ' . $e->getMessage()
                ]));
        }
    }

    /**
     * GET /api/v1/penghijauan/geojson
     * Get penghijauan as GeoJSON FeatureCollection
     */
    public function geojson()
    {
        $ws_id = $this->input->get('ws_id', TRUE);

        $filters = [];
        if ($ws_id) $filters['ws_id'] = $ws_id;

        $data = $this->Penghijauan_model->get_all_with_geometry($filters);

        // Get lahan kritis summary for comparison
        $lahan_kritis_summary = $this->Penghijauan_model->get_lahan_kritis_summary($ws_id);
        $total_lahan_kritis = $this->Penghijauan_model->get_total_lahan_kritis($ws_id);

        $features = [];
        foreach ($data as $row) {
            $geom_wkt = isset($row['geom_wkt']) ? $row['geom_wkt'] : null;

            // Convert WKT to GeoJSON geometry
            $geometry = $this->_wkt_to_geojson($geom_wkt);

            if ($geometry) {
                $features[] = [
                    'type' => 'Feature',
                    'properties' => [
                        'id' => $row['real_solo_id'],
                        'ws_id' => $row['ws_id'],
                        'nama_area' => $row['nama_area'],
                        'nama_ws' => isset($row['nama_ws']) ? $row['nama_ws'] : null,
                        'deskripsi' => $row['deskripsi'],
                        'luas_hektar' => floatval($row['luas_hektar'] ?? 0),
                        'luas_m2' => floatval($row['luas_m2'] ?? 0),
                        'jumlah_batang' => intval($row['jumlah_batang'] ?? 0),
                        'tahun_penetapan' => $row['tahun_penetapan'] ?? null,
                        'lahan_kritis_summary' => $lahan_kritis_summary,
                        'total_lahan_kritis' => $total_lahan_kritis
                    ],
                    'geometry' => $geometry
                ];
            }
        }

        $geojson = [
            'type' => 'FeatureCollection',
            'features' => $features,
            'metadata' => [
                'total' => count($features),
                'ws_id' => $ws_id,
                'total_lahan_kritis' => $total_lahan_kritis,
                'lahan_kritis_summary' => $lahan_kritis_summary
            ]
        ];

        $this->output->set_output(json_encode($geojson));
    }

    /**
     * Get address from coordinates using reverse geocoding
     */
    public function reverse_geocode()
    {
        $lat = $this->input->get('lat', TRUE);
        $lng = $this->input->get('lng', TRUE);

        if (!$lat || !$lng) {
            $this->output->set_output(json_encode([
                'success' => false,
                'message' => 'Latitude and longitude required'
            ]));
            return;
        }

        // Use Nominatim OpenStreetMap API
        $url = "https://nominatim.openstreetmap.org/reverse?format=json&lat={$lat}&lon={$lng}&zoom=18&addressdetails=1";

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_USERAGENT, 'LahanKritis/1.0');
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        $response = curl_exec($ch);
        curl_close($ch);

        $data = json_decode($response, true);

        if ($data && isset($data['display_name'])) {
            $this->output->set_output(json_encode([
                'success' => true,
                'address' => $data['display_name'],
                'plus_code' => $this->_get_plus_code($lat, $lng),
                'details' => $data['address'] ?? null
            ]));
        } else {
            $this->output->set_output(json_encode([
                'success' => false,
                'message' => 'Unable to get address'
            ]));
        }
    }

    /**
     * Generate simple Plus Code approximation
     */
    private function _get_plus_code($lat, $lng)
    {
        // This is a simplified plus code - for production use Google's Open Location Code library
        $alphabet = '23456789CFGHJMPQRVWX';

        $lat = floatval($lat) + 90;
        $lng = floatval($lng) + 180;

        $code = '';
        for ($i = 0; $i < 4; $i++) {
            $latIdx = floor($lat / pow(20, 2 - $i)) % 20;
            $lngIdx = floor($lng / pow(20, 2 - $i)) % 20;
            $code .= $alphabet[$latIdx] . $alphabet[$lngIdx];
            if ($i == 1) $code .= '+';
        }

        return $code;
    }

    /**
     * Insert with SDO_GEOMETRY
     */
    private function _insert_with_geometry($data, $wkt)
    {
        // Get next sequence value
        $seq_query = $this->db->query("SELECT seq_real_solo_id.NEXTVAL as ID FROM DUAL");
        $seq_result = $seq_query->row();
        $new_id = $seq_result->ID;

        // Build insert SQL with SDO_GEOMETRY
        $sql = "INSERT INTO TBL_REAL_SOLO (
            REAL_SOLO_ID, WS_ID, NAMA_AREA, DESKRIPSI, 
            LUAS_HEKTAR, LUAS_M2, JUMLAH_BATANG, TAHUN_PENETAPAN,
            IS_ACTIVE, CREATED_AT, CREATED_BY, GEOM
        ) VALUES (
            ?, ?, ?, ?,
            ?, ?, ?, ?,
            ?, TO_TIMESTAMP(?, 'YYYY-MM-DD HH24:MI:SS'), ?,
            SDO_GEOMETRY(?, 4326)
        )";

        $binds = [
            $new_id,
            $data['WS_ID'],
            $data['NAMA_AREA'],
            $data['DESKRIPSI'],
            $data['LUAS_HEKTAR'],
            $data['LUAS_M2'],
            $data['JUMLAH_BATANG'],
            $data['TAHUN_PENETAPAN'],
            $data['IS_ACTIVE'],
            $data['CREATED_AT'],
            $data['CREATED_BY'],
            $wkt
        ];

        $this->db->query($sql, $binds);

        $error = $this->db->error();
        if (!empty($error['code']) && $error['code'] != 0) {
            throw new Exception($error['message'] ?: 'Unknown database error (code: ' . $error['code'] . ')');
        }

        return $new_id;
    }

    /**
     * Convert GeoJSON geometry to WKT format
     */
    private function _geojson_to_wkt($geometry)
    {
        if (!isset($geometry['type'])) {
            return null;
        }

        switch ($geometry['type']) {
            case 'Polygon':
                return $this->_polygon_to_wkt($geometry['coordinates']);

            case 'MultiPolygon':
                $polygons = [];
                foreach ($geometry['coordinates'] as $polygon) {
                    $rings = [];
                    foreach ($polygon as $ring) {
                        $coords = [];
                        foreach ($ring as $point) {
                            $coords[] = $point[0] . ' ' . $point[1];
                        }
                        $rings[] = '(' . implode(', ', $coords) . ')';
                    }
                    $polygons[] = '(' . implode(', ', $rings) . ')';
                }
                return 'MULTIPOLYGON(' . implode(', ', $polygons) . ')';

            case 'Point':
                return 'POINT(' . $geometry['coordinates'][0] . ' ' . $geometry['coordinates'][1] . ')';

            default:
                return null;
        }
    }

    /**
     * Convert polygon coordinates to WKT
     */
    private function _polygon_to_wkt($coordinates)
    {
        $rings = [];
        foreach ($coordinates as $ring) {
            $coords = [];
            foreach ($ring as $point) {
                $coords[] = $point[0] . ' ' . $point[1];
            }
            $rings[] = '(' . implode(', ', $coords) . ')';
        }
        return 'POLYGON(' . implode(', ', $rings) . ')';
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
