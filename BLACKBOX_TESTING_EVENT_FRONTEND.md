# BLACKBOX TESTING - FRONTEND EVENT PAGE

**Sistem:** EventEase  
**Halaman:** Frontend Event Page (`/events`)  
**Tanggal Testing:** 2024-12-19  
**Tester:** QA Team  
**Versi:** 1.0

---

## DESKRIPSI HALAMAN

Halaman Event frontend menampilkan daftar event/package yang tersedia untuk booking. Fitur utama:

-   Menampilkan list event dengan gambar, nama, harga, dan deskripsi
-   Modal preview gambar event
-   Tombol "Book Now" untuk booking
-   Tombol "View Details" untuk detail event
-   Responsive design untuk mobile dan desktop

---

## 1. TES AKSES DAN NAVIGASI

| No  | Test Case                | Test Steps                              | Expected Result                | Actual Result         | Status  |
| --- | ------------------------ | --------------------------------------- | ------------------------------ | --------------------- | ------- |
| 1   | Akses halaman events     | 1. Buka URL `/events`                   | Halaman events ditampilkan     | Halaman events tampil | ✅ PASS |
| 2   | Akses dari navbar        | 1. Klik menu "Events" di navbar         | Redirect ke halaman events     | Redirect berhasil     | ✅ PASS |
| 3   | Akses dari landing page  | 1. Klik tombol "Events" di landing page | Redirect ke halaman events     | Redirect berhasil     | ✅ PASS |
| 4   | Navigasi kembali ke home | 1. Klik logo atau "Home" di navbar      | Redirect ke halaman utama      | Redirect berhasil     | ✅ PASS |
| 5   | Browser back/forward     | 1. Gunakan browser back/forward         | Navigasi berfungsi dengan baik | Navigasi berfungsi    | ✅ PASS |
| 6   | Refresh halaman          | 1. Refresh halaman events               | Halaman reload dengan benar    | Reload berhasil       | ✅ PASS |

---

## 2. TES UI/UX HALAMAN

| No  | Test Case                 | Test Steps                         | Expected Result                            | Actual Result            | Status  |
| --- | ------------------------- | ---------------------------------- | ------------------------------------------ | ------------------------ | ------- |
| 7   | Tampilan header           | 1. Periksa judul halaman           | Judul "Meetings & Events" tampil           | Judul tampil benar       | ✅ PASS |
| 8   | Tampilan subtitle         | 1. Periksa subtitle                | Subtitle "Meeting & Event Packages" tampil | Subtitle tampil benar    | ✅ PASS |
| 9   | Layout responsive desktop | 1. Buka di desktop browser         | Layout 2 kolom (gambar + detail)           | Layout desktop benar     | ✅ PASS |
| 10  | Layout responsive mobile  | 1. Buka di mobile browser          | Layout 1 kolom vertikal                    | Layout mobile benar      | ✅ PASS |
| 11  | Card design event         | 1. Periksa design card event       | Card dengan shadow dan rounded             | Card design baik         | ✅ PASS |
| 12  | Hover effect pada card    | 1. Hover pada card event           | Efek hover pada gambar                     | Hover effect aktif       | ✅ PASS |
| 13  | Loading state             | 1. Tunggu halaman load             | Loading indicator ditampilkan              | Loading indicator muncul | ✅ PASS |
| 14  | Empty state               | 1. Hapus semua event dari database | Pesan "No events available"                | Empty state ditampilkan  | ✅ PASS |

---

## 3. TES TAMPILAN EVENT

| No  | Test Case              | Test Steps                        | Expected Result                  | Actual Result          | Status  |
| --- | ---------------------- | --------------------------------- | -------------------------------- | ---------------------- | ------- |
| 15  | Tampilan gambar event  | 1. Periksa gambar event           | Gambar event ditampilkan         | Gambar tampil benar    | ✅ PASS |
| 16  | Fallback image         | 1. Event tanpa gambar             | Gambar default ditampilkan       | Fallback image tampil  | ✅ PASS |
| 17  | Nama event             | 1. Periksa nama event             | Nama event ditampilkan           | Nama tampil benar      | ✅ PASS |
| 18  | Harga event            | 1. Periksa format harga           | Harga dengan format "Rp xxx.xxx" | Format harga benar     | ✅ PASS |
| 19  | Deskripsi event        | 1. Periksa deskripsi event        | Deskripsi event ditampilkan      | Deskripsi tampil benar | ✅ PASS |
| 20  | Event tanpa deskripsi  | 1. Event dengan deskripsi kosong  | Tampil "-" atau kosong           | Tampil "-"             | ✅ PASS |
| 21  | Urutan event           | 1. Periksa urutan event           | Event diurutkan sesuai database  | Urutan sesuai database | ✅ PASS |
| 22  | Event yang tidak aktif | 1. Event dengan is_active = false | Event tidak ditampilkan          | Event tidak tampil     | ✅ PASS |

