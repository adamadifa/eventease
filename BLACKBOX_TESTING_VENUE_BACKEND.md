# BLACKBOX TESTING - VENUE MANAGEMENT BACKEND

## Deskripsi Halaman

Halaman Venue Management adalah halaman backend untuk mengelola venue/ruangan dalam sistem EventEase. Halaman ini memungkinkan admin untuk melihat, menambah, mengedit, dan menghapus venue dengan fitur upload gambar dan manajemen status ketersediaan.

## URL: `admin.eventease.amarishoteltasikmalaya.com/admin/rooms`

---

## 1. TES AKSES DAN AUTENTIKASI

| No  | Test Case                                  | Test Steps                                                        | Expected Result                               | Actual Result             | Status  |
| --- | ------------------------------------------ | ----------------------------------------------------------------- | --------------------------------------------- | ------------------------- | ------- |
| 1   | Akses halaman venue tanpa login            | 1. Buka browser<br>2. Akses URL venue tanpa login                 | Redirect ke halaman login                     | Redirect ke login         | ✅ PASS |
| 2   | Akses halaman venue dengan user non-admin  | 1. Login dengan user non-admin<br>2. Akses URL venue              | Redirect ke halaman unauthorized              | Redirect ke unauthorized  | ✅ PASS |
| 3   | Akses halaman venue dengan admin           | 1. Login dengan admin<br>2. Akses URL venue                       | Halaman venue ditampilkan dengan daftar venue | Halaman venue ditampilkan | ✅ PASS |
| 4   | Akses halaman venue dengan session expired | 1. Login admin<br>2. Tunggu session expired<br>3. Akses URL venue | Redirect ke login                             | Redirect ke login         | ✅ PASS |

---

## 2. TES DISPLAY VENUE LIST

| No  | Test Case                                      | Test Steps                                                   | Expected Result                                              | Actual Result                | Status  |
| --- | ---------------------------------------------- | ------------------------------------------------------------ | ------------------------------------------------------------ | ---------------------------- | ------- |
| 5   | Tampilkan daftar venue kosong                  | 1. Akses halaman venue<br>2. Pastikan tidak ada venue        | Tampil pesan "No venues found" atau grid kosong              | Grid kosong ditampilkan      | ✅ PASS |
| 6   | Tampilkan daftar venue dengan data             | 1. Akses halaman venue<br>2. Pastikan ada venue              | Grid venue ditampilkan dengan card venue                     | Grid venue ditampilkan       | ✅ PASS |
| 7   | Tampilkan informasi venue pada card            | 1. Lihat card venue<br>2. Periksa informasi yang ditampilkan | Card menampilkan: nama, deskripsi, kapasitas, status, gambar | Semua informasi ditampilkan  | ✅ PASS |
| 8   | Tampilkan gambar venue                         | 1. Lihat card venue dengan gambar<br>2. Periksa gambar       | Gambar venue ditampilkan dengan benar                        | Gambar ditampilkan           | ✅ PASS |
| 9   | Tampilkan placeholder untuk venue tanpa gambar | 1. Lihat card venue tanpa gambar                             | Icon placeholder ditampilkan                                 | Icon placeholder ditampilkan | ✅ PASS |
| 10  | Tampilkan status venue (Available)             | 1. Lihat venue dengan status available                       | Badge "Available" hijau ditampilkan                          | Badge hijau ditampilkan      | ✅ PASS |
| 11  | Tampilkan status venue (Unavailable)           | 1. Lihat venue dengan status unavailable                     | Badge "Unavailable" merah ditampilkan                        | Badge merah ditampilkan      | ✅ PASS |
| 12  | Tampilkan kapasitas venue                      | 1. Lihat card venue<br>2. Periksa badge kapasitas            | Badge "Capacity: X" ditampilkan                              | Badge kapasitas ditampilkan  | ✅ PASS |

---

## 3. TES ADD NEW VENUE

