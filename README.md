# ArenaKu — Sistem Manajemen Turnamen E-Sport

## Deskripsi Aplikasi

ArenaKu adalah aplikasi web untuk panitia turnamen E-Sport kampus. Sebelumnya panitia
mencatat tim, pemain, jadwal, dan skor di spreadsheet dan chat — akibatnya jadwal
sering bentrok, skor hilang, dan daftar peserta sulit dilacak.

ArenaKu merapikan semuanya dalam satu web: panitia login, lalu mengelola tim, pemain,
turnamen, dan pertandingan (termasuk skor dan pemenang otomatis) dari satu tempat.

## Fitur Utama

- **Login / Register (Authentication manual)** — dibuat sendiri dengan
  `AuthController` (tanpa Breeze/Jetstream), session regenerate setelah login,
  semua halaman CRUD dilindungi middleware `auth`.
- **CRUD 4 tabel utama**:
  - **Tim** — tambah/edit/hapus tim, lengkap dengan pencarian.
  - **Pemain** — tiap pemain terikat ke satu tim (IGN harus unik).
  - **Turnamen** — kelola turnamen + daftarkan/hapus tim peserta (batas kuota `max_teams`).
  - **Pertandingan** — jadwal, babak, skor; pemenang diisi otomatis dari skor
    tertinggi saat status diubah menjadi `selesai` (seri = tanpa pemenang).
- **Relasi Eloquent ORM** — `Team hasMany Player`, `Team belongsToMany Tournament`
  (pivot `tournament_team`), `Tournament hasMany Match`, `Match belongsTo Tournament`,
  `TeamA`, `TeamB`, dan `Winner`.
- **Validasi form** — nama tim unik, IGN unik, umur 13–45, tanggal selesai
  >= tanggal mulai, Tim B harus berbeda dari Tim A (`different`), skor >= 0,
  password minimal 8 karakter + konfirmasi.
- **Dashboard** — 4 kartu statistik (tim, pemain, turnamen, pertandingan),
  5 pertandingan terbaru, dan turnamen aktif.
- **Keamanan dasar** — CSRF protection (`@csrf`) di semua form, method spoofing
  (`@method('PUT'/'DELETE')`), password di-hash, dan route privat di belakang `auth`.

## Teknologi yang Digunakan

- Laravel 12 (PHP 8.2+) — kompatibel dengan PHP 8.2.12 (XAMPP) yang dipakai
  untuk menjalankan aplikasi ini; dibuat dengan `laravel/laravel:^12.0`.
- SQLite — database default, tanpa perlu instal MySQL.
- Blade + Bootstrap 5 (via CDN, tanpa npm/build).
- Eloquent ORM, Migration, Seeder.

## Cara Menjalankan

```bash
# 1. Instal dependensi (butuh PHP >= 8.2 dan Composer)
composer install

# 2. Salin konfigurasi environment lalu buat application key
cp .env.example .env
php artisan key:generate

# 3. Buat database SQLite, jalankan migration + seeder
touch database/database.sqlite
php artisan migrate --seed

# 4. Jalankan server
php artisan serve
```

Buka http://localhost:8000 lalu login dengan akun demo:

| | |
|---|---|
| Email | `admin@arena.id` |
| Password | `password123` |

> Jangan pernah mengunggah file `.env` ke GitHub — file ini sudah ada di `.gitignore`.

## Struktur Tabel & Relasi

| Tabel | Kolom penting | Relasi |
|---|---|---|
| `users` | name, email (unik), password | — (auth Laravel bawaan) |
| `teams` | name (unik), game, coach, city, founded_year | hasMany `players`; belongsToMany `tournaments`; hasMany `matches` sebagai Tim A / Tim B |
| `players` | team_id (FK, cascade), name, ign (unik), role, age | belongsTo `teams` |
| `tournaments` | name, game, prize_pool, start_date, end_date, status, max_teams, description | hasMany `matches`; belongsToMany `teams` |
| `matches` | tournament_id (FK), team_a_id (FK), team_b_id (FK), match_date, round, score_a, score_b, winner_team_id (FK, nullable), status | belongsTo `tournaments`, `teamA`, `teamB`, `winner` |
| `tournament_team` | tournament_id, team_id (unik berpasangan) | pivot peserta turnamen |

Catatan: model untuk tabel `matches` bernama `GameMatch`, bukan `Match`,
karena `match` adalah reserved keyword di PHP 8 (`class Match {}` langsung
parse error). Controller-nya tetap bernama `MatchController`.

## Nama Anggota Kelompok

- **Velidia** — dikerjakan mandiri (1 anggota). NIM dan kelas: *(diisi saat pengumpulan)*.
