<div class="cofi-page">
<div class="title-container text-center mb-3">
    <h1 class="brand-title">Geospatial Intelligence Hub</h1>
    <p class="cofi-page-subtitle">Analisis spasial, hotspot kepadatan, nearest-neighbor, dan zona peluang ekspansi cafe.</p>
    <hr class="divider-soft">
</div>

<div class="container pb-5">
    <!-- KPI Geospatial Intelligence Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-6">
            <div class="gi-kpi cofi-card">
                <span class="gi-kpi-label">Total Geotagged Cafes</span>
                <strong class="gi-kpi-value" id="giTotalCafes">-</strong>
                <span class="gi-kpi-note">Titik koordinat valid</span>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="gi-kpi gi-kpi--olive cofi-card">
                <span class="gi-kpi-label">Avg. Nearest Neighbor</span>
                <strong class="gi-kpi-value" id="giAvgNn">- km</strong>
                <span class="gi-kpi-note">Rata-rata jarak antar cafe</span>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="gi-kpi cofi-card">
                <span class="gi-kpi-label">Geographic Centroid</span>
                <strong class="gi-kpi-value" id="giCentroid" style="font-size: 1.15rem; line-height: 1.3;">-</strong>
                <span class="gi-kpi-note">Pusat gravitasi spasial</span>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="gi-kpi gi-kpi--accent cofi-card">
                <span class="gi-kpi-label">LBS Activity Logs</span>
                <strong class="gi-kpi-value" id="giActivityLogs">0</strong>
                <span class="gi-kpi-note" id="giActivityDetail">Check-in &amp; Rute</span>
            </div>
        </div>
    </div>

    <!-- Summary Alert + Export GeoJSON -->
    <div class="gi-insight cofi-card mb-4">
        <div>
            <i class="bi bi-geo-alt-fill text-cofi me-1"></i>
            <strong>Insight Spasial:</strong> <span id="giHotspotSummary">Memuat analisis spasial...</span>
        </div>
        <a href="/api/geospatial_analytics.php?format=geojson" download="cofi_cafes.geojson" class="btn btn-sm btn-cofi-outline">
            <i class="bi bi-download"></i> Export RFC 7946 GeoJSON
        </a>
    </div>

    <!-- Interactive GI Map + Controls -->
    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <div class="cofi-card overflow-hidden">
                <div class="gi-map-header cofi-card-header">
                    <strong><i class="bi bi-layers"></i> Peta Analisis Spasial (Grid Density, Convex Hull &amp; Centroid)</strong>
                    <div class="d-flex flex-wrap gap-3 small">
                        <div class="form-check form-switch gi-toggle">
                            <input class="form-check-input" type="checkbox" id="giToggleGrid" checked>
                            <label class="form-check-label" for="giToggleGrid">Grid Zona</label>
                        </div>
                        <div class="form-check form-switch gi-toggle">
                            <input class="form-check-input" type="checkbox" id="giToggleHull" checked>
                            <label class="form-check-label" for="giToggleHull">Convex Hull</label>
                        </div>
                        <div class="form-check form-switch gi-toggle">
                            <input class="form-check-input" type="checkbox" id="giToggleHeat">
                            <label class="form-check-label" for="giToggleHeat">Heatmap</label>
                        </div>
                    </div>
                </div>
                <div id="giMap" style="width: 100%; height: 460px;"></div>
                <div class="gi-legend">
                    <span><span class="gi-swatch" style="background:#a72703;"></span> Hotspot (&ge;3 cafe)</span>
                    <span><span class="gi-swatch" style="background:#fcb53b;"></span> Moderate (1-2 cafe)</span>
                    <span><span class="gi-swatch" style="background:#84994f;"></span> Underserved / Peluang (0 cafe)</span>
                    <span><span class="gi-swatch" style="background:#c1785a;"></span> Geographic Centroid</span>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Nearest Neighbor Extremes -->
            <div class="cofi-card p-3 mb-3">
                <h6 class="cofi-section-title"><i class="bi bi-diagram-3"></i> Nearest-Neighbor Intelligence</h6>
                <div class="cofi-subcard mb-2 small">
                    <div class="text-muted">Pasangan Terdekat (Kompetisi Tinggi):</div>
                    <strong id="giClosestPair">-</strong>
                </div>
                <div class="cofi-subcard small">
                    <div class="text-muted">Cafe Paling Terisolasi (Dominasi Lokal):</div>
                    <strong id="giMostIsolated">-</strong>
                </div>
            </div>

            <!-- Category Distribution -->
            <div class="cofi-card p-3">
                <h6 class="cofi-section-title"><i class="bi bi-bar-chart"></i> Distribusi Kategori Spasial</h6>
                <div id="giCategoryStats" class="d-flex flex-column gap-2 small">
                    <span class="text-muted">Memuat...</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Spatial Density Grid Table -->
    <div class="cofi-card p-3">
        <h6 class="cofi-section-title"><i class="bi bi-grid-3x3"></i> Matriks Zona Spasial (4x4 Spatial Grid)</h6>
        <div class="table-responsive">
            <table class="table cofi-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Zona ID</th>
                        <th>Pusat Koordinat (Lat, Lng)</th>
                        <th>Jumlah Cafe</th>
                        <th>Rata-rata Rating</th>
                        <th>Klasifikasi Spasial</th>
                    </tr>
                </thead>
                <tbody id="giGridTableBody">
                    <tr><td colspan="5" class="text-center text-muted">Memuat data zona...</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>

