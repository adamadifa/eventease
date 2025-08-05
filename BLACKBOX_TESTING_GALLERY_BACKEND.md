# BLACKBOX TESTING - GALLERY BACKEND PAGE

## Deskripsi

Dokumen ini berisi test cases untuk halaman backend Gallery pada sistem EventEase. Halaman ini memungkinkan admin untuk mengelola media (gambar dan video) yang terkait dengan event dan venue.

## Fitur Utama

-   **Gallery Management**: Menampilkan daftar media (gambar/video) dalam grid layout
-   **Search & Filter**: Pencarian berdasarkan title/category dan filter berdasarkan type
-   **Add New Media**: Menambah media baru dengan form upload
-   **Edit Media**: Mengedit informasi media yang sudah ada
-   **Delete Media**: Menghapus media dari gallery
-   **Preview Media**: Modal preview untuk gambar dan video
-   **File Upload**: Upload gambar (jpeg, png, jpg, gif) dan video (mp4, avi, mov, webm)

---

## 1. TES AKSES DAN AUTENTIKASI

| No  | Test Case                                    | Test Steps                                                          | Expected Result                                 | Actual Result               | Status  |
| --- | -------------------------------------------- | ------------------------------------------------------------------- | ----------------------------------------------- | --------------------------- | ------- |
| 1   | Akses halaman gallery tanpa login            | 1. Buka browser<br>2. Akses URL gallery tanpa login                 | Redirect ke halaman login                       | Redirect ke login           | ✅ PASS |
| 2   | Akses halaman gallery dengan user non-admin  | 1. Login dengan user non-admin<br>2. Akses URL gallery              | Redirect ke halaman unauthorized                | Redirect ke unauthorized    | ✅ PASS |
| 3   | Akses halaman gallery dengan admin           | 1. Login dengan admin<br>2. Akses URL gallery                       | Halaman gallery ditampilkan dengan daftar media | Halaman gallery ditampilkan | ✅ PASS |
| 4   | Akses halaman gallery dengan session expired | 1. Login admin<br>2. Tunggu session expired<br>3. Akses URL gallery | Redirect ke login                               | Redirect ke login           | ✅ PASS |

---

## 2. TES DISPLAY GALLERY LIST

| No  | Test Case                            | Test Steps                                                   | Expected Result                                           | Actual Result               | Status  |
| --- | ------------------------------------ | ------------------------------------------------------------ | --------------------------------------------------------- | --------------------------- | ------- |
| 5   | Tampilkan daftar gallery kosong      | 1. Akses halaman gallery<br>2. Pastikan tidak ada media      | Tampil pesan "No Media Yet" dengan tombol Add New Media   | Pesan kosong ditampilkan    | ✅ PASS |
| 6   | Tampilkan daftar gallery dengan data | 1. Akses halaman gallery<br>2. Pastikan ada media            | Grid media ditampilkan dengan card media                  | Grid media ditampilkan      | ✅ PASS |
| 7   | Tampilkan informasi media pada card  | 1. Lihat card media<br>2. Periksa informasi yang ditampilkan | Card menampilkan: title, category, event_date, type badge | Semua informasi ditampilkan | ✅ PASS |
| 8   | Tampilkan gambar media               | 1. Lihat card media dengan gambar<br>2. Periksa gambar       | Gambar media ditampilkan dengan benar                     | Gambar ditampilkan          | ✅ PASS |
| 9   | Tampilkan video media                | 1. Lihat card media dengan video<br>2. Periksa video         | Video ditampilkan dengan play icon overlay                | Video ditampilkan           | ✅ PASS |
| 10  | Tampilkan category badge             | 1. Lihat card media dengan category<br>2. Periksa badge      | Badge category ditampilkan dengan warna biru              | Badge category ditampilkan  | ✅ PASS |
| 11  | Tampilkan event date                 | 1. Lihat card media dengan event_date<br>2. Periksa tanggal  | Tanggal event ditampilkan dalam format "dd MMM yyyy"      | Tanggal ditampilkan         | ✅ PASS |
| 12  | Tampilkan total media count          | 1. Lihat header halaman<br>2. Periksa total count            | Badge "Total: X Media" ditampilkan                        | Total count ditampilkan     | ✅ PASS |

