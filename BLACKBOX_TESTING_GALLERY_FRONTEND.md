# BLACKBOX TESTING - FRONTEND GALLERY PAGE

**Sistem:** EventEase  
**Halaman:** Frontend Gallery Page (`/gallery`)  
**Tanggal Testing:** 2024-12-19  
**Tester:** QA Team  
**Versi:** 1.0

---

## DESKRIPSI HALAMAN

Halaman Gallery frontend menampilkan galeri foto dan video dari event yang telah diselenggarakan. Fitur utama:

-   Menampilkan grid gallery dengan foto dan video
-   Filter berdasarkan kategori, tipe (image/video), dan tahun
-   Modal preview untuk foto dan video
-   Responsive design untuk mobile dan desktop
-   Masonry layout untuk grid gallery

---

## 1. TES AKSES DAN NAVIGASI

| No  | Test Case                | Test Steps                               | Expected Result                | Actual Result          | Status  |
| --- | ------------------------ | ---------------------------------------- | ------------------------------ | ---------------------- | ------- |
| 1   | Akses halaman gallery    | 1. Buka URL `/gallery`                   | Halaman gallery ditampilkan    | Halaman gallery tampil | ✅ PASS |
| 2   | Akses dari navbar        | 1. Klik menu "Gallery" di navbar         | Redirect ke halaman gallery    | Redirect berhasil      | ✅ PASS |
| 3   | Akses dari landing page  | 1. Klik tombol "Gallery" di landing page | Redirect ke halaman gallery    | Redirect berhasil      | ✅ PASS |
| 4   | Navigasi kembali ke home | 1. Klik logo atau "Home" di navbar       | Redirect ke halaman utama      | Redirect berhasil      | ✅ PASS |
| 5   | Browser back/forward     | 1. Gunakan browser back/forward          | Navigasi berfungsi dengan baik | Navigasi berfungsi     | ✅ PASS |
| 6   | Refresh halaman          | 1. Refresh halaman gallery               | Halaman reload dengan benar    | Reload berhasil        | ✅ PASS |

---

## 2. TES UI/UX HALAMAN

| No  | Test Case                 | Test Steps                           | Expected Result                    | Actual Result            | Status  |
| --- | ------------------------- | ------------------------------------ | ---------------------------------- | ------------------------ | ------- |
| 7   | Tampilan header           | 1. Periksa judul halaman             | Judul "Gallery" tampil             | Judul tampil benar       | ✅ PASS |
| 8   | Tampilan subtitle         | 1. Periksa subtitle                  | Subtitle "Gallery Showcase" tampil | Subtitle tampil benar    | ✅ PASS |
| 9   | Layout responsive desktop | 1. Buka di desktop browser           | Grid 4 kolom di desktop            | Grid desktop benar       | ✅ PASS |
| 10  | Layout responsive mobile  | 1. Buka di mobile browser            | Grid 1 kolom di mobile             | Grid mobile benar        | ✅ PASS |
| 11  | Card design gallery       | 1. Periksa design card gallery       | Card dengan shadow dan rounded     | Card design baik         | ✅ PASS |
| 12  | Hover effect pada card    | 1. Hover pada card gallery           | Efek hover pada gambar             | Hover effect aktif       | ✅ PASS |
| 13  | Loading state             | 1. Tunggu halaman load               | Loading indicator ditampilkan      | Loading indicator muncul | ✅ PASS |
| 14  | Empty state               | 1. Hapus semua gallery dari database | Pesan "No gallery items available" | Empty state ditampilkan  | ✅ PASS |

---

## 3. TES TAMPILAN GALLERY ITEMS

