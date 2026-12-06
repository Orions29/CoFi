<div class="title-container text-center mb-3">
    <h1 class="brand-title" style="color: var(--ca-primary);">Geospatial Intelligence Hub</h1>
    <p class="text-muted small mb-2">Analisis Spasial, Hotspot Kepadatan, Nearest-Neighbor, & Zona Peluang Ekspansi Cafe</p>
    <hr class="divider-soft">
</div>

<div class="container pb-5">
    <!-- KPI Geospatial Intelligence Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm h-100 p-3">
                <small class="text-muted fw-semibold">Total Geotagged Cafes</small>
                <h2 class="fw-bold mb-0 mt-1" style="color: var(--ca-primary);" id="giTotalCafes">-</h2>
                <small class="text-success">Titik koordinat valid</small>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm h-100 p-3">
                <small class="text-muted fw-semibold">Avg. Nearest Neighbor</small>
                <h2 class="fw-bold mb-0 mt-1" style="color: #0d6efd;" id="giAvgNn">- km</h2>
                <small class="text-muted">Rata-rata jarak antar cafe</small>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm h-100 p-3">
                <small class="text-muted fw-semibold">Geographic Centroid</small>
                <h6 class="fw-bold mb-0 mt-2" id="giCentroid">-</h6>
                <small class="text-muted">Pusat gravitasi spasial</small>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm h-100 p-3">
                <small class="text-muted fw-semibold">LBS Activity Logs</small>
                <h2 class="fw-bold mb-0 mt-1 text-warning" id="giActivityLogs">0</h2>
                <small class="text-muted" id="giActivityDetail">Check-in & Rute</small>
            </div>
        </div>
    </div>

    <!-- Summary Alert + Export GeoJSON -->
    <div class="alert alert-info d-flex flex-wrap justify-content-between align-items-center gap-2 shadow-sm mb-4">
        <div>
            <i class="bi bi-geo-alt-fill me-1"></i>
            <strong>Insight Spasial:</strong> <span id="giHotspotSummary">Memuat analisis spasial...</span>
        </div>
        <a href="/api/geospatial_analytics.php?format=geojson" download="cofi_cafes.geojson" class="btn btn-sm btn-dark">
            <i class="bi bi-download"></i> Export RFC 7946 GeoJSON
        </a>
    </div>

    <!-- Interactive GI Map + Controls -->
    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm overflow-hidden">
                <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-2">
                    <strong><i class="bi bi-layers"></i> Peta Analisis Spasial (Grid Density, Convex Hull & Centroid)</strong>
                    <div class="d-flex gap-3 small">
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" id="giToggleGrid" checked>
                            <label class="form-check-label" for="giToggleGrid">Grid Zona</label>
                        </div>
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" id="giToggleHull" checked>
                            <label class="form-check-label" for="giToggleHull">Convex Hull</label>
                        </div>
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" id="giToggleHeat">
                            <label class="form-check-label" for="giToggleHeat">Heatmap</label>
                        </div>
                    </div>
                </div>
                <div id="giMap" style="width: 100%; height: 460px;"></div>
                <div class="card-footer bg-white small d-flex flex-wrap gap-3">
                    <span><span class="badge" style="background:#dc3545;">&nbsp;&nbsp;</span> Hotspot (&ge;3 cafe)</span>
                    <span><span class="badge" style="background:#0d6efd;">&nbsp;&nbsp;</span> Moderate (1-2 cafe)</span>
                    <span><span class="badge" style="background:#198754;">&nbsp;&nbsp;</span> Underserved / Peluang (0 cafe)</span>
                    <span><span class="badge" style="background:#fd7e14;">&nbsp;&nbsp;</span> Geographic Centroid</span>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Nearest Neighbor Extremes -->
            <div class="card border-0 shadow-sm p-3 mb-3">
                <h6 class="fw-bold mb-2"><i class="bi bi-diagram-3"></i> Nearest-Neighbor Intelligence</h6>
                <div class="mb-2 p-2 rounded bg-light small">
                    <div class="text-muted">Pasangan Terdekat (Kompetisi Tinggi):</div>
                    <strong id="giClosestPair">-</strong>
                </div>
                <div class="p-2 rounded bg-light small">
                    <div class="text-muted">Cafe Paling Terisolasi (Dominasi Lokal):</div>
                    <strong id="giMostIsolated">-</strong>
                </div>
            </div>

            <!-- Category Distribution -->
            <div class="card border-0 shadow-sm p-3">
                <h6 class="fw-bold mb-2"><i class="bi bi-bar-chart"></i> Distribusi Kategori Spasial</h6>
                <div id="giCategoryStats" class="d-flex flex-column gap-2 small">
                    <span class="text-muted">Memuat...</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Spatial Density Grid Table -->
    <div class="card border-0 shadow-sm p-3">
        <h6 class="fw-bold mb-3"><i class="bi bi-grid-3x3"></i> Matriks Zona Spasial (4x4 Spatial Grid)</h6>
        <div class="table-responsive">
            <table class="table table-sm table-hover align-middle mb-0">
                <thead class="table-light">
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

<script>
    mapboxgl.accessToken = '<?= $_ENV['MAPBOX_API'] ?? '' ?>';

    const giMap = new mapboxgl.Map({
        container: 'giMap',
        style: 'mapbox://styles/mapbox/streets-v12',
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
                        <span><span class="badge bg-secondary">${c.count} cafe</span> <span class="text-warning">★ ${c.avg_rating}</span></span>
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
                let color = '#198754';
                let badgeClass = 'bg-success';
                if (z.cafe_count >= 3) { color = '#dc3545'; badgeClass = 'bg-danger'; }
                else if (z.cafe_count >= 1) { color = '#0d6efd'; badgeClass = 'bg-primary'; }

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
                        <td><span class="badge ${badgeClass}">${z.status}</span></td>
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
                paint: { 'line-color': '#305669', 'line-width': 2.5, 'line-dasharray': [3, 2] }
            });

            // Cafe Points & Heatmap
            giMap.addSource('gi-cafes', { type: 'geojson', data: geojson });
            giMap.addLayer({
                id: 'gi-heatmap',
                type: 'heatmap',
                source: 'gi-cafes',
                layout: { visibility: 'none' },
                paint: { 'heatmap-intensity': 1.3, 'heatmap-radius': 35, 'heatmap-opacity': 0.8 }
            });
            giMap.addLayer({
                id: 'gi-points',
                type: 'circle',
                source: 'gi-cafes',
                paint: {
                    'circle-radius': 7,
                    'circle-color': '#305669',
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
                new mapboxgl.Marker({ color: '#fd7e14' })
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
