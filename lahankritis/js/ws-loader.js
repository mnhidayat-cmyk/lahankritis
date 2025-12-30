// WS Loader - Dynamic script loading untuk Wilayah Sungai
const WS_CONFIG = {
    'bengawan-solo': {
        name: 'Bengawan Solo',
        scripts: [
            'data/BatasBS_14.js',
            'data/SoloKritis_16.js',
            'data/BSoloRiver_17.js',
            'data/Real_Solo_18.js',
            'data/Waduk_GajahMungkur.js',
            'data/sungai_bengawan_solo.js',
            'data/usulan_konservasi_polygon.js',
            'data/usulan_area_konservasi.js',
            'data/gabungan_konservasi.js'
        ],
        center: [-7.5, 111.5],
        zoom: 9
    },
    'brantas': {
        name: 'Brantas',
        scripts: [
            'data/Brantas_19.js',
            'data/BrantasKritis_21.js',
            'data/BrantasRiver_22.js'
        ],
        center: [-7.9, 112.5],
        zoom: 9
    },
    'djratun-seluna': {
        name: 'Djratun Seluna',
        scripts: [
            'data/BatasJratun_6.js',
            'data/JratunKritis_8.js',
            'data/JratunRiver_9.js'
        ],
        center: [-6.85, 111.3],
        zoom: 9
    },
    'serayu-bogowonto': {
        name: 'Serayu Bogowonto',
        scripts: [
            'data/BatasDASSerayuBogowonto_10.js',
            'data/SerbogKritis_12.js',
            'data/SerbogRiver_13.js'
        ],
        center: [-7.5, 109.6],
        zoom: 9
    },
    'toba-asahan': {
        name: 'Toba Asahan',
        scripts: [
            'data/BatasTA_2.js',
            'data/TobaKritis_4.js',
            'data/TobaRiver_5.js'
        ],
        center: [2.8, 99.3],
        zoom: 9
    }
};

function loadScripts(scripts, callback) {
    let loaded = 0;
    const total = scripts.length;
    
    if (total === 0) {
        callback();
        return;
    }
    
    scripts.forEach(src => {
        const script = document.createElement('script');
        script.src = src;
        script.onload = () => {
            loaded++;
            if (loaded === total) {
                callback();
            }
        };
        script.onerror = () => {
            console.error('Failed to load script:', src);
            loaded++;
            if (loaded === total) {
                callback();
            }
        };
        document.head.appendChild(script);
    });
}

function initializeWS(wsKey) {
    const config = WS_CONFIG[wsKey];
    if (!config) {
        console.error('Unknown WS:', wsKey);
        return;
    }
    
    // Store selected WS
    window.SELECTED_WS = wsKey;
    window.WS_NAME = config.name;
    
    // Update page title
    document.title = `Lahan Kritis WS ${config.name}`;
    
    // Load scripts
    loadScripts(config.scripts, () => {
        // Initialize map with WS-specific configuration
        initializeMap(config);
    });
}

// Export untuk digunakan di file lain
window.WS_CONFIG = WS_CONFIG;
window.initializeWS = initializeWS;
