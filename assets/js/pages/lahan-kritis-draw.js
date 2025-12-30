var map = L.map("map", {
	center: [-7.990135, 112.639369],
	zoom: 8,
	zoomControl: false,
});

const tiles = L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png", {
	maxZoom: 19,
	minZoom: 1,
	maxNativeZoom: 19,
	attribution:
		'&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>',
}).addTo(map);

// Zoom control at bottom right
L.control
	.zoom({
		position: "bottomright",
	})
	.addTo(map);

// FeatureGroup to store drawn items
var drawnItems = new L.FeatureGroup();
map.addLayer(drawnItems);

// Leaflet Draw control
var drawControl = new L.Control.Draw({
	position: "topleft",
	draw: {
		polygon: {
			allowIntersection: false,
			showArea: true,
			drawError: {
				color: "#e74c3c",
				message: "<strong>Error:</strong> Polygon tidak boleh berpotongan!",
			},
			shapeOptions: {
				color: "#3498db",
				weight: 3,
				fillOpacity: 0.3,
			},
		},
		polyline: false,
		circle: false,
		circlemarker: false,
		marker: false,
		rectangle: false,
	},
	edit: {
		featureGroup: drawnItems,
		remove: true,
	},
});
map.addControl(drawControl);

// Current selected watershed
var selectedWsId = null;
var selectedWsName = null;
var watershedLayer = null;

// Handle polygon creation
map.on(L.Draw.Event.CREATED, function (event) {
	var layer = event.layer;

	// Clear previous drawings
	drawnItems.clearLayers();

	// Add new layer
	drawnItems.addLayer(layer);

	// Get GeoJSON and calculate area
	var geojson = layer.toGeoJSON();
	var area = calculateArea(geojson.geometry);

	// Update form
	document.getElementById("geometry").value = JSON.stringify(geojson.geometry);
	document.getElementById("luas_hektar").value = area.toFixed(2);

	// Hide info overlay if open
	closeInfoOverlay();

	// Show form panel
	document.getElementById("form-panel").classList.remove("d-none");
	document.getElementById("btn_save_polygon").disabled = false;

	// Hide instructions
	document.getElementById("draw-instructions").classList.add("d-none");
});

// Handle polygon edit
map.on(L.Draw.Event.EDITED, function (event) {
	var layers = event.layers;
	layers.eachLayer(function (layer) {
		var geojson = layer.toGeoJSON();
		var area = calculateArea(geojson.geometry);
		document.getElementById("geometry").value = JSON.stringify(
			geojson.geometry
		);
		document.getElementById("luas_hektar").value = area.toFixed(2);
	});
});

// Handle polygon delete
map.on(L.Draw.Event.DELETED, function (event) {
	document.getElementById("form-panel").classList.add("d-none");
	document.getElementById("geometry").value = "";
	document.getElementById("luas_hektar").value = "";
	document.getElementById("btn_save_polygon").disabled = true;
	document.getElementById("draw-instructions").classList.remove("d-none");
});

/**
 * Calculate area in hectares from GeoJSON polygon
 */
function calculateArea(geometry) {
	if (!geometry || geometry.type !== "Polygon") {
		return 0;
	}

	var coords = geometry.coordinates[0];
	var n = coords.length;

	if (n < 3) return 0;

	// Shoelace formula
	var area = 0;
	for (var i = 0; i < n - 1; i++) {
		area += coords[i][0] * coords[i + 1][1];
		area -= coords[i + 1][0] * coords[i][1];
	}
	area = Math.abs(area) / 2;

	// Convert from degrees to km² then to hectares
	var kmPerDegree = 111;
	var areaKm2 = area * Math.pow(kmPerDegree, 2);
	var areaHectares = areaKm2 * 100;

	return areaHectares;
}

/**
 * Load Watershed Data from API
 */
