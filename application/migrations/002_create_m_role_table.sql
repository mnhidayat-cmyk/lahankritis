-- Master Table: Role (User Roles)
-- Created: 2024
-- Description: Role-based access control

-- Create sequence for role_id
CREATE SEQUENCE seq_role_id START WITH 1 INCREMENT BY 1;

CREATE TABLE m_role (
    role_id NUMBER PRIMARY KEY,
    nama_role VARCHAR2(50) NOT NULL UNIQUE,
    deskripsi VARCHAR2(255),
    level_akses NUMBER(1),
    is_active NUMBER(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT SYSDATE,
    updated_at TIMESTAMP DEFAULT SYSDATE
);

-- Insert role data
INSERT INTO m_role (role_id, nama_role, deskripsi, level_akses, is_active)
VALUES (seq_role_id.NEXTVAL, 'Admin', 'Administrator Sistem', 1, 1);

INSERT INTO m_role (role_id, nama_role, deskripsi, level_akses, is_active)
VALUES (seq_role_id.NEXTVAL, 'WS Manager', 'Manager Wilayah Sungai', 2, 1);

INSERT INTO m_role (role_id, nama_role, deskripsi, level_akses, is_active)
VALUES (seq_role_id.NEXTVAL, 'Data Entry', 'Operator Entri Data', 3, 1);

INSERT INTO m_role (role_id, nama_role, deskripsi, level_akses, is_active)
VALUES (seq_role_id.NEXTVAL, 'Viewer', 'Pembaca / Pelihat Data', 4, 1);

COMMIT;