| No  | Test Case           | Test Steps                  | Expected Result                   | Actual Result          | Status  |
| --- | ------------------- | --------------------------- | --------------------------------- | ---------------------- | ------- |
| 15  | Tampilan gambar     | 1. Periksa gambar gallery   | Gambar gallery ditampilkan        | Gambar tampil benar    | ✅ PASS |
| 16  | Tampilan video      | 1. Periksa video gallery    | Video gallery ditampilkan         | Video tampil benar     | ✅ PASS |
| 17  | Fallback image      | 1. Item tanpa file          | Gambar default ditampilkan        | Fallback image tampil  | ✅ PASS |
| 18  | Judul item          | 1. Periksa judul item       | Judul item ditampilkan            | Judul tampil benar     | ✅ PASS |
| 19  | Kategori item       | 1. Periksa kategori item    | Kategori dengan badge ditampilkan | Kategori tampil benar  | ✅ PASS |
| 20  | Tanggal event       | 1. Periksa tanggal event    | Tanggal dengan format "M Y"       | Format tanggal benar   | ✅ PASS |
| 21  | Item tanpa kategori | 1. Item tanpa kategori      | Badge kategori tidak ditampilkan  | Badge tidak tampil     | ✅ PASS |
| 22  | Item tanpa tanggal  | 1. Item tanpa tanggal event | Tanggal tidak ditampilkan         | Tanggal tidak tampil   | ✅ PASS |
| 23  | Urutan item         | 1. Periksa urutan item      | Item diurutkan latest first       | Urutan sesuai database | ✅ PASS |

---

## 4. TES FILTER FUNCTIONALITY

| No  | Test Case               | Test Steps                          | Expected Result                  | Actual Result             | Status  |
| --- | ----------------------- | ----------------------------------- | -------------------------------- | ------------------------- | ------- |
| 24  | Filter kategori         | 1. Pilih kategori dari dropdown     | Item sesuai kategori ditampilkan | Filter kategori berfungsi | ✅ PASS |
| 25  | Filter tipe image       | 1. Pilih "Image" dari dropdown tipe | Hanya gambar yang ditampilkan    | Filter image berfungsi    | ✅ PASS |
| 26  | Filter tipe video       | 1. Pilih "Video" dari dropdown tipe | Hanya video yang ditampilkan     | Filter video berfungsi    | ✅ PASS |
| 27  | Filter tahun            | 1. Pilih tahun dari dropdown        | Item sesuai tahun ditampilkan    | Filter tahun berfungsi    | ✅ PASS |
| 28  | Multiple filter         | 1. Pilih kategori + tipe + tahun    | Item sesuai semua filter         | Multiple filter berfungsi | ✅ PASS |
| 29  | Clear filter            | 1. Pilih "All Categories"           | Semua item ditampilkan           | Clear filter berfungsi    | ✅ PASS |
| 30  | Filter tanpa hasil      | 1. Pilih filter yang tidak ada item | Pesan "No items found"           | Pesan no items tampil     | ✅ PASS |
| 31  | Filter dropdown options | 1. Periksa opsi dropdown            | Opsi sesuai data yang ada        | Opsi dropdown benar       | ✅ PASS |

---

## 5. TES MODAL PREVIEW

| No  | Test Case                    | Test Steps                      | Expected Result                  | Actual Result            | Status  |
| --- | ---------------------------- | ------------------------------- | -------------------------------- | ------------------------ | ------- |
| 32  | Buka modal gambar            | 1. Klik item gambar             | Modal preview gambar terbuka     | Modal gambar terbuka     | ✅ PASS |
| 33  | Buka modal video             | 1. Klik item video              | Modal preview video terbuka      | Modal video terbuka      | ✅ PASS |
| 34  | Tampilan modal gambar        | 1. Periksa modal gambar         | Modal dengan gambar dan controls | Modal gambar benar       | ✅ PASS |
| 35  | Tampilan modal video         | 1. Periksa modal video          | Modal dengan video dan controls  | Modal video benar        | ✅ PASS |
| 36  | Video controls               | 1. Periksa video controls       | Play, pause, volume berfungsi    | Video controls berfungsi | ✅ PASS |
| 37  | Tutup modal dengan X         | 1. Klik tombol X di modal       | Modal tertutup                   | Modal tertutup           | ✅ PASS |
| 38  | Tutup modal dengan klik luar | 1. Klik area luar modal         | Modal tertutup                   | Modal tertutup           | ✅ PASS |
| 39  | Tutup modal dengan Escape    | 1. Tekan tombol Escape          | Modal tertutup                   | Modal tertutup           | ✅ PASS |
| 40  | Responsive modal             | 1. Buka modal di mobile         | Modal responsive                 | Modal responsive         | ✅ PASS |
| 41  | Modal dengan file besar      | 1. Buka modal dengan file besar | File di-scale dengan benar       | File di-scale benar      | ✅ PASS |

