<div class="popup-card" style="width: 220px; font-family: 'Segoe UI', sans-serif;">
    <img src="${cafe.image}" onerror="this.src='/assets/img/Cofi.png'" class="popup-img" alt="${cafe.name}" style="width: 100%; height: 110px; object-fit: cover; border-radius: 8px; margin-bottom: 8px;">
    <div class="popup-info">
        <h3 style="font-size: 0.95rem; font-weight: 700; margin: 0 0 4px 0; color: #212529;">${cafe.name}</h3>
        <div class="popup-rating d-flex align-items-center justify-content-between gap-2 mb-2">
            <span class="d-flex align-items-center" style="font-size: 0.85rem; font-weight: 600; color: #b45309;">
                <span class="material-symbols-outlined" style="font-size: 1rem; margin-right: 3px;">coffee</span>
                ${cafe.rating}
            </span>
            <div class="d-flex gap-1">
                ${cafe.smart_score !== undefined ? `<span class="badge bg-success text-white" style="font-size:0.7rem;">Skor ${cafe.smart_score}</span>` : ''}
                ${cafe.distance_km !== undefined ? `<span class="badge bg-primary text-white" style="font-size:0.72rem;">${cafe.distance_km} km</span>` : ''}
            </div>
        </div>
        <button onclick="window.showSidebar('${cafe.id}')" class="btn btn-sm w-100" style="background-color: #305669; color: #fff; border: none; font-size: 0.8rem; font-weight: 600;">
            Lihat Detail & Rute
        </button>
    </div>
</div>
