var map = L.map("map", {
	center: [-7.990135, 112.639369],
	zoom: 8,
	zoomControl: false, // Disable the default zoom control
});

const tiles = L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png", {
	maxZoom: 19,
	minZoom: 1,
	maxZoom: 28,
	minNativeZoom: 0,
	maxNativeZoom: 19,
	attribution:
		'&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>',
}).addTo(map);

// Create a new zoom control and add it to the map with a specific position
L.control
	.zoom({
		position: "bottomright", // Set the desired position
	})
	.addTo(map);

// Layer groups for lahan kritis and penghijauan
var lahanKritisLayer = new L.LayerGroup();
map.addLayer(lahanKritisLayer);

var penghijauanLayer = new L.LayerGroup();
map.addLayer(penghijauanLayer);

// Category colors for lahan kritis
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

// Tree icon for penghijauan markers
var treeIcon = L.icon({
	iconUrl: "/assets/tree.png",
	iconSize: [32, 32],
	iconAnchor: [16, 32],
	popupAnchor: [0, -32],
});

/**
 * Load Watershed Data from API
 */
async function loadWatershedData() {
	const container = document.getElementById("watershed_container");
	const loading = document.getElementById("watershed_loading");
	const error = document.getElementById("watershed_error");

	// Show loading
	loading.classList.remove("d-none");
	container.classList.add("d-none");
	error.classList.add("d-none");

	try {
		const response = await fetch("/api/v1/ws");
		const result = await response.json();

		if (!result.success) {
			throw new Error(result.message || "Failed to load watershed data");
		}

		// Render watershed cards
		renderWatershedCards(result.data);

		// Hide loading and show container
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
		{
			bg: "bg-light-primary",
			border: "border-primary",
		},
		{
			bg: "bg-light-success",
			border: "border-success",
		},
		{
			bg: "bg-light-info",
			border: "border-info",
		},
		{
			bg: "bg-light-warning",
			border: "border-warning",
		},
		{
			bg: "bg-light-danger",
			border: "border-danger",
		},
	];

	watersheds.forEach((watershed, index) => {
		const color = colors[index % colors.length];
		const card = document.createElement("div");
		card.className = "col-md-6";
		card.innerHTML = `
        <div class="card border ${
					color.border
				} cursor-pointer watershed-card h-100" 
             onclick="selectWatershed(${watershed.ws_id}, '${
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
                
                <div class="separator separator-dashed my-3"></div>
                
                <div class="row g-3">
                    <div class="col-6">
                        <small class="text-muted d-block">Boundary</small>
                        <strong class="text-dark">Tersedia</strong>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-light text-center">
                <small class="text-muted">Klik untuk pilih wilayah ini</small>
            </div>
        </div>
    `;
		container.appendChild(card);
	});
}

/**
 * Select Watershed and Display on Map
 * Load geometry only when user selects a watershed
 */
async function selectWatershed(wsId, wsName) {
	console.log("Selected watershed:", wsId, wsName);

	try {
		// Save to localstorage
		localStorage.setItem(
			"selectedWatershed",
			JSON.stringify({
				ws_id: wsId,
				nama_ws: wsName,
				timestamp: new Date().toISOString(),
			})
		);

		// Fetch watershed detail including geometry
		const response = await fetch(`/api/v1/ws/${wsId}`);
		const watershedData = await response.json();

		if (!watershedData || !watershedData.geojson) {
			throw new Error("Boundary data not found");
		}

		// Tampilkan boundary di peta
		if (typeof map !== "undefined") {
			// Hapus layer sebelumnya jika ada
			if (window.selectedWatershedLayer) {
				map.removeLayer(window.selectedWatershedLayer);
			}

			// Tambah layer baru
			window.selectedWatershedLayer = L.geoJSON(watershedData.geojson, {
				style: {
					color: "#2196F3",
					weight: 3,
					opacity: 0.8,
					fillOpacity: 0.2,
				},
				onEachFeature: (feature, layer) => {
					const props = feature.properties;
					let popupContent = `<strong>${wsName}</strong>`;
					if (props) {
						popupContent += `<br>Area: ${
							props.luas_ha ? (props.luas_ha / 10000).toFixed(0) : "N/A"
						} km²`;
					}
					layer.bindPopup(popupContent);
				},
			});

			window.selectedWatershedLayer.addTo(map);

			// Fit map bounds
			const bounds = window.selectedWatershedLayer.getBounds();
			map.fitBounds(bounds, {
				padding: [50, 50],
			});
		}

		// Close modal
		const modal = bootstrap.Modal.getInstance(
			document.getElementById("modal_wilayah_sungai")
		);
		if (modal) {
			modal.hide();
		}

		// Update info di top right
		updateWatershedInfo(wsName);

		// Load lahan kritis and penghijauan data
		await loadLahanKritisData(wsId);
		await loadPenghijauanData(wsId);
	} catch (err) {
		console.error("Error selecting watershed:", err);
		alert("Error displaying watershed boundary: " + err.message);
	}
}

