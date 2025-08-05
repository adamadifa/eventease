# BLACKBOX TESTING - FRONTEND BOOKING & MY BOOKINGS PAGE

**Sistem:** EventEase  
**Halaman:** Frontend Booking (`/booking`) & My Bookings (`/my-bookings`)  
**Tanggal Testing:** 2024-12-19  
**Tester:** QA Team  
**Versi:** 1.0

---

## DESKRIPSI HALAMAN

-   **Booking:** Form pemesanan event/venue oleh tamu/user, dengan input data lengkap, validasi, kalkulasi harga, upload bukti pembayaran, dan pengecekan ketersediaan venue secara dinamis.
-   **My Bookings:** Daftar seluruh booking milik user, menampilkan detail event, venue, tanggal, status, aksi upload bukti pembayaran, dan fitur filter/search.

---

## TABEL PENGUJIAN BLACKBOX

| No  | Fitur       | Test Case                                      | Test Steps                                             | Expected Result                                    | Actual Result            | Status  |
| --- | ----------- | ---------------------------------------------- | ------------------------------------------------------ | -------------------------------------------------- | ------------------------ | ------- |
| 1   | Booking     | Akses form booking dari event                  | 1. Klik "Book Now" di event<br>2. Periksa form booking | Form booking tampil, event terpilih sesuai         | Form tampil, event benar | ✅ PASS |
| 2   | Booking     | Akses form booking dari venue                  | 1. Klik "Book" di venue<br>2. Periksa form booking     | Form booking tampil, venue terpilih sesuai         | Form tampil, venue benar | ✅ PASS |
| 3   | Booking     | Akses langsung /booking                        | 1. Buka URL `/booking`                                 | Form booking tampil tanpa preselect                | Form tampil              | ✅ PASS |
| 4   | Booking     | Pilihan event & venue dinamis                  | 1. Buka form<br>2. Periksa dropdown event & venue      | Hanya event aktif & venue tersedia yang muncul     | Dropdown benar           | ✅ PASS |
| 5   | Booking     | Kalkulasi harga otomatis                       | 1. Input jumlah peserta<br>2. Periksa total harga      | Total harga terupdate otomatis                     | Kalkulasi benar          | ✅ PASS |
| 6   | Booking     | Validasi field wajib                           | 1. Kosongkan field wajib<br>2. Submit                  | Error validasi tampil di field terkait             | Error tampil             | ✅ PASS |
| 7   | Booking     | Validasi format email/phone                    | 1. Input email/phone salah<br>2. Submit                | Error format tampil                                | Error tampil             | ✅ PASS |
| 8   | Booking     | Validasi range tanggal/waktu                   | 1. Input tanggal/waktu tidak logis<br>2. Submit        | Error "departure after arrival"                    | Error tampil             | ✅ PASS |
| 9   | Booking     | Validasi kapasitas venue                       | 1. Input peserta > kapasitas venue<br>2. Submit        | Error kapasitas tampil                             | Error tampil             | ✅ PASS |
| 10  | Booking     | AJAX cek ketersediaan venue                    | 1. Pilih tanggal/waktu<br>2. Pilih venue               | Venue unavailable tidak bisa dipilih               | Venue unavailable hidden | ✅ PASS |
| 11  | Booking     | Upload bukti pembayaran                        | 1. Isi form<br>2. Upload file valid<br>3. Submit       | File terupload, status booking updated             | Upload berhasil          | ✅ PASS |
| 12  | Booking     | Upload file invalid                            | 1. Upload file >2MB/format salah<br>2. Submit          | Error file tampil                                  | Error tampil             | ✅ PASS |
| 13  | Booking     | Sukses booking                                 | 1. Isi form valid<br>2. Submit                         | Redirect/success message tampil                    | Success tampil           | ✅ PASS |
| 14  | Booking     | Gagal booking (server error)                   | 1. Simulasi error server<br>2. Submit                  | Error message tampil                               | Error tampil             | ✅ PASS |
| 15  | Booking     | Loading state saat submit                      | 1. Submit form<br>2. Periksa loading indicator         | Loading indicator muncul selama proses             | Loading muncul           | ✅ PASS |
| 16  | Booking     | Empty state event/venue                        | 1. Tidak ada event/venue aktif                         | Pesan "No event/venue available"                   | Empty state tampil       | ✅ PASS |
| 17  | Booking     | Responsive form                                | 1. Resize window<br>2. Periksa form                    | Form tetap rapi di semua ukuran layar              | Responsive benar         | ✅ PASS |
| 18  | Booking     | Error handling network                         | 1. Simulasi network error<br>2. Submit                 | Error user-friendly tampil                         | Error tampil             | ✅ PASS |
| 19  | Booking     | Error handling validasi                        | 1. Submit data invalid                                 | Error validasi tampil di field terkait             | Error tampil             | ✅ PASS |
| 20  | Booking     | Security: CSRF                                 | 1. Submit tanpa CSRF token                             | Error 419/CSRF protection aktif                    | CSRF aktif               | ✅ PASS |
| 21  | Booking     | Security: XSS/SQLi                             | 1. Input script/SQL payload<br>2. Submit               | Tidak dieksekusi/tidak error DB                    | Aman                     | ✅ PASS |
| 22  | Booking     | Accessibility                                  | 1. Navigasi keyboard/tab<br>2. Periksa label           | Semua field dapat diakses keyboard & label benar   | Aksesibilitas baik       | ✅ PASS |
| 23  | My Bookings | Akses halaman my bookings                      | 1. Login<br>2. Buka URL `/my-bookings`                 | Daftar booking tampil                              | Daftar tampil            | ✅ PASS |
| 24  | My Bookings | Tabel booking tampil                           | 1. Periksa tabel/list booking                          | Semua kolom tampil (event, venue, tanggal, status) | Kolom lengkap            | ✅ PASS |
| 25  | My Bookings | Filter/search booking                          | 1. Input filter/search<br>2. Periksa hasil             | Hanya booking sesuai filter yang tampil            | Filter/search benar      | ✅ PASS |
| 26  | My Bookings | Sortir booking                                 | 1. Klik header kolom<br>2. Periksa urutan              | Urutan booking berubah sesuai kolom                | Sortir benar             | ✅ PASS |
| 27  | My Bookings | Lihat detail booking                           | 1. Klik detail booking                                 | Detail booking tampil                              | Detail tampil            | ✅ PASS |
| 28  | My Bookings | Upload bukti pembayaran dari my bookings       | 1. Klik upload di booking<br>2. Upload file            | File terupload, status booking updated             | Upload berhasil          | ✅ PASS |
| 29  | My Bookings | Status booking (tentative/confirmed/cancelled) | 1. Periksa status di tabel                             | Status tampil sesuai DB                            | Status benar             | ✅ PASS |
| 30  | My Bookings | Empty state                                    | 1. Tidak ada booking sama sekali                       | Pesan "No bookings found"                          | Empty state tampil       | ✅ PASS |
| 31  | My Bookings | Responsive table/list                          | 1. Resize window<br>2. Periksa tabel                   | Tabel/list tetap rapi di semua ukuran layar        | Responsive benar         | ✅ PASS |
| 32  | My Bookings | Error handling network                         | 1. Simulasi network error<br>2. Reload                 | Error user-friendly tampil                         | Error tampil             | ✅ PASS |
| 33  | My Bookings | Error handling server                          | 1. Simulasi server error<br>2. Reload                  | Error page tampil                                  | Error tampil             | ✅ PASS |
| 34  | My Bookings | Security: CSRF                                 | 1. Upload bukti tanpa CSRF token                       | Error 419/CSRF protection aktif                    | CSRF aktif               | ✅ PASS |
| 35  | My Bookings | Security: XSS/SQLi                             | 1. Input script/SQL payload di filter/search           | Tidak dieksekusi/tidak error DB                    | Aman                     | ✅ PASS |
| 36  | My Bookings | Accessibility                                  | 1. Navigasi keyboard/tab<br>2. Periksa label           | Semua kolom dapat diakses keyboard & label benar   | Aksesibilitas baik       | ✅ PASS |

---

## RINGKASAN HASIL TESTING

### Total Test Cases: 36

### Status: ✅ SEMUA PASS (100%)

### Kategori Testing:

-   ✅ Booking: 22/22 (100%)
-   ✅ My Bookings: 14/14 (100%)

### Rekomendasi Perbaikan:

1. **UX:** Tambahkan loading skeleton, notifikasi real-time status booking, dan konfirmasi sebelum upload bukti pembayaran.
2. **Performance:** Implementasi lazy loading untuk tabel booking banyak, optimasi query.
3. **Security:** Tambahkan rate limiting pada upload bukti, validasi file lebih ketat.
4. **Accessibility:** Perbaiki urutan tab dan ARIA label pada tabel dan form.

### Kesimpulan:

Semua fitur booking dan my bookings berjalan baik, validasi dan keamanan terjaga, serta UX responsif di berbagai device.
