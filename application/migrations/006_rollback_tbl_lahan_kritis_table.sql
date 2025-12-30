-- Hapus semua objek lama
BEGIN
   FOR r IN (SELECT index_name FROM user_indexes WHERE table_name = 'TBL_LAHAN_KRITIS') LOOP
      EXECUTE IMMEDIATE 'DROP INDEX ' || r.index_name;
   END LOOP;
EXCEPTION WHEN OTHERS THEN NULL;
END;
/

BEGIN
   EXECUTE IMMEDIATE 'DROP TABLE tbl_lahan_kritis CASCADE CONSTRAINTS';
EXCEPTION WHEN OTHERS THEN NULL;
END;
/

BEGIN
   EXECUTE IMMEDIATE 'DROP SEQUENCE seq_lahan_kritis_id';
EXCEPTION WHEN OTHERS THEN NULL;
END;
/

-- Recreate Sequence
CREATE SEQUENCE seq_lahan_kritis_id START WITH 1 INCREMENT BY 1;

-- Recreate Table
CREATE TABLE tbl_lahan_kritis (
    lahan_kritis_id NUMBER PRIMARY KEY,
    ws_id NUMBER(2) NOT NULL,
    kategori_id NUMBER(2) NOT NULL,
    vegetasi_id NUMBER(2),
    nama_area VARCHAR2(200) NOT NULL,
    deskripsi VARCHAR2(1000),
    koordinat_lon NUMBER(12,8),
    koordinat_lat NUMBER(12,8),
    geom SDO_GEOMETRY,
    luas_m2 NUMBER(15,2),
    luas_hektar NUMBER(10,2),
    penyebab_kritis VARCHAR2(500),
    tingkat_kerusakan NUMBER(3),
    kondisi_saat_ini VARCHAR2(1000),
    rencana_aksi VARCHAR2(1000),
    status_aksi VARCHAR2(50),
    tanggal_survey DATE,
    surveyor_id NUMBER,
    data_source VARCHAR2(100),
    upload_id NUMBER,
    is_verified NUMBER(1) DEFAULT 0,
    verified_by NUMBER,
    verified_at TIMESTAMP,
    is_active NUMBER(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT SYSDATE,
    updated_at TIMESTAMP DEFAULT SYSDATE,
    created_by VARCHAR2(50),
    updated_by VARCHAR2(50)
    -- Pastikan tabel m_wilayah_sungai dan m_kategori_kritis sudah ada
    -- CONSTRAINT fk_lk_ws FOREIGN KEY (ws_id) REFERENCES m_wilayah_sungai(ws_id),
    -- CONSTRAINT fk_lk_kategori FOREIGN KEY (kategori_id) REFERENCES m_kategori_kritis(kategori_id)
);

-- Recreate Indexes
CREATE INDEX idx_lk_ws ON tbl_lahan_kritis(ws_id);
CREATE INDEX idx_lk_kategori ON tbl_lahan_kritis(kategori_id);
CREATE INDEX idx_lk_vegetasi ON tbl_lahan_kritis(vegetasi_id);
CREATE INDEX idx_lk_active ON tbl_lahan_kritis(is_active);
CREATE INDEX idx_lk_verified ON tbl_lahan_kritis(is_verified);
CREATE INDEX idx_lk_created ON tbl_lahan_kritis(created_at);

COMMIT;

-- Verifikasi (Jalankan satu per satu jika di Navicat)
SELECT table_name FROM user_tables WHERE table_name = 'TBL_LAHAN_KRITIS';
SELECT sequence_name FROM user_sequences WHERE sequence_name = 'SEQ_LAHAN_KRITIS_ID';