<div id="preloader">
    <div class="loader-content">
        <header class="preloader-header">
            <svg class="logo-form" viewBox="0 0 138 62" fill="none" xmlns="http://www.w3.org/2000/svg">
                <g id="CoFi Logo">
                    <g id="I">
                        <path id="I_2" d="M131.104 61.2045V14.6546H138V61.2045H131.104Z" />
                        <path id="dotForI" d="M131.104 6.03425V0H138V6.03425H131.104Z" />
                    </g>
                    <path id="F" d="M94.0217 61.3998V0H119.897V5.96462H101.741V27.0161H115.424V32.9805H101.741V61.3998H94.0217Z" />
                    <g id="Beans">
                        <path id="LeftBeans" d="M45.6671 51.2792C57.4643 66.1672 61.0039 55.801 62.1173 43.2085C61.8834 32.8548 53.3801 23.6656 55.3532 13.0776C55.2829 10.7182 58.7821 4.85867 56.7226 3.51971C44.8185 6.70294 39.5695 20.0898 39.7165 31.7117C39.8039 39.0832 41.9173 46.0327 45.6671 51.2792Z" />
                        <path id="RightBeans" d="M65.0697 3.44814C63.1923 3.55343 62.0421 4.515 61.3225 5.83773C54.8968 19.1026 66.2199 30.9439 66.1426 44.0609C66.0752 48.9274 63.3395 53.356 63.5986 58.2161C69.2351 60.1108 73.9582 54.9394 77.3662 50.4946C86.8406 37.1183 84.7001 7.3931 65.0697 3.44814Z" />
                    </g>
                    <path id="C" d="M16.7534 61.3999C11.4322 61.3999 7.30955 60.0549 4.38571 57.365C1.46187 54.6751 0 50.728 0 45.5235V15.8763C0 10.672 1.46187 6.72476 4.38571 4.03499C7.30955 1.34513 11.4322 0 16.7534 0H28.5071V5.78926H16.7534C14.0636 5.78926 11.8853 6.56406 10.2187 8.11366C8.5521 9.66326 7.71888 11.7246 7.71888 14.2974V47.1025C7.71888 49.6755 8.5521 51.7366 10.2187 53.2862C11.8853 54.8358 14.0636 55.6108 16.7534 55.6108H28.5071V61.3999H16.7534Z" />
                </g>
            </svg>
        </header>
        <h2 class="homenaje-regular">Sabar dulu ya Ngopinya...</h2>
        <h3 id="load-percent" class="homenaje-regular" style="margin-top: 10px;">0%</h3>

        <div class="loading-bar-container">
            <div id="loading-bar-fill" class="loading-bar-fill"></div>
        </div>
    </div>
</div>

<style>
    html, body {
        overflow: hidden !important;
        height: 100vh !important;
        margin: 0;
    }
    .main-container.themap {
        position: fixed !important;
        inset: 0;
        width: 100vw;
        height: 100vh;
        overflow: hidden !important;
    }
    #map {
        width: 100%;
        height: 100vh;
    }
    .lbs-panel {
        position: absolute;
        top: 96px;
        left: 16px;
        z-index: 10;
        width: 315px;
        max-width: calc(100vw - 32px);
        overflow: hidden;
        background: var(--ca-surface);
        backdrop-filter: none;
        border-radius: var(--ca-radius);
        box-shadow: var(--ca-shadow);
        border: 1px solid var(--ca-primary-line);
        font-family: var(--ca-font-body);
        transition: top 0.28s ease;
    }
    body.header-hidden .lbs-panel {
        top: 16px;
    }
    .mapboxgl-ctrl-top-right {
        transition: margin-top 0.28s ease;
    }
    body.header-hidden .mapboxgl-ctrl-top-right {
        margin-top: 16px !important;
    }
    .lbs-panel-header {
        background: var(--ca-primary-strong);
        color: #fff;
        padding: 10px 14px;
        border-radius: 13px 13px 0 0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        cursor: pointer;
        user-select: none;
        font-family: var(--ca-font-display);
    }
    .lbs-panel.collapsed .lbs-panel-header {
        border-radius: 13px;
    }
    #lbsPanelBody {
        max-height: calc(100vh - 155px);
        overflow-y: auto;
    }
    body.header-hidden #lbsPanelBody {
        max-height: calc(100vh - 78px);
    }
    #cafeSidebar {
        z-index: 1060 !important;
        font-family: var(--ca-font-body);
    }
    .lbs-cafe-item {
        padding: 8px 10px;
        border-radius: 8px;
        border: 1px solid rgba(193, 120, 90, 0.16);
        cursor: pointer;
        transition: all 0.15s ease;
        background: var(--ca-surface);
    }
    .lbs-cafe-item:hover {
        border-color: var(--ca-primary);
        background: var(--ca-primary-soft);
    }
    .route-banner {
        position: absolute;
        bottom: 24px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 10;
        background: var(--ca-primary-strong);
        color: #fff;
        padding: 10px 18px;
        border-radius: 999px;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.25);
        display: none;
        align-items: center;
        gap: 14px;
        font-size: 0.9rem;
        font-family: var(--ca-font-body);
    }
    .user-pulse-marker {
        width: 18px;
        height: 18px;
        border-radius: 50%;
        background: var(--ca-accent);
        border: 3px solid #fff;
        box-shadow: 0 0 0 6px rgba(252, 181, 59, 0.3);
    }
</style>

