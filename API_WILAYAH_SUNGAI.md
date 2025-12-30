# API Wilayah Sungai (Watershed) Documentation

**Base URL**: `http://lahankritis.test/api/v1`

**Format**: JSON

**Status Codes**:

- `200` - Success
- `400` - Bad Request (missing parameter)
- `404` - Not Found
- `500` - Server Error

---

## Endpoints

### 1. Get All Watersheds

**Endpoint**: `GET /watersheds`

**Description**: Retrieve list of all active watersheds (metadata only)

**Parameters**: None

**Example Request**:

```bash
curl -X GET "http://lahankritis.test/api/v1/watersheds"
```

**Example Response**:

```json
{
	"success": true,
	"data": [
		{
			"ws_id": 1,
			"nama_ws": "Bengawan Solo",
			"singkatan": "SOLO",
			"deskripsi": "...",
			"lokasi_utama": "...",
			"luas_km2": 16600,
			"is_active": 1,
			"created_at": "2024-01-01T00:00:00",
			"created_by": "SYSTEM"
		},
		{
			"ws_id": 2,
			"nama_ws": "Brantas",
			"singkatan": "BRANTAS",
			"deskripsi": "...",
			"lokasi_utama": "East Java",
			"luas_km2": 11899,
			"is_active": 1,
			"created_at": "2024-01-01T00:00:00",
			"created_by": "SYSTEM"
		}
	]
}
```

---

### 2. Get Watershed by ID (With Details)

**Endpoint**: `GET /wilayah-sungai/<ws_id>`

**Description**: Get complete watershed data including boundary geometry (GeoJSON)

**Parameters**:

- `ws_id` (integer, required) - Watershed ID (1-5)

**URL Pattern**: `/api/v1/wilayah-sungai/2`

**Example Request**:

```bash
# Get Brantas watershed (ws_id = 2)
curl -X GET "http://lahankritis.test/api/v1/wilayah-sungai/2"
```

**Example Response**:

```json
{
  "success": true,
  "data": {
    "ws_id": 2,
    "nama_ws": "Brantas",
    "singkatan": "BRANTAS",
    "deskripsi": "River in East Java",
    "lokasi_utama": "East Java",
    "luas_km2": 11899,
    "geom": {
      "type": "FeatureCollection",
      "features": [
        {
          "type": "Feature",
          "properties": {
            "nama_das": "Brantas",
            "luas_ha": 1189776.12,
            "kd_das": "11"
          },
          "geometry": {
            "type": "MultiPolygon",
            "coordinates": [[[...]]]
          }
        }
      ]
    },
    "boundary_source": "Brantas_19.js",
    "boundary_imported_at": "2024-12-29T10:30:00",
    "is_active": 1
  }
}
```

---

### 3. Get Watershed Boundary Only (GeoJSON)

**Endpoint**: `GET /wilayah-sungai/<ws_id>/boundary`

**Description**: Get only the GeoJSON boundary geometry for map display

**Parameters**:

- `ws_id` (integer, required) - Watershed ID

**URL Pattern**: `/api/v1/wilayah-sungai/2/boundary`

**Example Request**:

```bash
curl -X GET "http://lahankritis.test/api/v1/wilayah-sungai/2/boundary"
```

**Example Response**:

```json
{
  "success": true,
  "data": {
    "type": "FeatureCollection",
    "features": [
      {
        "type": "Feature",
        "properties": {
          "nama_das": "Brantas",
          "luas_ha": 1189776.12,
          "kd_das": "11"
        },
        "geometry": {
          "type": "MultiPolygon",
          "coordinates": [...]
        }
      }
    ]
  }
}
```

---

### 4. Get All Watershed Boundaries

**Endpoint**: `GET /wilayah-sungai/all/boundaries`

**Description**: Get all watershed boundaries (for map overlay display)

**Parameters**: None

**Example Request**:

```bash
curl -X GET "http://lahankritis.test/api/v1/wilayah-sungai/all/boundaries"
```

**Example Response**:

```json
{
  "success": true,
  "count": 2,
  "data": [
    {
      "ws_id": 1,
      "nama_ws": "Bengawan Solo",
      "singkatan": "SOLO",
      "geom": { ... GeoJSON ... }
    },
    {
      "ws_id": 2,
      "nama_ws": "Brantas",
      "singkatan": "BRANTAS",
      "geom": { ... GeoJSON ... }
    }
  ]
}
```

---

### 5. Get Watershed Boundary Info (Metadata)

**Endpoint**: `GET /wilayah-sungai/<ws_id>/boundary-info`

**Description**: Get boundary metadata (file size, source, import date)

**Parameters**:

- `ws_id` (integer, required) - Watershed ID

**URL Pattern**: `/api/v1/wilayah-sungai/2/boundary-info`

**Example Request**:

```bash
curl -X GET "http://lahankritis.test/api/v1/wilayah-sungai/2/boundary-info"
```

**Example Response**:

```json
{
	"success": true,
	"data": {
		"ws_id": 2,
		"nama_ws": "Brantas",
		"geom_size_bytes": 156248,
		"geom_size_kb": 152.59,
		"boundary_source": "Brantas_19.js",
		"boundary_imported_at": "2024-12-29T10:30:00"
	}
}
```

---

## Error Responses

### Missing Parameter

```json
{
	"success": false,
	"message": "Parameter ws_id is required",
	"code": 400
}
```

