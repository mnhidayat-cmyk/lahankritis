# Watershed Boundary Import Guide

## Overview

Script ini mengimport data batas wilayah sungai dari GeoJSON files ke dalam database, memungkinkan spatial queries dan visualisasi boundary di map.

## Files

```
application/migrations/
├── 011_add_geometry_to_m_wilayah_sungai_table.sql    (ALTER TABLE)
└── 012_insert_brantas_watershed_boundary_complete.sql (INSERT DATA)

application/models/seeders/
└── Watershed_boundary_seeder.php (Automated seeder)

lahankritis/data/
├── Brantas_19.js           (Source GeoJSON)
├── BrantasKritis_21.js
├── BrantasRiver_22.js
└── [Other watershed files]
```

## Implementation Steps

### Step 1: Execute Migration (Add geom column)

```sql
@application/migrations/011_add_geometry_to_m_wilayah_sungai_table.sql
```

Output:

```
Table altered.
Index created.
Index created.
Comments created.
Commit complete.
```

Verification:

```sql
DESC m_wilayah_sungai;
```

Expected columns:

- `geom` (JSON)
- `boundary_source` (VARCHAR2)
- `boundary_imported_at` (TIMESTAMP)

### Step 2: Execute Insert Script (Load Brantas boundary)

**Option A: Using SQL Script**

```sql
@application/migrations/012_insert_brantas_watershed_boundary_complete.sql
```

This will:

1. Load complete Brantas_19.js GeoJSON into m_wilayah_sungai.geom (JSON)
2. Set boundary_source = 'Brantas_19.js'
3. Record import timestamp
4. Run verification query

Expected output:

```
ws_id | nama_ws | luas_km2 | boundary_source | geojson_nama | geojson_luas | geometry_type
------|---------|----------|-----------------|--------------|--------------|---------------
  2   | Brantas |  11800   | Brantas_19.js   | Brantas_19   | 1189776.12   | MultiPolygon
```

**Option B: Using PHP Seeder (Automated)**

From CLI:

```bash
php index.php cli/seeders/watershed_boundary_seeder
```

From CodeIgniter:

```php
$this->load->model('seeders/Watershed_boundary_seeder');
$seeder = new Watershed_boundary_seeder();
$seeder->run();
$seeder->verify();
```

### Step 3: Verify Import

#### Query 1: Check if boundary stored

```sql
SELECT
    ws_id,
    nama_ws,
    boundary_source,
    boundary_imported_at,
    CASE WHEN geom IS NOT NULL THEN 'Stored' ELSE 'Missing' END as status
FROM m_wilayah_sungai;
```

#### Query 2: Extract GeoJSON properties

```sql
SELECT
    ws_id,
    JSON_VALUE(geom, '$.features[0].properties.nama_das') as watershed_name,
    JSON_VALUE(geom, '$.features[0].properties.luas_ha') as area_hectares,
    JSON_VALUE(geom, '$.features[0].properties.kd_das') as das_code,
    JSON_VALUE(geom, '$.features[0].geometry.type') as geometry_type
FROM m_wilayah_sungai
WHERE ws_id = 2;
```

#### Query 3: Spatial extent (bounding box)

```sql
SELECT
    ws_id,
    nama_ws,
    JSON_QUERY(geom, '$.features[0].geometry.coordinates') as coordinates_sample
FROM m_wilayah_sungai
WHERE ws_id = 2;
```

### Step 4: Use in Application

#### Retrieve boundary in PHP model:

```php
class Wilayah_sungai_model extends CI_Model {

    public function get_boundary_geojson($ws_id) {
        $sql = "SELECT ws_id, nama_ws, geom, boundary_source
                FROM m_wilayah_sungai
                WHERE ws_id = " . intval($ws_id) . "
                AND geom IS NOT NULL";

        $query = $this->db->query($sql);
        $result = $query->row_array();

        if ($result && $result['geom']) {
            return [
                'ws_id' => $result['ws_id'],
                'nama_ws' => $result['nama_ws'],
                'source' => $result['boundary_source'],
                'geojson' => json_decode($result['geom'], true)
            ];
        }

        return null;
    }
}
```

#### Use in Leaflet Map:

```javascript
// Get Brantas boundary
$.ajax({
	url: "/api/v1/wilayah-sungai/2/boundary",
	method: "GET",
	success: function (data) {
		var geojson = data.geojson;
		var layer = L.geoJSON(geojson, {
			style: {
				color: "#2196F3",
				weight: 2,
				opacity: 0.7,
				fillOpacity: 0.1,
			},
		}).addTo(map);

		map.fitBounds(layer.getBounds());
	},
});
```

## Data Structure

### m_wilayah_sungai Table (Updated)