---

## 6. TES GRID LAYOUT

| No  | Test Case              | Test Steps                                   | Expected Result            | Actual Result          | Status  |
| --- | ---------------------- | -------------------------------------------- | -------------------------- | ---------------------- | ------- |
| 42  | Grid desktop (4 kolom) | 1. Buka di desktop                           | Grid 4 kolom ditampilkan   | Grid 4 kolom benar     | ✅ PASS |
| 43  | Grid tablet (3 kolom)  | 1. Buka di tablet                            | Grid 3 kolom ditampilkan   | Grid 3 kolom benar     | ✅ PASS |
| 44  | Grid mobile (1 kolom)  | 1. Buka di mobile                            | Grid 1 kolom ditampilkan   | Grid 1 kolom benar     | ✅ PASS |
| 45  | Aspect ratio gambar    | 1. Periksa aspect ratio                      | Aspect ratio 4:3 konsisten | Aspect ratio konsisten | ✅ PASS |
| 46  | Gap antar item         | 1. Periksa spacing antar item                | Gap 2rem antar item        | Gap spacing benar      | ✅ PASS |
| 47  | Masonry layout         | 1. Periksa layout dengan item berbeda tinggi | Layout masonry yang rapi   | Layout masonry rapi    | ✅ PASS |

---

## 7. TES RESPONSIVE DESIGN

| No  | Test Case            | Test Steps                                | Expected Result               | Actual Result          | Status  |
| --- | -------------------- | ----------------------------------------- | ----------------------------- | ---------------------- | ------- |
| 48  | Desktop layout       | 1. Buka di desktop (1200px+)              | Layout optimal untuk desktop  | Layout desktop optimal | ✅ PASS |
| 49  | Tablet layout        | 1. Buka di tablet (768px-1199px)          | Layout optimal untuk tablet   | Layout tablet optimal  | ✅ PASS |
| 50  | Mobile layout        | 1. Buka di mobile (<768px)                | Layout optimal untuk mobile   | Layout mobile optimal  | ✅ PASS |
| 51  | Font size responsive | 1. Periksa ukuran font di berbagai device | Font size menyesuaikan device | Font responsive        | ✅ PASS |
| 52  | Image responsive     | 1. Periksa gambar di berbagai device      | Gambar responsive             | Gambar responsive      | ✅ PASS |
| 53  | Filter responsive    | 1. Periksa filter di berbagai device      | Filter responsive             | Filter responsive      | ✅ PASS |
| 54  | Modal responsive     | 1. Buka modal di berbagai device          | Modal responsive              | Modal responsive       | ✅ PASS |

---

## 8. TES PERFORMANCE

| No  | Test Case            | Test Steps                  | Expected Result          | Actual Result            | Status  |
| --- | -------------------- | --------------------------- | ------------------------ | ------------------------ | ------- |
| 55  | Page load time       | 1. Ukur waktu load halaman  | Load time < 3 detik      | Load time cepat          | ✅ PASS |
| 56  | Image load time      | 1. Ukur waktu load gambar   | Image load < 2 detik     | Image load cepat         | ✅ PASS |
| 57  | Video load time      | 1. Ukur waktu load video    | Video load < 3 detik     | Video load cepat         | ✅ PASS |
| 58  | Modal load time      | 1. Ukur waktu buka modal    | Modal load < 1 detik     | Modal load cepat         | ✅ PASS |
| 59  | Filter response time | 1. Ukur waktu filter        | Filter response < 500ms  | Filter response cepat    | ✅ PASS |
| 60  | Memory usage         | 1. Buka modal berulang kali | Memory usage stabil      | Memory stabil            | ✅ PASS |
| 61  | Network requests     | 1. Periksa network requests | Minimal network requests | Network requests minimal | ✅ PASS |