async function loadWatershedData() {
	const container = document.getElementById("watershed_container");
	const loading = document.getElementById("watershed_loading");
	const error = document.getElementById("watershed_error");

	loading.classList.remove("d-none");
	container.classList.add("d-none");
	error.classList.add("d-none");

	try {
		const response = await fetch("/api/v1/ws");
		const result = await response.json();

		if (!result.success) {
			throw new Error(result.message || "Failed to load watershed data");
		}

		renderWatershedCards(result.data);
		loading.classList.add("d-none");
		container.classList.remove("d-none");
	} catch (err) {
		console.error("Error loading watershed data:", err);
		loading.classList.add("d-none");
		error.classList.remove("d-none");
		document.getElementById("error_message").textContent = err.message;
	}
}

/**
 * Render Watershed Cards
 */
function renderWatershedCards(watersheds) {
	const container = document.getElementById("watershed_container");
	container.innerHTML = "";

	const colors = [
		{ bg: "bg-light-primary", border: "border-primary" },
		{ bg: "bg-light-success", border: "border-success" },
		{ bg: "bg-light-info", border: "border-info" },
		{ bg: "bg-light-warning", border: "border-warning" },
		{ bg: "bg-light-danger", border: "border-danger" },
	];

	watersheds.forEach((watershed, index) => {
		const color = colors[index % colors.length];
		const card = document.createElement("div");
		card.className = "col-md-6";
		card.innerHTML = `
        <div class="card border ${
					color.border
				} cursor-pointer watershed-card h-100" 
             onclick="selectWatershedForDraw(${watershed.ws_id}, '${
			watershed.nama_ws
		}')">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="symbol symbol-50px ${color.bg} me-3">
                        <div class="symbol-label fw-bold fs-5">
                            ${watershed.singkatan.substring(0, 2)}
                        </div>
                    </div>
                    <div>
                        <h6 class="card-title fw-bold mb-0">${
													watershed.nama_ws
												}</h6>
                        <small class="text-muted">${watershed.singkatan}</small>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-light text-center">
                <small class="text-muted">Klik untuk pilih</small>
            </div>
        </div>
    `;
		container.appendChild(card);
	});
}

/**
 * Select Watershed for Drawing
 */
async function selectWatershedForDraw(wsId, wsName) {
	console.log("Selected watershed for draw:", wsId, wsName);

	try {
		// Fetch watershed boundary
		const response = await fetch(`/api/v1/ws/${wsId}`);
		const watershedData = await response.json();

		if (!watershedData || !watershedData.geojson) {
			throw new Error("Boundary data not found");
		}

		// Set selected watershed
		selectedWsId = wsId;
		selectedWsName = wsName;
		document.getElementById("ws_id").value = wsId;
		document.getElementById("selected_ws_name").textContent = wsName;

		// Display boundary on map
		if (watershedLayer) {
			map.removeLayer(watershedLayer);
		}

		watershedLayer = L.geoJSON(watershedData.geojson, {
			style: {
				color: "#2196F3",
				weight: 3,
				opacity: 0.8,
				fillOpacity: 0.1,
				dashArray: "5, 10",
			},
		});

		watershedLayer.addTo(map);

		// Fit map bounds
		const bounds = watershedLayer.getBounds();
		map.fitBounds(bounds, { padding: [50, 50] });

		// Close modal
		const modal = bootstrap.Modal.getInstance(
			document.getElementById("modal_wilayah_sungai")
		);
		if (modal) {
			modal.hide();
		}

		// Save to localStorage
		localStorage.setItem(
			"selectedWatershed",
			JSON.stringify({
				ws_id: wsId,
				nama_ws: wsName,
				timestamp: new Date().toISOString(),
			})
		);

		// Load existing lahan kritis data for this watershed
		await loadLahanKritisData(wsId);

		// Load penghijauan data for this watershed
		await loadPenghijauanData(wsId);
	} catch (err) {
		console.error("Error selecting watershed:", err);
		alert("Error loading watershed boundary: " + err.message);
	}
}

/**
 * Form submission
 */
