<?php
// Salting Procedure
$loginSalt = (string) ($_ENV['ADD_CAFE_SALT'] ?? '');
$_SESSION['add_cafe_token'] = $loginSalt . bin2hex(random_bytes(20));
?>
<div class="title-container text-center mb-4">
    <h1 class="brand-title" style="color: var(--ca-primary);">Add Cafe</h1>
    <hr class="divider-soft">
</div>
<div class="main-container cafe-editor d-flex">
    <div class="form-container" id="edit-cafe-wrapper">
        <form action="/cafe/add" method="post" enctype="multipart/form-data">
            <!-- Token Adding -->
            <input type="hidden" name="add_cafe_token_attempt" value="<?= htmlspecialchars($_SESSION['add_cafe_token'], ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="action" value="add_cafe_attempt">
            <div class="main-form-wrapper cafe-form-wrapper">
                <div class="left-wrapper wrapper">
                    <div class="mb-2" id="cafeNameContainer">
                        <label for="cafeEmail" class="form-label regis">Cafe Email</label>
                        <input type="email" class="form-control" aria-describedby="emailHelp" id="userEmailRegis" name="cafeEmailAdd" placeholder="yourCafe@maker" required>
                    </div>
                    <div class="cafe-name mb-2" id="namaCafeContainer">
                        <label for="fullNameRegis" class="form-label regis">Nama Cafe</label>
                        <input type="text" class="form-control" id="namaCafeAdd" name="namaCafeAdd" placeholder="Coffe Maker" required oninvalid="this.setCustomValidity('Woi, namanya')" oninput="this.setCustomValidity('')">
                    </div>
                    <div class="d-flex justify-content-between gap-3">
                        <div class="w-50"> <label for="cafeLongitude" class="form-label regis">Longitude</label>
                            <div class="input-group mb-3">
                                <span class="input-group-text">Long</span>
                                <input type="number" step="any" class="form-control"
                                    id="cafeLongitude" name="longitudeAdd"
                                    placeholder="110.xxxx" required>
                            </div>
                        </div>
                        <div class="w-50">
                            <label for="cafeLatitude" class="form-label regis">Latitude</label>
                            <div class="input-group mb-3">
                                <span class="input-group-text">Lat</span>
                                <input type="number" step="any" class="form-control"
                                    id="cafeLatitude" name="latitudeAdd"
                                    placeholder="-7.xxxx" required>
                            </div>
                        </div>

                    </div>
                    <div class=" cafe-rating mb-3" id="ratingContainerAdd">
                        <label for="ratingCafeAdd" class="form-label regis">Rating</label>
                        <input type="number" step="0.1" class="form-control" id="ratingCafeAdd" name="ratingCafeAdd" placeholder="0" required>
                    </div>
        
                    <div class=" mb-2" id="categoryCafeContainer">
                        <div class="dropdown">
                            <button class="btn dropdown-toggle kategori"
                                type="button"
                                data-bs-toggle="dropdown"
                                data-bs-auto-close="outside"
                                aria-expanded="false">
                                Pilih Kategori
                            </button>

                            <ul class="dropdown-menu p-3" aria-labelledby="dropdownMenuButton">
                                <li class="mb-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="category[]" value="productivity" id="cat-productivity">
                                        <label class="form-check-label" for="cat-productivity">
                                            Productivity
                                        </label>
                                    </div>
                                </li>
                                <li class="mb-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="category[]" value="social space" id="cat-social">
                                        <label class="form-check-label" for="cat-social">
                                            Social Space
                                        </label>
                                    </div>
                                </li>
                                <li class="mb-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="category[]" value="roastery" id="cat-roastery">
                                        <label class="form-check-label" for="cat-roastery">
                                            Roastery
                                        </label>
                                    </div>
                                </li>
                                <li class="mb-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="category[]" value="live music" id="cat-livemusic">
                                        <label class="form-check-label" for="cat-livemusic">
                                            Live Music
                                        </label>
                                    </div>
                                </li>
                                <li class="mb-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="category[]" value="outdoor seating" id="cat-outdoor">
                                        <label class="form-check-label" for="cat-outdoor">
                                            Outdoor Seating
                                        </label>
                                    </div>
                                </li>
                                <li class="mb-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="category[]" value="pet friendly" id="cat-pet">
                                        <label class="form-check-label" for="cat-pet">
                                            Pet Friendly
                                        </label>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <span id="selectedCategoriesDisplay" class="text-muted small"></span>
                </div>
                <div class="right-wrapper wrapper">
                    <div class="mb-3">
                        <label for="formFileMultiple" class="form-label">Gambar Suasana Cafe</label>
                        <input class="form-control" type="file" id="multipleCafePicture" name="cafePicture[]" multiple>
                    </div>
                    <div class=" price-wrapper d-flex justify-content-between">
                        <div class="max-price-container price-container ">
                            <label for="fullNameRegis" class="form-label regis">Max Pricing</label>
                            <div class="input-group cafe-rating mb-3" id="maxPriceContainer">
                                <span class="input-group-text" id="basic-addon1">Rp</span>
                                <input type="number" step="500" class="form-control" id="maxPrice" name="maxPriceAdd" placeholder="0" required>
                            </div>
                        </div>
                        <div class=" min-price-container price-container">
                                <label for="fullNameRegis" class="form-label regis">Min Pricing</label>
                                <div class="input-group cafe-rating mb-3" id="minPriceContainer">
                                    <span class="input-group-text" id="basic-addon1">Rp</span>
                                    <input type="number" step="500" class="form-control" id="minPrice" name="minPriceAdd" placeholder="0" required>
                                </div>
                        </div>
                        <div class=" avg-price-container price-container">
                                    <label for="fullNameRegis" class="form-label regis">Average Pricing</label>
                                    <div class="input-group cafe-rating mb-3" id="avgPriceContainer">
                                        <span class="input-group-text" id="basic-addon1">Rp</span>
                                        <input type="number" step="500" class="form-control" id="avgPrice" name="avgPriceAdd" placeholder="0" required>
                                    </div>
                        </div>
                    </div>
                    <div class=" mb-3 cafe-description">
                                        <label for="cafeDescription" class="form-label">Cafe Description</label>
                                        <textarea class="form-control" id="exampleFormControlTextarea1" rows="7"
                                            name="cafeDescriptionAdd" placeholder="Cafe Deskription Here"><?php
                                                                                                            $templateDescCafe = __DIR__ . "/template_deskripsi.txt";
                                                                                                            $content  = file_get_contents($templateDescCafe);
                                                                                                            echo $content;
                                                                                                            ?>
                                        </textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="add-cafe-container">
                                <button class="btn btn-submit add-cafe mt-2 mb-2" type="submit">
                                    Add Cafe
                                </button>
                            </div>
        </form>
    </div>
