<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Spatial_lib
 * Library untuk operasi spasial dengan Oracle Spatial
 */
class Spatial_lib
{

    private $CI;

    public function __construct()
    {
        $this->CI = &get_instance();
    }

    /**
     * Create SDO_GEOMETRY from coordinates
     */
    public function create_sdo_geometry($geometry_type, $coordinates, $srid = 4326)
    {
        // This will be used with Oracle OCI8 prepared statements
        // Format: MDSYS.SDO_GEOMETRY(geometry_type, srid, point, eleminfo, ordinates)

        if ($geometry_type === 'POINT') {
            $x = $coordinates['lon'];
            $y = $coordinates['lat'];
            return "MDSYS.SDO_GEOMETRY(2001, $srid, MDSYS.SDO_POINT_TYPE($x, $y, NULL), NULL, NULL)";
        } else if ($geometry_type === 'POLYGON') {
            $ordinates = $this->coordinates_to_ordinates($coordinates);
            $ordinate_array = implode(',', $ordinates);

            return "MDSYS.SDO_GEOMETRY(2003, $srid, NULL, " .
                "MDSYS.SDO_ELEM_INFO_ARRAY(1, 1003, 1), " .
                "MDSYS.SDO_ORDINATE_ARRAY($ordinate_array))";
        }

        return NULL;
    }

    /**
     * Convert coordinates to ordinates array format
     */
    private function coordinates_to_ordinates($coordinates)
    {
        $ordinates = [];

        if (is_array($coordinates) && count($coordinates) > 0) {
            if (isset($coordinates[0][0])) {
                // Array of coordinates
                foreach ($coordinates as $coord) {
                    $ordinates[] = $coord[0];
                    $ordinates[] = $coord[1];
                }
            } else {
                // Single coordinate
                $ordinates[] = $coordinates[0];
                $ordinates[] = $coordinates[1];
            }
        }

        return $ordinates;
    }

    /**
     * Calculate distance between two points (in meters)
     */
    public function calculate_distance($lon1, $lat1, $lon2, $lat2)
    {
        $R = 6371000; // Earth radius in meters

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        $distance = $R * $c;

        return round($distance, 2);
    }

    /**
     * Calculate area from coordinates (in square meters)
     */
    public function calculate_polygon_area($coordinates)
    {
        $area = 0;
        $count = count($coordinates);

        for ($i = 0; $i < $count - 1; $i++) {
            $area += ($coordinates[$i][0] * $coordinates[$i + 1][1]) -
                ($coordinates[$i + 1][0] * $coordinates[$i][1]);
        }

        $area = abs($area / 2);

        // Convert decimal degrees to square meters
        $lat_avg = 0;
        foreach ($coordinates as $coord) {
            $lat_avg += $coord[1];
        }
        $lat_avg /= $count;

        $meters_per_degree_lat = 111320;
        $meters_per_degree_lon = 111320 * cos(deg2rad($lat_avg));

        $area_m2 = $area * $meters_per_degree_lat * $meters_per_degree_lon;

        return round($area_m2, 2);
    }

    /**
     * Get centroid of polygon
     */
    public function get_polygon_centroid($coordinates)
    {
        $count = count($coordinates);
        $lat_sum = $lon_sum = 0;

        foreach ($coordinates as $coord) {
            $lon_sum += $coord[0];
            $lat_sum += $coord[1];
        }

        return [
            'lon' => round($lon_sum / $count, 8),
            'lat' => round($lat_sum / $count, 8)
        ];
    }

    /**
     * Check if point is within polygon (simple version)
     */
    public function point_in_polygon($lon, $lat, $polygon_coords)
    {
        $count = count($polygon_coords);
        $inside = FALSE;

        for ($p1x = 0, $p1y = 1, $p2x = 0, $p2y = 1; $p1x < $count; $p1x++, $p1y++, $p2x++, $p2y++) {
            $p2x = ($p1x + 1) % $count;
            $p2y = ($p1y + 1) % $count;

            if ($lon > min($polygon_coords[$p1x][0], $polygon_coords[$p2x][0])) {
                if ($lon <= max($polygon_coords[$p1x][0], $polygon_coords[$p2x][0])) {
                    if ($lat <= max($polygon_coords[$p1x][1], $polygon_coords[$p2x][1])) {
                        if ($polygon_coords[$p1x][0] != $polygon_coords[$p2x][0]) {
                            $xinters = ($lon - $polygon_coords[$p1x][0]) * ($polygon_coords[$p2x][1] - $polygon_coords[$p1x][1]) /
                                ($polygon_coords[$p2x][0] - $polygon_coords[$p1x][0]) + $polygon_coords[$p1x][1];

                            if ($polygon_coords[$p1x][1] == $polygon_coords[$p2x][1] || $lat <= $xinters) {
                                $inside = !$inside;
                            }
                        }
                    }
                }
            }
        }

        return $inside;
    }

    /**
     * Convert decimal coordinates to DMS (Degrees, Minutes, Seconds)
     */
    public function decimal_to_dms($decimal)
    {
        $abs = abs($decimal);
        $degrees = floor($abs);
        $minutes = floor(($abs - $degrees) * 60);
        $seconds = ($abs - $degrees - $minutes / 60) * 3600;

        return [
            'degrees' => $degrees,
            'minutes' => $minutes,
            'seconds' => round($seconds, 2),
            'direction' => $decimal >= 0 ? 'E/N' : 'W/S'
        ];
    }

    /**
     * Convert DMS to decimal coordinates
     */
    public function dms_to_decimal($degrees, $minutes, $seconds, $direction)
    {
        $decimal = $degrees + ($minutes / 60) + ($seconds / 3600);

        if ($direction === 'W' || $direction === 'S') {
            $decimal = -$decimal;
        }

        return round($decimal, 8);
    }
}
