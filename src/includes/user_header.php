<?php
$pageTitle = "Laman User";
?>

<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&icon_names=analytics,coffee,dashboard,edit,explore,map_search,my_location,pets,route,storefront,supervised_user_circle" />
<!-- Buat MAPBOX & TURF.JS (Geospatial Intelligence) -->
<script src='https://api.mapbox.com/mapbox-gl-js/v3.36.1/mapbox-gl.js'></script>
<link href='https://api.mapbox.com/mapbox-gl-js/v3.36.1/mapbox-gl.css' rel='stylesheet' />
<script src="https://cdn.jsdelivr.net/npm/@turf/turf@7/turf.min.js"></script>
<style>
    .dashboard-header {
        position: fixed !important;
        top: 0;
        left: 0;
        right: 0;
        z-index: 1040;
        pointer-events: none;
        transition: transform 0.28s ease, opacity 0.28s ease;
    }
    .dashboard-header .container-header,
    .dashboard-header .navbar-tabs a {
        pointer-events: auto;
    }
    body.header-hidden .dashboard-header {
        transform: translateY(-100%);
        pointer-events: none;
    }
    #smartHeaderTrigger {
        position: fixed;
        top: 8px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 1035;
        background: rgba(166, 95, 65, 0.94);
        color: #fff;
        border: none;
        border-radius: 999px;
        padding: 4px 14px;
        font-size: 0.78rem;
        font-family: 'Homenaje', 'Segoe UI', sans-serif;
        letter-spacing: 0.02em;
        box-shadow: 0 3px 10px rgba(0,0,0,0.2);
        cursor: pointer;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.25s ease;
    }
    body.header-hidden #smartHeaderTrigger {
        opacity: 1;
        pointer-events: auto;
    }
    body:not(.themap-body) {
        padding-top: 135px;
    }
    @media (max-width: 768px) {
        body:not(.themap-body) {
            padding-top: 118px;
        }
    }
</style>
<button type="button" id="smartHeaderTrigger" title="Tampilkan Menu">
    <i class="bi bi-chevron-down"></i> Menu CoFi
</button>
<header class="dashboard-header user-dashboard-header" id="smartDashboardHeader">
    <div class="container-header">
        <div class="page-title-wrapper">
            <a href="/dashboard" style="color: white; text-decoration:none;">
                <div class="page-title">
                    <span class="material-symbols-outlined" style="font-size: 3rem;">
                        map_search
                    </span>
                    <h1>The Map</h1>
                </div>
            </a>
        </div>
        <div class="hero-logo">
            <svg class="hero-logo-icons" viewBox="0 0 138 62" fill="none" xmlns="http://www.w3.org/2000/svg">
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
        </div>
        <div class="user-greet">
            <a href="/logout"
                data-bs-toggle="tooltip"
                data-bs-placement="top"
                title="Logout dari Akun"
                onclick="return confirm('Serius nih mau logout, ' + <?= htmlspecialchars(json_encode((string) ($_SESSION['username'] ?? '')), ENT_QUOTES, 'UTF-8') ?> + '?');">
                Welcome Back, <?php echo htmlspecialchars($_SESSION['username']); ?>
            </a>
        </div>
    </div>
    <nav class="navbar-tabs user">
        <a href="/user/catalouge">
            <div class="navbar-tab" id="navbar-dashboard">
                <span class="material-symbols-outlined">
                    dashboard
                </span>Catalouge
            </div>
        </a>
        <a href="/geospatial">
            <div class="navbar-tab" id="navbar-geospatial" style="white-space: nowrap;">
                <span class="material-symbols-outlined">
                    analytics
                </span>Geo-Intel
            </div>
        </a>
    </nav>
</header>
<script>
    (function() {
        const headerEl = document.getElementById('smartDashboardHeader');
        const triggerBtn = document.getElementById('smartHeaderTrigger');
        let lastScrollY = window.scrollY;
        let hideTimer = null;

        window.setHeaderHidden = function(hidden) {
            document.body.classList.toggle('header-hidden', !!hidden);
        };

        // On scrollable pages: hide on scroll down, show on scroll up
        window.addEventListener('scroll', () => {
            const currentY = window.scrollY;
            if (currentY > 90 && currentY > lastScrollY) {
                window.setHeaderHidden(true);
            } else if (currentY < lastScrollY) {
                window.setHeaderHidden(false);
            }
            lastScrollY = currentY;
        }, { passive: true });

        // Reveal when mouse moves near top edge
        document.addEventListener('mousemove', (e) => {
            if (e.clientY <= 24) {
                window.setHeaderHidden(false);
                clearTimeout(hideTimer);
            } else if (document.body.classList.contains('themap-body') && e.clientY > 155) {
                clearTimeout(hideTimer);
                hideTimer = setTimeout(() => window.setHeaderHidden(true), 1200);
            }
        });

        triggerBtn?.addEventListener('click', () => window.setHeaderHidden(false));
        headerEl?.addEventListener('mouseenter', () => clearTimeout(hideTimer));
    })();
</script>