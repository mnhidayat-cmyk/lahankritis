/**
 * Monitoring Full Maps JavaScript
 * File: assets-maps/js/pages/monitoring-maps.js
 *
 * Menangani peta penuh untuk monitoring infrastruktur
 */

let monitoringMap;
let markers = {};
let layerGroup;

$(document).ready(function () {
	// Inisialisasi peta
	initializeFullMap();

	// Load data
	loadMonitoringData();

	// Event listeners
	$("#btn_refresh").on("click", loadMonitoringData);
	$("#btn_apply_filter").on("click", loadMonitoringData);
	$("#search_input").on("keyup", debounce(loadMonitoringData, 500));
	$("#btn_close_detail").on("click", closeDetailPanel);

	// Filter parameter change
	$("#filter_parameter").on("change", loadMonitoringData);

	// Auto refresh setiap 5 menit
	setInterval(loadMonitoringData, 300000);
});

/**
 * Inisialisasi peta Leaflet fullscreen
 */
function initializeFullMap() {
	const centerCoords = [-7.5, 111.8];

	monitoringMap = L.map("map", {
		zoomControl: true,
		attributionControl: true,
	}).setView(centerCoords, 8);

	// Tile layer
	const osmLayer = L.tileLayer(
		"https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png",
		{
			maxZoom: 19,
			attribution: "© OpenStreetMap",
		}
	);

	const satelliteLayer = L.tileLayer(
		"https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}",
		{
			maxZoom: 19,
			attribution: "Tiles © Esri",
		}
	);

	osmLayer.addTo(monitoringMap);

	// Layer control
	L.control
		.layers({
			OpenStreetMap: osmLayer,
			Satelit: satelliteLayer,
		})
		.addTo(monitoringMap);

	// Tambah layer group untuk markers
	layerGroup = new L.FeatureGroup();
	monitoringMap.addLayer(layerGroup);

	// Scale control
	L.control.scale().addTo(monitoringMap);
}

/**
 * Load monitoring data
 */
function loadMonitoringData() {
	const filters = {
		monitoring_point: $("#search_input").val(),
		parameter: $("#filter_parameter").val(),
		watershed: $("#filter_watershed").val(),
		status: $("#filter_status").val(),
		start_date: $("#filter_start_date").val(),
		end_date: $("#filter_end_date").val(),
	};

	// Show loading indicator
	showLoadingSpinner(true);

	$.ajax({
		url: BASE_URL + "monitoring/get_realtime_data",
		type: "GET",
		dataType: "json",
		data: filters,
		success: function (response) {
			if (response.status === "success") {
				updateMapMarkers(response.data);
				populateFilters(response.data);
			}
		},
		error: function () {
			showAlert("Gagal mengambil data", "danger");
		},
		complete: function () {
			showLoadingSpinner(false);
		},
	});
}

/**
 * Update markers pada peta
 */
function updateMapMarkers(data) {
	layerGroup.clearLayers();
	markers = {};

	data.forEach((point) => {
		const status = point.status_indikator;
		const color = getStatusColor(status);
		const icon = createDivIcon(color, status);

		const marker = L.marker([point.latitude, point.longitude], {
			icon: icon,
			title: point.nama_titik_pantau,
			zIndexOffset: status === "merah" ? 1000 : status === "kuning" ? 500 : 0,
		});

		// Popup
		marker.bindPopup(`
            <div class="monitoring-map-popup">
                <h6 class="fw-bold mb-2">${point.nama_titik_pantau}</h6>
                <small class="text-muted d-block mb-2">${
									point.wilayah_sungai
								}</small>
                <hr class="my-2">
                <div class="info-group">
                    <p class="mb-1"><strong>Elevasi:</strong> ${
											point.elevasi_muka_air
										} m</p>
                    <p class="mb-1"><strong>Debit Masuk:</strong> ${
											point.debit_masuk
										} m³/s</p>
                    <p class="mb-1"><strong>Debit Keluar:</strong> ${
											point.debit_keluar
										} m³/s</p>
                    <p class="mb-1"><strong>Volume:</strong> ${
											point.volume_tampungan
										} juta m³</p>
                </div>
                <hr class="my-2">
                <p class="mb-0">
                    <strong>Status:</strong> 
                    <span class="badge bg-${getStatusBadgeClass(
											status
										)}">${status.toUpperCase()}</span>
                </p>
                <div class="mt-3">
                    <a href="${BASE_URL}monitoring/detail/${
			point.id_titik_pantau
		}" class="btn btn-sm btn-primary w-100">
                        Lihat Detail
                    </a>
                </div>
            </div>
        `);

		// Click untuk show detail panel
		marker.on("click", function () {
			showDetailPanel(point);
		});

		layerGroup.addLayer(marker);
		markers[point.id_titik_pantau] = marker;
	});

	// Fit bounds
	if (layerGroup.getLayers().length > 0) {
		monitoringMap.fitBounds(layerGroup.getBounds().pad(0.1));
	}
}

/**
 * Tampilkan detail panel
 */