document
	.getElementById("form_lahan_kritis")
	.addEventListener("submit", async function (e) {
		e.preventDefault();

		if (!selectedWsId) {
			alert("Silakan pilih wilayah sungai terlebih dahulu!");
			return;
		}

		const geometry = document.getElementById("geometry").value;
		if (!geometry) {
			alert("Silakan gambar polygon terlebih dahulu!");
			return;
		}

		const formData = {
			ws_id: selectedWsId,
			nama_lahan_kritis: document.getElementById("nama_lahan_kritis").value,
			deskripsi: document.getElementById("deskripsi").value,
			luas_hektar: parseFloat(document.getElementById("luas_hektar").value),
			kategori_id: document.getElementById("kategori_id").value || null,
			vegetasi_id: document.getElementById("vegetasi_id").value || null,
			tahun_survei: document.getElementById("tahun_survei").value,
			geometry: JSON.parse(geometry),
		};

		try {
			document.getElementById("btn_submit").disabled = true;
			document.getElementById("btn_submit").innerHTML =
				'<span class="spinner-border spinner-border-sm"></span> Menyimpan...';

			const response = await fetch("/api/v1/lahan_kritis/insert", {
				method: "POST",
				headers: {
					"Content-Type": "application/json",
				},
				body: JSON.stringify(formData),
			});

			const result = await response.json();

			if (result.success) {
				alert("Data lahan kritis berhasil disimpan!");
				// Reset form
				document.getElementById("form_lahan_kritis").reset();
				document.getElementById("geometry").value = "";
				document.getElementById("ws_id").value = selectedWsId;
				drawnItems.clearLayers();
				document.getElementById("form-panel").classList.add("d-none");
				document.getElementById("draw-instructions").classList.remove("d-none");

				// Reload lahan kritis data to show new polygon
				await loadLahanKritisData(selectedWsId);
			} else {
				throw new Error(result.message || "Gagal menyimpan data");
			}
		} catch (err) {
			console.error("Error saving data:", err);
			alert("Error: " + err.message);
		} finally {
			document.getElementById("btn_submit").disabled = false;
			document.getElementById("btn_submit").innerHTML =
				'<i class="ki-outline ki-check"></i> Simpan';
		}
	});

// Cancel button
document.getElementById("btn_cancel").addEventListener("click", function () {
	drawnItems.clearLayers();
	document.getElementById("form-panel").classList.add("d-none");
	document.getElementById("form_lahan_kritis").reset();
	document.getElementById("geometry").value = "";
	document.getElementById("ws_id").value = selectedWsId || "";
	document.getElementById("draw-instructions").classList.remove("d-none");
});

// Save polygon button
document
	.getElementById("btn_save_polygon")
	.addEventListener("click", function () {
		if (!selectedWsId) {
			alert("Silakan pilih wilayah sungai terlebih dahulu!");
			return;
		}
		document.getElementById("form-panel").classList.remove("d-none");
		document.getElementById("nama_lahan_kritis").focus();
	});

