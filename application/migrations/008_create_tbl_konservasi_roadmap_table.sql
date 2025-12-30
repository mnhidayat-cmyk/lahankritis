-- Transactional Table: Konservasi Roadmap
-- Created: 2024
-- Description: Conservation action plans and roadmaps

-- Create sequence
CREATE SEQUENCE seq_roadmap_id START WITH 1 INCREMENT BY 1;

CREATE TABLE tbl_konservasi_roadmap (
    roadmap_id NUMBER PRIMARY KEY,
    lahan_kritis_id NUMBER NOT NULL,
    ws_id NUMBER(2) NOT NULL,
    tahun_target NUMBER(4) NOT NULL,
    target_luas_hektar NUMBER(10,2),
    target_dna_volume NUMBER(10,2),
    target_penanaman NUMBER(10),
    target_rehabilitasi NUMBER(10),
    estimasi_biaya NUMBER(15,2),
    status_progress VARCHAR2(50),
    progress_persen NUMBER(3),
    catatan VARCHAR2(1000),
    is_active NUMBER(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT SYSDATE,
    updated_at TIMESTAMP DEFAULT SYSDATE,
    created_by VARCHAR2(50),
    updated_by VARCHAR2(50),
    CONSTRAINT fk_kr_lk FOREIGN KEY (lahan_kritis_id) REFERENCES tbl_lahan_kritis(lahan_kritis_id),
    CONSTRAINT fk_kr_ws FOREIGN KEY (ws_id) REFERENCES m_wilayah_sungai(ws_id)
);

-- ============================================
-- CREATE INDEXES
-- ============================================
-- Create indexes
CREATE INDEX idx_kr_lk ON tbl_konservasi_roadmap(lahan_kritis_id);
CREATE INDEX idx_kr_ws ON tbl_konservasi_roadmap(ws_id);
CREATE INDEX idx_kr_tahun ON tbl_konservasi_roadmap(tahun_target);
CREATE INDEX idx_kr_active ON tbl_konservasi_roadmap(is_active);

COMMIT;