/**
 * Update Watershed Info Display
 */
function updateWatershedInfo(wsName) {
	// Update wilayah badge
	const wsNameElement = document.getElementById("selected_ws_name");
	if (wsNameElement) {
		wsNameElement.textContent = wsName;
	}
}

// Style untuk watershed card hover effect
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
`;
	document.head.appendChild(style);

	// Load default watershed on page load
	loadDefaultWatershed();
});

/**
 * Load Default Watershed
 * Check localstorage first, if not exist load first watershed from API
 */
async function loadDefaultWatershed() {
	try {
		// Check if watershed saved in localstorage
		const savedWatershed = localStorage.getItem("selectedWatershed");

		if (savedWatershed) {
			const watershed = JSON.parse(savedWatershed);
			console.log("Loading saved watershed:", watershed);
			await selectWatershed(watershed.ws_id, watershed.nama_ws);
		} else {
			// Fetch first watershed from API
			const response = await fetch("/api/v1/ws");
			const result = await response.json();

			if (result.success && result.data && result.data.length > 0) {
				const firstWatershed = result.data[0];
				console.log("Loading first watershed:", firstWatershed);
				await selectWatershed(firstWatershed.ws_id, firstWatershed.nama_ws);
			}
		}
	} catch (err) {
		console.error("Error loading default watershed:", err);
	}
}

/**
 * Load Lahan Kritis data from API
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
					const centroid = layer.getBounds().getCenter();
					const props = feature.properties;

					// Click handler - show overlay panel
					layer.on("click", function () {
						showLahanKritisOverlay(props, centroid);
					});

					layer.on("mouseover", function () {
						this.setStyle({ weight: 4, fillOpacity: 0.6 });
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
 * Load Penghijauan data from API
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

					// Click handler - show overlay panel
					layer.on("click", function () {
						showPenghijauanOverlay(props, centroid);
					});

					layer.on("mouseover", function () {
						this.setStyle({ weight: 4, fillOpacity: 0.5 });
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
 * Show Lahan Kritis info overlay
 */
function showLahanKritisOverlay(props, centroid) {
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
	document.getElementById("overlay-subtitle").textContent = "Lahan Kritis";
	document.getElementById("overlay-subtitle").style.color = kategoriColor;

	document.getElementById("overlay-type-label").textContent =
		"Kategori Kekritisan";
	document.getElementById(
		"overlay-type"
	).innerHTML = `<span style="color: ${kategoriColor}">${kategoriName}</span>`;

	document.getElementById("overlay-luas").textContent = `${formatNumber(
		luasM2
	)} m² / ${formatNumber(luasHa)} ha`;

	document.getElementById("overlay-info-label").textContent =
		"DN (Digital Number)";
	document.getElementById("overlay-info").textContent =
		props.id || props.dn || "-";

	document.getElementById("overlay-lat").textContent = centroid.lat.toFixed(6);
	document.getElementById("overlay-lng").textContent = centroid.lng.toFixed(6);

	// Update chart bar
	const maxLuas = 1000;
	const barHeight = Math.min((luasHa / maxLuas) * 100, 100);
	document.getElementById("overlay-chart-bar").style.height =
		Math.max(barHeight, 10) + "%";
	document.getElementById("overlay-chart-bar").style.background =
		"linear-gradient(to top, #f1416c 0%, #fd7e14 100%)";
	document.getElementById("overlay-chart-label").textContent =
		"Luas Lahan Kritis (ha)";

	// Show overlay
	overlay.classList.remove("d-none");
}

/**
 * Show Penghijauan info overlay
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

	document.getElementById("overlay-type-label").textContent = "Tipe";
	document.getElementById("overlay-type").innerHTML =
		'<span class="badge badge-light-success">Penghijauan</span>';

	document.getElementById("overlay-luas").textContent = `${formatNumber(
		luasM2
	)} m² / ${formatNumber(luasHa)} ha`;

	document.getElementById("overlay-info-label").textContent = "Jumlah Batang";
	document.getElementById("overlay-info").textContent =
		jumlahBatang > 0 ? formatNumber(jumlahBatang) + " batang" : "-";

	document.getElementById("overlay-lat").textContent = centroid.lat.toFixed(6);
	document.getElementById("overlay-lng").textContent = centroid.lng.toFixed(6);

	// Update chart bar
	const maxLuas = 1000;
	const barHeight = Math.min((luasHa / maxLuas) * 100, 100);
	document.getElementById("overlay-chart-bar").style.height =
		Math.max(barHeight, 10) + "%";
	document.getElementById("overlay-chart-bar").style.background =
		"linear-gradient(to top, #28a745 0%, #20c997 100%)";
	document.getElementById("overlay-chart-label").textContent =
		"Luas Penghijauan (ha)";

	// Show overlay
	overlay.classList.remove("d-none");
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

// Close overlay when clicking on map (empty area)
map.on("click", function (e) {
	// Only close if not clicking on a feature
	if (!e.originalEvent.target.closest(".leaflet-interactive")) {
		closeInfoOverlay();
	}
});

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