// Load default watershed on page load
document.addEventListener("DOMContentLoaded", function () {
	const style = document.createElement("style");
	style.textContent = `
    .watershed-card {
        transition: all 0.3s ease;
    }
    .watershed-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
    }
    .lahan-kritis-popup {
        min-width: 280px;
    }
    .lahan-kritis-popup h5 {
        color: #009ef7;
        border-bottom: 2px solid #009ef7;
        padding-bottom: 8px;
        margin-bottom: 12px;
    }
    .lahan-kritis-popup table {
        width: 100%;
        font-size: 13px;
    }
    .lahan-kritis-popup table td {
        padding: 4px 0;
    }
    .lahan-kritis-popup table td:first-child {
        font-weight: 600;
        width: 100px;
    }
    .lahan-kritis-chart {
        margin-top: 15px;
        height: 150px;
        background: linear-gradient(to top, #f1416c33 0%, #f1416c33 100%);
        border-radius: 5px;
        position: relative;
    }
    .lahan-kritis-chart-bar {
        position: absolute;
        bottom: 0;
        left: 10%;
        width: 80%;
        background: #f1416c;
        border-radius: 5px 5px 0 0;
        opacity: 0.6;
    }
    .lahan-kritis-chart-label {
        text-align: center;
        font-size: 11px;
        color: #666;
        margin-top: 5px;
    }
    
    /* Custom Leaflet Draw Toolbar Styling */
    .leaflet-draw-toolbar {
        margin-top: 10px !important;
    }
    .leaflet-draw-toolbar a {
        background-color: #ffffff !important;
        border: none !important;
        border-radius: 8px !important;
        width: 40px !important;
        height: 40px !important;
        line-height: 40px !important;
        margin-bottom: 8px !important;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15) !important;
        transition: all 0.2s ease !important;
    }
    .leaflet-draw-toolbar a:hover {
        background-color: #f1f3f4 !important;
        transform: scale(1.05);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2) !important;
    }
    .leaflet-draw-section {
        border: none !important;
        background: transparent !important;
    }
    .leaflet-draw-toolbar-top {
        border-top-left-radius: 8px !important;
        border-top-right-radius: 8px !important;
    }
    .leaflet-draw-toolbar-notop a:first-child {
        border-top-left-radius: 8px !important;
        border-top-right-radius: 8px !important;
    }
    .leaflet-draw-toolbar-nobottom a:last-child {
        border-bottom-left-radius: 8px !important;
        border-bottom-right-radius: 8px !important;
    }
    .leaflet-draw-actions {
        background: #ffffff !important;
        border-radius: 8px !important;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15) !important;
        border: none !important;
        padding: 5px !important;
        left: 45px !important;
    }
    .leaflet-draw-actions li {
        background: transparent !important;
        border: none !important;
    }
    .leaflet-draw-actions a {
        background-color: #009ef7 !important;
        color: #ffffff !important;
        border-radius: 6px !important;
        padding: 6px 12px !important;
        font-size: 12px !important;
        font-weight: 500 !important;
        text-decoration: none !important;
        margin: 2px !important;
        transition: all 0.2s ease !important;
    }
    .leaflet-draw-actions a:hover {
        background-color: #0095e8 !important;
    }
    .leaflet-draw-actions-top:after, .leaflet-draw-actions-bottom:after {
        display: none !important;
    }
    
    /* Draw Polygon Button */
    .leaflet-draw-draw-polygon {
        background-image: none !important;
        position: relative !important;
    }
    .leaflet-draw-draw-polygon:before {
        content: "\\2B23";
        font-size: 20px;
        color: #009ef7;
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
    }
    
    /* Edit Button */
    .leaflet-draw-edit-edit {
        background-image: none !important;
        position: relative !important;
    }
    .leaflet-draw-edit-edit:before {
        content: "\\270E";
        font-size: 18px;
        color: #ffc107;
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
    }
    
    /* Delete Button */
    .leaflet-draw-edit-remove {
        background-image: none !important;
        position: relative !important;
    }
    .leaflet-draw-edit-remove:before {
        content: "\\1F5D1";
        font-size: 18px;
        color: #f1416c;
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
    }
    
    /* Disabled state */
    .leaflet-draw-toolbar a.leaflet-disabled {
        background-color: #e9ecef !important;
        cursor: not-allowed !important;
        opacity: 0.6 !important;
    }
`;
	document.head.appendChild(style);

	// Load saved watershed
	const savedWatershed = localStorage.getItem("selectedWatershed");
	if (savedWatershed) {
		const watershed = JSON.parse(savedWatershed);
		selectWatershedForDraw(watershed.ws_id, watershed.nama_ws);
	}
});

// Layer group for existing lahan kritis
var lahanKritisLayer = new L.LayerGroup();
map.addLayer(lahanKritisLayer);

// Layer group for penghijauan
var penghijauanLayer = new L.LayerGroup();
map.addLayer(penghijauanLayer);

// Category colors
const kategoriColors = {
	1: "#dc3545", // Sangat Kritis - Red
	2: "#fd7e14", // Kritis - Orange
	3: "#ffc107", // Agak Kritis - Yellow
	4: "#20c997", // Potensial Kritis - Teal
	5: "#28a745", // Tidak Kritis - Green
};

const kategoriNames = {
	1: "Sangat Kritis",
	2: "Kritis",
	3: "Agak Kritis",
	4: "Potensial Kritis",
	5: "Tidak Kritis",
};

/**
 * Show info overlay panel
 */