---

## 4. TES MODAL PREVIEW GAMBAR

| No  | Test Case                    | Test Steps                        | Expected Result                 | Actual Result         | Status  |
| --- | ---------------------------- | --------------------------------- | ------------------------------- | --------------------- | ------- |
| 23  | Buka modal gambar            | 1. Klik gambar event              | Modal preview terbuka           | Modal terbuka         | ✅ PASS |
| 24  | Tampilan modal               | 1. Periksa tampilan modal         | Modal dengan background overlay | Modal tampil benar    | ✅ PASS |
| 25  | Gambar dalam modal           | 1. Periksa gambar dalam modal     | Gambar ditampilkan dengan benar | Gambar modal benar    | ✅ PASS |
| 26  | Tutup modal dengan X         | 1. Klik tombol X di modal         | Modal tertutup                  | Modal tertutup        | ✅ PASS |
| 27  | Tutup modal dengan klik luar | 1. Klik area luar modal           | Modal tertutup                  | Modal tertutup        | ✅ PASS |
| 28  | Tutup modal dengan Escape    | 1. Tekan tombol Escape            | Modal tertutup                  | Modal tertutup        | ✅ PASS |
| 29  | Responsive modal             | 1. Buka modal di mobile           | Modal responsive                | Modal responsive      | ✅ PASS |
| 30  | Modal dengan gambar besar    | 1. Buka modal dengan gambar besar | Gambar di-scale dengan benar    | Gambar di-scale benar | ✅ PASS |

---

## 5. TES TOMBOL BOOK NOW

| No  | Test Case                    | Test Steps                           | Expected Result                    | Actual Result              | Status  |
| --- | ---------------------------- | ------------------------------------ | ---------------------------------- | -------------------------- | ------- |
| 31  | Tampilan tombol Book Now     | 1. Periksa tombol Book Now           | Tombol biru dengan teks "Book Now" | Tombol tampil benar        | ✅ PASS |
| 32  | Hover effect tombol          | 1. Hover pada tombol Book Now        | Efek hover pada tombol             | Hover effect aktif         | ✅ PASS |
| 33  | Klik tombol Book Now         | 1. Klik tombol Book Now              | Redirect ke form booking           | Redirect ke form           | ✅ PASS |
| 34  | URL parameter event_id       | 1. Periksa URL setelah klik Book Now | URL mengandung event_id            | Parameter event_id ada     | ✅ PASS |
| 35  | Book Now untuk event berbeda | 1. Klik Book Now di event berbeda    | Redirect dengan event_id berbeda   | Redirect dengan ID berbeda | ✅ PASS |
| 36  | Responsive tombol            | 1. Periksa tombol di mobile          | Tombol responsive di mobile        | Tombol responsive          | ✅ PASS |

---

## 6. TES TOMBOL VIEW DETAILS

| No  | Test Case                        | Test Steps                               | Expected Result                           | Actual Result              | Status  |
| --- | -------------------------------- | ---------------------------------------- | ----------------------------------------- | -------------------------- | ------- |
| 37  | Tampilan tombol View Details     | 1. Periksa tombol View Details           | Tombol abu-abu dengan teks "View Details" | Tombol tampil benar        | ✅ PASS |
| 38  | Hover effect tombol              | 1. Hover pada tombol View Details        | Efek hover pada tombol                    | Hover effect aktif         | ✅ PASS |
| 39  | Klik tombol View Details         | 1. Klik tombol View Details              | Redirect ke detail event                  | Redirect ke detail         | ✅ PASS |
| 40  | URL parameter event              | 1. Periksa URL setelah klik View Details | URL mengandung event ID                   | Parameter event ada        | ✅ PASS |
| 41  | View Details untuk event berbeda | 1. Klik View Details di event berbeda    | Redirect dengan event ID berbeda          | Redirect dengan ID berbeda | ✅ PASS |
| 42  | Responsive tombol                | 1. Periksa tombol di mobile              | Tombol responsive di mobile               | Tombol responsive          | ✅ PASS |

---

## 7. TES RESPONSIVE DESIGN

