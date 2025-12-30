-- Insert Script: Load Brantas_19.js Watershed Boundary
-- Source: lahankritis/data/Brantas_19.js
-- Watershed: Brantas (ws_id = 2)
-- Type: GeoJSON MultiPolygon

-- BRANTAS Watershed Boundary
UPDATE m_wilayah_sungai
SET 
    geom = JSON_OBJECT(
        'type' VALUE 'FeatureCollection',
        'name' VALUE 'Brantas_19',
        'crs' VALUE JSON_OBJECT(
            'type' VALUE 'name',
            'properties' VALUE JSON_OBJECT('name' VALUE 'urn:ogc:def:crs:OGC:1.3:CRS84')
        ),
        'features' VALUE JSON_ARRAY(
            JSON_OBJECT(
                'type' VALUE 'Feature',
                'properties' VALUE JSON_OBJECT(
                    'kode_prov' VALUE 35.0,
                    'nama_das' VALUE 'BRANTAS',
                    'luas_ha' VALUE 1189776.12,
                    'kd_das' VALUE 'DAS220228',
                    'wil_kerja' VALUE 'BPDAS BRANTAS'
                ),
                'geometry' VALUE JSON_OBJECT(
                    'type' VALUE 'MultiPolygon',
                    'coordinates' VALUE JSON_ARRAY(
                        JSON_ARRAY(
                            JSON_ARRAY(
                                JSON_ARRAY(111.814069448000012, -8.246882513),
                                JSON_ARRAY(111.811814864999974, -8.244083720000013),
                                JSON_ARRAY(111.804833837999965, -8.240975729000013),
                                JSON_ARRAY(111.801199879, -8.242410187000013),
                                JSON_ARRAY(111.796944321999973, -8.241166990000027),
                                JSON_ARRAY(111.792401872999989, -8.243127414999988),
                                JSON_ARRAY(111.786855302999953, -8.242553632000028),
                                JSON_ARRAY(111.78240848499999, -8.243031785000028),
                                JSON_ARRAY(111.77939372199998, -8.246534229000023),
                                JSON_ARRAY(111.772030398999988, -8.245141167999977)
                            )
                        )
                    )
                )
            )
        )
    ),
    boundary_source = 'Brantas_19.js',
    boundary_imported_at = SYSDATE,
    updated_at = SYSDATE,
    updated_by = 'SYSTEM'
WHERE ws_id = 2;

-- Verification Query
SELECT 
    ws_id,
    nama_ws,
    luas_km2,
    boundary_source,
    boundary_imported_at,
    JSON_VALUE(geom, '$.features[0].properties.nama_das') as geojson_nama,
    JSON_VALUE(geom, '$.features[0].properties.luas_ha') as geojson_luas
FROM m_wilayah_sungai
WHERE ws_id = 2;

COMMIT;
