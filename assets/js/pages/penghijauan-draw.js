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
				color: "#28a745",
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
	var areaM2 = area * 10000;

	// Calculate centroid
	var bounds = layer.getBounds();
	var centroid = bounds.getCenter();

	// Update form
	document.getElementById("geometry").value = JSON.stringify(geojson.geometry);
	document.getElementById("luas_hektar").value = area.toFixed(2);
	document.getElementById("luas_m2").value = formatNumber(areaM2.toFixed(2));
	document.getElementById("centroid_lat").value = centroid.lat.toFixed(6);
	document.getElementById("centroid_lng").value = centroid.lng.toFixed(6);

	// Get address from coordinates
	getAddressFromCoordinates(centroid.lat, centroid.lng);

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
		var areaM2 = area * 10000;
		var bounds = layer.getBounds();
		var centroid = bounds.getCenter();

		document.getElementById("geometry").value = JSON.stringify(
			geojson.geometry
		);
		document.getElementById("luas_hektar").value = area.toFixed(2);
		document.getElementById("luas_m2").value = formatNumber(areaM2.toFixed(2));
		document.getElementById("centroid_lat").value = centroid.lat.toFixed(6);
		document.getElementById("centroid_lng").value = centroid.lng.toFixed(6);

		getAddressFromCoordinates(centroid.lat, centroid.lng);
	});
});

// Handle polygon delete
map.on(L.Draw.Event.DELETED, function (event) {
	document.getElementById("form-panel").classList.add("d-none");
	document.getElementById("geometry").value = "";
	document.getElementById("luas_hektar").value = "";
	document.getElementById("luas_m2").value = "";
	document.getElementById("centroid_lat").value = "";
	document.getElementById("centroid_lng").value = "";
	document.getElementById("lokasi_address").textContent =
		"Alamat akan ditampilkan di sini";
	document.getElementById("btn_save_polygon").disabled = true;
	document.getElementById("draw-instructions").classList.remove("d-none");
});

/**
 * Get address from coordinates using reverse geocoding
 */
async function getAddressFromCoordinates(lat, lng) {
	document.getElementById("lokasi_address").innerHTML =
		'<i class="spinner-border spinner-border-sm"></i> Mencari alamat...';

	try {
		const response = await fetch(
			`/api/v1/penghijauan/reverse-geocode?lat=${lat}&lng=${lng}`
		);
		const result = await response.json();

		if (result.success && result.address) {
			document.getElementById("lokasi_address").textContent = result.address;
		} else {
			document.getElementById("lokasi_address").textContent =
				"Alamat tidak ditemukan";
		}
	} catch (err) {
		console.error("Error getting address:", err);
		document.getElementById("lokasi_address").textContent =
			"Gagal mendapatkan alamat";
	}
}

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
		{ bg: "bg-light-success", border: "border-success" },
		{ bg: "bg-light-primary", border: "border-primary" },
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
			"selectedWatershedPenghijauan",
			JSON.stringify({
				ws_id: wsId,
				nama_ws: wsName,
				timestamp: new Date().toISOString(),
			})
		);

		// Load existing data for this watershed
		await loadPenghijauanData(wsId);
		await loadLahanKritisData(wsId);
	} catch (err) {
		console.error("Error selecting watershed:", err);
		alert("Error loading watershed boundary: " + err.message);
	}
}

/**
 * Form submission
 */
document
	.getElementById("form_penghijauan")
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
			nama_area: document.getElementById("nama_area").value,
			deskripsi: document.getElementById("deskripsi").value,
			luas_hektar: parseFloat(document.getElementById("luas_hektar").value),
			jumlah_batang: parseInt(
				document.getElementById("jumlah_batang").value || 0
			),
			tahun_penetapan: parseInt(
				document.getElementById("tahun_penetapan").value ||
					new Date().getFullYear()
			),
			geometry: JSON.parse(geometry),
		};

		try {
			document.getElementById("btn_submit").disabled = true;
			document.getElementById("btn_submit").innerHTML =
				'<span class="spinner-border spinner-border-sm"></span> Menyimpan...';

			const response = await fetch("/api/v1/penghijauan/insert", {
				method: "POST",
				headers: {
					"Content-Type": "application/json",
				},
				body: JSON.stringify(formData),
			});

			const result = await response.json();

			if (result.success) {
				alert("Data penghijauan berhasil disimpan!");
				// Reset form
				document.getElementById("form_penghijauan").reset();
				document.getElementById("geometry").value = "";
				document.getElementById("ws_id").value = selectedWsId;
				document.getElementById("tahun_penetapan").value =
					new Date().getFullYear();
				drawnItems.clearLayers();
				document.getElementById("form-panel").classList.add("d-none");
				document.getElementById("draw-instructions").classList.remove("d-none");

				// Reload data to show new polygon
				await loadPenghijauanData(selectedWsId);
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
	document.getElementById("form_penghijauan").reset();
	document.getElementById("geometry").value = "";
	document.getElementById("ws_id").value = selectedWsId || "";
	document.getElementById("tahun_penetapan").value = new Date().getFullYear();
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
		document.getElementById("nama_area").focus();
	});

