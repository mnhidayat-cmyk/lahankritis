# Leaflet Map Integration Guide - Wilayah Sungai API

## Overview

Cara mengintegrasikan Wilayah Sungai API dengan Leaflet.js untuk menampilkan watershed boundaries pada peta.

## 1. Basic Setup

### HTML

```html
<!DOCTYPE html>
<html>
	<head>
		<link
			rel="stylesheet"
			href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css"
		/>
		<style>
			#map {
				height: 600px;
			}
		</style>
	</head>
	<body>
		<div id="map"></div>

		<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>
		<script src="js/watershed-map.js"></script>
	</body>
</html>
```

## 2. Display Single Watershed Boundary

### JavaScript - Simple

```javascript
const API_BASE = "http://lahankritis.test/api/v1";
const map = L.map("map").setView([-7.5, 111], 8);

L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
	attribution: "© OpenStreetMap",
	maxZoom: 19,
}).addTo(map);

// Display Brantas watershed boundary
async function displayWatershed(wsId) {
	try {
		const response = await fetch(`${API_BASE}/wilayah-sungai/${wsId}/boundary`);
		const result = await response.json();

		if (!result.success) {
			console.error("Error:", result.message);
			return;
		}

		// Add GeoJSON to map
		const layer = L.geoJSON(result.data, {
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
                    Area: ${(props.luas_ha / 10000).toFixed(0)} km²
                `);
			},
		});

		layer.addTo(map);

		// Fit map to bounds
		map.fitBounds(layer.getBounds());
	} catch (error) {
		console.error("Error loading watershed:", error);
	}
}

// Display Brantas (ws_id = 2)
displayWatershed(2);
```

## 3. Display Multiple Watersheds

```javascript
const watershedColors = {
	1: "#FF6B6B", // Solo - Red
	2: "#4ECDC4", // Brantas - Teal
	3: "#45B7D1", // Citarum - Blue
	4: "#FFA07A", // Serayu - Salmon
	5: "#98D8C8", // Toba - Mint
};

async function displayAllWatersheds() {
	try {
		const response = await fetch(`${API_BASE}/wilayah-sungai/all/boundaries`);
		const result = await response.json();

		if (!result.success) {
			console.error("Error:", result.message);
			return;
		}

		const layers = [];

		result.data.forEach((watershed) => {
			const layer = L.geoJSON(watershed.geom, {
				style: {
					color: watershedColors[watershed.ws_id] || "#666",
					weight: 2,
					opacity: 0.6,
					fillOpacity: 0.1,
				},
				onEachFeature: (feature, layer) => {
					layer.bindPopup(`
                        <strong>${watershed.nama_ws}</strong><br>
                        Code: ${watershed.singkatan}
                    `);
				},
			});

			layer.addTo(map);
			layers.push(layer);
		});

		// Fit all layers
		if (layers.length > 0) {
			const group = new L.FeatureGroup(layers);
			map.fitBounds(group.getBounds());
		}
	} catch (error) {
		console.error("Error loading watersheds:", error);
	}
}

displayAllWatersheds();
```

## 4. Advanced: Layer Control

```javascript
const layerControl = L.control.layers({}, {}).addTo(map);
const watershedLayers = {};

async function setupWatershedLayers() {
	try {
		const response = await fetch(`${API_BASE}/wilayah-sungai/all/boundaries`);
		const result = await response.json();

		result.data.forEach((watershed) => {
			const layer = L.geoJSON(watershed.geom, {
				style: {
					color: watershedColors[watershed.ws_id] || "#666",
					weight: 2,
					opacity: 0.7,
					fillOpacity: 0.2,
				},
			});

			watershedLayers[watershed.nama_ws] = layer;
			layerControl.addOverlay(layer, watershed.nama_ws);
		});
	} catch (error) {
		console.error("Error:", error);
	}
}

setupWatershedLayers();
```

## 5. With Watershed Info Panel

```javascript
async function displayWatershedWithInfo(wsId) {
	try {
		// Get complete data
		const response = await fetch(`${API_BASE}/wilayah-sungai/${wsId}`);
		const result = await response.json();

		if (!result.success) {
			alert("Watershed not found");
			return;
		}

		const data = result.data;

		// Display boundary
		const layer = L.geoJSON(data.geom, {
			style: { color: "#2196F3", weight: 2, opacity: 0.7 },
		}).addTo(map);

		map.fitBounds(layer.getBounds());

		// Display info
		showWatershedInfo(data);
	} catch (error) {
		console.error("Error:", error);
	}
}

