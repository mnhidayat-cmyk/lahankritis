# Database Sequence Implementation Guide

## Overview

Database menggunakan Oracle 19c Sequences untuk auto-increment ID columns. Ini menggantikan hardcoded numeric IDs yang sebelumnya digunakan. Sequences memberikan:

- ✅ Atomic increment (no duplicate IDs)
- ✅ Concurrent insert safety
- ✅ Scalability untuk production environment
- ✅ Database-level ID generation

## Sequence Naming Convention

Setiap sequence dinamai dengan pattern: `seq_<table_name>_id`

| Sequence ID              | Table Name             | Column          | Starting Value |
| ------------------------ | ---------------------- | --------------- | -------------- |
| `seq_wilayah_sungai_id`  | m_wilayah_sungai       | ws_id           | 1              |
| `seq_role_id`            | m_role                 | role_id         | 1              |
| `seq_kategori_kritis_id` | m_kategori_kritis      | kategori_id     | 1              |
| `seq_jenis_vegetasi_id`  | m_jenis_vegetasi       | vegetasi_id     | 1              |
| `seq_user_id`            | tbl_user               | user_id         | 1              |
| `seq_lahan_kritis_id`    | tbl_lahan_kritis       | lahan_kritis_id | 1              |
| `seq_real_solo_id`       | tbl_real_solo          | real_solo_id    | 1              |
| `seq_roadmap_id`         | tbl_konservasi_roadmap | roadmap_id      | 1              |
| `seq_upload_id`          | tbl_upload_geojson     | upload_id       | 1              |
| `seq_audit_id`           | tbl_audit_log          | audit_id        | 1              |

## Syntax Oracle 19c

### Membuat Sequence

```sql
-- Syntax
CREATE SEQUENCE seq_table_id
    START WITH 1
    INCREMENT BY 1;

-- Contoh
CREATE SEQUENCE seq_lahan_kritis_id START WITH 1 INCREMENT BY 1;
```

### Insert Menggunakan NEXTVAL

```sql
-- Syntax: Gunakan seq_name.NEXTVAL dalam INSERT
INSERT INTO table_name (id_column, col1, col2)
VALUES (seq_table_id.NEXTVAL, value1, value2);

-- Contoh untuk lahan_kritis
INSERT INTO tbl_lahan_kritis (lahan_kritis_id, nama_area, ws_id)
VALUES (seq_lahan_kritis_id.NEXTVAL, 'Area 1', 1);
```

### Mengambil Current Value (CURRVAL)

```sql
-- Syntax: Ambil ID terakhir yang di-generate
SELECT seq_table_id.CURRVAL FROM DUAL;

-- Contoh untuk mendapat ID terakhir
SELECT seq_lahan_kritis_id.CURRVAL FROM DUAL;
```

## Migration Files Updates

Semua 10 migration files sudah diupdate:

### 1. Migration 001 - m_wilayah_sungai

✅ Sequence `seq_wilayah_sungai_id` diciptakan
✅ Column `ws_id` diubah dari `NUMBER(2)` ke `NUMBER`
✅ INSERT statements menggunakan `seq_wilayah_sungai_id.NEXTVAL`

### 2. Migration 002 - m_role

✅ Sequence `seq_role_id` diciptakan
✅ Column `role_id` diubah dari `NUMBER(2)` ke `NUMBER`
✅ INSERT statements menggunakan `seq_role_id.NEXTVAL`

### 3. Migration 003 - tbl_user

✅ Sequence `seq_user_id` sudah ada
✅ User registration tidak set user_id (biarkan sequence handle)

### 4. Migration 004 - m_kategori_kritis

✅ Sequence `seq_kategori_kritis_id` diciptakan
✅ Column `kategori_id` diubah dari `NUMBER(2)` ke `NUMBER`
✅ INSERT statements menggunakan `seq_kategori_kritis_id.NEXTVAL`

### 5. Migration 005 - m_jenis_vegetasi

✅ Sequence `seq_jenis_vegetasi_id` diciptakan
✅ Column `vegetasi_id` diubah dari `NUMBER(2)` ke `NUMBER`
✅ INSERT statements (8 records) menggunakan `seq_jenis_vegetasi_id.NEXTVAL`

### 6. Migration 006 - tbl_lahan_kritis

✅ Sequence `seq_lahan_kritis_id` diciptakan sebelum table definition
✅ Column `lahan_kritis_id` tetap `NUMBER` (ready for sequence)

### 7. Migration 007 - tbl_real_solo

✅ Sequence `seq_real_solo_id` diciptakan sebelum table definition
✅ Column `real_solo_id` tetap `NUMBER`

### 8. Migration 008 - tbl_konservasi_roadmap

✅ Sequence `seq_roadmap_id` diciptakan sebelum table definition
✅ Column `roadmap_id` tetap `NUMBER`

### 9. Migration 009 - tbl_upload_geojson

✅ Sequence `seq_upload_id` diciptakan sebelum table definition
✅ Column `upload_id` tetap `NUMBER`

### 10. Migration 010 - tbl_audit_log

✅ Sequence `seq_audit_id` diciptakan sebelum table definition
✅ Column `audit_id` tetap `NUMBER`

## Model Layer Implementation

Semua 7 models sudah dikonfigurasikan untuk sequence-based ID:

### Wilayah_sungai_model

```php
public function insert($data)
{
    // Jangan set ws_id - biarkan sequence handle
    if (!isset($data['created_by'])) {
        $data['created_by'] = $this->session->userdata('username') ?: 'SYSTEM';
    }
    return $this->db->insert($this->table, $data);
}
```

### User_model