// Load styles on page load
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
    .penghijauan-popup {
        min-width: 320px;
        max-width: 400px;
    }
    .penghijauan-popup h5 {
        color: #009ef7;
        border-bottom: 2px solid #009ef7;
        padding-bottom: 8px;
        margin-bottom: 12px;
    }
    .penghijauan-popup h6 {
        color: #28a745;
        margin: 15px 0 10px 0;
        font-size: 14px;
    }
    .penghijauan-popup table {
        width: 100%;
        font-size: 13px;
    }
    .penghijauan-popup table td {
        padding: 4px 0;
        vertical-align: top;
    }
    .penghijauan-popup table td:first-child {
        font-weight: 600;
        width: 110px;
    }
    .lahan-kritis-table {
        margin-top: 10px;
        border: 1px solid #dee2e6;
        border-radius: 5px;
        overflow: hidden;
    }
    .lahan-kritis-table th {
        background: #f8f9fa;
        padding: 8px;
        font-size: 12px;
        font-weight: 600;
        border-bottom: 1px solid #dee2e6;
    }
    .lahan-kritis-table td {
        padding: 6px 8px;
        font-size: 12px;
        border-bottom: 1px solid #eee;
    }
    .comparison-box {
        background: #f8f9fa;
        border-radius: 5px;
        padding: 10px;
        margin: 10px 0;
    }
    .comparison-box .highlight {
        color: #28a745;
        font-weight: bold;
    }
    .comparison-box .total {
        color: #f1416c;
        font-weight: bold;
    }
    .penghijauan-chart {
        margin-top: 15px;
        height: 120px;
        background: #f8f9fa;
        border-radius: 5px;
        position: relative;
        display: flex;
        align-items: flex-end;
        justify-content: center;
        padding: 10px;
    }
    .penghijauan-chart-bar {
        width: 60px;
        background: linear-gradient(to top, #28a745 0%, #20c997 100%);
        border-radius: 5px 5px 0 0;
        margin: 0 5px;
        position: relative;
    }
    .penghijauan-chart-label {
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
        background-color: #28a745 !important;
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
        background-color: #218838 !important;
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
        color: #28a745;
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
	const savedWatershed = localStorage.getItem("selectedWatershedPenghijauan");
	if (savedWatershed) {
		const watershed = JSON.parse(savedWatershed);
		selectWatershedForDraw(watershed.ws_id, watershed.nama_ws);
	}
});

// Layer group for existing penghijauan
var penghijauanLayer = new L.LayerGroup();
map.addLayer(penghijauanLayer);

// Layer group for lahan kritis
var lahanKritisLayer = new L.LayerGroup();
map.addLayer(lahanKritisLayer);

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
						fillOpacity: 0.4,
					};
				},
				onEachFeature: function (feature, layer) {
					// Calculate centroid for lat/lng display
					const centroid = layer.getBounds().getCenter();
					const props = feature.properties;

					// Add tree marker at centroid
					const treeMarker = L.marker(centroid, { icon: treeIcon });
					treeMarker.on("click", function () {
						showInfoOverlay(props, centroid, "penghijauan");
					});
					penghijauanLayer.addLayer(treeMarker);

					// Click to show info overlay
					layer.on("click", function () {
						showInfoOverlay(props, centroid, "penghijauan");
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

			penghijauanLayer.addLayer(geoJsonLayer);
			console.log("Loaded", geojson.features.length, "penghijauan areas");
		}
	} catch (err) {
		console.error("Error loading penghijauan data:", err);
	}
}

/**
 * Show info overlay panel
 */