function showWatershedInfo(data) {
	const info = document.getElementById("watershed-info");
	info.innerHTML = `
        <h3>${data.nama_ws} (${data.singkatan})</h3>
        <p>${data.deskripsi}</p>
        <ul>
            <li>Area: ${data.luas_km2} km²</li>
            <li>Location: ${data.lokasi_utama}</li>
            <li>Boundary source: ${data.boundary_source}</li>
            <li>Imported: ${new Date(
							data.boundary_imported_at
						).toLocaleDateString()}</li>
        </ul>
    `;
}
```

## 6. With Search/Selection

```html
<div id="controls">
	<select id="watershed-select" onchange="onWatershedSelect()">
		<option value="">-- Select Watershed --</option>
		<option value="1">Bengawan Solo</option>
		<option value="2">Brantas</option>
		<option value="3">Citarum-Cisangkuy</option>
		<option value="4">Serayu-Bogowonto</option>
		<option value="5">Toba</option>
	</select>
</div>
```

```javascript
function onWatershedSelect() {
	const select = document.getElementById("watershed-select");
	const wsId = select.value;

	if (wsId) {
		displayWatershedWithInfo(wsId);
	}
}
```

## 7. Complete Example File

File: `js/watershed-map.js`

```javascript
const API_BASE = "http://lahankritis.test/api/v1";

let map;
let currentBoundaryLayer;

function initMap() {
	map = L.map("map").setView([-7.5, 111], 8);

	// Base layer
	L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
		attribution: "© OpenStreetMap contributors",
		maxZoom: 19,
	}).addTo(map);

	// Load all watersheds initially
	loadAllWatersheds();
}

async function loadAllWatersheds() {
	try {
		const response = await fetch(`${API_BASE}/wilayah-sungai/all/boundaries`);
		const result = await response.json();

		if (result.success) {
			result.data.forEach((ws) => {
				addWatershedToMap(ws);
			});
		}
	} catch (error) {
		console.error("Error loading watersheds:", error);
	}
}

function addWatershedToMap(watershed) {
	L.geoJSON(watershed.geom, {
		style: {
			color: "#2196F3",
			weight: 2,
			opacity: 0.6,
			fillOpacity: 0.1,
		},
		onEachFeature: (feature, layer) => {
			layer.bindPopup(`<strong>${watershed.nama_ws}</strong>`);
		},
	}).addTo(map);
}

async function showWatershed(wsId) {
	// Remove previous boundary
	if (currentBoundaryLayer) {
		map.removeLayer(currentBoundaryLayer);
	}

	try {
		const response = await fetch(`${API_BASE}/wilayah-sungai/${wsId}/boundary`);
		const result = await response.json();

		if (result.success) {
			currentBoundaryLayer = L.geoJSON(result.data, {
				style: {
					color: "#FF0000",
					weight: 3,
					opacity: 0.8,
					fillOpacity: 0.2,
				},
			}).addTo(map);

			map.fitBounds(currentBoundaryLayer.getBounds());
		}
	} catch (error) {
		console.error("Error loading boundary:", error);
	}
}

// Initialize on page load
document.addEventListener("DOMContentLoaded", initMap);
```

## 8. Performance Tips

### Lazy Loading

```javascript
// Load boundaries only when map is panned/zoomed to area
map.on("moveend", () => {
	const bounds = map.getBounds();
	// Only load if zoomed in enough
	if (map.getZoom() > 7) {
		loadAllWatersheds();
	}
});
```

### Client-side Caching

```javascript
const cache = {};

async function getCachedBoundary(wsId) {
	if (cache[wsId]) {
		return cache[wsId];
	}

	const response = await fetch(`${API_BASE}/wilayah-sungai/${wsId}/boundary`);
	const result = await response.json();
	cache[wsId] = result.data;
	return result.data;
}
```

## 9. Styling Customization

```javascript
const watershedStyles = {
	1: { color: "#FF6B6B", name: "Solo" },
	2: { color: "#4ECDC4", name: "Brantas" },
	3: { color: "#45B7D1", name: "Citarum" },
	4: { color: "#FFA07A", name: "Serayu" },
	5: { color: "#98D8C8", name: "Toba" },
};

L.geoJSON(data, {
	style: (feature) => ({
		color: watershedStyles[wsId].color,
		weight: 2,
		opacity: 0.7,
		fillOpacity: 0.2,
		dashArray: "5, 5", // Dashed border
	}),
});
```

## Files Reference

- API Documentation: [API_WILAYAH_SUNGAI.md](API_WILAYAH_SUNGAI.md)
- Quick Reference: [API_QUICK_REFERENCE.md](API_QUICK_REFERENCE.md)
- Model: application/models/Wilayah_sungai_model.php
- Controller: application/controllers/Api.php
