-- Master Table: Jenis Vegetasi
-- Created: 2024
-- Description: Types of vegetation for land classification

-- Create sequence for vegetasi_id
CREATE SEQUENCE seq_jenis_vegetasi_id START WITH 1 INCREMENT BY 1;

CREATE TABLE m_jenis_vegetasi (
    vegetasi_id NUMBER PRIMARY KEY,
    nama_vegetasi VARCHAR2(100) NOT NULL,
    deskripsi VARCHAR2(500),
    kode_vegetasi VARCHAR2(20),
    is_active NUMBER(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT SYSDATE,
    updated_at TIMESTAMP DEFAULT SYSDATE
);

-- Insert vegetation types
INSERT INTO m_jenis_vegetasi (vegetasi_id, nama_vegetasi, deskripsi, kode_vegetasi)
VALUES (seq_jenis_vegetasi_id.NEXTVAL, 'Hutan Rapat', 'Tutupan hutan lebat (density > 70%)', 'HR');

INSERT INTO m_jenis_vegetasi (vegetasi_id, nama_vegetasi, deskripsi, kode_vegetasi)
VALUES (seq_jenis_vegetasi_id.NEXTVAL, 'Hutan Sedang', 'Tutupan hutan sedang (40-70%)', 'HS');

INSERT INTO m_jenis_vegetasi (vegetasi_id, nama_vegetasi, deskripsi, kode_vegetasi)
VALUES (seq_jenis_vegetasi_id.NEXTVAL, 'Hutan Jarang', 'Tutupan hutan jarang (density < 40%)', 'HJ');

INSERT INTO m_jenis_vegetasi (vegetasi_id, nama_vegetasi, deskripsi, kode_vegetasi)
VALUES (seq_jenis_vegetasi_id.NEXTVAL, 'Semak Belukar', 'Area dengan semak dan belukar', 'SB');

INSERT INTO m_jenis_vegetasi (vegetasi_id, nama_vegetasi, deskripsi, kode_vegetasi)
VALUES (seq_jenis_vegetasi_id.NEXTVAL, 'Pertanian', 'Lahan pertanian / perkebunan', 'PT');

INSERT INTO m_jenis_vegetasi (vegetasi_id, nama_vegetasi, deskripsi, kode_vegetasi)
VALUES (seq_jenis_vegetasi_id.NEXTVAL, 'Padang Rumput', 'Area padang rumput / grassland', 'PR');

INSERT INTO m_jenis_vegetasi (vegetasi_id, nama_vegetasi, deskripsi, kode_vegetasi)
VALUES (seq_jenis_vegetasi_id.NEXTVAL, 'Lahan Kosong', 'Lahan kosong / tidak tervegetasi', 'LK');

INSERT INTO m_jenis_vegetasi (vegetasi_id, nama_vegetasi, deskripsi, kode_vegetasi)
VALUES (seq_jenis_vegetasi_id.NEXTVAL, 'Terbangun', 'Area terbangun / perkotaan', 'TB');

COMMIT;