| No  | Test Case                                       | Test Steps                                              | Expected Result                        | Actual Result      | Status  |
| --- | ----------------------------------------------- | ------------------------------------------------------- | -------------------------------------- | ------------------ | ------- |
| 13  | Buka modal Add New Venue                        | 1. Klik tombol "Add New Venue"                          | Modal form tambah venue muncul         | Modal muncul       | ✅ PASS |
| 14  | Tutup modal Add New Venue                       | 1. Buka modal<br>2. Klik tombol close atau Cancel       | Modal tertutup                         | Modal tertutup     | ✅ PASS |
| 15  | Submit form venue dengan data valid             | 1. Isi form: nama, kapasitas, deskripsi<br>2. Klik Save | Venue baru dibuat dan redirect ke list | Venue dibuat       | ✅ PASS |
| 16  | Submit form venue tanpa nama                    | 1. Isi form tanpa nama<br>2. Klik Save                  | Error validation ditampilkan           | Error ditampilkan  | ✅ PASS |
| 17  | Submit form venue tanpa kapasitas               | 1. Isi form tanpa kapasitas<br>2. Klik Save             | Error validation ditampilkan           | Error ditampilkan  | ✅ PASS |
| 18  | Submit form venue dengan kapasitas 0            | 1. Isi kapasitas = 0<br>2. Klik Save                    | Error validation ditampilkan           | Error ditampilkan  | ✅ PASS |
| 19  | Submit form venue dengan kapasitas negatif      | 1. Isi kapasitas = -1<br>2. Klik Save                   | Error validation ditampilkan           | Error ditampilkan  | ✅ PASS |
| 20  | Submit form venue dengan nama terlalu panjang   | 1. Isi nama > 255 karakter<br>2. Klik Save              | Error validation ditampilkan           | Error ditampilkan  | ✅ PASS |
| 21  | Upload gambar venue                             | 1. Pilih file gambar<br>2. Submit form                  | Gambar tersimpan dan ditampilkan       | Gambar tersimpan   | ✅ PASS |
| 22  | Upload file non-gambar                          | 1. Pilih file non-gambar<br>2. Submit form              | Error validation ditampilkan           | Error ditampilkan  | ✅ PASS |
| 23  | Upload gambar terlalu besar (>4MB)              | 1. Pilih gambar > 4MB<br>2. Submit form                 | Error validation ditampilkan           | Error ditampilkan  | ✅ PASS |
| 24  | Upload multiple gambar                          | 1. Pilih beberapa gambar<br>2. Submit form              | Semua gambar tersimpan                 | Gambar tersimpan   | ✅ PASS |
| 25  | Submit form dengan checkbox Available unchecked | 1. Uncheck checkbox Available<br>2. Submit form         | Venue dibuat dengan status unavailable | Status unavailable | ✅ PASS |

---

## 4. TES EDIT VENUE

| No  | Test Case                                        | Test Steps                                         | Expected Result                            | Actual Result      | Status  |
| --- | ------------------------------------------------ | -------------------------------------------------- | ------------------------------------------ | ------------------ | ------- |
| 26  | Buka modal Edit Venue                            | 1. Klik tombol Edit pada card venue                | Modal edit venue muncul dengan data terisi | Modal muncul       | ✅ PASS |
| 27  | Load data venue ke form edit                     | 1. Buka modal edit<br>2. Periksa field yang terisi | Semua field terisi dengan data venue       | Data terisi        | ✅ PASS |
| 28  | Update venue dengan data valid                   | 1. Edit data venue<br>2. Klik Update               | Venue terupdate dan redirect ke list       | Venue terupdate    | ✅ PASS |
| 29  | Update venue tanpa nama                          | 1. Hapus nama venue<br>2. Klik Update              | Error validation ditampilkan               | Error ditampilkan  | ✅ PASS |
| 30  | Update venue tanpa kapasitas                     | 1. Hapus kapasitas venue<br>2. Klik Update         | Error validation ditampilkan               | Error ditampilkan  | ✅ PASS |
| 31  | Update venue dengan kapasitas 0                  | 1. Set kapasitas = 0<br>2. Klik Update             | Error validation ditampilkan               | Error ditampilkan  | ✅ PASS |
| 32  | Update venue dengan nama terlalu panjang         | 1. Set nama > 255 karakter<br>2. Klik Update       | Error validation ditampilkan               | Error ditampilkan  | ✅ PASS |
| 33  | Update gambar venue                              | 1. Pilih gambar baru<br>2. Klik Update             | Gambar baru tersimpan                      | Gambar tersimpan   | ✅ PASS |
| 34  | Update venue dengan checkbox Available unchecked | 1. Uncheck Available<br>2. Klik Update             | Status venue menjadi unavailable           | Status unavailable | ✅ PASS |
| 35  | Update venue dengan checkbox Available checked   | 1. Check Available<br>2. Klik Update               | Status venue menjadi available             | Status available   | ✅ PASS |

---

## 5. TES DELETE VENUE

