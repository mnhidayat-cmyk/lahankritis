# Database Sequence - Quick Reference Guide

## For Developers 👨‍💻

### Quick Insert Query Format

```sql
-- Template
INSERT INTO table_name (id_col, col1, col2, col3)
VALUES (seq_name.NEXTVAL, val1, val2, val3);

-- Real Example
INSERT INTO tbl_lahan_kritis (lahan_kritis_id, nama_area, ws_id, kategori_id)
VALUES (seq_lahan_kritis_id.NEXTVAL, 'Area Kritis 1', 1, 1);
```

### Quick Model Insert Format

```php
// DO: Correct way - jangan set ID
public function insert($data) {
    if (!isset($data['created_by'])) {
        $data['created_by'] = 'SYSTEM';
    }
    return $this->db->insert($this->table, $data);
    // ID akan di-generate oleh database sequence
}

// DON'T: Wrong way - jangan set ID
public function insert($data) {
    $data['lahan_kritis_id'] = 999;  // ❌ JANGAN LAKUKAN INI
    return $this->db->insert($this->table, $data);
}
```

### Get Last Inserted ID

```php
// Option 1: CodeIgniter built-in
$this->db->insert('table_name', $data);
$last_id = $this->db->insert_id();

// Option 2: Query CURRVAL directly
$this->db->select('seq_lahan_kritis_id.CURRVAL as last_id');
$result = $this->db->query("SELECT seq_lahan_kritis_id.CURRVAL FROM DUAL");
$row = $result->row();
$last_id = $row->last_id;
```

## All Sequences

```
seq_wilayah_sungai_id     → m_wilayah_sungai.ws_id
seq_role_id               → m_role.role_id
seq_kategori_kritis_id    → m_kategori_kritis.kategori_id
seq_jenis_vegetasi_id     → m_jenis_vegetasi.vegetasi_id
seq_user_id               → tbl_user.user_id
seq_lahan_kritis_id       → tbl_lahan_kritis.lahan_kritis_id
seq_real_solo_id          → tbl_real_solo.real_solo_id
seq_roadmap_id            → tbl_konservasi_roadmap.roadmap_id
seq_upload_id             → tbl_upload_geojson.upload_id
seq_audit_id              → tbl_audit_log.audit_id
```

## Common Operations

### Check Sequence Definition

```sql
SELECT * FROM user_sequences
WHERE sequence_name = 'SEQ_LAHAN_KRITIS_ID';
```

### Check Current Value

```sql
SELECT seq_lahan_kritis_id.CURRVAL FROM DUAL;
```

### Get Next Value

```sql
SELECT seq_lahan_kritis_id.NEXTVAL FROM DUAL;
```

### Reset Sequence (Caution!)

```sql
DROP SEQUENCE seq_table_id;
CREATE SEQUENCE seq_table_id START WITH 1 INCREMENT BY 1;
```

## Cheat Sheet

| Task            | Syntax                                                          |
| --------------- | --------------------------------------------------------------- |
| Use in INSERT   | `seq_name.NEXTVAL`                                              |
| Get last ID     | `seq_name.CURRVAL`                                              |
| View definition | `SELECT * FROM user_sequences WHERE sequence_name = 'SEQ_NAME'` |
| Create          | `CREATE SEQUENCE seq_name START WITH 1 INCREMENT BY 1;`         |
| Drop            | `DROP SEQUENCE seq_name;`                                       |

## Common Errors & Fixes

| Error                                                   | Cause                            | Fix                                 |
| ------------------------------------------------------- | -------------------------------- | ----------------------------------- |
| `ORA-08002: sequence is not yet defined`                | CURRVAL called before NEXTVAL    | Use NEXTVAL first in same session   |
| `ORA-02287: sequence not allowed here`                  | Using sequence in wrong context  | Only use in INSERT/UPDATE VALUES    |
| `ORA-00955: name is already used by an existing object` | Sequence already exists          | Drop old sequence first             |
| Duplicate key exception                                 | Using hardcoded ID with sequence | Remove hardcoded value, use NEXTVAL |

---

**Pro Tip**: Jangan pernah hardcode ID values saat menggunakan sequences!
