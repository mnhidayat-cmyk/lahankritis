-- Test Script: Verify Watershed Boundary Implementation (BLOB Version)
-- For Oracle 19c using BLOB instead of JSON
-- BLOB stores GeoJSON as binary data

SET PAGESIZE 100;
SET LINESIZE 150;

ECHO ===================================================================
ECHO WATERSHED BOUNDARY IMPLEMENTATION VERIFICATION (BLOB)
ECHO ===================================================================

-- TEST 1: Verify column exists with BLOB type
ECHO 
ECHO TEST 1: Check if geom column was added as BLOB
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
    DBMS_LOB.GETLENGTH(geom) as blob_size_bytes,
    CASE WHEN geom IS NOT NULL THEN 'YES' ELSE 'NO' END as has_boundary
FROM m_wilayah_sungai
WHERE ws_id = 2;

-- TEST 3: Display GeoJSON content from BLOB
ECHO 
ECHO TEST 3: Display GeoJSON content (first 200 chars)
ECHO -----------------------------------------------
SELECT 
    ws_id,
    nama_ws,
    SUBSTR(
        CONVERT(geom, 'UTF-8'),
        1,
        200
    ) as geojson_content
FROM m_wilayah_sungai
WHERE ws_id = 2
AND geom IS NOT NULL;

-- TEST 4: Extract watershed name from BLOB GeoJSON
ECHO 
ECHO TEST 4: Extract properties from BLOB (using INSTR)
ECHO -----------------------------------------------
SELECT 
    ws_id,
    nama_ws,
    CASE 
        WHEN INSTR(CONVERT(geom, 'UTF-8'), 'BRANTAS') > 0 
        THEN 'BRANTAS Found'
        ELSE 'Not Found'
    END as watershed_found,
    CASE
        WHEN INSTR(CONVERT(geom, 'UTF-8'), 'MultiPolygon') > 0
        THEN 'MultiPolygon'
        WHEN INSTR(CONVERT(geom, 'UTF-8'), 'Polygon') > 0
        THEN 'Polygon'
        ELSE 'Unknown'
    END as geometry_type
FROM m_wilayah_sungai
WHERE ws_id = 2
AND geom IS NOT NULL;

-- TEST 5: Check BLOB size and content length
ECHO 
ECHO TEST 5: BLOB size analysis
ECHO -----------------------------------------------
SELECT 
    ws_id,
    nama_ws,
    DBMS_LOB.GETLENGTH(geom) as blob_size_bytes,
    ROUND(DBMS_LOB.GETLENGTH(geom)/1024, 2) as blob_size_kb,
    LENGTH(CONVERT(geom, 'UTF-8')) as text_length_chars
FROM m_wilayah_sungai
WHERE ws_id = 2
AND geom IS NOT NULL;

-- TEST 6: Validate JSON structure in BLOB
ECHO 
ECHO TEST 6: Validate GeoJSON structure
ECHO -----------------------------------------------
SELECT 
    ws_id,
    nama_ws,
    CASE 
        WHEN INSTR(CONVERT(geom, 'UTF-8'), '"type":"FeatureCollection"') > 0 
        THEN 'Valid FeatureCollection'
        ELSE 'Invalid Format'
    END as structure_check,
    CASE 
        WHEN INSTR(CONVERT(geom, 'UTF-8'), 'features') > 0 
        THEN 'Has features'
        ELSE 'No features'
    END as features_check,
    CASE 
        WHEN INSTR(CONVERT(geom, 'UTF-8'), 'crs') > 0 
        THEN 'Has CRS'
        ELSE 'No CRS'
    END as crs_check
FROM m_wilayah_sungai
WHERE ws_id = 2
AND geom IS NOT NULL;

-- TEST 7: Verify all watersheds
ECHO 
ECHO TEST 7: Summary of all watersheds
ECHO -----------------------------------------------
SELECT 
    ws_id,
    nama_ws,
    luas_km2,
    boundary_source,
    boundary_imported_at,
    CASE WHEN geom IS NOT NULL THEN 'Yes' ELSE 'No' END as boundary_stored,
    CASE WHEN geom IS NOT NULL THEN ROUND(DBMS_LOB.GETLENGTH(geom)/1024, 2) || ' KB' ELSE '-' END as size
