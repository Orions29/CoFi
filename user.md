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

- Akun `orions` adalah satu-satunya admin yang ada saat ini.
- Untuk demo fitur admin (dashboard admin, user management, add/update cafe), password `orions` perlu di-reset terlebih dahulu atau dibuatkan akun admin demo baru.
- Password di atas hanya untuk keperluan demo lokal. Jangan dipakai di production.