</div>
<script defer>
    function updateSelectedCategories() {
        const selectedLabels = [];
        const displayElement = document.getElementById("selectedCategoriesDisplay");
        const checkboxes = document.querySelectorAll(
            "#categoryCafeContainer .form-check-input"
        );

        // Bersihin Semua Badge
        displayElement.innerHTML = "";

        // Looping untuk mencari item yang dicentang
        checkboxes.forEach((checkbox) => {
            const labelText = checkbox.nextElementSibling.textContent.trim();
            const checkboxId = checkbox.id; // Kita ambil ID untuk linking

            if (checkbox.checked) {
                // Buat HTML untuk Badge baru (Pill Look)
                const badgeHtml = `
				<span class="badge text-bg-secondary d-inline-flex align-items-center me-2 mt-1 ${checkboxId} " data-checkbox-id="${checkboxId}">
					${labelText}
					<button type="button" class="btn-close btn-close-white ms-2" aria-label="Remove ${labelText}"></button>
				</span>
			`;
                // Masukkan badge baru ke display area
                displayElement.insertAdjacentHTML("beforeend", badgeHtml);
            }
        });

        // Pasang Listener ke Tombol Close yang BARU DIBUAT
        // Kita harus pasang listener setiap kali badge dibuat
        document
            .querySelectorAll("#selectedCategoriesDisplay .btn-close")
            .forEach((closeButton) => {
                closeButton.addEventListener("click", function() {
                    // Dapatkan ID checkbox asli dari attribute data-checkbox-id di tag <span>
                    const badgeSpan = this.closest(".badge");
                    const targetId = badgeSpan.dataset.checkboxId;

                    // Uncheck checkbox aslinya
                    const originalCheckbox = document.getElementById(targetId);
                    if (originalCheckbox) {
                        originalCheckbox.checked = false;

                        // Trigger event 'change' agar fungsi updateSelectedCategories() berjalan lagi secara otomatis
                        const event = new Event("change");
                        originalCheckbox.dispatchEvent(event);
                    }
                });
            });

        // 4. Kasih pesan default kalau tidak ada yang terpilih
        if (displayElement.innerHTML === "") {
            displayElement.textContent = "Belum ada kategori terpilih.";
        }
    }

    const categoryCheckboxes = document.querySelectorAll("#categoryCafeContainer .form-check-input");

    categoryCheckboxes.forEach((checkbox) => {
        checkbox.addEventListener("change", updateSelectedCategories);
    });

    updateSelectedCategories();
</script>