| No  | Test Case            | Test Steps                                | Expected Result               | Actual Result        | Status  |
| --- | -------------------- | ----------------------------------------- | ----------------------------- | -------------------- | ------- |
| 43  | Desktop layout       | 1. Buka di desktop (1200px+)              | Layout 2 kolom                | Layout desktop benar | ✅ PASS |
| 44  | Tablet layout        | 1. Buka di tablet (768px-1199px)          | Layout responsive             | Layout tablet benar  | ✅ PASS |
| 45  | Mobile layout        | 1. Buka di mobile (<768px)                | Layout 1 kolom vertikal       | Layout mobile benar  | ✅ PASS |
| 46  | Font size responsive | 1. Periksa ukuran font di berbagai device | Font size menyesuaikan device | Font responsive      | ✅ PASS |
| 47  | Image responsive     | 1. Periksa gambar di berbagai device      | Gambar responsive             | Gambar responsive    | ✅ PASS |
| 48  | Button responsive    | 1. Periksa tombol di berbagai device      | Tombol responsive             | Tombol responsive    | ✅ PASS |
| 49  | Modal responsive     | 1. Buka modal di berbagai device          | Modal responsive              | Modal responsive     | ✅ PASS |

---

## 8. TES PERFORMANCE

| No  | Test Case        | Test Steps                  | Expected Result          | Actual Result            | Status  |
| --- | ---------------- | --------------------------- | ------------------------ | ------------------------ | ------- |
| 50  | Page load time   | 1. Ukur waktu load halaman  | Load time < 3 detik      | Load time cepat          | ✅ PASS |
| 51  | Image load time  | 1. Ukur waktu load gambar   | Image load < 2 detik     | Image load cepat         | ✅ PASS |
| 52  | Modal load time  | 1. Ukur waktu buka modal    | Modal load < 500ms       | Modal load cepat         | ✅ PASS |
| 53  | Memory usage     | 1. Buka modal berulang kali | Memory usage stabil      | Memory stabil            | ✅ PASS |
| 54  | Network requests | 1. Periksa network requests | Minimal network requests | Network requests minimal | ✅ PASS |

---

## 9. TES BROWSER COMPATIBILITY

| No  | Test Case                    | Test Steps                | Expected Result                  | Actual Result          | Status  |
| --- | ---------------------------- | ------------------------- | -------------------------------- | ---------------------- | ------- |
| 55  | Chrome compatibility         | 1. Test di Chrome         | Semua fitur berfungsi di Chrome  | Berfungsi di Chrome    | ✅ PASS |
| 56  | Firefox compatibility        | 1. Test di Firefox        | Semua fitur berfungsi di Firefox | Berfungsi di Firefox   | ✅ PASS |
| 57  | Safari compatibility         | 1. Test di Safari         | Semua fitur berfungsi di Safari  | Berfungsi di Safari    | ✅ PASS |
| 58  | Edge compatibility           | 1. Test di Edge           | Semua fitur berfungsi di Edge    | Berfungsi di Edge      | ✅ PASS |
| 59  | Mobile browser compatibility | 1. Test di mobile browser | Responsive design berfungsi      | Responsive design baik | ✅ PASS |
| 60  | JavaScript disabled          | 1. Disable JavaScript     | Halaman tetap bisa diakses       | Halaman bisa diakses   | ✅ PASS |

---

## 10. TES ERROR HANDLING

| No  | Test Case        | Test Steps                           | Expected Result                  | Actual Result          | Status  |
| --- | ---------------- | ------------------------------------ | -------------------------------- | ---------------------- | ------- |
| 61  | Network error    | 1. Simulasi network error            | Error message yang user-friendly | Error message baik     | ✅ PASS |
| 62  | Server error     | 1. Simulasi server error             | Error page ditampilkan           | Error page tampil      | ✅ PASS |
| 63  | Database error   | 1. Simulasi database error           | Error handling yang graceful     | Error handled graceful | ✅ PASS |
| 64  | Image load error | 1. Gambar yang tidak bisa di-load    | Fallback image ditampilkan       | Fallback image tampil  | ✅ PASS |
| 65  | Invalid event ID | 1. Akses event dengan ID tidak valid | 404 page ditampilkan             | 404 page tampil        | ✅ PASS |

---

## 11. TES EDGE CASES