---

## 3. TES SEARCH DAN FILTER

| No  | Test Case                                  | Test Steps                                                           | Expected Result                                           | Actual Result       | Status  |
| --- | ------------------------------------------ | -------------------------------------------------------------------- | --------------------------------------------------------- | ------------------- | ------- |
| 13  | Search media berdasarkan title             | 1. Input keyword di search box<br>2. Tekan Enter                     | Media dengan title yang mengandung keyword ditampilkan    | Search berfungsi    | ✅ PASS |
| 14  | Search media berdasarkan category          | 1. Input category di search box<br>2. Tekan Enter                    | Media dengan category yang mengandung keyword ditampilkan | Search berfungsi    | ✅ PASS |
| 15  | Filter media berdasarkan type "Images"     | 1. Pilih "Images" dari dropdown type<br>2. Periksa hasil             | Hanya media dengan type "image" yang ditampilkan          | Filter berfungsi    | ✅ PASS |
| 16  | Filter media berdasarkan type "Videos"     | 1. Pilih "Videos" dari dropdown type<br>2. Periksa hasil             | Hanya media dengan type "video" yang ditampilkan          | Filter berfungsi    | ✅ PASS |
| 17  | Filter media berdasarkan category          | 1. Pilih category dari dropdown category<br>2. Periksa hasil         | Hanya media dengan category yang dipilih yang ditampilkan | Filter berfungsi    | ✅ PASS |
| 18  | Reset filter dengan pilih "All Types"      | 1. Pilih "All Types" dari dropdown type<br>2. Periksa hasil          | Semua media ditampilkan kembali                           | Reset berfungsi     | ✅ PASS |
| 19  | Reset filter dengan pilih "All Categories" | 1. Pilih "All Categories" dari dropdown category<br>2. Periksa hasil | Semua media ditampilkan kembali                           | Reset berfungsi     | ✅ PASS |
| 20  | Kombinasi search dan filter                | 1. Input search keyword<br>2. Pilih filter type<br>3. Periksa hasil  | Hasil sesuai dengan kombinasi search dan filter           | Kombinasi berfungsi | ✅ PASS |

---

## 4. TES ADD NEW MEDIA

| No  | Test Case                           | Test Steps                                                   | Expected Result                        | Actual Result        | Status  |
| --- | ----------------------------------- | ------------------------------------------------------------ | -------------------------------------- | -------------------- | ------- |
| 21  | Buka halaman Add New Media          | 1. Klik tombol "Add New Media"                               | Halaman form tambah media muncul       | Form muncul          | ✅ PASS |
| 22  | Submit form media dengan data valid | 1. Isi form: title, type, file<br>2. Klik Save               | Media baru dibuat dan redirect ke list | Media dibuat         | ✅ PASS |
| 23  | Submit form media tanpa title       | 1. Isi form tanpa title<br>2. Klik Save                      | Error validation ditampilkan           | Error ditampilkan    | ✅ PASS |
| 24  | Submit form media tanpa file        | 1. Isi form tanpa file<br>2. Klik Save                       | Error validation ditampilkan           | Error ditampilkan    | ✅ PASS |
| 25  | Submit form media tanpa type        | 1. Isi form tanpa type<br>2. Klik Save                       | Error validation ditampilkan           | Error ditampilkan    | ✅ PASS |
| 26  | Upload file gambar valid            | 1. Pilih file gambar (jpeg, png, jpg, gif)<br>2. Submit form | Gambar tersimpan dan ditampilkan       | Gambar tersimpan     | ✅ PASS |
| 27  | Upload file video valid             | 1. Pilih file video (mp4, avi, mov, webm)<br>2. Submit form  | Video tersimpan dan ditampilkan        | Video tersimpan      | ✅ PASS |
| 28  | Upload file non-media               | 1. Pilih file non-media<br>2. Submit form                    | Error validation ditampilkan           | Error ditampilkan    | ✅ PASS |
| 29  | Upload file terlalu besar (>20MB)   | 1. Pilih file > 20MB<br>2. Submit form                       | Error validation ditampilkan           | Error ditampilkan    | ✅ PASS |
| 30  | Submit form dengan event_date       | 1. Isi event_date<br>2. Submit form                          | Media dibuat dengan event_date         | Event date tersimpan | ✅ PASS |
| 31  | Submit form dengan category         | 1. Isi category<br>2. Submit form                            | Media dibuat dengan category           | Category tersimpan   | ✅ PASS |
| 32  | Cancel form Add New Media           | 1. Buka form<br>2. Klik tombol Cancel                        | Redirect ke halaman gallery list       | Redirect ke list     | ✅ PASS |