<div class="main-container themap cofi-page">
    <!-- Container Buat Map Sangat Penting -->
    <div id="map"></div>

    <!-- Floating LBS & Geospatial Intelligence Panel -->
    <div class="lbs-panel" id="lbsControlPanel">
        <div class="lbs-panel-header">
            <div class="d-flex align-items-center gap-2">
                <span class="material-symbols-outlined" style="font-size: 1.3rem;">my_location</span>
                <strong>LBS &amp; Geo-Finder</strong>
            </div>
            <button class="btn btn-sm btn-outline-light py-0 px-2" id="toggleLbsPanel" type="button" title="Minimize/Expand">
                <i class="bi bi-chevron-up" id="toggleLbsIcon"></i>
            </button>
        </div>

        <div class="p-3" id="lbsPanelBody">
            <!-- User Location Controls -->
            <div class="mb-2">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <small class="text-muted fw-semibold">Lokasi Referensi Anda</small>
                    <span class="badge cofi-badge cofi-badge-neutral" id="userCoordsBadge">Default (Jogja)</span>
                </div>
                <div class="d-flex gap-2 mb-1">
                    <button type="button" id="btnUseGps" class="btn btn-sm flex-fill btn-cofi-primary">
                        <i class="bi bi-crosshair"></i> GPS Saya
                    </button>
                    <button type="button" id="btnPickOnMap" class="btn btn-sm flex-fill btn-cofi-outline">
                        <i class="bi bi-pin-map"></i> Pin di Peta
                    </button>
                </div>
                <div class="form-check form-switch mt-1">
                    <input class="form-check-input" type="checkbox" id="toggleAutoGps" checked>
                    <label class="form-check-label text-muted" for="toggleAutoGps" style="font-size: 0.75rem;">Auto-update GPS terkini</label>
                </div>
                <small id="pickMapHint" class="text-cofi d-none mt-1" style="font-size: 0.75rem;">
                    Klik titik mana saja di peta untuk set lokasi Anda...
                </small>
            </div>

            <!-- Radius Buffer Filter -->
            <div class="mb-2">
                <label class="form-label small fw-semibold mb-1" for="radiusSelect">
                    Radius Pencarian (Buffer): <span id="radiusLabel" class="text-cofi">Semua</span>
                </label>
                <select id="radiusSelect" class="form-select form-select-sm">
                    <option value="0" selected>Semua Jarak</option>
                    <option value="1">Dalam 1 km</option>
                    <option value="2">Dalam 2 km</option>
                    <option value="5">Dalam 5 km</option>
                    <option value="10">Dalam 10 km</option>
                </select>
            </div>

            <!-- Category, Budget & Smart Ranking Controls -->
            <div class="mb-2">
                <label class="form-label small fw-semibold mb-1" for="mapCategorySelect">Filter Kategori</label>
                <select id="mapCategorySelect" class="form-select form-select-sm">
                    <option value="all">Semua Kategori</option>
                    <option value="productivity">Productivity</option>
                    <option value="social space">Social Space</option>
                    <option value="roastery">Roastery</option>
                    <option value="live music">Live Music</option>
                    <option value="outdoor seating">Outdoor Seating</option>
                    <option value="pet friendly">Pet Friendly</option>
                </select>
            </div>

            <div class="row g-2 mb-2">
                <div class="col-6">
                    <label class="form-label small fw-semibold mb-1" for="maxBudgetSelect">Budget Maks</label>
                    <select id="maxBudgetSelect" class="form-select form-select-sm">
                        <option value="0" selected>Semua</option>
                        <option value="20000">&le; Rp 20rb</option>
                        <option value="30000">&le; Rp 30rb</option>
                        <option value="45000">&le; Rp 45rb</option>
                        <option value="60000">&le; Rp 60rb</option>
                    </select>
                </div>
                <div class="col-6">
                    <label class="form-label small fw-semibold mb-1" for="sortModeSelect">Urutkan</label>
                    <select id="sortModeSelect" class="form-select form-select-sm">
                        <option value="smart" selected>Smart Score</option>
                        <option value="nearest">Terdekat</option>
                        <option value="rating">Rating Tertinggi</option>
                        <option value="cheapest">Termurah</option>
                    </select>
                </div>
            </div>

            <!-- Geospatial Layer Toggles -->
            <div class="mb-3 p-2 cofi-subcard">
                <small class="fw-semibold d-block mb-1 text-dark">Layer Geospatial Intelligence</small>
                <div class="form-check form-switch mb-1">
                    <input class="form-check-input" type="checkbox" id="toggleHeatmap">
                    <label class="form-check-label small" for="toggleHeatmap">Heatmap Kepadatan Cafe</label>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="toggleRadiusLayer" checked>
                    <label class="form-check-label small" for="toggleRadiusLayer">Visualisasi Buffer Radius</label>
                </div>
            </div>

            <!-- Nearest Cafes List -->
            <div id="lbsNearestSection">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <small class="fw-bold text-dark"><span id="lbsListHeading">Smart Ranking</span> (<span id="lbsResultCount">0</span>)</small>
                    <a href="/geospatial" class="small text-decoration-none">Analitik GI &rarr;</a>
                </div>
                <div id="nearestCafesList" class="d-flex flex-column gap-2">
                    <small class="text-muted">Memuat data spasial...</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Active Route Banner -->
    <div id="routeInfoBanner" class="route-banner">
        <span class="material-symbols-outlined">route</span>
        <span id="routeSummaryText">Rute aktif</span>
        <button type="button" id="btnClearRoute" class="btn btn-sm btn-light py-0 px-2 rounded-pill">Tutup Rute</button>
    </div>

    <!-- Offcanvas Sidebar Detail Cafe + LBS Navigation + Check-in -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="cafeSidebar" aria-labelledby="cafeSidebarLabel" style="width: 410px;">
        <div class="offcanvas-header cofi-panel-header border-bottom">
            <h5 class="offcanvas-title fw-bold mb-0" id="sidebarName">Loading...</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body p-0">
            <img id="sidebarImage" src="/assets/img/Cofi.png" onerror="this.src='/assets/img/Cofi.png'" alt="Cafe Image" style="width: 100%; height: 210px; object-fit: cover; background: #e9ecef;">

            <div class="p-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div class="badge cofi-badge cofi-badge-accent fs-6 d-flex align-items-center">
                        <span class="material-symbols-outlined" style="margin-right: 3px;">coffee</span>
                        <span id="sidebarRating">0.0</span>
                    </div>
                    <span class="text-muted small" id="sidebarCoords">-</span>
                </div>

                <!-- LBS Proximity Metrics Card -->
                <div id="sidebarLbsBox" class="p-2 mb-3 cofi-subcard small">
                    <div class="d-flex justify-content-between">
                        <span><strong>Jarak:</strong> <span id="sidebarDistance">-</span></span>
                        <span><strong>Arah:</strong> <span id="sidebarDirection">-</span></span>
                    </div>
                    <div class="d-flex justify-content-between mt-1 text-muted">
                        <span><i class="bi bi-car-front"></i> <span id="sidebarEtaDrive">-</span> mnt</span>
                        <span><i class="bi bi-person-walking"></i> <span id="sidebarEtaWalk">-</span> mnt</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-1 pt-1 border-top">
                        <span><strong>Harga:</strong> <span id="sidebarPriceRange">-</span></span>
                        <span class="badge cofi-badge cofi-badge-olive" id="sidebarSmartScore">Skor -</span>
                    </div>
                </div>

                <div id="sidebarCategories" class="cafe-category mb-3 d-flex flex-wrap gap-1"></div>
                <h6 class="fw-bold">Tentang Cafe</h6>
                <p class="text-muted" id="sidebarDesc">...</p>

                <hr>
                <!-- In-App LBS Routing & Check-in -->
                <div class="d-grid gap-2 mb-2">
                    <div class="d-flex gap-2">
                        <button type="button" id="btnRouteDrive" class="btn btn-sm flex-fill btn-cofi-primary">
                            <i class="bi bi-sign-turn-right"></i> Rute Berkendara
                        </button>
                        <button type="button" id="btnRouteWalk" class="btn btn-sm flex-fill btn-cofi-outline">
                            <i class="bi bi-person-walking"></i> Jalan Kaki
                        </button>
                    </div>
                    <button type="button" id="btnLbsCheckin" class="btn btn-sm btn-cofi-secondary">
                        <i class="bi bi-geo-check"></i> LBS Check-In (Geofence 500m)
                    </button>
                    <div id="checkinFeedback" class="small d-none alert py-2 mb-0"></div>
                </div>

                <div class="d-grid gap-2">
                    <a id="btnFullDetail" href="#" class="btn btn-sm btn-cofi-primary">Lihat Halaman Full</a>
                    <a id="btnMaps" href="#" target="_blank" class="btn btn-sm btn-cofi-ghost">
                        <i class="bi bi-map"></i> Buka di Google Maps
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.body.classList.add('themap-body');
        mapboxgl.accessToken = '<?= htmlspecialchars($_ENV['MAPBOX_API'] ?? getenv('MAPBOX_API') ?: '', ENT_QUOTES, 'UTF-8') ?>';

        const DEFAULT_CENTER = [110.366857, -7.783231]; // Yogyakarta
        const CHECKIN_RADIUS_KM = 0.5; // Geofence 500m
        let userLocation = { lng: DEFAULT_CENTER[0], lat: DEFAULT_CENTER[1], isGps: false };
        let pickLocationMode = false;
        let activeMarkers = [];
        let userMarker = null;
        let currentSidebarCafeId = null;
        let pendingCafeId = new URLSearchParams(window.location.search).get('cafe_id');
        let gpsWatchId = null;
        let lastGpsUpdateCoords = null;

        const map = new mapboxgl.Map({
            container: 'map',
            style: 'mapbox://styles/orions175/cmhlpivkl002e01pg3mns63q9',
            center: DEFAULT_CENTER,
            zoom: 15,
            bearing: -110.30,
            pitch: 45,
            antialias: true
        });
        map.addControl(new mapboxgl.NavigationControl(), 'top-right');

        const geolocateControl = new mapboxgl.GeolocateControl({
            positionOptions: { enableHighAccuracy: true },
            trackUserLocation: true,
            showUserHeading: true
        });
        map.addControl(geolocateControl, 'top-right');

        // Loading Simulation
        let loadProgress = 0;
        const percentText = document.getElementById('load-percent');
        const barFill = document.getElementById('loading-bar-fill');
        const preloader = document.getElementById('preloader');

        const loadingInterval = setInterval(() => {
            if (loadProgress < 85) {
                loadProgress += Math.floor(Math.random() * 6) + 2;
                if (percentText) percentText.innerText = `${loadProgress}%`;
                if (barFill) barFill.style.width = `${loadProgress}%`;
            }
        }, 180);

        function hidePreloader() {
            clearInterval(loadingInterval);
            loadProgress = 100;
            if (percentText) percentText.innerText = '100%';
            if (barFill) barFill.style.width = '100%';
            setTimeout(() => {
                if (preloader) {
                    preloader.classList.add('loaded');
                    setTimeout(() => preloader.remove(), 800);
                }
            }, 350);
        }

        // Fallback in case Mapbox style fails to load (e.g., invalid token)
        setTimeout(() => {
            if (document.getElementById('preloader')) hidePreloader();
            if (Object.keys(window.cafesData).length === 0) {
                loadCafesLBS();
            }
        }, 3000);

        window.cafesData = {};

        function updateUserMarker() {
            if (userMarker) userMarker.remove();
            const el = document.createElement('div');
            el.className = 'user-pulse-marker';
            userMarker = new mapboxgl.Marker({ element: el })
                .setLngLat([userLocation.lng, userLocation.lat])
                .setPopup(new mapboxgl.Popup({ offset: 15 }).setHTML('<strong>Lokasi Anda</strong>'))
                .addTo(map);

            const badge = document.getElementById('userCoordsBadge');
            badge.innerText = userLocation.isGps
                ? `GPS: ${userLocation.lat.toFixed(4)}, ${userLocation.lng.toFixed(4)}`
                : `Pin: ${userLocation.lat.toFixed(4)}, ${userLocation.lng.toFixed(4)}`;
            badge.className = userLocation.isGps ? 'badge cofi-badge cofi-badge-olive' : 'badge cofi-badge cofi-badge-accent';

            // Perbarui status tombol check-in bila sidebar cafe sedang terbuka
            refreshCheckinState();
        }

        // Hitung jarak live dari lokasi user ke cafe yang sedang dibuka di sidebar
        function getCurrentCafeDistanceKm() {
            const cafe = window.cafesData[currentSidebarCafeId];
            if (!cafe || !cafe.lat || !cafe.lng) return null;
            if (typeof turf !== 'undefined') {
                return turf.distance(
                    [userLocation.lng, userLocation.lat],
                    [cafe.lng, cafe.lat],
                    { units: 'kilometers' }
                );
            }
            return (cafe.distance_km !== undefined && cafe.distance_km !== null) ? parseFloat(cafe.distance_km) : null;
        }

        // Sinkronkan status & pesan tombol check-in berdasarkan jarak + sumber lokasi
        function refreshCheckinState() {
            const btn = document.getElementById('btnLbsCheckin');
            const fb = document.getElementById('checkinFeedback');
            if (!btn || !fb || !currentSidebarCafeId) return;

            const distanceKm = getCurrentCafeDistanceKm();
            const tooFar = distanceKm === null || distanceKm > CHECKIN_RADIUS_KM;
            const notGps = !userLocation.isGps;

            // Check-in hanya diizinkan jika dalam radius dan lokasi berasal dari GPS
            btn.disabled = tooFar || notGps;
            btn.style.opacity = btn.disabled ? '0.55' : '1';
            btn.style.cursor = btn.disabled ? 'not-allowed' : 'pointer';

            // Jangan hapus pesan sukses yang baru muncul selama masih valid
            if (!tooFar && !notGps) {
                if (!fb.classList.contains('alert-success')) {
                    fb.classList.add('d-none');
                }
                return;
            }

            fb.classList.remove('alert-success');
            if (tooFar) {
                fb.classList.remove('d-none', 'alert-warning');
                fb.classList.add('alert-warning');
                fb.innerText = distanceKm === null
                    ? 'Jarak ke cafe belum diketahui. Aktifkan GPS terlebih dahulu.'
                    : `Anda ${distanceKm.toFixed(2)} km dari cafe. Check-in hanya bisa dalam radius ${CHECKIN_RADIUS_KM * 1000} m.`;
            } else if (notGps) {
                fb.classList.remove('d-none', 'alert-warning');
                fb.classList.add('alert-warning');
                fb.innerText = 'Lokasi Anda berasal dari pin/default, bukan GPS. Tekan "Gunakan GPS" untuk check-in.';
            }
        }

        function drawRadiusBuffer(radiusKm) {
            const showLayer = document.getElementById('toggleRadiusLayer').checked;
            if (!map.getSource('lbs-radius-source')) return;

            if (!showLayer || !radiusKm || radiusKm <= 0) {
                map.getSource('lbs-radius-source').setData({ type: 'FeatureCollection', features: [] });
                return;
            }

            const circle = turf.circle([userLocation.lng, userLocation.lat], radiusKm, {
                steps: 64,
                units: 'kilometers'
            });
            map.getSource('lbs-radius-source').setData(circle);
        }

        function updateHeatmapSource(cafes) {
            if (!map.getSource('cafes-heatmap-source')) return;
            const features = cafes
                .filter(c => c.lat && c.lng)
                .map(c => ({
                    type: 'Feature',
                    geometry: { type: 'Point', coordinates: [c.lng, c.lat] },
                    properties: { rating: c.rating || 3 }
                }));
            map.getSource('cafes-heatmap-source').setData({
                type: 'FeatureCollection',
                features
            });
        }

        function formatRupiahShort(val) {
            const num = Number(val) || 0;
            if (num <= 0) return '-';
            return 'Rp ' + Math.round(num / 1000) + 'rb';
        }

        function formatRupiah(val) {
            const num = Number(val) || 0;
            if (num <= 0) return '-';
            return 'Rp ' + num.toLocaleString('id-ID');
        }

        function renderNearestList(cafes) {
            const listEl = document.getElementById('nearestCafesList');
            const sortMode = document.getElementById('sortModeSelect').value;
            const headingMap = {
                smart: 'Smart Ranking',
                nearest: 'Cafe Terdekat',
                rating: 'Rating Tertinggi',
                cheapest: 'Cafe Termurah'
            };
            document.getElementById('lbsListHeading').innerText = headingMap[sortMode] || 'Rekomendasi Cafe';
            document.getElementById('lbsResultCount').innerText = cafes.length;
            if (!cafes.length) {
                listEl.innerHTML = '<div class="text-muted small p-2 text-center">Tidak ada cafe yang sesuai filter radius/budget ini.</div>';
                return;
            }

            listEl.innerHTML = cafes.slice(0, 5).map(c => {
                const scoreBadge = c.smart_score !== undefined
                    ? `<span class="badge cofi-badge cofi-badge-olive" style="font-size:0.68rem;">Skor ${c.smart_score}</span>`
                    : '';
                const priceLabel = c.price_avg > 0 ? formatRupiahShort(c.price_avg) : '-';
                return `
                    <div class="lbs-cafe-item" onclick="window.focusCafe('${c.id}')">
                        <div class="d-flex justify-content-between align-items-start gap-1">
                            <strong class="small text-dark">${c.name}</strong>
                            <div class="d-flex gap-1 flex-shrink-0">
                                ${scoreBadge}
                                <span class="badge cofi-badge cofi-badge-accent" style="font-size:0.68rem;">${c.distance_km ?? '-'} km</span>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between text-muted mt-1" style="font-size: 0.74rem;">
                            <span>&#9733; ${c.rating || '-'} &bull; ${priceLabel}</span>
                            <span><i class="bi bi-car-front"></i> ~${c.eta_driving_min ?? '-'} mnt</span>
                        </div>
                    </div>
                `;
            }).join('');
        }
        
        window.focusCafe = function(id) {
            const cafe = window.cafesData[id];
            if (!cafe) return;
            map.flyTo({
                center: [cafe.lng, cafe.lat],
                zoom: 20,
                pitch: 60,
                bearing: map.getBearing(),
                duration: 1000
            });
            window.showSidebar(id);
        };

        function loadCafesLBS() {
            const radiusKm = parseFloat(document.getElementById('radiusSelect').value) || 0;
            const category = document.getElementById('mapCategorySelect').value;
            const maxBudget = parseFloat(document.getElementById('maxBudgetSelect').value) || 0;
            const sortMode = document.getElementById('sortModeSelect').value || 'smart';
            document.getElementById('radiusLabel').innerText = radiusKm > 0 ? `${radiusKm} km` : 'Semua';

            drawRadiusBuffer(radiusKm);

            const params = new URLSearchParams({
                lat: userLocation.lat,
                lng: userLocation.lng,
                category: category,
                sort: sortMode
            });
            if (radiusKm > 0) params.set('radius', radiusKm);
            if (maxBudget > 0) params.set('max_budget', maxBudget);

            fetch(`/get_cafes.php?${params.toString()}`)
                .then(res => res.json())
                .then(data => {
                    if (data.error) throw new Error(data.error);

                    activeMarkers.forEach(m => m.remove());
                    activeMarkers = [];
                    window.cafesData = {};

                    data.forEach(cafe => {
                        if (!cafe.lat || !cafe.lng) return;
                        window.cafesData[cafe.id] = cafe;

                        const popupHTML = `<?php
                            $content = file_get_contents(__DIR__ . "/../includes/map_popup.php");
                            echo str_replace(["\r", "\n"], '', $content);
                        ?>`;

                        const marker = new mapboxgl.Marker({ color: '#c1785a' })
                            .setLngLat([cafe.lng, cafe.lat])
                            .setPopup(new mapboxgl.Popup({ offset: 25 }).setHTML(popupHTML))
                            .addTo(map);
                        activeMarkers.push(marker);
                    });

                    updateHeatmapSource(data);
                    renderNearestList(data);

                    if (pendingCafeId && window.cafesData[pendingCafeId]) {
                        const targetId = pendingCafeId;
                        pendingCafeId = null;
                        window.focusCafe(targetId);
                    }
                })
                .catch(err => console.error('LBS Fetch Error:', err));
        }

        function setLbsCompact(compact) {
            const nearestSec = document.getElementById('lbsNearestSection');
            const body = document.getElementById('lbsPanelBody');
            const panel = document.getElementById('lbsControlPanel');
            const icon = document.getElementById('toggleLbsIcon');
            body.classList.remove('d-none');
            panel.classList.remove('collapsed');
            nearestSec.classList.toggle('d-none', !!compact);
            icon.className = compact ? 'bi bi-chevron-down' : 'bi bi-chevron-up';
        }

        function setLbsExpanded(expanded) {
            const panel = document.getElementById('lbsControlPanel');
            const body = document.getElementById('lbsPanelBody');
            const icon = document.getElementById('toggleLbsIcon');
            body.classList.toggle('d-none', !expanded);
            panel.classList.toggle('collapsed', !expanded);
            icon.className = expanded ? 'bi bi-chevron-up' : 'bi bi-chevron-down';
        }

        function enterRouteFocusMode() {
            const offcanvasEl = document.getElementById('cafeSidebar');
            const instance = bootstrap.Offcanvas.getInstance(offcanvasEl);
            if (instance) instance.hide();
            activeMarkers.forEach(m => {
                const p = m.getPopup();
                if (p && p.isOpen()) p.remove();
            });
            if (userMarker && userMarker.getPopup()?.isOpen()) {
                userMarker.getPopup().remove();
            }
            setLbsExpanded(false);
            if (typeof window.setHeaderHidden === 'function') {
                window.setHeaderHidden(true);
            }
        }

        // In-App Route Drawing (Mapbox Directions API + Haversine fallback)
        async function drawRouteToCafe(cafeId, profile = 'driving') {
            const cafe = window.cafesData[cafeId];
            if (!cafe || !map.getSource('lbs-route-source')) return;

            // Tutup semua UI yang menumpuk agar fokus ke peta
            enterRouteFocusMode();

            const banner = document.getElementById('routeInfoBanner');
            const summaryText = document.getElementById('routeSummaryText');

            // Log route_request asynchronously
            fetch('/api/geospatial_analytics.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    activity_type: 'route_request',
                    cafe_id: cafe.id,
                    user_lat: userLocation.lat,
                    user_lng: userLocation.lng
                })
            }).catch(() => {});

            const url = `https://api.mapbox.com/directions/v5/mapbox/${profile}/${userLocation.lng},${userLocation.lat};${cafe.lng},${cafe.lat}?geometries=geojson&overview=full&access_token=${mapboxgl.accessToken}`;

            try {
                const res = await fetch(url);
                const json = await res.json();
                if (json.routes && json.routes.length > 0) {
                    const route = json.routes[0];
                    const distKm = (route.distance / 1000).toFixed(2);
                    const durMin = Math.max(1, Math.round(route.duration / 60));

                    map.getSource('lbs-route-source').setData({
                        type: 'Feature',
                        geometry: route.geometry
                    });
                    summaryText.innerText = `Rute (${profile === 'walking' ? 'Jalan Kaki' : 'Berkendara'}) ke ${cafe.name}: ${distKm} km • ~${durMin} mnt`;
                    banner.style.display = 'flex';

                    const bounds = new mapboxgl.LngLatBounds([userLocation.lng, userLocation.lat], [cafe.lng, cafe.lat]);
                    map.fitBounds(bounds, { padding: 90, duration: 1000 });
                    return;
                }
            } catch (e) {
                console.warn('Directions API fallback to straight-line:', e);
            }

            // Fallback straight-line geodesic route
            map.getSource('lbs-route-source').setData({
                type: 'Feature',
                geometry: {
                    type: 'LineString',
                    coordinates: [[userLocation.lng, userLocation.lat], [cafe.lng, cafe.lat]]
                }
            });
            const eta = profile === 'walking' ? (cafe.eta_walking_min ?? '-') : (cafe.eta_driving_min ?? '-');
            summaryText.innerText = `Rute Langsung ke ${cafe.name}: ${cafe.distance_km ?? '-'} km • ~${eta} mnt`;
            banner.style.display = 'flex';
        }

        window.showSidebar = function(id) {
            const cafe = window.cafesData[id];
            if (!cafe) return;
            currentSidebarCafeId = id;

            document.getElementById('sidebarName').innerText = cafe.name;
            const imgEl = document.getElementById('sidebarImage');
            if (imgEl) imgEl.src = cafe.image;
            document.getElementById('sidebarRating').innerText = cafe.rating;
            document.getElementById('sidebarCoords').innerText = `${cafe.lat.toFixed(6)}, ${cafe.lng.toFixed(6)}`;
            document.getElementById('sidebarDistance').innerText = cafe.distance_km !== undefined ? `${cafe.distance_km} km (${cafe.distance_m} m)` : '-';
            document.getElementById('sidebarDirection').innerText = cafe.direction ?? '-';
            document.getElementById('sidebarEtaDrive').innerText = cafe.eta_driving_min ?? '-';
            document.getElementById('sidebarEtaWalk').innerText = cafe.eta_walking_min ?? '-';
            document.getElementById('sidebarPriceRange').innerText = cafe.price_avg > 0
                ? `${formatRupiah(cafe.price_avg)} (${formatRupiahShort(cafe.price_min)}–${formatRupiahShort(cafe.price_max)})`
                : '-';
            const scoreEl = document.getElementById('sidebarSmartScore');
            if (cafe.smart_score !== undefined) {
                scoreEl.innerText = `Smart Score ${cafe.smart_score}/100`;
                scoreEl.title = cafe.score_breakdown
                    ? `Jarak: ${cafe.score_breakdown.proximity_score} | Rating: ${cafe.score_breakdown.rating_score} | Budget: ${cafe.score_breakdown.budget_score}`
                    : '';
            } else {
                scoreEl.innerText = 'Skor -';
            }
            document.getElementById('checkinFeedback').classList.add('d-none');
            refreshCheckinState();

            document.getElementById('btnFullDetail').href = `user/catalouge?searchKey=${encodeURIComponent(cafe.name)}`;
            document.getElementById('btnMaps').href = `https://www.google.com/maps/dir/?api=1&origin=${userLocation.lat},${userLocation.lng}&destination=${cafe.lat},${cafe.lng}`;

            const catContainer = document.getElementById('sidebarCategories');
            catContainer.innerHTML = '';
            if (cafe.categories && cafe.categories.length > 0) {
                cafe.categories.forEach(cat => {
                    const span = document.createElement('span');
                    let slug = cat.toLowerCase().trim().replace(/\s+/g, '-');
                    span.className = `badge map-cafe-detail cat-${slug}`;
                    span.innerText = cat;
                    span.style.marginRight = '4px';
                    catContainer.appendChild(span);
                });
            }

            const descEl = document.getElementById('sidebarDesc');
            descEl.innerHTML = `<div class="mb-2 text-muted small">Mengambil alamat reverse-geocoding...</div>${cafe.desc}`;

            const url = `https://api.mapbox.com/search/geocode/v6/reverse?longitude=${cafe.lng}&latitude=${cafe.lat}&access_token=${mapboxgl.accessToken}&limit=1`;
            fetch(url)
                .then(res => res.json())
                .then(data => {
                    let alamat = "Alamat tidak ditemukan";
                    if (data.features?.length > 0) {
                        const f = data.features[0];
                        alamat = f.properties.full_address || f.properties.place_formatted;
                    }
                    descEl.innerHTML = `
                        <div class="cofi-subcard mb-3">
                            <strong class="text-cofi"><i class="bi bi-geo-alt"></i> Alamat (Geocode):</strong><br>
                            <span style="font-size: 0.88rem;">${alamat}</span>
                        </div>
                        ${cafe.desc}
                    `;
                })
                .catch(() => {
                    descEl.innerText = cafe.desc;
                });

            new bootstrap.Offcanvas('#cafeSidebar').show();
        };

        map.on('load', () => {
            hidePreloader();

            // Animasi pembuka: zoom + tilt ke tampilan 3D
            map.flyTo({
                center: DEFAULT_CENTER,
                zoom: 17,
                bearing: -140.30,
                pitch: 70.59,
                duration: 3000
            });

            // GeoJSON Source & Layers for Radius Buffer
            map.addSource('lbs-radius-source', {
                type: 'geojson',
                data: { type: 'FeatureCollection', features: [] }
            });
            map.addLayer({
                id: 'lbs-radius-fill',
                type: 'fill',
                source: 'lbs-radius-source',
                paint: { 'fill-color': '#c1785a', 'fill-opacity': 0.12 }
            });
            map.addLayer({
                id: 'lbs-radius-outline',
                type: 'line',
                source: 'lbs-radius-source',
                paint: { 'line-color': '#c1785a', 'line-width': 2, 'line-dasharray': [2, 2] }
            });

            // GeoJSON Source & Layer for Route Polyline
            map.addSource('lbs-route-source', {
                type: 'geojson',
                data: { type: 'FeatureCollection', features: [] }
            });
            map.addLayer({
                id: 'lbs-route-line',
                type: 'line',
                source: 'lbs-route-source',
                layout: { 'line-join': 'round', 'line-cap': 'round' },
                paint: { 'line-color': '#63753a', 'line-width': 5, 'line-opacity': 0.9 }
            });

            // GeoJSON Source & Layer for Density Heatmap (Geospatial Intelligence)
            map.addSource('cafes-heatmap-source', {
                type: 'geojson',
                data: { type: 'FeatureCollection', features: [] }
            });
            map.addLayer({
                id: 'cafes-heatmap-layer',
                type: 'heatmap',
                source: 'cafes-heatmap-source',
                layout: { visibility: 'none' },
                paint: {
                    'heatmap-weight': ['interpolate', ['linear'], ['get', 'rating'], 0, 0.2, 5, 1],
                    'heatmap-intensity': 1.2,
                    'heatmap-radius': 35,
                    'heatmap-opacity': 0.75,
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

            updateUserMarker();
            loadCafesLBS();
            startAutoGpsWatch();
            setTimeout(() => {
                if (typeof window.setHeaderHidden === 'function') {
                    window.setHeaderHidden(true);
                }
            }, 1500);
        });

        function startAutoGpsWatch() {
            const autoToggle = document.getElementById('toggleAutoGps');
            if (!navigator.geolocation || !autoToggle || !autoToggle.checked) return;
            if (gpsWatchId !== null) navigator.geolocation.clearWatch(gpsWatchId);

            gpsWatchId = navigator.geolocation.watchPosition(
                (pos) => {
                    if (!autoToggle.checked) return;
                    const newLat = pos.coords.latitude;
                    const newLng = pos.coords.longitude;
                    let movedEnough = !lastGpsUpdateCoords;
                    if (lastGpsUpdateCoords && typeof turf !== 'undefined') {
                        const distKm = turf.distance(
                            [lastGpsUpdateCoords.lng, lastGpsUpdateCoords.lat],
                            [newLng, newLat],
                            { units: 'kilometers' }
                        );
                        movedEnough = distKm >= 0.05; // Update jika berpindah >= 50 meter
                    }
                    if (movedEnough) {
                        lastGpsUpdateCoords = { lat: newLat, lng: newLng };
                        userLocation = { lng: newLng, lat: newLat, isGps: true };
                        updateUserMarker();
                        loadCafesLBS();
                    }
                },
                () => {},
                { enableHighAccuracy: true, maximumAge: 10000, timeout: 10000 }
            );
        }

        // UI Event Listeners: Minimize LBS Panel (sisakan Lokasi Referensi hingga Layer Geospatial)
        document.getElementById('lbsControlPanel').querySelector('.lbs-panel-header').addEventListener('click', (e) => {
            if (e.target.closest('#toggleLbsPanel')) return;
            const isCompact = document.getElementById('lbsNearestSection').classList.contains('d-none');
            setLbsCompact(!isCompact);
        });

        document.getElementById('toggleLbsPanel').addEventListener('click', (e) => {
            e.stopPropagation();
            const isCompact = document.getElementById('lbsNearestSection').classList.contains('d-none');
            setLbsCompact(!isCompact);
        });

        document.getElementById('toggleAutoGps').addEventListener('change', (e) => {
            if (e.target.checked) {
                startAutoGpsWatch();
            } else if (gpsWatchId !== null) {
                navigator.geolocation.clearWatch(gpsWatchId);
                gpsWatchId = null;
            }
        });

        document.getElementById('btnUseGps').addEventListener('click', () => {
            if (!navigator.geolocation) {
                alert('Browser Anda tidak mendukung Geolocation API.');
                return;
            }
            navigator.geolocation.getCurrentPosition(
                (pos) => {
                    userLocation = { lng: pos.coords.longitude, lat: pos.coords.latitude, isGps: true };
                    updateUserMarker();
                    map.flyTo({ center: [userLocation.lng, userLocation.lat], zoom: 15, duration: 1200 });
                    loadCafesLBS();
                },
                (err) => {
                    alert('Gagal mendapatkan GPS (' + err.message + '). Gunakan "Pin di Peta" untuk menentukan lokasi manual.');
                },
                { enableHighAccuracy: true, timeout: 8000 }
            );
        });

        document.getElementById('btnPickOnMap').addEventListener('click', () => {
            pickLocationMode = !pickLocationMode;
            document.getElementById('pickMapHint').classList.toggle('d-none', !pickLocationMode);
            map.getCanvas().style.cursor = pickLocationMode ? 'crosshair' : '';
        });

        map.on('click', (e) => {
            if (!pickLocationMode) return;
            userLocation = { lng: e.lngLat.lng, lat: e.lngLat.lat, isGps: false };
            pickLocationMode = false;
            document.getElementById('pickMapHint').classList.add('d-none');
            map.getCanvas().style.cursor = '';
            updateUserMarker();
            loadCafesLBS();
        });

        document.getElementById('radiusSelect').addEventListener('change', () => {
            loadCafesLBS();
            const r = parseFloat(document.getElementById('radiusSelect').value) || 0;
            if (r > 0) {
                fetch('/api/geospatial_analytics.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        activity_type: 'radius_search',
                        user_lat: userLocation.lat,
                        user_lng: userLocation.lng
                    })
                }).catch(() => {});
            }
        });

        document.getElementById('mapCategorySelect').addEventListener('change', loadCafesLBS);
        document.getElementById('maxBudgetSelect').addEventListener('change', loadCafesLBS);
        document.getElementById('sortModeSelect').addEventListener('change', loadCafesLBS);

        document.getElementById('toggleHeatmap').addEventListener('change', (e) => {
            if (map.getLayer('cafes-heatmap-layer')) {
                map.setLayoutProperty('cafes-heatmap-layer', 'visibility', e.target.checked ? 'visible' : 'none');
            }
        });

        document.getElementById('toggleRadiusLayer').addEventListener('change', () => {
            drawRadiusBuffer(parseFloat(document.getElementById('radiusSelect').value) || 0);
        });

        document.getElementById('btnRouteDrive').addEventListener('click', () => {
            if (currentSidebarCafeId) drawRouteToCafe(currentSidebarCafeId, 'driving');
        });
        document.getElementById('btnRouteWalk').addEventListener('click', () => {
            if (currentSidebarCafeId) drawRouteToCafe(currentSidebarCafeId, 'walking');
        });

        document.getElementById('btnClearRoute').addEventListener('click', () => {
            if (map.getSource('lbs-route-source')) {
                map.getSource('lbs-route-source').setData({ type: 'FeatureCollection', features: [] });
            }
            document.getElementById('routeInfoBanner').style.display = 'none';
            setLbsExpanded(true);
        });

        document.getElementById('btnLbsCheckin').addEventListener('click', async () => {
            if (!currentSidebarCafeId) return;
            const fb = document.getElementById('checkinFeedback');
            const btn = document.getElementById('btnLbsCheckin');

            // Guard klien: tolak sebelum request bila di luar radius atau bukan GPS
            const distanceKm = getCurrentCafeDistanceKm();
            if (distanceKm === null || distanceKm > CHECKIN_RADIUS_KM) {
                fb.classList.remove('d-none', 'alert-success');
                fb.classList.add('alert-warning');
                fb.innerText = distanceKm === null
                    ? 'Lokasi Anda belum diketahui. Aktifkan GPS terlebih dahulu.'
                    : `Check-in ditolak. Anda ${distanceKm.toFixed(2)} km dari cafe (maksimal ${CHECKIN_RADIUS_KM * 1000} m).`;
                return;
            }
            if (!userLocation.isGps) {
                fb.classList.remove('d-none', 'alert-success');
                fb.classList.add('alert-warning');
                fb.innerText = 'Check-in ditolak. Aktifkan GPS (bukan pin/default) untuk verifikasi lokasi.';
                return;
            }

            btn.disabled = true;
            try {
                const res = await fetch('/api/geospatial_analytics.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        activity_type: 'checkin',
                        cafe_id: currentSidebarCafeId,
                        user_lat: userLocation.lat,
                        user_lng: userLocation.lng,
                        is_gps: userLocation.isGps
                    })
                });
                const data = await res.json();
                fb.classList.remove('d-none', 'alert-success', 'alert-warning');
                const ok = res.ok && data.success !== false && data.within_geofence === true;
                fb.classList.add(ok ? 'alert-success' : 'alert-warning');
                fb.innerText = data.message || (ok ? 'Check-in selesai.' : 'Check-in ditolak.');
            } catch (err) {
                fb.classList.remove('d-none', 'alert-success');
                fb.classList.add('alert-warning');
                fb.innerText = 'Gagal melakukan check-in LBS.';
            } finally {
                refreshCheckinState();
            }
        });
    </script>
</div>
