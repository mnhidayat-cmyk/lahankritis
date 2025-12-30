<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Seeder untuk Import GeoJSON Watershed Boundaries
 * 
 * Purpose: Load watershed boundary data dari GeoJSON files ke m_wilayah_sungai table
 * 
 * Usage:
 *   php index.php cli/seeders/Watershed_boundary_seeder
 *   
 * Data Source:
 *   - Brantas_19.js (Brantas watershed boundary)
 *   - Similar files untuk watershed lainnya
 */

class Watershed_boundary_seeder
{
    private $CI;
    private $data_dir = 'lahankritis/data/';

    // Mapping: GeoJSON file → ws_id
    private $watershed_mapping = [
        'Brantas_19.js' => 2,  // ws_id = 2 (Brantas)
        // Add mapping untuk watershed lainnya sesuai kebutuhan
    ];

    public function __construct()
    {
        $this->CI = &get_instance();
        $this->CI->load->database();
    }

    /**
     * Run seeder - Import all watershed boundaries
     */
    public function run()
    {
        echo "Starting Watershed Boundary Seeder...\n";
        echo "=========================================\n\n";

        foreach ($this->watershed_mapping as $geojson_file => $ws_id) {
            $this->import_watershed_boundary($geojson_file, $ws_id);
        }

        echo "\n=========================================\n";
        echo "Seeder completed successfully!\n";
    }

    /**
     * Import single watershed boundary from GeoJSON file
     */
    private function import_watershed_boundary($filename, $ws_id)
    {
        echo "Importing: $filename (ws_id=$ws_id)\n";

        // Build full file path
        $file_path = FCPATH . $this->data_dir . $filename;

        // Check if file exists
        if (!file_exists($file_path)) {
            echo "  ❌ File not found: $file_path\n\n";
            return false;
        }

        try {
            // Read GeoJSON file
            $geojson_content = file_get_contents($file_path);
            $geojson_data = json_decode($geojson_content, true);

            if (!$geojson_data) {
                echo "  ❌ Invalid JSON format in $filename\n\n";
                return false;
            }

            // Validate GeoJSON structure
            if (!isset($geojson_data['type']) || $geojson_data['type'] !== 'FeatureCollection') {
                echo "  ❌ Not a valid FeatureCollection: $filename\n\n";
                return false;
            }

            if (!isset($geojson_data['features']) || empty($geojson_data['features'])) {
                echo "  ❌ No features found in $filename\n\n";
                return false;
            }

            // Extract properties from first feature
            $feature = $geojson_data['features'][0];
            $properties = $feature['properties'] ?? [];
            $geometry_type = $feature['geometry']['type'] ?? 'Unknown';

            // Prepare update data
            $update_data = [
                'geom' => $geojson_content, // Store entire GeoJSON as JSON
                'boundary_source' => $filename,
                'boundary_imported_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
                'updated_by' => 'SYSTEM'
            ];

            // Update database
            $this->CI->db->where('ws_id', $ws_id);
            $result = $this->CI->db->update('m_wilayah_sungai', $update_data);

            if ($result) {
                echo "  ✅ Successfully imported\n";
                echo "     - Geometry Type: $geometry_type\n";
                echo "     - Properties: " . implode(', ', array_keys($properties)) . "\n";

                // Show extracted properties
                if (isset($properties['nama_das'])) {
                    echo "     - Watershed Name: " . $properties['nama_das'] . "\n";
                }
                if (isset($properties['luas_ha'])) {
                    echo "     - Area (ha): " . number_format($properties['luas_ha'], 2) . "\n";
                }
                if (isset($properties['luas_km2'])) {
                    echo "     - Area (km²): " . number_format($properties['luas_km2'], 2) . "\n";
                }

                echo "\n";
                return true;
            } else {
                echo "  ❌ Database update failed\n\n";
                return false;
            }
        } catch (Exception $e) {
            echo "  ❌ Error: " . $e->getMessage() . "\n\n";
            return false;
        }
    }

    /**
     * Verify imported boundaries
     */
    public function verify()
    {
        echo "Verifying Imported Watershed Boundaries\n";
        echo "=========================================\n\n";

        $sql = "SELECT 
                    ws_id,
                    nama_ws,
                    luas_km2,
                    boundary_source,
                    boundary_imported_at,
                    JSON_VALUE(geom, '$.name') as geojson_name,
                    JSON_VALUE(geom, '$.features[0].properties.nama_das') as das_name,
                    JSON_VALUE(geom, '$.features[0].properties.luas_ha') as das_luas_ha,
                    JSON_VALUE(geom, '$.features[0].geometry.type') as geometry_type,
                    CASE 
                        WHEN geom IS NOT NULL THEN 'Yes'
                        ELSE 'No'
                    END as boundary_stored
                FROM m_wilayah_sungai
                WHERE boundary_source IS NOT NULL
                ORDER BY ws_id";

        $query = $this->CI->db->query($sql);
        $results = $query->result_array();

        if (empty($results)) {
            echo "No boundaries imported yet.\n\n";
            return;
        }

        foreach ($results as $row) {
            echo "Watershed: {$row['nama_ws']} (ws_id={$row['ws_id']})\n";
            echo "  Source File: {$row['boundary_source']}\n";
            echo "  Geometry Type: {$row['geometry_type']}\n";
            echo "  DAS Name: {$row['das_name']}\n";
            echo "  Area (ha): " . number_format($row['das_luas_ha'], 2) . "\n";
            echo "  Imported At: {$row['boundary_imported_at']}\n";
            echo "  Boundary Stored: {$row['boundary_stored']}\n\n";
        }
    }

    /**
     * Get GeoJSON for specific watershed
     */
    public function get_boundary_geojson($ws_id)
    {
        $sql = "SELECT geom FROM m_wilayah_sungai WHERE ws_id = " . intval($ws_id);
        $query = $this->CI->db->query($sql);
        $result = $query->row_array();

        if ($result && $result['geom']) {
            return json_decode($result['geom'], true);
        }

        return null;
    }
}
