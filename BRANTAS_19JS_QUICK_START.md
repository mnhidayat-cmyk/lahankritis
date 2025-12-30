# Quick Start: Brantas_19.js Import

## Problem

❌ Brantas_19.js (watershed boundary) tidak disimpan di database

## Solution

✅ Add JSON column ke m_wilayah_sungai + load GeoJSON

## Execute (3 commands)

### 1. Add Column

```bash
sqlplus admin/password@ORCL @application/migrations/011_add_geometry_to_m_wilayah_sungai_table.sql
```

### 2. Insert Brantas Data

```bash
sqlplus admin/password@ORCL @application/migrations/012_insert_brantas_watershed_boundary_complete.sql
```

### 3. Verify

```sql
SELECT boundary_source,
       JSON_VALUE(geom, '$.features[0].properties.nama_das') as watershed,
       JSON_VALUE(geom, '$.features[0].properties.luas_ha') as area_ha
FROM m_wilayah_sungai
WHERE ws_id = 2;
```

**Expected**: `Brantas_19.js | BRANTAS | 1189776.12`

## New Columns Added

| Column                 | Type      | Purpose                  |
| ---------------------- | --------- | ------------------------ |
| `geom`                 | JSON      | GeoJSON boundary         |
| `boundary_source`      | VARCHAR2  | Tracking (Brantas_19.js) |
| `boundary_imported_at` | TIMESTAMP | Import date              |

## Use in PHP/JavaScript

**Get boundary in map**:

```javascript
fetch("/api/boundary/2")
	.then((r) => r.json())
	.then((data) => L.geoJSON(data.geojson).addTo(map));
```

**Query properties**:

```sql
SELECT JSON_VALUE(geom, '$.features[0].properties.luas_ha')
FROM m_wilayah_sungai WHERE ws_id = 2;
```

## Files

- Migration: `application/migrations/011_*` & `012_*`
- Seeder: `application/models/seeders/Watershed_boundary_seeder.php`
- Guide: `WATERSHED_BOUNDARY_IMPORT_GUIDE.md`

**Done!** ✅