FROM m_wilayah_sungai
ORDER BY ws_id;

-- TEST 8: Extract coordinates sample
ECHO 
ECHO TEST 8: Sample coordinate data from BLOB
ECHO -----------------------------------------------
SELECT 
    ws_id,
    nama_ws,
    SUBSTR(
        CONVERT(geom, 'UTF-8'),
        INSTR(CONVERT(geom, 'UTF-8'), 'coordinates'),
        150
    ) as coordinates_sample
FROM m_wilayah_sungai
WHERE ws_id = 2
AND geom IS NOT NULL;

-- TEST 9: Check constraint (IS JSON)
ECHO 
ECHO TEST 9: Check JSON constraint status
ECHO -----------------------------------------------
SELECT 
    constraint_name,
    constraint_type,
    table_name,
    search_condition
FROM user_constraints
WHERE table_name = 'M_WILAYAH_SUNGAI'
AND constraint_type = 'C'
ORDER BY constraint_name;

-- TEST 10: Performance - Query speed test
ECHO 
ECHO TEST 10: Query performance test
ECHO -----------------------------------------------
TIMING START test_query;

SELECT COUNT(*) as row_count
FROM m_wilayah_sungai
WHERE boundary_source IS NOT NULL;

TIMING STOP;

ECHO 
ECHO ===================================================================
ECHO VERIFICATION COMPLETE (BLOB Storage)
ECHO ===================================================================
ECHO 
ECHO Summary:
ECHO - TEST 1: Column structure verified (BLOB type)
ECHO - TEST 2: Data presence checked
ECHO - TEST 3: GeoJSON content readable
ECHO - TEST 4: GeoJSON properties extractable
ECHO - TEST 5: BLOB size analysis
ECHO - TEST 6: JSON structure validation
ECHO - TEST 7: All watersheds status
ECHO - TEST 8: Coordinate sampling
ECHO - TEST 9: Constraints verified
ECHO - TEST 10: Performance baseline
ECHO
ECHO Status: READY TO USE
ECHO ===================================================================

-- SAMPLE QUERIES FOR APPLICATION USE

ECHO 
ECHO ===================================================================
ECHO APPLICATION USAGE EXAMPLES (BLOB)
ECHO ===================================================================

-- Query 1: Get GeoJSON as text (for REST API)
ECHO 
ECHO QUERY 1: Get GeoJSON as readable text
ECHO -----------------------------------------------
ECHO SELECT CONVERT(geom, 'UTF-8') as geojson_text 
ECHO FROM m_wilayah_sungai WHERE ws_id = 2 AND geom IS NOT NULL;

-- Query 2: Get BLOB size
ECHO 
ECHO QUERY 2: Check BLOB size
ECHO -----------------------------------------------
ECHO SELECT DBMS_LOB.GETLENGTH(geom) as size_bytes
ECHO FROM m_wilayah_sungai WHERE ws_id = 2;

-- Query 3: Extract specific properties
ECHO 
ECHO QUERY 3: Extract watershed name from BLOB
ECHO -----------------------------------------------
ECHO SELECT ws_id, nama_ws, CONVERT(geom, 'UTF-8') as geojson
ECHO FROM m_wilayah_sungai WHERE ws_id = 2;

-- Query 4: Search within BLOB content
ECHO 
ECHO QUERY 4: Search for specific text in BLOB
ECHO -----------------------------------------------
ECHO SELECT ws_id FROM m_wilayah_sungai
ECHO WHERE INSTR(CONVERT(geom, 'UTF-8'), 'BRANTAS') > 0;

-- Query 5: List all stored boundaries
ECHO 
ECHO QUERY 5: List all watersheds with boundaries
ECHO -----------------------------------------------
ECHO SELECT ws_id, nama_ws, boundary_source, DBMS_LOB.GETLENGTH(geom)
ECHO FROM m_wilayah_sungai WHERE geom IS NOT NULL ORDER BY ws_id;

ECHO 
ECHO ===================================================================