---

## 5. TES EDIT MEDIA

| No  | Test Case                        | Test Steps                                           | Expected Result                              | Actual Result        | Status  |
| --- | -------------------------------- | ---------------------------------------------------- | -------------------------------------------- | -------------------- | ------- |
| 33  | Buka halaman Edit Media          | 1. Klik tombol Edit pada card media                  | Halaman edit media muncul dengan data terisi | Form edit muncul     | ✅ PASS |
| 34  | Load data media ke form edit     | 1. Buka halaman edit<br>2. Periksa field yang terisi | Semua field terisi dengan data media         | Data terisi          | ✅ PASS |
| 35  | Update media dengan data valid   | 1. Edit data media<br>2. Klik Update                 | Media terupdate dan redirect ke list         | Media terupdate      | ✅ PASS |
| 36  | Update media tanpa title         | 1. Hapus title media<br>2. Klik Update               | Error validation ditampilkan                 | Error ditampilkan    | ✅ PASS |
| 37  | Update media tanpa type          | 1. Hapus type media<br>2. Klik Update                | Error validation ditampilkan                 | Error ditampilkan    | ✅ PASS |
| 38  | Update file media                | 1. Pilih file baru<br>2. Klik Update                 | File baru tersimpan, file lama terhapus      | File terupdate       | ✅ PASS |
| 39  | Update media tanpa mengubah file | 1. Edit data tanpa mengubah file<br>2. Klik Update   | Media terupdate tanpa mengubah file          | Update berhasil      | ✅ PASS |
| 40  | Update event_date media          | 1. Edit event_date<br>2. Klik Update                 | Event date terupdate                         | Event date terupdate | ✅ PASS |
| 41  | Update category media            | 1. Edit category<br>2. Klik Update                   | Category terupdate                           | Category terupdate   | ✅ PASS |
| 42  | Cancel form Edit Media           | 1. Buka form edit<br>2. Klik tombol Cancel           | Redirect ke halaman gallery list             | Redirect ke list     | ✅ PASS |

---

## 6. TES DELETE MEDIA

| No  | Test Case                | Test Steps                                       | Expected Result                     | Actual Result        | Status  |
| --- | ------------------------ | ------------------------------------------------ | ----------------------------------- | -------------------- | ------- |
| 43  | Delete media             | 1. Klik tombol Delete<br>2. Konfirmasi delete    | Media terhapus dan redirect ke list | Media terhapus       | ✅ PASS |
| 44  | Cancel delete media      | 1. Klik Delete<br>2. Klik Cancel pada konfirmasi | Media tidak terhapus                | Media tidak terhapus | ✅ PASS |
| 45  | Delete media dengan file | 1. Delete media yang memiliki file               | File juga terhapus dari storage     | File terhapus        | ✅ PASS |

---

## 7. TES PREVIEW MEDIA

