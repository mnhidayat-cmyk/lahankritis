-- Master Table: Kategori Kritis
-- Created: 2024
-- Description: Classification of critical land categories

-- Create sequence for kategori_id
CREATE SEQUENCE seq_kategori_kritis_id START WITH 1 INCREMENT BY 1;

CREATE TABLE m_kategori_kritis (
    kategori_id NUMBER PRIMARY KEY,
    nama_kategori VARCHAR2(100) NOT NULL,
    deskripsi VARCHAR2(500),
    warna_peta VARCHAR2(7),
    nilai_prioritas NUMBER(2),
    is_active NUMBER(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT SYSDATE,
    updated_at TIMESTAMP DEFAULT SYSDATE
);

-- Insert category data
INSERT INTO m_kategori_kritis (kategori_id, nama_kategori, deskripsi, warna_peta, nilai_prioritas)
VALUES (seq_kategori_kritis_id.NEXTVAL, 'Sangat Kritis', 'Lahan sangat kritis memerlukan intervensi segera', '#8B0000', 1);

INSERT INTO m_kategori_kritis (kategori_id, nama_kategori, deskripsi, warna_peta, nilai_prioritas)
VALUES (seq_kategori_kritis_id.NEXTVAL, 'Kritis', 'Lahan kritis memerlukan tindakan konservasi', '#FF0000', 2);

INSERT INTO m_kategori_kritis (kategori_id, nama_kategori, deskripsi, warna_peta, nilai_prioritas)
VALUES (seq_kategori_kritis_id.NEXTVAL, 'Agak Kritis', 'Lahan agak kritis untuk monitoring', '#FFA500', 3);

INSERT INTO m_kategori_kritis (kategori_id, nama_kategori, deskripsi, warna_peta, nilai_prioritas)
VALUES (seq_kategori_kritis_id.NEXTVAL, 'Potensial Kritis', 'Lahan yang berpotensi menjadi kritis', '#FFD700', 4);

COMMIT;
