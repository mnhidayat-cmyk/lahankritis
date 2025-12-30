<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Geojson_lib
 * Library untuk memproses GeoJSON
 */
class Geojson_lib
{

    private $CI;

    public function __construct()
    {
        $this->CI = &get_instance();
    }

    /**
     * Parse GeoJSON string
     */
    public function parse($geojson_string)
    {
        try {
            $geojson = json_decode($geojson_string, TRUE);

            if (!isset($geojson['type'])) {
                return FALSE;
            }

            return $geojson;
        } catch (Exception $e) {
            return FALSE;
        }
    }

    /**
     * Validate GeoJSON structure
     */
    public function validate($geojson)
    {
        if (!is_array($geojson)) {
            return FALSE;
        }

        if (!isset($geojson['type'])) {
            return FALSE;
        }

        if ($geojson['type'] === 'FeatureCollection') {
            if (!isset($geojson['features']) || !is_array($geojson['features'])) {
                return FALSE;
            }

            foreach ($geojson['features'] as $feature) {
                if (!$this->validate_feature($feature)) {
                    return FALSE;
                }
            }
        } else if ($geojson['type'] === 'Feature') {
            return $this->validate_feature($geojson);
        } else {
            return $this->validate_geometry($geojson);
        }

        return TRUE;
    }

    /**
     * Validate Feature
     */
    private function validate_feature($feature)
    {
        if (!isset($feature['type']) || $feature['type'] !== 'Feature') {
            return FALSE;
        }

        if (!isset($feature['geometry']) || !is_array($feature['geometry'])) {
            return FALSE;
        }

        if (!isset($feature['properties']) || !is_array($feature['properties'])) {
            return FALSE;
        }

        return $this->validate_geometry($feature['geometry']);
    }

    /**
     * Validate Geometry
     */
    private function validate_geometry($geometry)
    {
        if (!isset($geometry['type'])) {
            return FALSE;
        }

        $valid_types = ['Point', 'LineString', 'Polygon', 'MultiPoint', 'MultiLineString', 'MultiPolygon'];

        if (!in_array($geometry['type'], $valid_types)) {
            return FALSE;
        }

        if (!isset($geometry['coordinates']) || !is_array($geometry['coordinates'])) {
            return FALSE;
        }

        return TRUE;
    }

    /**
     * Extract features from GeoJSON
     */
    public function get_features($geojson)
    {
        $features = [];

        if (!$geojson || !isset($geojson['type'])) {
            return $features;
        }

        if ($geojson['type'] === 'FeatureCollection') {
            $features = $geojson['features'] ?? [];
        } else if ($geojson['type'] === 'Feature') {
            $features = [$geojson];
        }

        return $features;
    }

    /**
     * Get feature centroid (center point)
     */
    public function get_centroid($geometry)
    {
        if (!isset($geometry['type']) || !isset($geometry['coordinates'])) {
            return NULL;
        }

        $type = $geometry['type'];
        $coords = $geometry['coordinates'];

        if ($type === 'Point') {
            return ['lon' => $coords[0], 'lat' => $coords[1]];
        } else if ($type === 'LineString' || $type === 'MultiPoint') {
            $count = count($coords);
            $lat_sum = $lon_sum = 0;

            foreach ($coords as $coord) {
                $lon_sum += $coord[0];
                $lat_sum += $coord[1];
            }

            return ['lon' => $lon_sum / $count, 'lat' => $lat_sum / $count];
        } else if ($type === 'Polygon') {
            $ring = $coords[0];
            $count = count($ring);
            $lat_sum = $lon_sum = 0;

            foreach ($ring as $coord) {
                $lon_sum += $coord[0];
                $lat_sum += $coord[1];
            }

            return ['lon' => $lon_sum / $count, 'lat' => $lat_sum / $count];
        }

        return NULL;
    }

    /**
     * Calculate polygon area in square meters
     */
    public function calculate_area($geometry)
    {
        if (!isset($geometry['type']) || $geometry['type'] !== 'Polygon') {
            return 0;
        }

        if (!isset($geometry['coordinates']) || empty($geometry['coordinates'])) {
            return 0;
        }

        $ring = $geometry['coordinates'][0];
        return $this->shoelace_area($ring);
    }

    /**
     * Shoelace formula for polygon area
     * Returns area in square meters (assumes coordinates in decimal degrees)
     */
    private function shoelace_area($ring)
    {
        $area = 0;
        $count = count($ring);

        for ($i = 0; $i < $count - 1; $i++) {
            $area += ($ring[$i][0] * $ring[$i + 1][1]) - ($ring[$i + 1][0] * $ring[$i][1]);
        }

        $area = abs($area / 2);

        // Convert decimal degrees to square meters (approximate)
        // Using average latitude for more accuracy
        $lat_avg = 0;
        foreach ($ring as $coord) {
            $lat_avg += $coord[1];
        }
        $lat_avg /= $count;

        $meters_per_degree_lat = 111320;
        $meters_per_degree_lon = 111320 * cos(deg2rad($lat_avg));

        $area_m2 = $area * $meters_per_degree_lat * $meters_per_degree_lon;

        return round($area_m2, 2);
    }

    /**
     * Convert GeoJSON to WKT (Well-Known Text)
     */
    public function to_wkt($geometry)
    {
        if (!isset($geometry['type'])) {
            return '';
        }

        $type = $geometry['type'];
        $coords = $geometry['coordinates'] ?? [];

        switch ($type) {
            case 'Point':
                return 'POINT(' . $coords[0] . ' ' . $coords[1] . ')';

            case 'LineString':
                $points = [];
                foreach ($coords as $coord) {
                    $points[] = $coord[0] . ' ' . $coord[1];
                }
                return 'LINESTRING(' . implode(',', $points) . ')';

            case 'Polygon':
                $rings = [];
                foreach ($coords as $ring) {
                    $points = [];
                    foreach ($ring as $coord) {
                        $points[] = $coord[0] . ' ' . $coord[1];
                    }
                    $rings[] = '(' . implode(',', $points) . ')';
                }
                return 'POLYGON(' . implode(',', $rings) . ')';

            default:
                return '';
        }
    }

    /**
     * Encode geometry to SDO_GEOMETRY for Oracle
     */
    public function to_sdo_geometry($geometry, $srid = 4326)
    {
        if (!isset($geometry['type'])) {
            return NULL;
        }

        $wkt = $this->to_wkt($geometry);

        if (empty($wkt)) {
            return NULL;
        }

        // Returns WKT that can be used with mdsys.sdo_util.from_wktgeometry
        return [
            'srid' => $srid,
            'wkt' => $wkt
        ];
    }
}