### Not Found

```json
{
	"success": false,
	"message": "Watershed not found",
	"code": 404
}
```

---

## Watershed IDs Reference

| ws_id | Nama Wilayah Sungai | Singkatan | Status |
| ----- | ------------------- | --------- | ------ |
| 1     | Bengawan Solo       | SOLO      | Active |
| 2     | Brantas             | BRANTAS   | Active |
| 3     | Citarum-Cisangkuy   | CITARUM   | Active |
| 4     | Serayu-Bogowonto    | SERAYU    | Active |
| 5     | Toba                | TOBA      | Active |

---

## Usage Examples

### JavaScript/Fetch API

#### Get single watershed with boundary:

```javascript
async function getWatershedData(wsId) {
	try {
		const response = await fetch(`/lahankritis/api/v1/wilayah-sungai/${wsId}`);
		const result = await response.json();

		if (result.success) {
			console.log("Watershed:", result.data.nama_ws);
			console.log("Boundary:", result.data.geom);
		}
	} catch (error) {
		console.error("Error:", error);
	}
}

getWatershedData(2); // Get Brantas
```

#### Display boundary on Leaflet map:

```javascript
async function displayWatershedBoundary(map, wsId) {
	try {
		const response = await fetch(
			`/lahankritis/api/v1/wilayah-sungai/${wsId}/boundary`
		);
		const result = await response.json();

		if (result.success) {
			const geoJsonLayer = L.geoJSON(result.data, {
				style: {
					color: "#2196F3",
					weight: 2,
					opacity: 0.7,
					fillOpacity: 0.2,
				},
				onEachFeature: (feature, layer) => {
					const props = feature.properties;
					layer.bindPopup(`
            <strong>${props.nama_das}</strong><br>
            Area: ${props.luas_ha.toLocaleString()} ha
          `);
				},
			});

			geoJsonLayer.addTo(map);
			map.fitBounds(geoJsonLayer.getBounds());
		}
	} catch (error) {
		console.error("Error loading boundary:", error);
	}
}

displayWatershedBoundary(map, 2); // Display Brantas boundary
```

#### Get all boundaries:

```javascript
async function displayAllBoundaries(map) {
	try {
		const response = await fetch(
			`/lahankritis/api/v1/wilayah-sungai/all/boundaries`
		);
		const result = await response.json();

		if (result.success) {
			const colors = ["#FF6B6B", "#4ECDC4", "#45B7D1", "#FFA07A", "#98D8C8"];

			result.data.forEach((watershed, index) => {
				L.geoJSON(watershed.geom, {
					style: {
						color: colors[index % colors.length],
						weight: 2,
						opacity: 0.5,
						fillOpacity: 0.1,
					},
				}).addTo(map);
			});
		}
	} catch (error) {
		console.error("Error loading boundaries:", error);
	}
}

displayAllBoundaries(map);
```

### PHP Example

```php
<?php
// Get watershed data
$ch = curl_init('http://lahankritis.test/api/v1/wilayah-sungai/2');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
curl_close($ch);

$data = json_decode($response, true);

if ($data['success']) {
  echo "Watershed: " . $data['data']['nama_ws'];
  echo "Area: " . $data['data']['luas_km2'] . " km²";
  echo "Boundary imported: " . $data['data']['boundary_imported_at'];
}
?>
```

---

## CORS Settings

The API is enabled with CORS headers for cross-origin requests:

- `Access-Control-Allow-Origin: *`
- `Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS`
- `Access-Control-Allow-Headers: Content-Type, Authorization`

---

## Performance Notes

- **Boundary data** is stored as BLOB (Binary Large Object) in Oracle 19c
- **Size**: ~150-200 KB per watershed (when converted to text GeoJSON)
- **Query performance**: Indexed on `WS_ID` for fast retrieval
- **Caching recommendation**: Cache boundary data on client-side for 1-24 hours

---

## Database Storage

All watershed boundary data is stored in the `M_WILAYAH_SUNGAI` table:

| Column               | Type          | Description                        |
| -------------------- | ------------- | ---------------------------------- |
| WS_ID                | NUMBER        | Watershed ID (primary key)         |
| NAMA_WS              | VARCHAR2(100) | Watershed name                     |
| SINGKATAN            | VARCHAR2(20)  | Short code                         |
| GEOM                 | BLOB          | GeoJSON boundary (UTF-8 encoded)   |
| BOUNDARY_SOURCE      | VARCHAR2(200) | Source file (e.g., Brantas_19.js)  |
| BOUNDARY_IMPORTED_AT | TIMESTAMP     | Import date and time               |
| IS_ACTIVE            | NUMBER        | Status flag (1=active, 0=inactive) |

---

## Related Files

- **Model**: [application/models/Wilayah_sungai_model.php](application/models/Wilayah_sungai_model.php)
- **Controller**: [application/controllers/Api.php](application/controllers/Api.php)
- **Migration**: [application/migrations/011_add_geometry_to_m_wilayah_sungai_table.sql](application/migrations/011_add_geometry_to_m_wilayah_sungai_table.sql)
- **Data Insert**: [application/migrations/012_insert_brantas_watershed_boundary_blob.sql](application/migrations/012_insert_brantas_watershed_boundary_blob.sql)
- **Test Script**: [application/migrations/test_watershed_boundary_blob.sql](application/migrations/test_watershed_boundary_blob.sql)
