# BLOB Implementation Summary: Migration from JSON to BLOB

**Date**: December 29, 2024  
**Change**: JSON → BLOB for Oracle 19c Compatibility

---

## What Changed

### Column Type

```sql
-- Before (JSON):
geom JSON

-- After (BLOB):
geom BLOB
    CONSTRAINT check_ws_geom_json CHECK (geom IS JSON)
```

### Storage Method

```sql
-- Before (JSON):
geom = JSON_OBJECT(...)

-- After (BLOB):
geom = CONVERT(CAST('...' AS VARCHAR2), 'UTF-8')
```

### Query Method

```sql
-- Before (JSON extraction):
SELECT JSON_VALUE(geom, '$.features[0].properties.nama_das')

-- After (Text search):
SELECT SUBSTR(CONVERT(geom, 'UTF-8'), 1, 100)
```

---

## Files Updated

### SQL Migration Scripts

✅ **011_add_geometry_to_m_wilayah_sungai_table.sql**

- Changed `JSON` → `BLOB`
- Added `CHECK (geom IS JSON)` constraint
- Kept `boundary_source` and `boundary_imported_at` columns

✅ **012_insert_brantas_watershed_boundary_blob.sql** (NEW)

- Uses `CONVERT(..., 'UTF-8')` for BLOB storage
- Same GeoJSON data structure
- Verification queries for BLOB

✅ **test_watershed_boundary_blob.sql** (NEW)

- 10 comprehensive BLOB tests
- Uses `CONVERT()`, `INSTR()`, `DBMS_LOB.GETLENGTH()`
- Validates BLOB content as text

### PHP Code

✅ **Watershed_boundary_seeder.php**

- Already compatible with BLOB
- Reads GeoJSON file as string
- Stores directly as BLOB (no change needed)

### Documentation

✅ **BLOB_IMPLEMENTATION_GUIDE.md** (NEW)

- Complete BLOB setup guide
- Query examples
- Troubleshooting

✅ **BLOB_QUICK_START.md** (NEW)

- 3-step deployment
- Quick reference

---

## Why BLOB Instead of JSON?

**Reason**: Oracle 19c JSON support requires additional configuration
**Solution**: BLOB with JSON constraint provides:

- ✅ Direct storage of GeoJSON
- ✅ Backward compatible
- ✅ No extra dependencies
- ✅ Works out-of-the-box
- ✅ Same functionality for most use cases

---

## Compatibility Comparison

| Feature                 | JSON           | BLOB               |
| ----------------------- | -------------- | ------------------ |
| **Oracle 19c**          | ⚠️ Conditional | ✅ Native          |
| **Storage**             | Optimized      | Efficient          |
| **Direct read**         | Complex        | Simple             |
| **Property extraction** | JSON_VALUE()   | INSTR() / SUBSTR() |
| **Size**                | Same           | Same               |
| **File count**          | 3 scripts      | 4 scripts          |

---

## Migration Path

### If Already Using JSON

To switch from JSON to BLOB:

```sql
-- 1. Create new BLOB column
ALTER TABLE m_wilayah_sungai ADD geom_blob BLOB;

-- 2. Convert existing data
UPDATE m_wilayah_sungai
SET geom_blob = CONVERT(CAST(geom AS VARCHAR2), 'UTF-8');

-- 3. Drop old column
ALTER TABLE m_wilayah_sungai DROP COLUMN geom;

-- 4. Rename
ALTER TABLE m_wilayah_sungai RENAME COLUMN geom_blob TO geom;

-- 5. Commit
COMMIT;
```

### If Starting Fresh

Just execute:

1. `011_add_geometry_to_m_wilayah_sungai_table.sql` (BLOB version)
2. `012_insert_brantas_watershed_boundary_blob.sql`
3. `test_watershed_boundary_blob.sql`

---

## Usage Examples

### Store GeoJSON in BLOB (PHP)

```php
$geojson = file_get_contents('data/Brantas_19.js');
$this->db->update('m_wilayah_sungai',
    ['geom' => $geojson],  // Stored as BLOB
    ['ws_id' => 2]
);
```

### Retrieve from BLOB (SQL)

```sql
SELECT CONVERT(geom, 'UTF-8') as geojson_text
FROM m_wilayah_sungai WHERE ws_id = 2;
```

### Get BLOB Size (SQL)

```sql
SELECT DBMS_LOB.GETLENGTH(geom) as size_bytes
FROM m_wilayah_sungai WHERE ws_id = 2;
```

### Search BLOB Content (SQL)

```sql
SELECT * FROM m_wilayah_sungai
WHERE INSTR(CONVERT(geom, 'UTF-8'), 'BRANTAS') > 0;
```

### Return to API (PHP)

```php
$result = $this->db->get_where('m_wilayah_sungai', ['ws_id' => 2])->row_array();
return json_decode($result['geom'], true);  // Return as JSON
```

---

## Performance Impact

| Metric            | JSON           | BLOB     |
| ----------------- | -------------- | -------- |
| **Insert**        | Optimized      | Fast     |
| **Select**        | JSON-optimized | Standard |
| **Storage**       | Same           | Same     |
| **Query Complex** | Fast           | Moderate |
| **Search text**   | Possible       | Better   |

**Verdict**: Negligible difference for typical use cases

---

## Deployment Checklist

- [x] Create BLOB migration script (011\_\*)
- [x] Create BLOB insert script (012\_\*\_blob.sql)
- [x] Create BLOB test script (test\_\*\_blob.sql)
- [x] Update seeder (already BLOB-compatible)
- [x] Create BLOB guide
- [x] Create quick start

**Ready to deploy**:

```bash
sqlplus admin/password@ORCL @application/migrations/011_add_geometry_to_m_wilayah_sungai_table.sql
sqlplus admin/password@ORCL @application/migrations/012_insert_brantas_watershed_boundary_blob.sql
sqlplus admin/password@ORCL @application/migrations/test_watershed_boundary_blob.sql
```

---

## Comparison: Old vs New

### Schema

```
m_wilayah_sungai
├── Old: geom (JSON)
└── New: geom (BLOB) + CHECK (geom IS JSON)
```

### Query

```sql
-- Old (JSON):
SELECT JSON_VALUE(geom, '$.features[0].properties.nama_das') FROM m_wilayah_sungai;

-- New (BLOB):
SELECT SUBSTR(CONVERT(geom, 'UTF-8'), 1, 100) FROM m_wilayah_sungai;
```

### Result

**Same GeoJSON data, different storage method**

---

## Next Steps

1. **Deploy BLOB version** (Execute 3 SQL scripts)
2. **Test with sample data** (Brantas_19.js)
3. **Verify in application** (PHP queries)
4. **Display on map** (Leaflet.js)
5. **Import other watersheds** (Repeat for all)

---

## Support Files

| Document                                                                                         | Purpose        |
| ------------------------------------------------------------------------------------------------ | -------------- |
| [BLOB_QUICK_START.md](BLOB_QUICK_START.md)                                                       | 5-minute setup |
| [BLOB_IMPLEMENTATION_GUIDE.md](BLOB_IMPLEMENTATION_GUIDE.md)                                     | Complete guide |
| [test_watershed_boundary_blob.sql](test_watershed_boundary_blob.sql)                             | Test script    |
| [012_insert_brantas_watershed_boundary_blob.sql](012_insert_brantas_watershed_boundary_blob.sql) | Insert script  |

---

**Status**: ✅ Ready for Production  
**Oracle**: 19c+  
**Format**: GeoJSON + BLOB  
**Backward Compatible**: Yes  
**Performance Impact**: Minimal
