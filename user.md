# Daftar Akun Demo CoFi

URL login: `http://localhost:8080/login`

Semua password di bawah sudah diverifikasi langsung dengan `password_verify()` terhadap hash di database.

## Akun User (bisa langsung login)

| Username | Password | Nama Lengkap | Role |
|---|---|---|---|
| `jokowi_widodo` | `sepeda123` | Ir. H. Joko Widodo | User |
| `prabowo08` | `gemoy88` | H. Prabowo Subianto | User |
| `gibran_rakabuming` | `fufufafa` | Gibran Rakabuming Raka | User |
| `luhut_binsar` | `semuabisa` | Luhut Binsar Pandjaitan | User |
| `erick_thohir` | `intermilan` | Erick Thohir | User |
| `basuki_hadimuljono` | `topi_balik` | Basuki Hadimuljono | User |
| `megawati_soekarno` | `merah_total` | Megawati Soekarnoputri | User |
| `anies_baswedan` | `jakarta1` | Anies Baswedan | User |

## Akun Admin

| Username | Password | Role | Keterangan |
|---|---|---|---|
| `ifsal` | `ifsal123` | Admin | Akun admin demo |
| `erlan` | `erlan123` | Admin | Akun admin demo |
| `admin` | `admin123` | Admin | Akun admin demo |
| `orions` | Tidak diketahui | Admin | Password asli tidak tersimpan di repo, hanya hash-nya |

## Akun Tanpa Password yang Diketahui

Akun-akun ini ada di database, tetapi password plaintext-nya tidak tersedia di source code.

| Username | Email | Role |
|---|---|---|
| `dessyanto` | `dessyanto@student.upnyk.ac.id` | User |
| `darto29` | `hero@yahoo` | User |
| `DarilllBro` | `mayhem@yoyo` | User |
| `asdasda` | `12312@rerere` | User |

## Catatan

- Akun admin yang bisa langsung dipakai untuk demo: `ifsal`, `erlan`, dan `admin` (password tertera di tabel).
- Akun `orions` juga admin, tetapi password-nya tidak diketahui karena hanya hash yang tersimpan.
- Akun admin otomatis dibuat ulang saat database Docker diinisialisasi dari `src/Core/sql/cofi_cafe_db.sql` (misalnya setelah `docker compose down -v`).
- Password di atas hanya untuk keperluan demo lokal. Jangan dipakai di production.
