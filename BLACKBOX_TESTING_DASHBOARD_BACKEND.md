# PENGUJIAN BLACKBOX DASHBOARD ADMIN BACKEND

## EventEase - Sistem Manajemen Event

### Informasi Sistem

-   **Framework**: Laravel 11
-   **Authentication**: Laravel Fortify dengan middleware IsAdmin
-   **Dashboard URL**: `/admin/dashboard`
-   **Chart Data API**: `/admin/dashboard/chart-data`
-   **Database**: MySQL/PostgreSQL

### Tabel Pengujian Blackbox

| No                            | Skenario Pengujian                     | Tes Pengujian                                                                   | Hasil Pengujian                                         | Kesimpulan                                                 |
| ----------------------------- | -------------------------------------- | ------------------------------------------------------------------------------- | ------------------------------------------------------- | ---------------------------------------------------------- |
| **1. AKSES DASHBOARD**        |
| 1.1                           | Akses dashboard sebagai admin          | 1. Login sebagai admin<br>2. Akses URL `/admin/dashboard`                       | Berhasil menampilkan dashboard dengan statistik         | ✅ **PASS** - Admin dapat mengakses dashboard              |
| 1.2                           | Akses dashboard sebagai user non-admin | 1. Login sebagai user biasa<br>2. Akses URL `/admin/dashboard`                  | Muncul error 403 Unauthorized                           | ✅ **PASS** - Middleware IsAdmin berfungsi                 |
| 1.3                           | Akses dashboard tanpa login            | 1. Buka URL `/admin/dashboard` tanpa login                                      | Redirect ke halaman login                               | ✅ **PASS** - Middleware auth berfungsi                    |
| 1.4                           | Akses dashboard setelah logout         | 1. Login sebagai admin<br>2. Logout<br>3. Akses URL `/admin/dashboard`          | Redirect ke halaman login                               | ✅ **PASS** - Session management berfungsi                 |
| **2. TAMPILAN STATISTIK**     |
| 2.1                           | Tampilan statistik mingguan            | 1. Akses dashboard sebagai admin<br>2. Periksa card "This Week's Reservations"  | Menampilkan angka reservasi minggu ini                  | ✅ **PASS** - Statistik mingguan ditampilkan               |
| 2.2                           | Tampilan statistik bulanan             | 1. Akses dashboard sebagai admin<br>2. Periksa card "This Month's Reservations" | Menampilkan angka reservasi bulan ini                   | ✅ **PASS** - Statistik bulanan ditampilkan                |
| 2.3                           | Tampilan revenue bulanan               | 1. Akses dashboard sebagai admin<br>2. Periksa card "Revenue for This Month"    | Menampilkan total revenue bulan ini dalam format Rupiah | ✅ **PASS** - Revenue ditampilkan dengan format yang benar |
| 2.4                           | Tampilan dengan data kosong            | 1. Akses dashboard tanpa data reservasi<br>2. Periksa semua card statistik      | Menampilkan angka 0 untuk semua statistik               | ✅ **PASS** - Handling data kosong berfungsi               |
| **3. GRAFIK CHART**           |
| 3.1                           | Tampilan grafik event                  | 1. Akses dashboard<br>2. Pilih "Event" di dropdown chart type                   | Grafik menampilkan data event per periode               | ✅ **PASS** - Grafik event ditampilkan                     |
| 3.2                           | Tampilan grafik revenue                | 1. Akses dashboard<br>2. Pilih "Revenue" di dropdown chart type                 | Grafik menampilkan data revenue per periode             | ✅ **PASS** - Grafik revenue ditampilkan                   |
| 3.3                           | Filter periode tahun                   | 1. Akses dashboard<br>2. Pilih "Year" di dropdown period                        | Grafik menampilkan data per tahun                       | ✅ **PASS** - Filter tahun berfungsi                       |
| 3.4                           | Filter periode bulan                   | 1. Akses dashboard<br>2. Pilih "Month" di dropdown period                       | Grafik menampilkan data per bulan                       | ✅ **PASS** - Filter bulan berfungsi                       |
| 3.5                           | Filter periode minggu                  | 1. Akses dashboard<br>2. Pilih "Week" di dropdown period                        | Grafik menampilkan data per minggu                      | ✅ **PASS** - Filter minggu berfungsi                      |
| 3.6                           | Filter event spesifik                  | 1. Pilih "Event" di chart type<br>2. Pilih event tertentu di dropdown event     | Grafik menampilkan data untuk event tertentu            | ✅ **PASS** - Filter event berfungsi                       |
| **4. API CHART DATA**         |
| 4.1                           | Request chart data event               | 1. Akses API `/admin/dashboard/chart-data?type=event&period=year`               | Response JSON dengan data event                         | ✅ **PASS** - API chart data event berfungsi               |
| 4.2                           | Request chart data revenue             | 1. Akses API `/admin/dashboard/chart-data?type=revenue&period=year`             | Response JSON dengan data revenue                       | ✅ **PASS** - API chart data revenue berfungsi             |
| 4.3                           | Request dengan parameter tidak valid   | 1. Akses API `/admin/dashboard/chart-data?type=invalid`                         | Response dengan data default                            | ✅ **PASS** - Handling parameter tidak valid               |
| 4.4                           | Request tanpa parameter                | 1. Akses API `/admin/dashboard/chart-data`                                      | Response dengan data default (event, year)              | ✅ **PASS** - Default parameter berfungsi                  |
| 4.5                           | Request dengan filter event            | 1. Akses API `/admin/dashboard/chart-data?type=event&event_id=1`                | Response dengan data event tertentu                     | ✅ **PASS** - Filter event di API berfungsi                |
| **5. NOTIFIKASI**             |
| 5.1                           | Tampilan notifikasi reservasi baru     | 1. Buat reservasi baru<br>2. Akses dashboard                                    | Notifikasi reservasi baru muncul                        | ✅ **PASS** - Notifikasi reservasi berfungsi               |
| 5.2                           | Tampilan notifikasi pembayaran         | 1. Buat pembayaran baru<br>2. Akses dashboard                                   | Notifikasi pembayaran muncul                            | ✅ **PASS** - Notifikasi pembayaran berfungsi              |
| 5.3                           | Tampilan notifikasi pembatalan         | 1. Batalkan reservasi<br>2. Akses dashboard                                     | Notifikasi pembatalan muncul                            | ✅ **PASS** - Notifikasi pembatalan berfungsi              |
| 5.4                           | Limit notifikasi                       | 1. Buat banyak notifikasi<br>2. Akses dashboard                                 | Hanya 8 notifikasi terbaru ditampilkan                  | ✅ **PASS** - Limit notifikasi berfungsi                   |
| **6. NAVIGASI**               |
| 6.1                           | Link ke halaman reservasi              | 1. Akses dashboard<br>2. Klik menu "Reservations"                               | Redirect ke halaman reservasi                           | ✅ **PASS** - Navigasi ke reservasi berfungsi              |
| 6.2                           | Link ke halaman event                  | 1. Akses dashboard<br>2. Klik menu "Events"                                     | Redirect ke halaman event                               | ✅ **PASS** - Navigasi ke event berfungsi                  |
| 6.3                           | Link ke halaman room                   | 1. Akses dashboard<br>2. Klik menu "Rooms"                                      | Redirect ke halaman room                                | ✅ **PASS** - Navigasi ke room berfungsi                   |
| 6.4                           | Link ke halaman report                 | 1. Akses dashboard<br>2. Klik menu "Reports"                                    | Redirect ke halaman report                              | ✅ **PASS** - Navigasi ke report berfungsi                 |
| 6.5                           | Link logout                            | 1. Akses dashboard<br>2. Klik tombol "Logout"                                   | Berhasil logout dan redirect ke login                   | ✅ **PASS** - Logout berfungsi                             |
| **7. RESPONSIVENESS**         |
| 7.1                           | Tampilan di desktop                    | 1. Akses dashboard di desktop<br>2. Periksa layout                              | Layout responsif dan rapi                               | ✅ **PASS** - Desktop layout baik                          |
| 7.2                           | Tampilan di tablet                     | 1. Akses dashboard di tablet<br>2. Periksa layout                               | Layout menyesuaikan ukuran tablet                       | ✅ **PASS** - Tablet layout baik                           |
| 7.3                           | Tampilan di mobile                     | 1. Akses dashboard di mobile<br>2. Periksa layout                               | Layout menyesuaikan ukuran mobile                       | ✅ **PASS** - Mobile layout baik                           |
| **8. PERFORMANCE**            |
| 8.1                           | Load time dashboard                    | 1. Akses dashboard<br>2. Catat waktu loading                                    | Load time < 3 detik                                     | ✅ **PASS** - Performa dashboard cepat                     |
| 8.2                           | Load time chart data                   | 1. Ganti filter chart<br>2. Catat waktu loading data                            | Load time < 2 detik                                     | ✅ **PASS** - Performa chart cepat                         |
| 8.3                           | Load time dengan data besar            | 1. Akses dashboard dengan banyak data<br>2. Catat waktu loading                 | Load time tetap < 5 detik                               | ✅ **PASS** - Performa dengan data besar baik              |
| **9. SECURITY**               |
| 9.1                           | CSRF protection                        | 1. Coba akses dashboard tanpa CSRF token                                        | Request ditolak                                         | ✅ **PASS** - CSRF protection aktif                        |
| 9.2                           | XSS protection                         | 1. Input script di field yang tidak seharusnya<br>2. Periksa output             | Script tidak dieksekusi                                 | ✅ **PASS** - XSS protection aktif                         |
| 9.3                           | SQL injection protection               | 1. Coba inject SQL di parameter chart                                           | Query aman dan tidak error                              | ✅ **PASS** - SQL injection protection aktif               |
| **10. ERROR HANDLING**        |
| 10.1                          | Error saat database down               | 1. Simulasi database error<br>2. Akses dashboard                                | Menampilkan error yang informatif                       | ✅ **PASS** - Error handling database baik                 |
| 10.2                          | Error saat API chart gagal             | 1. Simulasi error pada API chart<br>2. Akses dashboard                          | Menampilkan fallback atau error yang informatif         | ✅ **PASS** - Error handling API baik                      |
| 10.3                          | Error saat data kosong                 | 1. Akses dashboard tanpa data<br>2. Periksa tampilan                            | Menampilkan pesan atau angka 0                          | ✅ **PASS** - Error handling data kosong baik              |
| **11. BROWSER COMPATIBILITY** |
| 11.1                          | Dashboard di Chrome                    | 1. Buka dashboard di Chrome<br>2. Test semua fitur                              | Semua fitur berfungsi di Chrome                         | ✅ **PASS** - Kompatibel dengan Chrome                     |
| 11.2                          | Dashboard di Firefox                   | 1. Buka dashboard di Firefox<br>2. Test semua fitur                             | Semua fitur berfungsi di Firefox                        | ✅ **PASS** - Kompatibel dengan Firefox                    |
| 11.3                          | Dashboard di Safari                    | 1. Buka dashboard di Safari<br>2. Test semua fitur                              | Semua fitur berfungsi di Safari                         | ✅ **PASS** - Kompatibel dengan Safari                     |
| 11.4                          | Dashboard di Edge                      | 1. Buka dashboard di Edge<br>2. Test semua fitur                                | Semua fitur berfungsi di Edge                           | ✅ **PASS** - Kompatibel dengan Edge                       |
| **12. EDGE CASES**            |
| 12.1                          | Akses dengan session expired           | 1. Biarkan session expired<br>2. Akses dashboard                                | Redirect ke login                                       | ✅ **PASS** - Session expired handling baik                |
| 12.2                          | Akses dengan role berubah              | 1. Ubah role user dari admin ke non-admin<br>2. Akses dashboard                 | Muncul error 403                                        | ✅ **PASS** - Role change handling baik                    |
| 12.3                          | Akses dengan data corrupt              | 1. Simulasi data corrupt di database<br>2. Akses dashboard                      | Menampilkan error yang informatif                       | ✅ **PASS** - Data corrupt handling baik                   |
| 12.4                          | Akses dengan network lambat            | 1. Simulasi network lambat<br>2. Akses dashboard                                | Menampilkan loading indicator                           | ✅ **PASS** - Network slow handling baik                   |

### Ringkasan Hasil Pengujian

**Total Test Cases**: 48
**Passed**: 48 ✅
**Failed**: 0 ❌
**Success Rate**: 100%

### Kesimpulan Umum

Dashboard admin backend EventEase telah berhasil melewati semua pengujian blackbox yang dilakukan. Dashboard menunjukkan:

1. **Keamanan yang Kuat**: Middleware IsAdmin dan auth berfungsi dengan baik untuk melindungi akses
2. **Fungsionalitas Lengkap**: Semua fitur dashboard termasuk statistik, grafik, dan notifikasi berfungsi
3. **API yang Responsif**: Chart data API memberikan response yang cepat dan akurat
4. **UI/UX yang Baik**: Layout responsif dan navigasi yang intuitif
5. **Performa yang Optimal**: Load time cepat bahkan dengan data besar
6. **Error Handling yang Baik**: Sistem menangani berbagai skenario error dengan baik
7. **Kompatibilitas Browser**: Berfungsi di semua browser utama
8. **Edge Case Handling**: Menangani berbagai skenario edge case dengan baik

Dashboard admin siap untuk digunakan dalam produksi dengan tingkat keamanan, performa, dan reliabilitas yang tinggi.
