=========================================================
TEST MATRIX - UAS PROYEK AKHIR KURUSKU
=========================================================

TABEL 1: ROLE AUTHORIZATION (UAS POIN 1)
---------------------------------------------------------
| No | Test Scenario             | Expected Result                          | Status |
|----|---------------------------|------------------------------------------|--------|
| 1  | Login sebagai Admin       | Masuk dashboard, menu "Akun Staff" muncul| [ ]    |
| 2  | Login sebagai Operator    | Masuk dashboard, menu "Akun Staff" hilang| [ ]    |
| 3  | Admin akses halaman /users| Tabel daftar user tampil normal          | [ ]    |
| 4  | Operator akses /users     | Muncul error 403 Forbidden               | [ ]    |
| 5  | Guest (belum login) akses | Otomatis redirect ke halaman /login      | [ ]    |
---------------------------------------------------------

TABEL 2: PUBLIC REGISTRATION (UAS POIN 2)
---------------------------------------------------------
| No | Test Scenario             | Expected Result                          | Status |
|----|---------------------------|------------------------------------------|--------|
| 1  | Buka /daftar (Incognito)  | Form pendaftaran publik muncul           | [ ]    |
| 2  | Submit form lengkap       | Data tersimpan, muncul pesan sukses      | [ ]    |
| 3  | Upload file .pdf          | Error: format harus JPG/PNG/WEBP         | [ ]    |
| 4  | Upload foto > 2MB         | Error: ukuran maksimal 2MB               | [ ]    |
| 5  | Email & Course sudah ada  | Error: sudah enrolled ke course tersebut | [ ]    |
| 6  | Email baru, Course lama   | Enrollment baru berhasil dibuat          | [ ]    |
---------------------------------------------------------

TABEL 3: DASHBOARD & UI
---------------------------------------------------------
| No | Test Scenario             | Expected Result                          | Status |
|----|---------------------------|------------------------------------------|--------|
| 1  | Buka dashboard            | 4 stat card tampil (Course, dll)         | [ ]    |
| 2  | Lihat tabel RBAC          | Tabel perbandingan Admin vs Operator     | [ ]    |
| 3  | Lihat info profil         | Avatar, email, dan role user tampil      | [ ]    |
| 4  | Navigasi antar halaman    | Warna tema pink konsisten                | [ ]    |
---------------------------------------------------------

TABEL 4: CRUD FEATURES
---------------------------------------------------------
| No | Test Scenario             | Expected Result                          | Status |
|----|---------------------------|------------------------------------------|--------|
| 1  | Tambah Course             | Data course baru tersimpan               | [ ]    |
| 2  | Edit & Hapus Course       | Data berhasil diupdate/dihapus           | [ ]    |
| 3  | Tambah Enrollment         | Data enrollment tersimpan                | [ ]    |
| 4  | Duplikasi Enrollment      | Muncul error validasi duplikasi          | [ ]    |
| 5  | Search Participant        | Data terfilter sesuai keyword            | [ ]    |
---------------------------------------------------------

TABEL 5: SECURITY & DEPLOYMENT
---------------------------------------------------------
| No | Test Scenario             | Expected Result                          | Status |
|----|---------------------------|------------------------------------------|--------|
| 1  | Akses route auth (logout) | Redirect otomatis ke /login              | [ ]    |
| 2  | Cek Repository GitHub     | File .env dan folder vendor/ tidak ada   | [ ]    |
| 3  | Lihat foto participant    | Foto tampil (tidak broken link/404)      | [ ]    |
---------------------------------------------------------

RINGKASAN HASIL UJI
---------------------------------------------------------
| Kategori                 | Total | Pass | Fail |
|--------------------------|-------|------|------|
| Role Authorization       |   5   |  -   |  -   |
| Public Registration      |   6   |  -   |  -   |
| Dashboard & UI           |   4   |  -   |  -   |
| CRUD Features            |   5   |  -   |  -   |
| Security & Deployment    |   3   |  -   |  -   |
| TOTAL KESELURUHAN        |  23   |  -   |  -   |
---------------------------------------------------------