<script>
    mapboxgl.accessToken = '<?= $_ENV['MAPBOX_API'] ?? '' ?>';

    const giMap = new mapboxgl.Map({
        container: 'giMap',
        style: 'mapbox://styles/orions175/cmhlpivkl002e01pg3mns63q9',
        center: [110.366857, -7.783231],
        zoom: 12.5
    });
    giMap.addControl(new mapboxgl.NavigationControl(), 'top-right');

    giMap.on('load', async () => {
        try {
            const res = await fetch('/api/geospatial_analytics.php');
            const data = await res.json();
            if (data.error) throw new Error(data.error);

            const a = data.analytics;
            const act = data.activity_summary;
            const geojson = data.geojson;

            // Populate KPIs
            document.getElementById('giTotalCafes').innerText = a.total_geotagged;
            document.getElementById('giAvgNn').innerText = `${a.avg_nearest_neighbor_km} km`;
            document.getElementById('giCentroid').innerText = a.centroid ? `${a.centroid.lat}, ${a.centroid.lng}` : '-';
            document.getElementById('giHotspotSummary').innerText = a.hotspot_summary;
            document.getElementById('giActivityLogs').innerText = act.total_logs;
            document.getElementById('giActivityDetail').innerText = `${act.checkins} check-in • ${act.route_requests} rute`;

            if (a.closest_pair) {
                document.getElementById('giClosestPair').innerText = `${a.closest_pair.cafe_a} ↔ ${a.closest_pair.cafe_b} (${a.closest_pair.distance_km} km)`;
            }
            if (a.most_isolated) {
                document.getElementById('giMostIsolated').innerText = `${a.most_isolated.name} (${a.most_isolated.distance_km} km ke ${a.most_isolated.nearest_neighbor})`;
            }

            // Category stats
            const catEl = document.getElementById('giCategoryStats');
            if (a.category_stats.length > 0) {
                catEl.innerHTML = a.category_stats.map(c => `
                    <div class="d-flex justify-content-between align-items-center border-bottom pb-1">
                        <span class="text-capitalize fw-semibold">${c.category}</span>
                        <span><span class="badge cofi-badge cofi-badge-neutral">${c.count} cafe</span> <span class="gi-star">★ ${c.avg_rating}</span></span>
                    </div>
                `).join('');
            } else {
                catEl.innerHTML = '<span class="text-muted">Belum ada kategori.</span>';
            }

            // Grid table & GeoJSON polygons
            const gridFeatures = [];
            const tbody = document.getElementById('giGridTableBody');
            tbody.innerHTML = a.grid_zones.map(z => {
                const minLng = z.bounds[0][0], minLat = z.bounds[0][1];
                const maxLng = z.bounds[1][0], maxLat = z.bounds[1][1];
                let color = '#84994f';
                let badgeClass = 'badge cofi-badge cofi-badge-olive';
                if (z.cafe_count >= 3) { color = '#a72703'; badgeClass = 'badge cofi-badge cofi-badge-danger'; }
                else if (z.cafe_count >= 1) { color = '#fcb53b'; badgeClass = 'badge cofi-badge cofi-badge-accent'; }

                gridFeatures.push({
                    type: 'Feature',
                    geometry: {
                        type: 'Polygon',
                        coordinates: [[[minLng, minLat], [maxLng, minLat], [maxLng, maxLat], [minLng, maxLat], [minLng, minLat]]]
                    },
                    properties: { zone_id: z.zone_id, color, count: z.cafe_count, status: z.status }
                });

                return `
                    <tr>
                        <td><strong>${z.zone_id}</strong></td>
                        <td>${z.center_lat}, ${z.center_lng}</td>
                        <td>${z.cafe_count}</td>
                        <td>${z.avg_rating > 0 ? '★ ' + z.avg_rating : '-'}</td>
                        <td><span class="${badgeClass}">${z.status}</span></td>
                    </tr>
                `;
            }).join('');

            // Add Grid Layer
            giMap.addSource('gi-grid', {
                type: 'geojson',
                data: { type: 'FeatureCollection', features: gridFeatures }
            });
            giMap.addLayer({
                id: 'gi-grid-fill',
                type: 'fill',
                source: 'gi-grid',
                paint: { 'fill-color': ['get', 'color'], 'fill-opacity': 0.18 }
            });
            giMap.addLayer({
                id: 'gi-grid-line',
                type: 'line',
                source: 'gi-grid',
                paint: { 'line-color': ['get', 'color'], 'line-width': 1.5 }
            });

            // Convex Hull using Turf.js
            let hullGeoJson = { type: 'FeatureCollection', features: [] };
            if (geojson.features.length >= 3 && typeof turf !== 'undefined') {
                const hull = turf.convex(geojson);
                if (hull) hullGeoJson = hull;
            }
            giMap.addSource('gi-hull', { type: 'geojson', data: hullGeoJson });
            giMap.addLayer({
                id: 'gi-hull-line',
                type: 'line',
                source: 'gi-hull',
                paint: { 'line-color': '#63753a', 'line-width': 2.5, 'line-dasharray': [3, 2] }
            });

            // Cafe Points & Heatmap
            giMap.addSource('gi-cafes', { type: 'geojson', data: geojson });
            giMap.addLayer({
                id: 'gi-heatmap',
                type: 'heatmap',
                source: 'gi-cafes',
                layout: { visibility: 'none' },
                paint: {
                    'heatmap-intensity': 1.3,
                    'heatmap-radius': 35,
                    'heatmap-opacity': 0.8,
                    'heatmap-color': [
                        'interpolate', ['linear'], ['heatmap-density'],
                        0, 'rgba(252, 181, 59, 0)',
                        0.25, 'rgba(252, 181, 59, 0.45)',
                        0.5, '#fcb53b',
                        0.75, '#c1785a',
                        1, '#a72703'
                    ]
                }
            });
            giMap.addLayer({
                id: 'gi-points',
                type: 'circle',
                source: 'gi-cafes',
                paint: {
                    'circle-radius': 7,
                    'circle-color': '#c1785a',
                    'circle-stroke-width': 2,
                    'circle-stroke-color': '#fff'
                }
            });

            giMap.on('click', 'gi-points', (e) => {
                const props = e.features[0].properties;
                new mapboxgl.Popup()
                    .setLngLat(e.features[0].geometry.coordinates)
                    .setHTML(`<strong>${props.name}</strong><br>Rating: ★ ${props.rating}`)
                    .addTo(giMap);
            });

            // Centroid Marker
            if (a.centroid) {
                new mapboxgl.Marker({ color: '#c1785a' })
                    .setLngLat([a.centroid.lng, a.centroid.lat])
                    .setPopup(new mapboxgl.Popup().setHTML('<strong>Geographic Centroid</strong><br>Pusat Spasial Seluruh Cafe'))
                    .addTo(giMap);
                giMap.flyTo({ center: [a.centroid.lng, a.centroid.lat], zoom: 12.8 });
            }

            // Toggles
            document.getElementById('giToggleGrid').addEventListener('change', (e) => {
                const vis = e.target.checked ? 'visible' : 'none';
                giMap.setLayoutProperty('gi-grid-fill', 'visibility', vis);
                giMap.setLayoutProperty('gi-grid-line', 'visibility', vis);
            });
            document.getElementById('giToggleHull').addEventListener('change', (e) => {
                giMap.setLayoutProperty('gi-hull-line', 'visibility', e.target.checked ? 'visible' : 'none');
            });
            document.getElementById('giToggleHeat').addEventListener('change', (e) => {
                giMap.setLayoutProperty('gi-heatmap', 'visibility', e.target.checked ? 'visible' : 'none');
            });
        } catch (err) {
            console.error(err);
            document.getElementById('giHotspotSummary').innerText = 'Gagal memuat analisis spasial: ' + err.message;
        }
    });
</script>