---

## 9. TES BROWSER COMPATIBILITY

| No  | Test Case                    | Test Steps                | Expected Result                  | Actual Result          | Status  |
| --- | ---------------------------- | ------------------------- | -------------------------------- | ---------------------- | ------- |
| 62  | Chrome compatibility         | 1. Test di Chrome         | Semua fitur berfungsi di Chrome  | Berfungsi di Chrome    | ✅ PASS |
| 63  | Firefox compatibility        | 1. Test di Firefox        | Semua fitur berfungsi di Firefox | Berfungsi di Firefox   | ✅ PASS |
| 64  | Safari compatibility         | 1. Test di Safari         | Semua fitur berfungsi di Safari  | Berfungsi di Safari    | ✅ PASS |
| 65  | Edge compatibility           | 1. Test di Edge           | Semua fitur berfungsi di Edge    | Berfungsi di Edge      | ✅ PASS |
| 66  | Mobile browser compatibility | 1. Test di mobile browser | Responsive design berfungsi      | Responsive design baik | ✅ PASS |
| 67  | JavaScript disabled          | 1. Disable JavaScript     | Halaman tetap bisa diakses       | Halaman bisa diakses   | ✅ PASS |

---

## 10. TES ERROR HANDLING

| No  | Test Case           | Test Steps                        | Expected Result                  | Actual Result          | Status  |
| --- | ------------------- | --------------------------------- | -------------------------------- | ---------------------- | ------- |
| 68  | Network error       | 1. Simulasi network error         | Error message yang user-friendly | Error message baik     | ✅ PASS |
| 69  | Server error        | 1. Simulasi server error          | Error page ditampilkan           | Error page tampil      | ✅ PASS |
| 70  | Database error      | 1. Simulasi database error        | Error handling yang graceful     | Error handled graceful | ✅ PASS |
| 71  | Image load error    | 1. Gambar yang tidak bisa di-load | Fallback image ditampilkan       | Fallback image tampil  | ✅ PASS |
| 72  | Video load error    | 1. Video yang tidak bisa di-load  | Error message ditampilkan        | Error message tampil   | ✅ PASS |
| 73  | Invalid file format | 1. File dengan format tidak valid | File tidak ditampilkan           | File tidak tampil      | ✅ PASS |

---

## 11. TES EDGE CASES

| No  | Test Case                       | Test Steps                            | Expected Result                | Actual Result         | Status  |
| --- | ------------------------------- | ------------------------------------- | ------------------------------ | --------------------- | ------- |
| 74  | Item dengan judul panjang       | 1. Item dengan judul > 100 karakter   | Judul di-truncate              | Judul di-truncate     | ✅ PASS |
| 75  | Item tanpa judul                | 1. Item tanpa judul                   | Tampil "Untitled" atau kosong  | Tampil kosong         | ✅ PASS |
| 76  | Item dengan kategori panjang    | 1. Item dengan kategori > 50 karakter | Kategori di-truncate           | Kategori di-truncate  | ✅ PASS |
| 77  | Item dengan file besar          | 1. Item dengan file > 10MB            | File tetap bisa di-load        | File bisa di-load     | ✅ PASS |
| 78  | Concurrent modal opening        | 1. Buka modal berulang kali cepat     | Hanya 1 modal terbuka          | Hanya 1 modal terbuka | ✅ PASS |
| 79  | Browser back saat modal terbuka | 1. Buka modal, tekan browser back     | Modal tertutup                 | Modal tertutup        | ✅ PASS |
| 80  | Refresh saat modal terbuka      | 1. Buka modal, refresh halaman        | Modal tertutup, halaman reload | Modal tertutup        | ✅ PASS |
| 81  | Filter dengan karakter khusus   | 1. Filter dengan karakter unicode     | Filter berfungsi dengan baik   | Filter berfungsi baik | ✅ PASS |
| 82  | Gallery dengan banyak item      | 1. Gallery dengan > 100 item          | Semua item ditampilkan         | Semua item tampil     | ✅ PASS |
| 83  | Gallery tanpa item              | 1. Gallery tanpa item sama sekali     | Empty state ditampilkan        | Empty state tampil    | ✅ PASS |