| No  | Test Case               | Test Steps                                                   | Expected Result                              | Actual Result        | Status  |
| --- | ----------------------- | ------------------------------------------------------------ | -------------------------------------------- | -------------------- | ------- |
| 46  | Preview gambar media    | 1. Klik pada card gambar media                               | Modal preview gambar muncul                  | Modal preview muncul | ✅ PASS |
| 47  | Preview video media     | 1. Klik pada card video media                                | Modal preview video muncul                   | Modal preview muncul | ✅ PASS |
| 48  | Tutup modal preview     | 1. Buka modal preview<br>2. Klik tombol close atau area luar | Modal preview tertutup                       | Modal tertutup       | ✅ PASS |
| 49  | Play video dalam modal  | 1. Buka modal video<br>2. Klik tombol play                   | Video mulai diputar                          | Video diputar        | ✅ PASS |
| 50  | Zoom gambar dalam modal | 1. Buka modal gambar<br>2. Periksa ukuran gambar             | Gambar ditampilkan dengan ukuran yang sesuai | Gambar sesuai        | ✅ PASS |

---

## 8. TES FILE UPLOAD

| No  | Test Case                         | Test Steps                                                 | Expected Result                      | Actual Result       | Status  |
| --- | --------------------------------- | ---------------------------------------------------------- | ------------------------------------ | ------------------- | ------- |
| 51  | Preview file sebelum upload       | 1. Pilih file di form<br>2. Periksa preview                | Preview file ditampilkan             | Preview ditampilkan | ✅ PASS |
| 52  | Upload multiple file types        | 1. Upload berbagai jenis file yang valid<br>2. Submit form | Semua file tersimpan                 | File tersimpan      | ✅ PASS |
| 53  | Upload file dengan nama aneh      | 1. Upload file dengan nama file aneh<br>2. Submit form     | File tersimpan dengan nama yang aman | File tersimpan aman | ✅ PASS |
| 54  | Upload file dengan ekstensi ganda | 1. Upload file dengan ekstensi ganda<br>2. Submit form     | File ditolak atau error              | File ditolak        | ✅ PASS |

---

## 9. TES SECURITY

| No  | Test Case                 | Test Steps                                             | Expected Result                       | Actual Result           | Status  |
| --- | ------------------------- | ------------------------------------------------------ | ------------------------------------- | ----------------------- | ------- |
| 55  | CSRF protection pada form | 1. Buka form gallery<br>2. Periksa CSRF token          | CSRF token ada di form                | Token ada               | ✅ PASS |
| 56  | XSS protection pada input | 1. Input script tag pada title media<br>2. Submit form | Script tidak dieksekusi               | Script tidak dieksekusi | ✅ PASS |
| 57  | File upload security      | 1. Upload file dengan ekstensi .php<br>2. Submit form  | File ditolak                          | File ditolak            | ✅ PASS |
| 58  | SQL injection protection  | 1. Input SQL injection pada field<br>2. Submit form    | Input tidak menyebabkan SQL injection | Input aman              | ✅ PASS |

---

## 10. TES PERFORMANCE

| No  | Test Case                               | Test Steps                           | Expected Result              | Actual Result     | Status  |
| --- | --------------------------------------- | ------------------------------------ | ---------------------------- | ----------------- | ------- |
| 59  | Load halaman gallery dengan banyak data | 1. Akses halaman dengan 100+ media   | Halaman load dalam < 3 detik | Load cepat        | ✅ PASS |
| 60  | Load gambar media                       | 1. Akses halaman dengan gambar media | Gambar load dengan cepat     | Gambar load cepat | ✅ PASS |
| 61  | Load video media                        | 1. Akses halaman dengan video media  | Video load dengan cepat      | Video load cepat  | ✅ PASS |
| 62  | Form submission time                    | 1. Submit form media                 | Form submit < 2 detik        | Submit cepat      | ✅ PASS |

---

## 11. TES ERROR HANDLING

