// Layer definitions untuk setiap WS
// File ini berisi definisi layer yang akan dimuat berdasarkan pilihan WS

function getLayersForWS(wsKey) {
    const layers = {
        'bengawan-solo': {
            hasRealConservation: true,
            hasWaduk: true,
            hasRoadmap: true,
            kritisLayerVar: 'json_SoloKritis_16',
            kritisLayerName: 'SoloKritis',
            batasLayerVar: 'json_BatasBS_14',
            batasLayerName: 'BatasBS',
            riverLayerVar: 'json_sungai_bengawan_solo',
            riverLayerName: 'sungai_bengawan_solo',
            realLayerVar: 'json_Real_Solo_18',
            wadukLayerVar: 'json_Waduk_GajahMungkur',
            roadmapLayerVar: 'json_gabungan_konservasi'
        },
        'brantas': {
            hasRealConservation: false,
            hasWaduk: false,
            hasRoadmap: false,
            kritisLayerVar: 'json_BrantasKritis_21',
            kritisLayerName: 'BrantasKritis',
            batasLayerVar: 'json_Brantas_19',
            batasLayerName: 'Brantas',
            riverLayerVar: 'json_BrantasRiver_22',
            riverLayerName: 'BrantasRiver'
        },
        'djratun-seluna': {
            hasRealConservation: false,
            hasWaduk: false,
            hasRoadmap: false,
            kritisLayerVar: 'json_JratunKritis_8',
            kritisLayerName: 'JratunKritis',
            batasLayerVar: 'json_BatasJratun_6',
            batasLayerName: 'BatasJratun',
            riverLayerVar: 'json_JratunRiver_9',
            riverLayerName: 'JratunRiver'
        },
        'serayu-bogowonto': {
            hasRealConservation: false,
            hasWaduk: false,
            hasRoadmap: false,
            kritisLayerVar: 'json_SerbogKritis_12',
            kritisLayerName: 'SerbogKritis',
            batasLayerVar: 'json_BatasDASSerayuBogowonto_10',
            batasLayerName: 'BatasDASSerayuBogowonto',
            riverLayerVar: 'json_SerbogRiver_13',
            riverLayerName: 'SerbogRiver'
        },
        'toba-asahan': {
            hasRealConservation: false,
            hasWaduk: false,
            hasRoadmap: false,
            kritisLayerVar: 'json_TobaKritis_4',
            kritisLayerName: 'TobaKritis',
            batasLayerVar: 'json_BatasTA_2',
            batasLayerName: 'BatasTA',
            riverLayerVar: 'json_TobaRiver_5',
            riverLayerName: 'TobaRiver'
        }
    };
    
    return layers[wsKey] || layers['bengawan-solo'];
}

window.getLayersForWS = getLayersForWS;