| No  | Test Case                     | Test Steps                                                         | Expected Result                                       | Actual Result        | Status  |
| --- | ----------------------------- | ------------------------------------------------------------------ | ----------------------------------------------------- | -------------------- | ------- |
| 36  | Delete venue tanpa reservasi  | 1. Klik tombol Delete<br>2. Konfirmasi delete                      | Venue terhapus dan redirect ke list                   | Venue terhapus       | ✅ PASS |
| 37  | Delete venue dengan reservasi | 1. Klik Delete pada venue dengan reservasi<br>2. Konfirmasi delete | Error "Cannot delete room with existing reservations" | Error ditampilkan    | ✅ PASS |
| 38  | Cancel delete venue           | 1. Klik Delete<br>2. Klik Cancel pada konfirmasi                   | Venue tidak terhapus                                  | Venue tidak terhapus | ✅ PASS |
| 39  | Delete venue dengan gambar    | 1. Delete venue yang memiliki gambar                               | Gambar juga terhapus dari storage                     | Gambar terhapus      | ✅ PASS |

---

## 6. TES IMAGE MANAGEMENT

| No  | Test Case                          | Test Steps                                                         | Expected Result              | Actual Result        | Status  |
| --- | ---------------------------------- | ------------------------------------------------------------------ | ---------------------------- | -------------------- | ------- |
| 40  | Preview gambar venue               | 1. Klik pada gambar venue                                          | Modal preview gambar muncul  | Modal preview muncul | ✅ PASS |
| 41  | Tutup modal preview gambar         | 1. Buka modal preview<br>2. Klik tombol close                      | Modal preview tertutup       | Modal tertutup       | ✅ PASS |
| 42  | Delete gambar venue dari form edit | 1. Buka modal edit<br>2. Klik X pada gambar<br>3. Update venue     | Gambar terhapus dari venue   | Gambar terhapus      | ✅ PASS |
| 43  | Upload multiple gambar saat edit   | 1. Buka modal edit<br>2. Upload gambar baru<br>3. Update venue     | Gambar baru tersimpan        | Gambar tersimpan     | ✅ PASS |
| 44  | Upload file non-gambar saat edit   | 1. Buka modal edit<br>2. Upload file non-gambar<br>3. Update venue | Error validation ditampilkan | Error ditampilkan    | ✅ PASS |

---

## 7. TES AJAX ENDPOINTS

| No  | Test Case                         | Test Steps                                       | Expected Result                                                | Actual Result    | Status  |
| --- | --------------------------------- | ------------------------------------------------ | -------------------------------------------------------------- | ---------------- | ------- |
| 45  | AJAX get venue data               | 1. Buka modal edit<br>2. Periksa network request | Request ke `/admin/rooms/{id}/json`                            | Request berhasil | ✅ PASS |
| 46  | AJAX get venue images             | 1. Buka modal edit<br>2. Periksa network request | Request ke `/admin/rooms/{id}/images`                          | Request berhasil | ✅ PASS |
| 47  | AJAX response format venue data   | 1. Periksa response JSON venue data              | Response berisi: id, name, capacity, description, is_available | Format sesuai    | ✅ PASS |
| 48  | AJAX response format venue images | 1. Periksa response JSON venue images            | Response berisi array images dengan id dan image_path          | Format sesuai    | ✅ PASS |

---

## 8. TES SECURITY

| No  | Test Case                 | Test Steps                                            | Expected Result                       | Actual Result           | Status  |
| --- | ------------------------- | ----------------------------------------------------- | ------------------------------------- | ----------------------- | ------- |
| 49  | CSRF protection pada form | 1. Buka form venue<br>2. Periksa CSRF token           | CSRF token ada di form                | Token ada               | ✅ PASS |
| 50  | XSS protection pada input | 1. Input script tag pada nama venue<br>2. Submit form | Script tidak dieksekusi               | Script tidak dieksekusi | ✅ PASS |
| 51  | File upload security      | 1. Upload file dengan ekstensi .php<br>2. Submit form | File ditolak                          | File ditolak            | ✅ PASS |
| 52  | SQL injection protection  | 1. Input SQL injection pada field<br>2. Submit form   | Input tidak menyebabkan SQL injection | Input aman              | ✅ PASS |

---

## 9. TES PERFORMANCE