```sql
Column Name              | Type           | Description
------------------------|----------------|---------------------------
ws_id                   | NUMBER         | Watershed ID (Primary Key)
nama_ws                 | VARCHAR2(100)  | Watershed name
singkatan               | VARCHAR2(20)   | Abbreviation
deskripsi               | VARCHAR2(500)  | Description
lokasi_utama            | VARCHAR2(200)  | Main location
luas_km2                | NUMBER(10,2)   | Area in km²
geom                    | JSON           | Boundary GeoJSON (NEW)
boundary_source         | VARCHAR2(200)  | Source file (NEW)
boundary_imported_at    | TIMESTAMP      | Import timestamp (NEW)
is_active               | NUMBER(1)      | Active flag
created_at              | TIMESTAMP      | Created timestamp
updated_at              | TIMESTAMP      | Updated timestamp
created_by              | VARCHAR2(50)   | Created by user
updated_by              | VARCHAR2(50)   | Updated by user
```

### GeoJSON Structure in geom Column

```json
{
  "type": "FeatureCollection",
  "name": "Brantas_19",
  "crs": {
    "type": "name",
    "properties": { "name": "urn:ogc:def:crs:OGC:1.3:CRS84" }
  },
  "features": [
    {
      "type": "Feature",
      "properties": {
        "kode_prov": 35.0,
        "nama_das": "BRANTAS",
        "luas_ha": 1189776.12,
        "kd_das": "DAS220228",
        "wil_kerja": "BPDAS BRANTAS"
      },
      "geometry": {
        "type": "MultiPolygon",
        "coordinates": [ ... ]
      }
    }
  ]
}
```

## JSON Query Examples

### Extract Watershed Name from GeoJSON

```sql
SELECT JSON_VALUE(geom, '$.features[0].properties.nama_das') as watershed_name
FROM m_wilayah_sungai
WHERE ws_id = 2;
```

### Extract Area in Hectares

```sql
SELECT JSON_VALUE(geom, '$.features[0].properties.luas_ha') as area_ha
FROM m_wilayah_sungai
WHERE ws_id = 2;
```

### Get Geometry Type

```sql
SELECT JSON_VALUE(geom, '$.features[0].geometry.type') as geometry_type
FROM m_wilayah_sungai
WHERE ws_id = 2;
```

### List All Watersheds with Boundaries

```sql
SELECT
    ws_id,
    nama_ws,
    boundary_source,
    JSON_VALUE(geom, '$.features[0].properties.luas_ha') as area_ha
FROM m_wilayah_sungai
WHERE geom IS NOT NULL
ORDER BY ws_id;
```

## Troubleshooting

### Issue 1: File Not Found Error

```
Error: File not found: lahankritis/data/Brantas_19.js
```

**Solution**: Verify file path and ensure file exists

```bash
# Check file location
dir d:\laragon\www\lahankritis\lahankritis\data\Brantas_19.js

# Or via CodeIgniter
echo FCPATH; // Should output: d:\laragon\www\lahankritis\
```

### Issue 2: JSON Format Error

```
Error: Invalid JSON format in Brantas_19.js
```

**Solution**: Validate GeoJSON syntax

```bash
# Use online validator: https://geojson.io/
# Or test locally:
php -r "echo json_decode(file_get_contents('Brantas_19.js')) ? 'Valid JSON' : 'Invalid JSON';"
```

### Issue 3: Column Already Exists

```
Error: ORA-01430: column being added already exists
```

**Solution**: Column already migrated - skip step 1

### Issue 4: No Data Inserted

```
WHERE condition did not match any rows
```

**Solution**: Verify ws_id = 2 exists in m_wilayah_sungai

```sql
SELECT * FROM m_wilayah_sungai WHERE ws_id = 2;
```

## Performance Considerations

1. **JSON Indexing**: Oracle 12c+ supports JSON search indexes for faster queries

   ```sql
   CREATE SEARCH INDEX idx_m_ws_geom_search ON m_wilayah_sungai(geom)
   FOR JSON;
   ```

2. **Size**: GeoJSON with 1000+ coordinates ≈ 50-200 KB per record

   - JSON can handle efficiently
   - For massive geometries, consider Oracle Spatial (SDO_GEOMETRY)

3. **Query Performance**: JSON_VALUE() and JSON_QUERY() are optimized in Oracle 19c

## Next Steps

1. **Import all watershed boundaries** (not just Brantas)

   - Add mapping for other GeoJSON files
   - Update watershed_mapping array in Seeder

2. **Create API endpoint** to retrieve boundaries

   ```php
   // GET /api/v1/wilayah-sungai/:ws_id/boundary
   public function get_boundary($ws_id) { ... }
   ```

3. **Map visualization** showing watershed boundaries

   - Layer control for each watershed
   - Boundary styling and interactivity

4. **Spatial queries** for intersection/containment
   - Which critical areas fall within Brantas boundary
   - County/province analysis within watershed

## References

- [Oracle JSON Support](https://docs.oracle.com/en/database/oracle/oracle-database/19/adjsn/overview.html)
- [GeoJSON Specification](https://geojson.org/)
- [Leaflet GeoJSON Layer](https://leafletjs.com/examples/geojson/)