function showInfoOverlay(props, centroid, type) {
	const overlay = document.getElementById("info-overlay");
	const formPanel = document.getElementById("form-panel");

	// Hide form panel if open
	if (formPanel) formPanel.classList.add("d-none");

	// Update overlay content
	const luasM2 = props.luas_m2 || (props.luas_hektar || 0) * 10000;
	const luasHa = props.luas_hektar || 0;
	const jumlahBatang = props.jumlah_batang || 0;
	const totalLahanKritis = props.total_lahan_kritis || 0;
	const lahanKritisSummary = props.lahan_kritis_summary || [];

	// Symbol
	const symbol = document.getElementById("overlay-symbol");
	if (type === "penghijauan") {
		symbol.className = "symbol-label fs-3 fw-bold bg-success text-white";
		symbol.textContent = "RS";
	} else {
		symbol.className = "symbol-label fs-3 fw-bold bg-danger text-white";
		symbol.textContent = "LK";
	}

	// Title
	document.getElementById("overlay-title").textContent =
		props.nama_area || props.nama || "Area " + props.id;
	document.getElementById("overlay-subtitle").textContent =
		type === "penghijauan" ? "Area Penghijauan" : "Lahan Kritis";

	// Status
	document.getElementById("overlay-status").innerHTML =
		'<span class="badge badge-light-success">Aktif</span>';

	// Luas
	document.getElementById("overlay-luas").textContent =
		formatNumber(luasM2) + " m² / " + formatNumber(luasHa) + " ha";

	// Jumlah Batang
	document.getElementById("overlay-batang").textContent =
		formatNumber(jumlahBatang);

	// Lokasi - load address
	const lokasiEl = document.getElementById("overlay-lokasi");
	lokasiEl.innerHTML =
		'<span class="spinner-border spinner-border-sm me-2"></span>Memuat alamat...';
	getOverlayAddress(centroid.lat, centroid.lng);

	// Perbandingan
	document.getElementById("overlay-luas-ha").textContent =
		formatNumber(luasHa) + " ha";
	document.getElementById("overlay-total-kritis").textContent =
		formatNumber(totalLahanKritis) + " ha";

	// Rincian Lahan Kritis Table
	const tableBody = document.getElementById("overlay-kritis-table");
	let tableRows = "";
	if (lahanKritisSummary.length > 0) {
		lahanKritisSummary.forEach((lk) => {
			if (lk.total_luas > 0) {
				tableRows += `
					<tr>
						<td class="fs-7">${lk.nama_kategori || "Unknown"}</td>
						<td class="fs-7">${lk.dn || "-"}</td>
						<td class="fs-7 text-end">${formatNumber(lk.total_luas)} ha</td>
					</tr>
				`;
			}
		});
	}
	if (!tableRows) {
		tableRows =
			'<tr><td colspan="3" class="text-center text-muted fs-7">Tidak ada data</td></tr>';
	}
	tableBody.innerHTML = tableRows;

	// Chart
	const maxLuas = Math.max(totalLahanKritis, luasHa * 10) || 100;
	const barHeight = Math.min((luasHa / maxLuas) * 100, 100);
	document.getElementById("overlay-chart-bar").style.height =
		Math.max(barHeight, 10) + "%";

	// Show overlay
	overlay.classList.remove("d-none");
}

/**
 * Close info overlay
 */
function closeInfoOverlay() {
	document.getElementById("info-overlay").classList.add("d-none");
}

/**
 * Get address for overlay
 */
async function getOverlayAddress(lat, lng) {
	try {
		const response = await fetch(
			`/api/v1/penghijauan/reverse-geocode?lat=${lat}&lng=${lng}`
		);
		const result = await response.json();

		const lokasiEl = document.getElementById("overlay-lokasi");
		if (result.success && result.address) {
			lokasiEl.textContent = result.address;
		} else {
			lokasiEl.textContent = `${lat.toFixed(6)}, ${lng.toFixed(6)}`;
		}
	} catch (err) {
		console.error("Error getting address:", err);
		document.getElementById("overlay-lokasi").textContent = `${lat.toFixed(
			6
		)}, ${lng.toFixed(6)}`;
	}
}

/**
 * Load lahan kritis data for reference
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
			// Add GeoJSON layer with styling
			const geoJsonLayer = L.geoJSON(geojson, {
				style: function (feature) {
					return {
						color: "#f1416c",
						weight: 1,
						opacity: 0.6,
						fillColor: "#f1416c",
						fillOpacity: 0.2,
					};
				},
				onEachFeature: function (feature, layer) {
					const props = feature.properties;
					const centroid = layer.getBounds().getCenter();

					// Click to show info overlay
					layer.on("click", function () {
						showInfoOverlay(
							{
								...props,
								nama_area: props.nama_area || "Lahan Kritis",
								lahan_kritis_summary: [],
								total_lahan_kritis: props.luas_hektar || 0,
							},
							centroid,
							"lahan_kritis"
						);
					});

					// Highlight on hover
					layer.on("mouseover", function () {
						this.setStyle({
							weight: 3,
							fillOpacity: 0.4,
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

/**
 * Format number with thousand separator
 */
function formatNumber(num) {
	if (!num && num !== 0) return "0";
	return new Intl.NumberFormat("id-ID", {
		minimumFractionDigits: 0,
		maximumFractionDigits: 2,
	}).format(num);
}

// Close overlay when clicking on map (empty area)
map.on("click", function (e) {
	// Only close if not clicking on a feature
	if (!e.originalEvent.target.closest(".leaflet-interactive")) {
		closeInfoOverlay();
	}
});
