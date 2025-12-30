-- Transactional Table: Real Solo (Existing Conservation Areas - Solution Areas)
-- Created: 2024
-- Description: Areas that have been designated as conservation/solution areas

-- Create sequence
CREATE SEQUENCE seq_real_solo_id START WITH 1 INCREMENT BY 1;

CREATE TABLE tbl_real_solo (
    real_solo_id NUMBER PRIMARY KEY,
    ws_id NUMBER(2) NOT NULL,
    nama_area VARCHAR2(200) NOT NULL,
    deskripsi VARCHAR2(1000),
    tipe_area VARCHAR2(100),
    koordinat_lon NUMBER(12,8),
    koordinat_lat NUMBER(12,8),
    geom SDO_GEOMETRY,
    luas_m2 NUMBER(15,2),
    luas_hektar NUMBER(10,2),
    jumlah_batang NUMBER(10) DEFAULT 0,
    tahun_penetapan NUMBER(4),
    status_penetapan VARCHAR2(100),
    lembaga_pengelola VARCHAR2(200),
    program_konservasi VARCHAR2(500),
    hasil_monitoring VARCHAR2(1000),
    is_active NUMBER(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT SYSDATE,
    updated_at TIMESTAMP DEFAULT SYSDATE,
    created_by VARCHAR2(50),
    updated_by VARCHAR2(50),
    CONSTRAINT fk_rs_ws FOREIGN KEY (ws_id) REFERENCES m_wilayah_sungai(ws_id)
);

-- ============================================
-- CREATE INDEXES (Non-Spatial)
-- ============================================
-- Note: Spatial index (idx_rs_geom) requires Oracle Spatial configuration
-- Uncomment below if Oracle Spatial is properly configured with metadata
-- CREATE INDEX idx_rs_geom ON tbl_real_solo(geom) 
--     INDEXTYPE IS MDSYS.SPATIAL_INDEX
--     PARAMETERS ('sdo_indx_dims=2');

-- Create other indexes
CREATE INDEX idx_rs_ws ON tbl_real_solo(ws_id);
CREATE INDEX idx_rs_active ON tbl_real_solo(is_active);
CREATE INDEX idx_rs_created ON tbl_real_solo(created_at);

COMMIT;