function showInfoOverlay(props, centroid) {
	const overlay = document.getElementById("info-overlay");
	if (!overlay) return;

	const luasM2 = (props.luas_hektar || 0) * 10000;
	const luasHa = props.luas_hektar || 0;
	const kategoriId = props.kategori_id || 4;
	const kategoriName = kategoriNames[kategoriId] || "Potensial Kritis";
	const kategoriColor = kategoriColors[kategoriId] || "#f1416c";

	// Update overlay content
	document.getElementById("overlay-symbol").textContent = "LK";
	document.getElementById("overlay-symbol").className =
		"symbol-label fs-3 fw-bold text-white";
	document.getElementById("overlay-symbol").style.backgroundColor =
		kategoriColor;

	document.getElementById("overlay-title").textContent =
		props.nama_lahan_kritis || "Area Lahan Kritis";
	document.getElementById("overlay-subtitle").textContent = kategoriName;
	document.getElementById("overlay-subtitle").style.color = kategoriColor;

	document.getElementById(
		"overlay-kategori"
	).innerHTML = `<span style="color: ${kategoriColor}">${kategoriName}</span>`;
	document.getElementById("overlay-luas").textContent = `${formatNumber(
		luasM2
	)} m² / ${formatNumber(luasHa)} ha`;

	// Update DN label and value for lahan kritis
	document.getElementById("overlay-dn-label").textContent =
		"DN (Digital Number)";
	document.getElementById("overlay-dn").textContent =
		props.id || props.dn || "-";

	document.getElementById("overlay-lat").textContent = centroid.lat.toFixed(6);
	document.getElementById("overlay-lng").textContent = centroid.lng.toFixed(6);

	// Update chart bar
	const maxLuas = 1000; // 1000 ha as max reference
	const barHeight = Math.min((luasHa / maxLuas) * 100, 100);
	document.getElementById("overlay-chart-bar").style.height = barHeight + "%";
	document.getElementById("overlay-chart-bar").style.background =
		"linear-gradient(to top, #f1416c 0%, #fd7e14 100%)";

	// Show overlay
	overlay.classList.remove("d-none");

	// Close form panel if open
	document.getElementById("form-panel").classList.add("d-none");
}

/**
 * Close info overlay panel
 */
function closeInfoOverlay() {
	const overlay = document.getElementById("info-overlay");
	if (overlay) {
		overlay.classList.add("d-none");
	}
}

/**
 * Load existing lahan kritis data from API
 */
async function loadLahanKritisData(wsId) {
	try {
		let url = "/api/v1/lahan_kritis/geojson";
		if (wsId) {
			url += "?ws_id=" + wsId;
		}

		const response = await fetch(url);
		const geojson = await response.json();

		// Clear existing layer
		lahanKritisLayer.clearLayers();

		if (geojson.features && geojson.features.length > 0) {
			// Add GeoJSON layer with styling and popup
			const geoJsonLayer = L.geoJSON(geojson, {
				style: function (feature) {
					const kategoriId = feature.properties.kategori_id || 4;
					return {
						color: kategoriColors[kategoriId] || "#f1416c",
						weight: 2,
						opacity: 0.8,
						fillColor: kategoriColors[kategoriId] || "#f1416c",
						fillOpacity: 0.4,
					};
				},
				onEachFeature: function (feature, layer) {
					// Calculate centroid for lat/lng display
					const centroid = layer.getBounds().getCenter();
					const props = feature.properties;

					// Click handler - show overlay panel
					layer.on("click", function () {
						showInfoOverlay(props, centroid);
					});

					// Highlight on hover
					layer.on("mouseover", function () {
						this.setStyle({
							weight: 4,
							fillOpacity: 0.6,
						});
					});

					layer.on("mouseout", function () {
						geoJsonLayer.resetStyle(this);
					});
				},
			});

			lahanKritisLayer.addLayer(geoJsonLayer);
			console.log("Loaded", geojson.features.length, "lahan kritis areas");
		}
	} catch (err) {
		console.error("Error loading lahan kritis data:", err);
	}
}

// Close overlay when clicking on map (empty area)
map.on("click", function (e) {
	// Only close if not clicking on a feature
	if (!e.originalEvent.target.closest(".leaflet-interactive")) {
		closeInfoOverlay();
	}
});

// Tree icon for penghijauan markers
var treeIcon = L.icon({
	iconUrl: "/assets/tree.png",
	iconSize: [32, 32],
	iconAnchor: [16, 32],
	popupAnchor: [0, -32],
});