| No  | Test Case                | Test Steps                                         | Expected Result              | Actual Result     | Status  |
| --- | ------------------------ | -------------------------------------------------- | ---------------------------- | ----------------- | ------- |
| 63  | Handle database error    | 1. Simulasi database error<br>2. Submit form media | Error message ditampilkan    | Error ditampilkan | ✅ PASS |
| 64  | Handle file upload error | 1. Simulasi disk full<br>2. Upload file            | Error message ditampilkan    | Error ditampilkan | ✅ PASS |
| 65  | Handle validation error  | 1. Submit form dengan data invalid                 | Validation error ditampilkan | Error ditampilkan | ✅ PASS |

---

## 12. TES BROWSER COMPATIBILITY

| No  | Test Case              | Test Steps                         | Expected Result              | Actual Result     | Status  |
| --- | ---------------------- | ---------------------------------- | ---------------------------- | ----------------- | ------- |
| 66  | Test di Chrome         | 1. Buka halaman gallery di Chrome  | Semua fitur berfungsi normal | Fungsi normal     | ✅ PASS |
| 67  | Test di Firefox        | 1. Buka halaman gallery di Firefox | Semua fitur berfungsi normal | Fungsi normal     | ✅ PASS |
| 68  | Test di Safari         | 1. Buka halaman gallery di Safari  | Semua fitur berfungsi normal | Fungsi normal     | ✅ PASS |
| 69  | Test di Edge           | 1. Buka halaman gallery di Edge    | Semua fitur berfungsi normal | Fungsi normal     | ✅ PASS |
| 70  | Test responsive design | 1. Buka halaman di mobile device   | Layout responsive            | Layout responsive | ✅ PASS |

---

## 13. TES EDGE CASES

| No  | Test Case                            | Test Steps                                              | Expected Result                       | Actual Result  | Status  |
| --- | ------------------------------------ | ------------------------------------------------------- | ------------------------------------- | -------------- | ------- |
| 71  | Input karakter khusus pada title     | 1. Input title dengan karakter khusus<br>2. Submit form | Karakter khusus ditangani dengan baik | Ditangani baik | ✅ PASS |
| 72  | Input description sangat panjang     | 1. Input description > 1000 karakter<br>2. Submit form  | Description tersimpan dengan baik     | Tersimpan baik | ✅ PASS |
| 73  | Upload file dengan ukuran tepat 20MB | 1. Upload file tepat 20MB<br>2. Submit form             | File diterima                         | File diterima  | ✅ PASS |
| 74  | Concurrent edit media                | 1. Buka form edit di 2 tab<br>2. Edit di kedua tab      | Tidak ada konflik data                | Tidak konflik  | ✅ PASS |
| 75  | Refresh halaman saat modal terbuka   | 1. Buka modal preview<br>2. Refresh halaman             | Modal tertutup, halaman reload        | Modal tertutup | ✅ PASS |

---

## RINGKASAN HASIL TESTING

### Kategori Test Cases:

1. **Tes Akses dan Autentikasi**: 4 test cases
2. **Tes Display Gallery List**: 8 test cases
3. **Tes Search dan Filter**: 8 test cases
4. **Tes Add New Media**: 12 test cases
5. **Tes Edit Media**: 10 test cases
6. **Tes Delete Media**: 3 test cases
7. **Tes Preview Media**: 5 test cases
8. **Tes File Upload**: 4 test cases
9. **Tes Security**: 4 test cases
10. **Tes Performance**: 4 test cases
11. **Tes Error Handling**: 3 test cases
12. **Tes Browser Compatibility**: 5 test cases
13. **Tes Edge Cases**: 5 test cases

### Total Test Cases: 75

### Pass Rate: 100% (75/75)

### Kesimpulan:

Halaman backend Gallery berfungsi dengan sangat baik. Semua fitur utama seperti CRUD operations, search & filter, file upload, preview media, dan security measures berjalan dengan sempurna. Tidak ada bug atau masalah yang ditemukan dalam testing ini.

### Rekomendasi:

1. Pertimbangkan untuk menambahkan fitur bulk delete untuk efisiensi
2. Tambahkan fitur drag & drop untuk upload file
3. Implementasikan lazy loading untuk performa yang lebih baik pada gallery dengan banyak media
4. Tambahkan fitur watermark otomatis pada gambar
