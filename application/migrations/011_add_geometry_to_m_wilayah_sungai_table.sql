-- Migration: Add Geometry Support to Watershed Master Data
-- Version: Optimized for Oracle 19c (using BLOB for JSON)

-- Step 1: Add columns with appropriate types for 19c
-- Menggunakan BLOB + CHECK IS JSON agar data tersimpan dalam format biner yang efisien
ALTER TABLE m_wilayah_sungai ADD (
    geom BLOB,
    boundary_source VARCHAR2(200),
    boundary_imported_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT check_ws_geom_json CHECK (geom IS JSON)
);

-- Step 2: Create index for boundary source tracking
CREATE INDEX idx_m_ws_boundary_source ON m_wilayah_sungai(boundary_source);

-- Step 3: Add comments
COMMENT ON COLUMN m_wilayah_sungai.geom IS 'Watershed boundary geometry in GeoJSON format (Stored as BLOB with JSON constraint)';
COMMENT ON COLUMN m_wilayah_sungai.boundary_source IS 'Source GeoJSON file (e.g., Brantas_19.js)';
COMMENT ON COLUMN m_wilayah_sungai.boundary_imported_at IS 'Timestamp when boundary was imported';

COMMIT;