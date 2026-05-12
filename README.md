# Pokemon Project - UTS Pemrograman Web

## Nama
Candra Ardiansah

## Deskripsi
Aplikasi web Pokemon menggunakan Public API dari PokeAPI.

## Fitur
- Menampilkan daftar pokemon
- Search pokemon
- Filter berdasarkan type
- Detail pokemon
- Responsive UI

## API
https://pokeapi.co/

## Video Demo
(https://youtu.be/SmF0AF6oywY)


# 🎮 PokéDex — Project PHP Pemrograman Web 2

Project ini menggunakan **PokeAPI** (https://pokeapi.co) untuk menampilkan data Pokemon lengkap dengan tampilan dark mode yang keren.

---

## 📁 Struktur File

```
pokemon-project/
├── index.php       → Halaman utama (list, search, filter tipe)
├── detail.php      → Halaman detail pokemon
└── README.md       → Panduan ini
```

---

## ⚡ Fitur

- ✅ **List Pokemon** — Menampilkan semua pokemon dengan pagination
- ✅ **Search Pokemon** — Cari pokemon by nama (contoh: pikachu, charizard)
- ✅ **Filter by Elemen/Tipe** — Fire, Water, Grass, Electric, dll
- ✅ **Halaman Detail** — Info lengkap: stats, abilities, moves, sprite shiny
- ✅ **Dark Mode** — Tampilan gelap yang keren
- ✅ **Responsive** — Bisa diakses dari HP

---

## 🚀 Cara Menjalankan

### Pakai XAMPP / Laragon (Recommended)

1. Download/copy folder `pokemon-project` ke folder `htdocs` (XAMPP) atau `www` (Laragon)
2. Pastikan **koneksi internet aktif** (karena data diambil dari API)
3. Buka browser, akses:
   ```
   http://localhost/pokemon-project/index.php
   ```

### Pakai PHP Built-in Server

1. Buka terminal/cmd di folder `pokemon-project`
2. Jalankan perintah:
   ```bash
   php -S localhost:8080
   ```
3. Buka browser, akses:
   ```
   http://localhost:8080
   ```

---

## 🌐 API yang Digunakan

| Endpoint | Kegunaan |
|----------|----------|
| `GET /api/v2/pokemon?limit=20&offset=0` | List pokemon dengan pagination |
| `GET /api/v2/pokemon/{name}` | Detail satu pokemon |
| `GET /api/v2/type` | List semua tipe/elemen |
| `GET /api/v2/type/{type}` | Pokemon berdasarkan tipe |
| `GET /api/v2/pokemon-species/{id}` | Deskripsi pokemon |

Base URL: `https://pokeapi.co`

---

## 📝 Catatan

- API ini **gratis** dan **tanpa API Key**
- Pastikan server PHP mendukung `file_get_contents` untuk URL eksternal
- Jika loading lambat, itu normal karena mengambil data dari API satu per satu
- Pokemon total: 1000+ (bisa dijelajahi dengan pagination)

---

## 🎓 Dibuat untuk Mata Kuliah Pemrograman Web 2
"# pokemon-project" 