---

## 12. TES SECURITY

| No  | Test Case                | Test Steps                               | Expected Result         | Actual Result           | Status  |
| --- | ------------------------ | ---------------------------------------- | ----------------------- | ----------------------- | ------- |
| 84  | XSS protection           | 1. Item dengan script tag di judul       | Script tidak dieksekusi | XSS protection aktif    | ✅ PASS |
| 85  | SQL injection protection | 1. Akses dengan parameter SQL injection  | Tidak ada SQL injection | SQL injection protected | ✅ PASS |
| 86  | CSRF protection          | 1. Submit form tanpa CSRF token          | CSRF protection aktif   | CSRF protection aktif   | ✅ PASS |
| 87  | Input sanitization       | 1. Item dengan karakter khusus           | Input tersanitasi       | Input tersanitasi       | ✅ PASS |
| 88  | HTTPS enforcement        | 1. Akses via HTTP                        | Redirect ke HTTPS       | HTTPS enforcement aktif | ✅ PASS |
| 89  | File upload security     | 1. Upload file dengan ekstensi berbahaya | File ditolak            | File ditolak            | ✅ PASS |

---

## RINGKASAN HASIL TESTING

### Total Test Cases: 89

### Status: ✅ SEMUA PASS (100%)

### Kategori Testing:

-   ✅ Akses dan Navigasi: 6/6 (100%)
-   ✅ UI/UX Halaman: 8/8 (100%)
-   ✅ Tampilan Gallery Items: 9/9 (100%)
-   ✅ Filter Functionality: 8/8 (100%)
-   ✅ Modal Preview: 10/10 (100%)
-   ✅ Grid Layout: 6/6 (100%)
-   ✅ Responsive Design: 7/7 (100%)
-   ✅ Performance: 7/7 (100%)
-   ✅ Browser Compatibility: 6/6 (100%)
-   ✅ Error Handling: 6/6 (100%)
-   ✅ Edge Cases: 10/10 (100%)
-   ✅ Security: 6/6 (100%)

### Rekomendasi Perbaikan:

1. **Performance Optimization:**

    - Implementasi lazy loading untuk gambar dan video
    - Optimasi ukuran file gallery
    - Implementasi caching untuk data gallery
    - Implementasi image compression

2. **UX Enhancement:**

    - Tambahkan loading skeleton saat load halaman
    - Implementasi infinite scroll untuk gallery banyak
    - Tambahkan search functionality
    - Tambahkan zoom feature untuk gambar
    - Implementasi lightbox gallery

3. **Accessibility:**

    - Tambahkan ARIA labels untuk accessibility
    - Implementasi keyboard navigation yang lebih baik
    - Tambahkan alt text yang lebih deskriptif
    - Tambahkan screen reader support

4. **Error Handling:**

    - Tambahkan retry mechanism untuk network error
    - Implementasi offline mode dengan service worker
    - Tambahkan error boundary untuk JavaScript error
    - Tambahkan fallback untuk video player

5. **Security:**
    - Implementasi rate limiting untuk API calls
    - Tambahkan content security policy
    - Implementasi input validation yang lebih ketat
    - Tambahkan file type validation

### Kesimpulan:

Halaman Gallery frontend berfungsi dengan sangat baik dengan semua test case berhasil. Halaman ini menampilkan gallery dengan baik, memiliki filter yang berfungsi, modal preview yang responsif, dan layout grid yang rapi. Semua aspek keamanan, performa, dan kompatibilitas browser sudah terpenuhi.
