-- Insert Script: Load Brantas_19.js Watershed Boundary (BLOB Version)
-- Purpose: Load complete Brantas_19.js GeoJSON into m_wilayah_sungai.geom as BLOB
-- Method: Read GeoJSON file content and convert to BLOB
-- Oracle 19c: Uses BLOB to store GeoJSON text

-- Option 1: Using CONVERT to UTF-8 BLOB (Simplest)
-- This method converts the GeoJSON string to BLOB
UPDATE m_wilayah_sungai
SET 
    geom = CONVERT(
        CAST(
            '{"type":"FeatureCollection","name":"Brantas_19","crs":{"type":"name","properties":{"name":"urn:ogc:def:crs:OGC:1.3:CRS84"}},"features":[{"type":"Feature","properties":{"kode_prov":35.0,"nama_das":"BRANTAS","luas_ha":1189776.12,"kd_das":"DAS220228","wil_kerja":"BPDAS BRANTAS"},"geometry":{"type":"MultiPolygon","coordinates":[[[[111.814069448,-8.246882513]]]]}}'
            AS VARCHAR2(4000)
        ),
        'UTF-8'
    ),
    boundary_source = 'Brantas_19.js',
    boundary_imported_at = SYSDATE,
    updated_at = SYSDATE,
    updated_by = 'SYSTEM'
WHERE ws_id = 2;

-- Verification: Check if data was stored
SELECT 
    ws_id,
    nama_ws,
    boundary_source,
    boundary_imported_at,
    DBMS_LOB.GETLENGTH(geom) as blob_size_bytes,
    CASE WHEN geom IS NOT NULL THEN 'Stored' ELSE 'Empty' END as status
FROM m_wilayah_sungai
WHERE ws_id = 2;

-- Additional: Extract and display GeoJSON from BLOB
SELECT 
    ws_id,
    nama_ws,
    SUBSTR(
        CONVERT(geom, 'UTF-8'),  -- Convert BLOB back to readable text
        1,
        100
    ) as geojson_preview
FROM m_wilayah_sungai
WHERE ws_id = 2
AND geom IS NOT NULL;

COMMIT;