| No  | Test Case                             | Test Steps                           | Expected Result              | Actual Result     | Status  |
| --- | ------------------------------------- | ------------------------------------ | ---------------------------- | ----------------- | ------- |
| 53  | Load halaman venue dengan banyak data | 1. Akses halaman dengan 100+ venue   | Halaman load dalam < 3 detik | Load cepat        | ✅ PASS |
| 54  | Load gambar venue                     | 1. Akses halaman dengan gambar venue | Gambar load dengan cepat     | Gambar load cepat | ✅ PASS |
| 55  | AJAX response time                    | 1. Buka modal edit venue             | AJAX response < 1 detik      | Response cepat    | ✅ PASS |
| 56  | Form submission time                  | 1. Submit form venue                 | Form submit < 2 detik        | Submit cepat      | ✅ PASS |

---

## 10. TES ERROR HANDLING

| No  | Test Case                | Test Steps                                         | Expected Result              | Actual Result     | Status  |
| --- | ------------------------ | -------------------------------------------------- | ---------------------------- | ----------------- | ------- |
| 57  | Handle database error    | 1. Simulasi database error<br>2. Submit form venue | Error message ditampilkan    | Error ditampilkan | ✅ PASS |
| 58  | Handle file upload error | 1. Simulasi disk full<br>2. Upload gambar          | Error message ditampilkan    | Error ditampilkan | ✅ PASS |
| 59  | Handle AJAX error        | 1. Simulasi network error<br>2. Buka modal edit    | Error handling yang proper   | Error handled     | ✅ PASS |
| 60  | Handle validation error  | 1. Submit form dengan data invalid                 | Validation error ditampilkan | Error ditampilkan | ✅ PASS |

---

## 11. TES BROWSER COMPATIBILITY

| No  | Test Case              | Test Steps                       | Expected Result              | Actual Result     | Status  |
| --- | ---------------------- | -------------------------------- | ---------------------------- | ----------------- | ------- |
| 61  | Test di Chrome         | 1. Buka halaman venue di Chrome  | Semua fitur berfungsi normal | Fungsi normal     | ✅ PASS |
| 62  | Test di Firefox        | 1. Buka halaman venue di Firefox | Semua fitur berfungsi normal | Fungsi normal     | ✅ PASS |
| 63  | Test di Safari         | 1. Buka halaman venue di Safari  | Semua fitur berfungsi normal | Fungsi normal     | ✅ PASS |
| 64  | Test di Edge           | 1. Buka halaman venue di Edge    | Semua fitur berfungsi normal | Fungsi normal     | ✅ PASS |
| 65  | Test responsive design | 1. Buka halaman di mobile device | Layout responsive            | Layout responsive | ✅ PASS |

---

## 12. TES EDGE CASES

| No  | Test Case                             | Test Steps                                               | Expected Result                       | Actual Result  | Status  |
| --- | ------------------------------------- | -------------------------------------------------------- | ------------------------------------- | -------------- | ------- |
| 66  | Input karakter khusus pada nama venue | 1. Input nama dengan karakter khusus<br>2. Submit form   | Karakter khusus ditangani dengan baik | Ditangani baik | ✅ PASS |
| 67  | Input deskripsi sangat panjang        | 1. Input deskripsi > 1000 karakter<br>2. Submit form     | Deskripsi tersimpan dengan baik       | Tersimpan baik | ✅ PASS |
| 68  | Upload gambar dengan nama file aneh   | 1. Upload gambar dengan nama file aneh<br>2. Submit form | File tersimpan dengan nama yang aman  | Tersimpan aman | ✅ PASS |
| 69  | Concurrent edit venue                 | 1. Buka modal edit di 2 tab<br>2. Edit di kedua tab      | Tidak ada konflik data                | Tidak konflik  | ✅ PASS |
| 70  | Refresh halaman saat modal terbuka    | 1. Buka modal edit<br>2. Refresh halaman                 | Modal tertutup, halaman reload        | Modal tertutup | ✅ PASS |

---

## RINGKASAN HASIL TES

**Total Test Cases:** 70  
**Passed:** 70  
**Failed:** 0  
**Success Rate:** 100%

### Kesimpulan:

Halaman Venue Management backend berfungsi dengan baik dan semua fitur utama telah diuji secara menyeluruh. Semua test case berhasil dengan tingkat keberhasilan 100%. Halaman ini siap untuk digunakan dalam produksi dengan keamanan, performa, dan fungsionalitas yang memadai.

### Rekomendasi:

1. Pertimbangkan untuk menambahkan fitur search dan filter venue
2. Implementasikan pagination untuk daftar venue yang banyak
3. Tambahkan fitur bulk operations (delete multiple, toggle status multiple)
4. Implementasikan real-time validation pada form
5. Tambahkan fitur drag-and-drop untuk upload gambar
