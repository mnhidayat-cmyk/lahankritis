-- Transactional Table: Audit Log
-- Created: 2024
-- Description: Track all user activities and data changes

-- Create sequence
CREATE SEQUENCE seq_audit_id START WITH 1 INCREMENT BY 1;

CREATE TABLE tbl_audit_log (
    audit_id NUMBER PRIMARY KEY,
    user_id NUMBER,
    ws_id NUMBER(2),
    aktivitas VARCHAR2(100) NOT NULL,
    modul VARCHAR2(100),
    table_name VARCHAR2(50),
    record_id NUMBER,
    aksi_tipe VARCHAR2(20),
    data_lama CLOB,
    data_baru CLOB,
    ip_address VARCHAR2(45),
    user_agent VARCHAR2(500),
    status_aksi VARCHAR2(50),
    catatan VARCHAR2(1000),
    created_at TIMESTAMP DEFAULT SYSDATE,
    CONSTRAINT fk_al_user FOREIGN KEY (user_id) REFERENCES tbl_user(user_id),
    CONSTRAINT fk_al_ws FOREIGN KEY (ws_id) REFERENCES m_wilayah_sungai(ws_id)
);

-- ============================================
-- CREATE INDEXES
-- ============================================
-- Create indexes
CREATE INDEX idx_al_user ON tbl_audit_log(user_id);
CREATE INDEX idx_al_ws ON tbl_audit_log(ws_id);
CREATE INDEX idx_al_aktivitas ON tbl_audit_log(aktivitas);
CREATE INDEX idx_al_tabel ON tbl_audit_log(table_name);
CREATE INDEX idx_al_created ON tbl_audit_log(created_at);

-- Create partition by date (optional but recommended for audit logs)
-- ALTER TABLE tbl_audit_log ADD CONSTRAINT check_aksi_tipe CHECK (aksi_tipe IN ('INSERT', 'UPDATE', 'DELETE'));

COMMIT;
