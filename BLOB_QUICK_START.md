# Quick Start: BLOB Implementation (Oracle 19c)

## 3-Step Deployment

### Step 1: Add BLOB Column

```bash
sqlplus admin/password@ORCL @application/migrations/011_add_geometry_to_m_wilayah_sungai_table.sql
```

**Output**:

```
Table altered.
Index created.
Comments created.
Commit complete.
```

### Step 2: Load Brantas Data

```bash
sqlplus admin/password@ORCL @application/migrations/012_insert_brantas_watershed_boundary_blob.sql
```

**Output**:

```
1 row updated.
```

### Step 3: Verify

```bash
sqlplus admin/password@ORCL @application/migrations/test_watershed_boundary_blob.sql
```

**Expected Result**:

```
ws_id | nama_ws | boundary_source | size_bytes | status
------|---------|-----------------|------------|--------
  2   | Brantas | Brantas_19.js   | ~100000    | Stored
```

## Database Query Examples

**Get GeoJSON**:

```sql
SELECT CONVERT(geom, 'UTF-8') FROM m_wilayah_sungai WHERE ws_id = 2;
```

**Check Size**:

```sql
SELECT DBMS_LOB.GETLENGTH(geom) FROM m_wilayah_sungai WHERE ws_id = 2;
```

**Search Content**:

```sql
SELECT * FROM m_wilayah_sungai
WHERE INSTR(CONVERT(geom, 'UTF-8'), 'BRANTAS') > 0;
```

## PHP Code

**Store BLOB**:

```php
$geojson = file_get_contents('data/Brantas_19.js');
$this->db->update('m_wilayah_sungai',
    ['geom' => $geojson],
    ['ws_id' => 2]
);
```

**Retrieve BLOB**:

```php
$row = $this->db->get_where('m_wilayah_sungai', ['ws_id' => 2])->row_array();
$geojson = json_decode($row['geom'], true);
return $geojson;
```

## Files Created

| File                                             | Size   | Purpose |
| ------------------------------------------------ | ------ | ------- |
| `011_add_geometry_to_m_wilayah_sungai_table.sql` | 819 B  | Migrate |
| `012_insert_brantas_watershed_boundary_blob.sql` | 1.2 KB | Insert  |
| `test_watershed_boundary_blob.sql`               | 5.2 KB | Test    |
| `Watershed_boundary_seeder.php`                  | 8 KB   | Seeder  |

## Common Issues

| Problem          | Solution                        |
| ---------------- | ------------------------------- |
| BLOB_SIZE error  | Use CONVERT() function          |
| Data not storing | Check constraint `geom IS JSON` |
| Reading BLOB     | Use `CONVERT(geom, 'UTF-8')`    |
| Searching BLOB   | Use `INSTR()` function          |

## Status

✅ READY TO USE

**Next**: Execute 3 SQL commands above