function showDetailPanel(point) {
	const detailPanel = $("#detail-panel");
	const content = `
        <div class="detail-content-header">
            <h5>${point.nama_titik_pantau}</h5>
            <small class="text-muted">${point.wilayah_sungai}</small>
        </div>
        
        <div class="detail-info-group">
            <div class="detail-info-label">Status</div>
            <div class="detail-info-value mb-3">
                <span class="badge bg-${getStatusBadgeClass(
									point.status_indikator
								)}">
                    ${point.status_indikator.toUpperCase()}
                </span>
            </div>
        </div>
        
        <div class="detail-info-group">
            <div class="detail-info-label">Elevasi Muka Air</div>
            <div class="detail-info-value">${point.elevasi_muka_air} m</div>
        </div>
        
        <div class="detail-info-group">
            <div class="detail-info-label">Debit Masuk</div>
            <div class="detail-info-value">${point.debit_masuk} m³/s</div>
        </div>
        
        <div class="detail-info-group">
            <div class="detail-info-label">Debit Keluar</div>
            <div class="detail-info-value">${point.debit_keluar} m³/s</div>
        </div>
        
        <div class="detail-info-group">
            <div class="detail-info-label">Volume Tampungan</div>
            <div class="detail-info-value">${
							point.volume_tampungan
						} juta m³</div>
        </div>
        
        <hr class="my-3">
        
        <div class="btn-group w-100" role="group">
            <a href="${BASE_URL}monitoring/detail/${
		point.id_titik_pantau
	}" class="btn btn-sm btn-primary">
                <i class="ki-outline ki-eye fs-3"></i> Lihat Detail
            </a>
            <button class="btn btn-sm btn-light" onclick="closeDetailPanel()">
                <i class="ki-outline ki-cross fs-3"></i>
            </button>
        </div>
    `;

	$("#detail-content").html(content);
	detailPanel.removeClass("d-none");

	// Pan ke marker
	if (markers[point.id_titik_pantau]) {
		monitoringMap.setView(markers[point.id_titik_pantau].getLatLng(), 12);
	}
}

/**
 * Tutup detail panel
 */
function closeDetailPanel() {
	$("#detail-panel").addClass("d-none");
}

/**
 * Populate filter options
 */
function populateFilters(data) {
	const watersheds = [...new Set(data.map((d) => d.wilayah_sungai))];
	const select = $("#filter_watershed");
	const current = select.val();

	select.find("option:not(:first)").remove();
	watersheds.forEach((ws) => {
		select.append(`<option value="${ws}">${ws}</option>`);
	});

	if (current) select.val(current);
}

/**
 * Helper: Dapatkan warna status
 */
function getStatusColor(status) {
	const colors = {
		hijau: "#28a745",
		kuning: "#ffc107",
		merah: "#dc3545",
	};
	return colors[status] || "#6c757d";
}

/**
 * Helper: Dapatkan badge class
 */
function getStatusBadgeClass(status) {
	const classes = {
		hijau: "success",
		kuning: "warning",
		merah: "danger",
	};
	return classes[status] || "secondary";
}

/**
 * Helper: Create div icon dengan warna custom
 */
function createDivIcon(color, status) {
	const svg = `
        <svg width="32" height="32" viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg">
            <circle cx="16" cy="16" r="14" fill="${color}" stroke="white" stroke-width="2"/>
            <circle cx="16" cy="16" r="5" fill="white" opacity="0.3"/>
        </svg>
    `;

	return L.divIcon({
		html: svg,
		iconSize: [32, 32],
		className: "div-icon-monitoring",
	});
}

/**
 * Helper: Debounce function
 */
function debounce(func, wait) {
	let timeout;
	return function executedFunction(...args) {
		const later = () => {
			clearTimeout(timeout);
			func(...args);
		};
		clearTimeout(timeout);
		timeout = setTimeout(later, wait);
	};
}

/**
 * Helper: Show loading spinner
 */
function showLoadingSpinner(show) {
	if (show) {
		// Tampilkan loading di filter button
		$("#btn_apply_filter").prop("disabled", true);
		$("#btn_apply_filter").html(
			'<i class="ki-outline ki-loading-circle fs-2 spinner"></i> Loading...'
		);
	} else {
		$("#btn_apply_filter").prop("disabled", false);
		$("#btn_apply_filter").html(
			'<i class="ki-outline ki-filter-search fs-2"></i> Terapkan'
		);
	}
}

/**
 * Helper: Show alert
 */
function showAlert(message, type = "info") {
	const alertId = "alert-" + Date.now();
	const alertHtml = `
        <div id="${alertId}" class="alert alert-${type} alert-dismissible fade show position-fixed" role="alert" style="top: 80px; right: 20px; z-index: 9999; min-width: 300px;">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;

	$("body").append(alertHtml);

	setTimeout(() => {
		$(`#${alertId}`).fadeOut(function () {
			$(this).remove();
		});
	}, 5000);
}

/**
 * CSS
 */
$("<style>")
	.text(
		`
    .monitoring-map-popup {
        min-width: 280px;
        font-size: 0.875rem;
    }
    
    .monitoring-map-popup h6 {
        margin-bottom: 0.25rem;
    }
    
    .monitoring-map-popup p {
        margin-bottom: 0.25rem;
    }
    
    .detail-info-label {
        font-size: 0.75rem;
        font-weight: 700;
        color: #6c757d;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .detail-info-value {
        font-size: 1.25rem;
        font-weight: 700;
        color: #212529;
    }
    
    .detail-info-group {
        margin-bottom: 1.5rem;
    }
    
    .div-icon-monitoring {
        background: transparent !important;
        border: none !important;
        cursor: pointer;
        filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2));
    }
    
    .spinner {
        animation: spin 1s linear infinite;
        display: inline-block;
    }
    
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    
    #detail-panel {
        overflow-y: auto;
        box-shadow: -2px 0 8px rgba(0,0,0,0.15);
    }
    
    .leaflet-popup-close-button {
        width: 30px !important;
        height: 30px !important;
        line-height: 30px !important;
    }
`
	)
	.appendTo("head");
