-- Transactional Table: Upload GeoJSON
-- Created: 2024
-- Description: Track GeoJSON file uploads and processing

-- Create sequence
CREATE SEQUENCE seq_upload_id START WITH 1 INCREMENT BY 1;

CREATE TABLE tbl_upload_geojson (
    upload_id NUMBER PRIMARY KEY,
    user_id NUMBER NOT NULL,
    ws_id NUMBER(2) NOT NULL,
    nama_file VARCHAR2(255) NOT NULL,
    ukuran_file NUMBER,
    format_file VARCHAR2(20),
    jumlah_features NUMBER,
    status_upload VARCHAR2(50),
    status_proses VARCHAR2(50),
    pesan_error VARCHAR2(1000),
    geojson_raw CLOB,
    tanggal_upload TIMESTAMP DEFAULT SYSDATE,
    tanggal_proses TIMESTAMP,
    diproses_oleh NUMBER,
    is_active NUMBER(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT SYSDATE,
    updated_at TIMESTAMP DEFAULT SYSDATE,
    CONSTRAINT fk_ug_user FOREIGN KEY (user_id) REFERENCES tbl_user(user_id),
    CONSTRAINT fk_ug_ws FOREIGN KEY (ws_id) REFERENCES m_wilayah_sungai(ws_id)
);

-- ============================================
-- CREATE INDEXES
-- ============================================
-- Create indexes
CREATE INDEX idx_ug_user ON tbl_upload_geojson(user_id);
CREATE INDEX idx_ug_ws ON tbl_upload_geojson(ws_id);
CREATE INDEX idx_ug_status ON tbl_upload_geojson(status_upload);
CREATE INDEX idx_ug_created ON tbl_upload_geojson(created_at);

COMMIT;