```php
public function register($data)
{
    // Jangan set user_id - sequence handle di DB
    $data['created_by'] = 'SYSTEM';
    $data['updated_by'] = 'SYSTEM';
    return $this->db->insert($this->table, $data);
}
```

### Lahan_kritis_model

```php
public function insert($data)
{
    // Jangan set lahan_kritis_id - sequence handle
    if (!isset($data['created_by'])) {
        $data['created_by'] = $this->session->userdata('username') ?: 'SYSTEM';
    }
    return $this->db->insert($this->table, $data);
}
```

### Konservasi_roadmap_model, Real_solo_model, Upload_geojson_model, Audit_log_model

Semua mengikuti pattern yang sama - tidak explicit set ID field.

## Controller Implementation

Controllers sudah dikonfigurasi untuk tidak set ID:

### Auth.php - User Registration

```php
$data = [
    'username' => $this->input->post('username', TRUE),
    'email' => $this->input->post('email', TRUE),
    'nama_lengkap' => $this->input->post('nama_lengkap', TRUE),
    'password' => $this->auth_lib->hash_password($this->input->post('password')),
    'role_id' => $this->input->post('role_id'),
    'ws_id' => $this->input->post('ws_id'),
    'is_active' => 1
    // user_id TIDAK diset - sequence handle
];
```

### Data.php - Create Lahan Kritis

```php
$insert_data = [
    'nama_lahan_kritis' => $this->input->post('nama_lahan_kritis', TRUE),
    'ws_id' => $this->input->post('ws_id', TRUE),
    'kategori_id' => $this->input->post('kategori_id', TRUE),
    // lahan_kritis_id TIDAK diset - sequence handle
];
```

### Upload.php - Create Upload Record

```php
$upload_record = [
    'user_id' => $this->session->userdata('user_id'),
    'ws_id' => $ws_id,
    'filename' => $file['name'],
    // upload_id TIDAK diset - sequence handle
];
```

## Best Practices

### DO ✅

- ✅ Biarkan sequence generate ID - jangan set manually
- ✅ Gunakan `NEXTVAL` dalam INSERT statements
- ✅ Gunakan `CURRVAL` untuk mendapat ID terakhir dalam same session
- ✅ Maintain sequence naming convention
- ✅ Create sequence SEBELUM table definition

### DON'T ❌

- ❌ Jangan hardcode ID values dalam INSERT
- ❌ Jangan set ID field dalam model insert methods
- ❌ Jangan rename sequences tanpa update dokumentasi
- ❌ Jangan reset sequence tanpa backup
- ❌ Jangan share sequence antar tables

## Troubleshooting

### Sequence tidak increment

```sql
-- Check sequence definition
SELECT * FROM user_sequences WHERE sequence_name = 'SEQ_TABLE_ID';

-- Check next value
SELECT SEQ_TABLE_ID.NEXTVAL FROM DUAL;
```

### Duplicate key error pada insert

```sql
-- Verify sequence ownership
SELECT sequence_owner, sequence_name FROM dba_sequences
WHERE sequence_name = 'SEQ_TABLE_ID';

-- Reset sequence if needed
DROP SEQUENCE seq_table_id;
CREATE SEQUENCE seq_table_id START WITH 1 INCREMENT BY 1;
```

### Retrieve inserted ID

```php
// Dalam CodeIgniter, setelah insert:
$this->db->insert('table', $data);
$inserted_id = $this->db->insert_id(); // Gets the sequence value

// Atau query CURRVAL langsung
$result = $this->db->query("SELECT seq_table_id.CURRVAL FROM DUAL");
$row = $result->row();
$last_id = $row->CURRVAL;
```

## Testing

### Test Insert dengan Sequence

```sql
-- Test wilayah_sungai
INSERT INTO m_wilayah_sungai (ws_id, nama_ws, singkatan, deskripsi)
VALUES (seq_wilayah_sungai_id.NEXTVAL, 'Test Watershed', 'TW', 'Testing');

-- Verify
SELECT * FROM m_wilayah_sungai WHERE nama_ws = 'Test Watershed';

-- Get current value
SELECT seq_wilayah_sungai_id.CURRVAL FROM DUAL;
```

### Test Concurrent Inserts

```sql
-- Multiple sessions should get different IDs
-- Session 1
INSERT INTO tbl_user (...) VALUES (seq_user_id.NEXTVAL, ...);

-- Session 2 (simultaneous)
INSERT INTO tbl_user (...) VALUES (seq_user_id.NEXTVAL, ...);

-- Verify no duplicate user_ids
SELECT user_id, COUNT(*) as count FROM tbl_user
GROUP BY user_id HAVING COUNT(*) > 1;
```

## Migration Checklist

- [x] All 10 migration files updated with sequences
- [x] All sequence naming convention consistent
- [x] All models configured to not set ID
- [x] All controllers updated to not set ID
- [x] Tested INSERT statements with NEXTVAL
- [x] Verified CURRVAL functionality
- [x] Documentation complete
- [ ] Production deployment tested
- [ ] Backup/recovery procedures documented
- [ ] Performance monitoring setup

## Deployment Notes

1. Run all migrations in order (001-010)
2. Verify sequences created successfully
3. Test INSERT operations on each table
4. Monitor sequence state in production
5. Setup alerts for sequence near-max values (if needed)

## References

- Oracle 19c Sequences: https://docs.oracle.com/en/database/oracle/oracle-database/19/sqlrf/CREATE-SEQUENCE.html
- Best Practices: https://oracle-base.com/articles/misc/sequences
- Migration Guide: See DEPLOYMENT-GUIDE.md
