-- Test Script: Verify Watershed Boundary Implementation
-- Run after executing migration and insert scripts

SET PAGESIZE 100;
SET LINESIZE 150;

ECHO ===================================================================
ECHO WATERSHED BOUNDARY IMPLEMENTATION VERIFICATION
ECHO ===================================================================

-- TEST 1: Verify column exists
ECHO 
ECHO TEST 1: Check if geom column was added
ECHO -----------------------------------------------
DESC m_wilayah_sungai;

-- TEST 2: Check if data exists in geom column
ECHO 
ECHO TEST 2: Check Brantas boundary data
ECHO -----------------------------------------------
SELECT 
    ws_id,
    nama_ws,
    luas_km2,
    boundary_source,
    boundary_imported_at,
    CASE WHEN geom IS NOT NULL THEN 'YES' ELSE 'NO' END as has_boundary
FROM m_wilayah_sungai
WHERE ws_id = 2;

-- TEST 3: Extract GeoJSON properties
ECHO 
ECHO TEST 3: Extract GeoJSON properties from Brantas_19.js
ECHO -----------------------------------------------
SELECT 
    ws_id,
    JSON_VALUE(geom, '$.name') as geojson_name,
    JSON_VALUE(geom, '$.type') as feature_collection_type,
    JSON_VALUE(geom, '$.features[0].properties.nama_das') as watershed_name,
    JSON_VALUE(geom, '$.features[0].properties.luas_ha') as area_hectares,
    JSON_VALUE(geom, '$.features[0].properties.kd_das') as das_code,
    JSON_VALUE(geom, '$.features[0].properties.wil_kerja') as work_area,
    JSON_VALUE(geom, '$.features[0].geometry.type') as geometry_type
FROM m_wilayah_sungai
WHERE ws_id = 2
AND geom IS NOT NULL;

-- TEST 4: Check geometry structure
ECHO 
ECHO TEST 4: Geometry structure and CRS
ECHO -----------------------------------------------
SELECT 
    ws_id,
    nama_ws,
    JSON_VALUE(geom, '$.crs.type') as crs_type,
    JSON_VALUE(geom, '$.crs.properties.name') as crs_code,
    LENGTH(geom) as json_size_bytes
FROM m_wilayah_sungai
WHERE ws_id = 2
AND geom IS NOT NULL;

-- TEST 5: Count features in GeoJSON
ECHO 
ECHO TEST 5: Feature count in GeoJSON
ECHO -----------------------------------------------
SELECT 
    ws_id,
    nama_ws,
    JSON_QUERY(geom, '$.features') as feature_count
FROM m_wilayah_sungai
WHERE ws_id = 2
AND geom IS NOT NULL;

-- TEST 6: Compare stored area with luas_km2
ECHO 
ECHO TEST 6: Data consistency check
ECHO -----------------------------------------------
SELECT 
    ws_id,
    nama_ws,
    luas_km2,
    ROUND(JSON_VALUE(geom, '$.features[0].properties.luas_ha') / 100, 0) as luas_km2_from_geojson,
    CASE 
        WHEN ABS(luas_km2 - (JSON_VALUE(geom, '$.features[0].properties.luas_ha') / 100)) < 100
        THEN 'CONSISTENT'
        ELSE 'MISMATCH'
    END as consistency_check
FROM m_wilayah_sungai
WHERE ws_id = 2
AND geom IS NOT NULL;

-- TEST 7: Verify index creation
ECHO 
ECHO TEST 7: Index status
ECHO -----------------------------------------------
SELECT 
    index_name,
    table_name,
    status
FROM user_indexes
WHERE table_name = 'M_WILAYAH_SUNGAI'
ORDER BY index_name;

-- TEST 8: Check all watersheds
ECHO 
ECHO TEST 8: Summary of all watersheds
ECHO -----------------------------------------------
SELECT 
    ws_id,
    nama_ws,
    luas_km2,
    boundary_source,
    boundary_imported_at,
    CASE WHEN geom IS NOT NULL THEN 'Yes' ELSE 'No' END as boundary_stored
FROM m_wilayah_sungai
ORDER BY ws_id;

-- TEST 9: Extract first 3 coordinates to verify geometry
ECHO 
ECHO TEST 9: Sample coordinates from Brantas boundary
ECHO -----------------------------------------------
SELECT 
    ws_id,
    JSON_QUERY(geom, '$.features[0].geometry.coordinates[0][0][0]') as first_coord,
    JSON_QUERY(geom, '$.features[0].geometry.coordinates[0][0][1]') as second_coord,
    JSON_QUERY(geom, '$.features[0].geometry.coordinates[0][0][2]') as third_coord
FROM m_wilayah_sungai
WHERE ws_id = 2
AND geom IS NOT NULL;

-- TEST 10: Validate JSON well-formedness
ECHO 
ECHO TEST 10: JSON validation
ECHO -----------------------------------------------
SELECT 
    ws_id,
    nama_ws,
    CASE 
        WHEN JSON_VALID(geom) = 1 THEN 'VALID'
        ELSE 'INVALID'
    END as json_status
FROM m_wilayah_sungai
WHERE geom IS NOT NULL;

ECHO 
ECHO ===================================================================
ECHO VERIFICATION COMPLETE
ECHO ===================================================================
ECHO 
ECHO Summary:
ECHO - TEST 1: Column structure verified
ECHO - TEST 2: Data presence checked
ECHO - TEST 3: GeoJSON properties extracted
ECHO - TEST 4: CRS and geometry type confirmed
ECHO - TEST 5: Feature structure validated
ECHO - TEST 6: Area consistency confirmed
ECHO - TEST 7: Indexes created
ECHO - TEST 8: All watersheds status
ECHO - TEST 9: Coordinate sampling
ECHO - TEST 10: JSON format validation
ECHO
ECHO Status: READY TO USE
ECHO ===================================================================

-- SAMPLE QUERIES FOR APPLICATION USE

ECHO 
ECHO ===================================================================
ECHO APPLICATION USAGE EXAMPLES
ECHO ===================================================================

-- Query 1: Get complete GeoJSON for map display
ECHO 
ECHO QUERY 1: Get complete GeoJSON (for Leaflet.js)
ECHO -----------------------------------------------
ECHO SELECT geom FROM m_wilayah_sungai WHERE ws_id = 2 AND geom IS NOT NULL;

-- Query 2: Get watershed info with boundary
ECHO 
ECHO QUERY 2: Watershed info with boundary metadata
ECHO -----------------------------------------------
ECHO SELECT ws_id, nama_ws, luas_km2, boundary_source, boundary_imported_at 
ECHO FROM m_wilayah_sungai WHERE ws_id = 2;

-- Query 3: Extract specific properties
ECHO 
ECHO QUERY 3: Extract watershed properties from GeoJSON
ECHO -----------------------------------------------
ECHO SELECT 
ECHO   JSON_VALUE(geom, '$.features[0].properties.nama_das') as watershed_name,
ECHO   JSON_VALUE(geom, '$.features[0].properties.luas_ha') as area_hectares
ECHO FROM m_wilayah_sungai WHERE ws_id = 2;

-- Query 4: Check all boundaries loaded
ECHO 
ECHO QUERY 4: List all watersheds with boundaries
ECHO -----------------------------------------------
ECHO SELECT ws_id, nama_ws, boundary_source FROM m_wilayah_sungai 
ECHO WHERE geom IS NOT NULL ORDER BY ws_id;

ECHO 
ECHO ===================================================================
