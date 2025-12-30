-- Master Table: Wilayah Sungai (River Watersheds)
-- Created: 2024
-- Description: Master data for 5 river watersheds in Indonesia

-- Create sequence for ws_id
CREATE SEQUENCE seq_wilayah_sungai_id START WITH 1 INCREMENT BY 1;

CREATE TABLE m_wilayah_sungai (
    ws_id NUMBER PRIMARY KEY,
    nama_ws VARCHAR2(100) NOT NULL UNIQUE,
    singkatan VARCHAR2(20) NOT NULL UNIQUE,
    deskripsi VARCHAR2(500),
    lokasi_utama VARCHAR2(200),
    luas_km2 NUMBER(10,2),
    is_active NUMBER(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT SYSDATE,
    updated_at TIMESTAMP DEFAULT SYSDATE,
    created_by VARCHAR2(50),
    updated_by VARCHAR2(50)
);

-- Create index
CREATE INDEX idx_m_ws_active ON m_wilayah_sungai(is_active);

-- Insert master data for 5 watersheds
INSERT INTO m_wilayah_sungai (ws_id, nama_ws, singkatan, deskripsi, lokasi_utama, luas_km2, is_active, created_by, updated_by)
VALUES (seq_wilayah_sungai_id.NEXTVAL, 'Bengawan Solo', 'BS', 'Sungai terpanjang di Pulau Jawa', 'Jawa Tengah - Jawa Timur', 16465, 1, 'SYSTEM', 'SYSTEM');

INSERT INTO m_wilayah_sungai (ws_id, nama_ws, singkatan, deskripsi, lokasi_utama, luas_km2, is_active, created_by, updated_by)
VALUES (seq_wilayah_sungai_id.NEXTVAL, 'Brantas', 'BT', 'Sungai penting di Jawa Timur', 'Jawa Timur', 11800, 1, 'SYSTEM', 'SYSTEM');

INSERT INTO m_wilayah_sungai (ws_id, nama_ws, singkatan, deskripsi, lokasi_utama, luas_km2, is_active, created_by, updated_by)
VALUES (seq_wilayah_sungai_id.NEXTVAL, 'Citarum-Cisangkuy', 'CS', 'Sungai strategis Jawa Barat', 'Jawa Barat', 6745, 1, 'SYSTEM', 'SYSTEM');

INSERT INTO m_wilayah_sungai (ws_id, nama_ws, singkatan, deskripsi, lokasi_utama, luas_km2, is_active, created_by, updated_by)
VALUES (seq_wilayah_sungai_id.NEXTVAL, 'Serayu-Bogowonto', 'SB', 'Sungai di perbatasan Jateng-DIY', 'Jawa Tengah - DIY', 9543, 1, 'SYSTEM', 'SYSTEM');

INSERT INTO m_wilayah_sungai (ws_id, nama_ws, singkatan, deskripsi, lokasi_utama, luas_km2, is_active, created_by, updated_by)
VALUES (seq_wilayah_sungai_id.NEXTVAL, 'Toba', 'TB', 'Sungai di Sumatera Utara', 'Sumatera Utara', 13143, 1, 'SYSTEM', 'SYSTEM');

COMMIT;