/**
 * Load existing penghijauan data from API
 */
async function loadPenghijauanData(wsId) {
	try {
		let url = "/api/v1/penghijauan/geojson";
		if (wsId) {
			url += "?ws_id=" + wsId;
		}

		const response = await fetch(url);
		const geojson = await response.json();

		// Clear existing layer
		penghijauanLayer.clearLayers();

		if (geojson.features && geojson.features.length > 0) {
			// Add GeoJSON layer with styling
			const geoJsonLayer = L.geoJSON(geojson, {
				style: function (feature) {
					return {
						color: "#28a745",
						weight: 2,
						opacity: 0.8,
						fillColor: "#28a745",
						fillOpacity: 0.3,
					};
				},
				onEachFeature: function (feature, layer) {
					const centroid = layer.getBounds().getCenter();
					const props = feature.properties;

					// Add tree marker at centroid
					const treeMarker = L.marker(centroid, { icon: treeIcon });
					treeMarker.on("click", function () {
						showPenghijauanOverlay(props, centroid);
					});
					penghijauanLayer.addLayer(treeMarker);

					// Click handler - show overlay panel for penghijauan
					layer.on("click", function () {
						showPenghijauanOverlay(props, centroid);
					});

					// Highlight on hover
					layer.on("mouseover", function () {
						this.setStyle({
							weight: 4,
							fillOpacity: 0.5,
						});
					});

					layer.on("mouseout", function () {
						geoJsonLayer.resetStyle(this);
					});
				},
			});

			penghijauanLayer.addLayer(geoJsonLayer);
			console.log("Loaded", geojson.features.length, "penghijauan areas");
		}
	} catch (err) {
		console.error("Error loading penghijauan data:", err);
	}
}

/**
 * Show info overlay panel for Penghijauan
 */
function showPenghijauanOverlay(props, centroid) {
	const overlay = document.getElementById("info-overlay");
	if (!overlay) return;

	const luasM2 = props.luas_m2 || (props.luas_hektar || 0) * 10000;
	const luasHa = props.luas_hektar || 0;
	const jumlahBatang = props.jumlah_batang || 0;

	// Update overlay content
	document.getElementById("overlay-symbol").textContent = "PH";
	document.getElementById("overlay-symbol").className =
		"symbol-label fs-3 fw-bold text-white";
	document.getElementById("overlay-symbol").style.backgroundColor = "#28a745";

	document.getElementById("overlay-title").textContent =
		props.nama_area || "Area Penghijauan";
	document.getElementById("overlay-subtitle").textContent = "Penghijauan";
	document.getElementById("overlay-subtitle").style.color = "#28a745";

	document.getElementById("overlay-kategori").innerHTML =
		'<span class="badge badge-light-success">Penghijauan</span>';
	document.getElementById("overlay-luas").textContent = `${formatNumber(
		luasM2
	)} m² / ${formatNumber(luasHa)} ha`;

	// Update DN label and value for penghijauan
	document.getElementById("overlay-dn-label").textContent = "Jumlah Batang";
	document.getElementById("overlay-dn").textContent =
		jumlahBatang > 0 ? formatNumber(jumlahBatang) + " batang" : "-";

	document.getElementById("overlay-lat").textContent = centroid.lat.toFixed(6);
	document.getElementById("overlay-lng").textContent = centroid.lng.toFixed(6);

	// Update chart bar
	const maxLuas = 1000; // 1000 ha as max reference
	const barHeight = Math.min((luasHa / maxLuas) * 100, 100);
	document.getElementById("overlay-chart-bar").style.height = barHeight + "%";
	document.getElementById("overlay-chart-bar").style.background =
		"linear-gradient(to top, #28a745 0%, #20c997 100%)";

	// Show overlay
	overlay.classList.remove("d-none");

	// Close form panel if open
	document.getElementById("form-panel").classList.add("d-none");
}

/**
 * Format number with thousand separator
 */
function formatNumber(num) {
	if (!num) return "0";
	return new Intl.NumberFormat("id-ID", {
		minimumFractionDigits: 2,
		maximumFractionDigits: 2,
	}).format(num);
}
