# BLOB Implementation Guide - Brantas_19.js

## Overview

Menggunakan BLOB (Binary Large Object) untuk menyimpan GeoJSON watershed boundaries di Oracle 19c.

## Perbedaan BLOB vs JSON

| Aspek          | BLOB                      | JSON                         |
| -------------- | ------------------------- | ---------------------------- |
| **Tipe Data**  | Binary Large Object       | Native JSON Type             |
| **Oracle 19c** | ✅ Supported              | ⚠️ Requires check constraint |
| **Storage**    | Efisien untuk binary data | Optimized untuk JSON         |
| **Format**     | Text/Binary               | Structured                   |
| **Query**      | SUBSTR, INSTR             | JSON_VALUE, JSON_QUERY       |
| **Conversion** | CONVERT()                 | Native                       |

## Implementation

### 1. Database Migration (BLOB)

```sql
ALTER TABLE m_wilayah_sungai ADD (
    geom BLOB,
    boundary_source VARCHAR2(200),
    boundary_imported_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT check_ws_geom_json CHECK (geom IS JSON)
);
```

**Features**:

- `geom BLOB`: Stores GeoJSON as binary data
- `CHECK (geom IS JSON)`: Ensures only valid JSON stored
- `boundary_source`: Tracks source file
- `boundary_imported_at`: Records import time

### 2. Insert GeoJSON into BLOB

```sql
UPDATE m_wilayah_sungai
SET
    geom = CONVERT(
        CAST('{"type":"FeatureCollection",...}' AS VARCHAR2(4000)),
        'UTF-8'
    ),
    boundary_source = 'Brantas_19.js',
    boundary_imported_at = SYSDATE
WHERE ws_id = 2;
```

### 3. Read GeoJSON from BLOB

**Get as readable text**:

```sql
SELECT CONVERT(geom, 'UTF-8') as geojson_text
FROM m_wilayah_sungai WHERE ws_id = 2;
```

**Get BLOB size**:

```sql
SELECT DBMS_LOB.GETLENGTH(geom) as size_bytes
FROM m_wilayah_sungai WHERE ws_id = 2;
```

**Search within BLOB**:

```sql
SELECT ws_id, nama_ws
FROM m_wilayah_sungai
WHERE INSTR(CONVERT(geom, 'UTF-8'), 'BRANTAS') > 0;
```

## PHP Implementation

### Store BLOB

```php
$geojson_content = file_get_contents('lahankritis/data/Brantas_19.js');

$update_data = [
    'geom' => $geojson_content,  // Stored as BLOB
    'boundary_source' => 'Brantas_19.js',
    'boundary_imported_at' => date('Y-m-d H:i:s')
];

$this->db->where('ws_id', 2);
$this->db->update('m_wilayah_sungai', $update_data);
```

### Retrieve BLOB

```php
public function get_boundary_geojson($ws_id) {
    $sql = "SELECT geom FROM m_wilayah_sungai
            WHERE ws_id = " . intval($ws_id) . "
            AND geom IS NOT NULL";

    $query = $this->db->query($sql);
    $result = $query->row_array();

    if ($result['geom']) {
        return json_decode($result['geom'], true);
    }
    return null;
}
```

## JavaScript (Leaflet)

```javascript
fetch("/api/wilayah-sungai/2/boundary")
	.then((r) => r.json())
	.then((geojson) => {
		L.geoJSON(geojson, {
			style: { color: "#2196F3", weight: 2, opacity: 0.7 },
		}).addTo(map);
	});
```

## Quick Execution

### Step 1: Migrate

```bash
sqlplus admin/password@ORCL @application/migrations/011_add_geometry_to_m_wilayah_sungai_table.sql
```

### Step 2: Insert Brantas Data

```bash
sqlplus admin/password@ORCL @application/migrations/012_insert_brantas_watershed_boundary_blob.sql
```

### Step 3: Test

```bash
sqlplus admin/password@ORCL @application/migrations/test_watershed_boundary_blob.sql
```

## Verification

**Check data stored**:

```sql
SELECT ws_id, boundary_source, DBMS_LOB.GETLENGTH(geom) as size
FROM m_wilayah_sungai WHERE ws_id = 2;

-- Expected: 2 | Brantas_19.js | [file size in bytes]
```

**Extract content**:

```sql
SELECT SUBSTR(CONVERT(geom, 'UTF-8'), 1, 100) as preview
FROM m_wilayah_sungai WHERE ws_id = 2;

-- Expected: {"type":"FeatureCollection",...
```

## Files (BLOB Version)

| File                                             | Purpose             |
| ------------------------------------------------ | ------------------- |
| `011_add_geometry_to_m_wilayah_sungai_table.sql` | Add BLOB column     |
| `012_insert_brantas_watershed_boundary_blob.sql` | Insert Brantas data |
| `test_watershed_boundary_blob.sql`               | Test & verify       |
| `Watershed_boundary_seeder.php`                  | Automated import    |

## Complete Data Example

**Stored in BLOB**:

```
{"type":"FeatureCollection","name":"Brantas_19",...,"geometry":{"type":"MultiPolygon","coordinates":[[[[111.814,-8.246],...]]]}
```

**Size**: ~100-200 KB per watershed  
**Format**: UTF-8 encoded text/binary  
**CRS**: WGS84 (EPSG:4326)

## Usage in Application

### Model Method

```php
public function get_boundary_geojson($ws_id) {
    $sql = "SELECT geom FROM m_wilayah_sungai WHERE ws_id = ?";
    $result = $this->db->query($sql, [$ws_id])->row_array();
    return json_decode($result['geom'], true);
}
```

### Controller

```php
public function get_boundary($ws_id) {
    $boundary = $this->wilayah_sungai_model->get_boundary_geojson($ws_id);
    $this->response($boundary);
}
```

## Next Steps

1. ✅ Execute migration scripts
2. ✅ Verify with test script
3. ✅ Create API endpoint
4. ✅ Display on Leaflet map
5. ⏳ Import all watersheds

---

**Status**: Ready to Deploy  
**Oracle Version**: 19c+  
**Storage Type**: BLOB  
**Format**: GeoJSON + UTF-8 encoding