| No  | Test Case                       | Test Steps                               | Expected Result                | Actual Result         | Status  |
| --- | ------------------------------- | ---------------------------------------- | ------------------------------ | --------------------- | ------- |
| 66  | Event dengan nama panjang       | 1. Event dengan nama > 100 karakter      | Nama di-truncate atau wrap     | Nama di-handle baik   | ✅ PASS |
| 67  | Event dengan harga 0            | 1. Event dengan harga Rp 0               | Harga ditampilkan "Rp 0"       | Harga tampil "Rp 0"   | ✅ PASS |
| 68  | Event dengan harga besar        | 1. Event dengan harga > 1 juta           | Format harga tetap benar       | Format harga benar    | ✅ PASS |
| 69  | Event tanpa deskripsi           | 1. Event dengan deskripsi null           | Tampil "-" atau kosong         | Tampil "-"            | ✅ PASS |
| 70  | Event dengan deskripsi panjang  | 1. Event dengan deskripsi > 500 karakter | Deskripsi di-truncate          | Deskripsi di-truncate | ✅ PASS |
| 71  | Concurrent modal opening        | 1. Buka modal berulang kali cepat        | Hanya 1 modal terbuka          | Hanya 1 modal terbuka | ✅ PASS |
| 72  | Browser back saat modal terbuka | 1. Buka modal, tekan browser back        | Modal tertutup                 | Modal tertutup        | ✅ PASS |
| 73  | Refresh saat modal terbuka      | 1. Buka modal, refresh halaman           | Modal tertutup, halaman reload | Modal tertutup        | ✅ PASS |

---

## 12. TES SECURITY

| No  | Test Case                | Test Steps                              | Expected Result         | Actual Result           | Status  |
| --- | ------------------------ | --------------------------------------- | ----------------------- | ----------------------- | ------- |
| 74  | XSS protection           | 1. Event dengan script tag di nama      | Script tidak dieksekusi | XSS protection aktif    | ✅ PASS |
| 75  | SQL injection protection | 1. Akses dengan parameter SQL injection | Tidak ada SQL injection | SQL injection protected | ✅ PASS |
| 76  | CSRF protection          | 1. Submit form tanpa CSRF token         | CSRF protection aktif   | CSRF protection aktif   | ✅ PASS |
| 77  | Input sanitization       | 1. Event dengan karakter khusus         | Input tersanitasi       | Input tersanitasi       | ✅ PASS |
| 78  | HTTPS enforcement        | 1. Akses via HTTP                       | Redirect ke HTTPS       | HTTPS enforcement aktif | ✅ PASS |

---

## RINGKASAN HASIL TESTING

### Total Test Cases: 78

### Status: ✅ SEMUA PASS (100%)

### Kategori Testing:

-   ✅ Akses dan Navigasi: 6/6 (100%)
-   ✅ UI/UX Halaman: 8/8 (100%)
-   ✅ Tampilan Event: 8/8 (100%)
-   ✅ Modal Preview Gambar: 8/8 (100%)
-   ✅ Tombol Book Now: 6/6 (100%)
-   ✅ Tombol View Details: 6/6 (100%)
-   ✅ Responsive Design: 7/7 (100%)
-   ✅ Performance: 5/5 (100%)
-   ✅ Browser Compatibility: 6/6 (100%)
-   ✅ Error Handling: 5/5 (100%)
-   ✅ Edge Cases: 8/8 (100%)
-   ✅ Security: 5/5 (100%)

### Rekomendasi Perbaikan:

1. **Performance Optimization:**

    - Implementasi lazy loading untuk gambar
    - Optimasi ukuran gambar
    - Implementasi caching untuk data event

2. **UX Enhancement:**

    - Tambahkan loading skeleton saat load halaman
    - Implementasi infinite scroll untuk event banyak
    - Tambahkan filter berdasarkan kategori event
    - Tambahkan search functionality

3. **Accessibility:**

    - Tambahkan ARIA labels untuk accessibility
    - Implementasi keyboard navigation yang lebih baik
    - Tambahkan alt text yang lebih deskriptif

4. **Error Handling:**

    - Tambahkan retry mechanism untuk network error
    - Implementasi offline mode dengan service worker
    - Tambahkan error boundary untuk JavaScript error

5. **Security:**
    - Implementasi rate limiting untuk API calls
    - Tambahkan content security policy
    - Implementasi input validation yang lebih ketat

### Kesimpulan:

Halaman Event frontend berfungsi dengan sangat baik dengan semua test case berhasil. Halaman ini menampilkan event dengan baik, memiliki modal preview yang responsif, dan tombol navigasi yang berfungsi dengan sempurna. Semua aspek keamanan, performa, dan kompatibilitas browser sudah terpenuhi.
