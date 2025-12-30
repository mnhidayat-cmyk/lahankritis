-- Transactional Table: User
-- Created: 2024
-- Description: User accounts with authentication

-- Create sequence for user_id
CREATE SEQUENCE seq_user_id START WITH 1 INCREMENT BY 1;

CREATE TABLE tbl_user (
    user_id NUMBER PRIMARY KEY,
    username VARCHAR2(50) NOT NULL UNIQUE,
    email VARCHAR2(100) NOT NULL UNIQUE,
    password VARCHAR2(255) NOT NULL,
    nama_lengkap VARCHAR2(150) NOT NULL,
    ws_id NUMBER(2),
    role_id NUMBER(2) NOT NULL,
    no_hp VARCHAR2(15),
    alamat VARCHAR2(500),
    is_active NUMBER(1) DEFAULT 1,
    last_login TIMESTAMP,
    password_reset_token VARCHAR2(255),
    password_reset_expires TIMESTAMP,
    created_at TIMESTAMP DEFAULT SYSDATE,
    updated_at TIMESTAMP DEFAULT SYSDATE,
    created_by VARCHAR2(50),
    updated_by VARCHAR2(50),
    CONSTRAINT fk_user_ws FOREIGN KEY (ws_id) REFERENCES m_wilayah_sungai(ws_id),
    CONSTRAINT fk_user_role FOREIGN KEY (role_id) REFERENCES m_role(role_id)
);

-- Create indexes
CREATE INDEX idx_user_username ON tbl_user(username);
CREATE INDEX idx_user_email ON tbl_user(email);
CREATE INDEX idx_user_role ON tbl_user(role_id);
CREATE INDEX idx_user_ws ON tbl_user(ws_id);
CREATE INDEX idx_user_active ON tbl_user(is_active);

-- Insert default admin user (password should be hashed in application)
-- Password: admin123 (will be hashed during registration)
INSERT INTO tbl_user (
    user_id, username, email, password, nama_lengkap, role_id, is_active, created_by, updated_by
) VALUES (
    seq_user_id.NEXTVAL, 
    'admin', 
    'admin@lahankritis.test', 
    '$2a$10$7.E1p3Vp3v7v7v7v7v7v7v7v7v7v7v7v7v7v7v7v7v7v7v7v7v7',
    'Administrator System', 
    1, 
    1, 
    'SYSTEM',
    'SYSTEM'
);

COMMIT;
