# Quick Reference - Wilayah Sungai API

**Base URL**: `http://lahankritis.test/api/v1`

## Endpoints Summary

| Endpoint                               | Method | Purpose                                     |
| -------------------------------------- | ------ | ------------------------------------------- |
| `/watersheds`                          | GET    | Get all watersheds metadata                 |
| `/wilayah-sungai/:ws_id`               | GET    | Get watershed with boundary (complete data) |
| `/wilayah-sungai/:ws_id/boundary`      | GET    | Get boundary GeoJSON only                   |
| `/wilayah-sungai/all/boundaries`       | GET    | Get all boundaries                          |
| `/wilayah-sungai/:ws_id/boundary-info` | GET    | Get boundary metadata (size, source, date)  |

## Watershed IDs

```
1 = Bengawan Solo (SOLO)
2 = Brantas (BRANTAS)
3 = Citarum-Cisangkuy (CITARUM)
4 = Serayu-Bogowonto (SERAYU)
5 = Toba (TOBA)
```

## Quick Test Commands

### cURL

```bash
# Get all watersheds
curl "http://lahankritis.test/api/v1/watersheds"

# Get Brantas (ws_id=2) with boundary
curl "http://lahankritis.test/api/v1/wilayah-sungai/2"

# Get Brantas boundary only
curl "http://lahankritis.test/api/v1/wilayah-sungai/2/boundary"

# Get all boundaries
curl "http://lahankritis.test/api/v1/wilayah-sungai/all/boundaries"

# Get Brantas boundary info
curl "http://lahankritis.test/api/v1/wilayah-sungai/2/boundary-info"
```

### JavaScript/Fetch

```javascript
// Get watershed data
fetch("http://lahankritis.test/api/v1/wilayah-sungai/2")
	.then((r) => r.json())
	.then((data) => console.log(data));

// Get only boundary
fetch("http://lahankritis.test/api/v1/wilayah-sungai/2/boundary")
	.then((r) => r.json())
	.then((geojson) => {
		// Use geojson with Leaflet map
		L.geoJSON(geojson).addTo(map);
	});
```

### HTML API Tester

Open in browser: `http://lahankritis.test/api-tester.html`

## Response Format

### Success (200)

```json
{
  "success": true,
  "data": { ... }
}
```

### Error (400/404)

```json
{
	"success": false,
	"message": "Error description",
	"code": 400
}
```

## Common Usage

### Display boundary on map

```javascript
async function showWatershed(wsId) {
	const res = await fetch(
		`/lahankritis/api/v1/wilayah-sungai/${wsId}/boundary`
	);
	const geojson = await res.json();

	L.geoJSON(geojson.data, {
		style: { color: "#2196F3", weight: 2, opacity: 0.7 },
	}).addTo(map);
}

showWatershed(2); // Show Brantas
```

### Get all data with boundary

```javascript
async function getCompleteWatershed(wsId) {
	const res = await fetch(`/lahankritis/api/v1/wilayah-sungai/${wsId}`);
	const data = await res.json();

	return data.data; // Contains all info + geom
}
```

## Files

- **API Documentation**: [API_WILAYAH_SUNGAI.md](API_WILAYAH_SUNGAI.md)
- **Routes Configuration**: [API_ROUTES_CONFIG.md](API_ROUTES_CONFIG.md)
- **Model**: application/models/Wilayah_sungai_model.php
- **Controller**: application/controllers/Api.php
- **Routes**: application/config/routes.php
- **Test Page**: [api-tester.html](api-tester.html)
- **Test Script (PowerShell)**: [test-api-wilayah-sungai.ps1](test-api-wilayah-sungai.ps1)
- **Test Script (Bash)**: [test-api-wilayah-sungai.sh](test-api-wilayah-sungai.sh)

## Notes

- All endpoints return JSON
- CORS is enabled for all origins
- Boundary data stored as BLOB (converted to JSON on retrieval)
- Typical response time: 100-500ms (depending on data size)
- Max boundary size: ~200KB per watershed
