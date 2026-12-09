# LAPORAN FINAL PROJECT
# MATA KULIAH REKAYASA PERANGKAT LUNAK

**PERANCANGAN DAN IMPLEMENTASI SISTEM INFORMASI ABSENSI GURU BERBASIS WEB DENGAN VERIFIKASI GEOFENCING DAN PENGENALAN WAJAH**  
**Sistem Informasi Absensi Guru SD Muhammadiyah 25 Medan**

Disusun oleh:  
**Kelompok — Kelas TRPL**  
1. Leo Sahaputra Perangin Angin – 2405181041 *(Ketua Kelompok)*  
2. Afidah Hafizah Lubis – 2405181121  
3. Muhammad Hafitz Maulana – 240518101  
4. Rio Widha Wijaya – 2405181101  
5. Fikri Alkhairie Kaseamo Berutu – 2405181096  

**PROGRAM STUDI D4 TEKNOLOGI REKAYASA PERANGKAT LUNAK**  
**JURUSAN TEKNIK KOMPUTER DAN INFORMATIKA**  
**POLITEKNIK NEGERI MEDAN**  
**2026**

---

## IDENTITAS PROJECT

| Komponen | Keterangan |
|---|---|
| Judul project | Perancangan dan Implementasi Sistem Informasi Absensi Guru Berbasis Web dengan Verifikasi Geofencing dan Pengenalan Wajah pada SD Muhammadiyah 25 Medan |
| Nama aplikasi | Sistem Informasi Absensi Guru SD Muhammadiyah 25 Medan |
| Objek/studi kasus | SD Muhammadiyah 25 Medan |
| Lokasi objek | Kota Medan, Sumatera Utara *(simulasi uji geofencing: Gg. Susuk 5, Jl. Abdul Hakim, Medan Selayang, Kota Medan)* |
| Kelompok | Kelompok Leo Sahaputra Perangin Angin dkk. — Prodi D4 TRPL |
| Periode pengerjaan | November – Desember 2026 |
| Metode pengembangan | Iterative / Incremental (berbasis tahapan SDLC: Analisis SRS, Perancangan UML & ERD, Implementasi, dan Pengujian Black-Box) |
| Teknologi | PHP 8.2.12, CodeIgniter 4.7.0, MariaDB 10.4.32 (MySQLi), HTML5/CSS3/JavaScript, `face-api.js`, HTML5 Geolocation API, Dompdf 3.1, PhpSpreadsheet 5.12 |

---

## RINGKASAN EKSEKUTIF

Pencatatan kehadiran guru secara manual di SD Muhammadiyah 25 Medan menimbulkan berbagai kendala, antara lain risiko kesalahan rekapitulasi, sulitnya membedakan batas keterlambatan antara guru yang bertugas piket pagi (maksimal pukul 06.45 WIB) dan guru non-piket (maksimal pukul 07.00 WIB), serta lambatnya penyusunan laporan bulanan dan tahunan bagi Kepala Sekolah. Proyek ini bertujuan merancang dan membangun Sistem Informasi Absensi Guru berbasis web yang terpusat, akurat, dan responsif untuk perangkat ponsel maupun desktop.

Pengembangan dilakukan secara iteratif melalui tahapan analisis kebutuhan (*Software Requirements Specification*), perancangan UML dan ERD, implementasi menggunakan framework CodeIgniter 4.7.0 dan basis data MariaDB 10.4.32, serta pengujian *Black-Box*. Fitur utama yang berhasil diimplementasikan mencakup autentikasi berbasis peran (Operator, Guru, dan Kepala Sekolah dengan hak baca-saja), pencatatan kehadiran guru menggunakan verifikasi lokasi GPS (*geofencing* radius sekolah) dan pengenalan wajah (`face-api.js` 128-dimensi), penentuan status keterlambatan otomatis berdasarkan jadwal piket pagi/istirahat Senin–Sabtu (12 guru sesuai jadwal resmi TP 2026/2027), pengajuan izin/sakit beserta unggah lampiran, koreksi absensi dengan pencatatan *audit log*, serta rekapitulasi kehadiran mingguan, bulanan, dan tahunan yang dapat diekspor ke format PDF dan Excel.

Hasil pengujian *Black-Box* terhadap 14 skenario fungsional menunjukkan tingkat keberhasilan 100% (14 *Pass*, 0 *Fail*) setelah perbaikan 6 temuan bug selama proses pengembangan. Sistem dinilai layak digunakan sebagai pengganti absensi manual di lingkungan sekolah.

**Kata kunci:** Sistem Informasi Absensi, CodeIgniter 4, Geofencing, Pengenalan Wajah, Jadwal Piket Guru.

---

## DAFTAR ISI

- IDENTITAS PROJECT
- RINGKASAN EKSEKUTIF
- DAFTAR GAMBAR
- DAFTAR TABEL
- BAB I PENDAHULUAN
  - 1.1 Latar Belakang
  - 1.2 Identifikasi Masalah
  - 1.3 Rumusan Masalah
  - 1.4 Tujuan Project
  - 1.5 Manfaat Project
  - 1.6 Ruang Lingkup dan Batasan
  - 1.7 Metode Pengembangan Perangkat Lunak
  - 1.8 Sistematika Penulisan
- BAB II ANALISIS KEBUTUHAN PERANGKAT LUNAK
  - 2.1 Gambaran Umum Objek dan Proses Bisnis
  - 2.2 Teknik Pengumpulan Kebutuhan
  - 2.3 Analisis Proses Berjalan (*As-Is*)
  - 2.4 Permasalahan dan Kebutuhan Pengguna
  - 2.5 Identifikasi Aktor
  - 2.6 Kebutuhan Fungsional
  - 2.7 Kebutuhan Nonfungsional
  - 2.8 Aturan Bisnis dan Batasan Sistem
  - 2.9 Spesifikasi Kebutuhan Perangkat Lunak (SRS)
- BAB III PERANCANGAN PERANGKAT LUNAK
  - 3.1 Gambaran Solusi yang Diusulkan (*To-Be*)
  - 3.2 Use Case Diagram
  - 3.3 Deskripsi Use Case
  - 3.4 Activity Diagram
  - 3.5 Sequence Diagram
  - 3.6 Class Diagram
  - 3.7 Perancangan Basis Data dan ERD
  - 3.8 Perancangan Arsitektur Perangkat Lunak
  - 3.9 Perancangan Komponen dan Modul
  - 3.10 Perancangan Antarmuka (UI/UX)
  - 3.11 Traceability Kebutuhan ke Desain
- BAB IV IMPLEMENTASI PERANGKAT LUNAK
  - 4.1 Lingkungan Pengembangan
  - 4.2 Struktur Proyek dan Source Code
  - 4.3 Implementasi Basis Data
  - 4.4 Implementasi Fitur
  - 4.5 Implementasi Keamanan dan Validasi
  - 4.6 Kesesuaian Implementasi dengan Rancangan
- BAB V PENGUJIAN DAN EVALUASI
  - 5.1 Strategi Pengujian
  - 5.2 Black Box Testing
  - 5.3 Ringkasan Hasil Pengujian
  - 5.4 Temuan Bug dan Perbaikan
  - 5.5 Evaluasi terhadap Kebutuhan
  - 5.6 Keterbatasan Sistem
- BAB VI PENUTUP
  - 6.1 Kesimpulan
  - 6.2 Saran Pengembangan
- DAFTAR PUSTAKA
- LAMPIRAN

---

## DAFTAR GAMBAR

- Gambar 2.1 Flowchart Proses Berjalan (*As-Is*) Absensi Manual
- Gambar 3.1 Use Case Diagram Sistem Informasi Absensi Guru
- Gambar 3.2 Activity Diagram Pencatatan Kehadiran Guru
- Gambar 3.3 Sequence Diagram Login dan Catat Kehadiran (GPS & Wajah)
- Gambar 3.4 Class Diagram Sistem Informasi Absensi Guru
- Gambar 3.5 Entity Relationship Diagram (ERD)
- Gambar 3.6 Diagram Arsitektur Tiga Lapis (MVC CodeIgniter 4)

## DAFTAR TABEL

- Tabel 1.1 Identifikasi Masalah dan Dampaknya
- Tabel 2.1 Teknik Pengumpulan Kebutuhan
- Tabel 2.2 Identifikasi Aktor Sistem
- Tabel 2.3 Kebutuhan Fungsional Sistem (FR-01 s.d. FR-14)
- Tabel 2.4 Kebutuhan Nonfungsional Sistem (NFR-01 s.d. NFR-05)
- Tabel 3.1 Deskripsi Use Case Utama
- Tabel 3.2 Perancangan Tabel Basis Data
- Tabel 3.3 Perancangan Komponen dan Modul
- Tabel 3.4 Matriks Traceability Kebutuhan ke Desain
- Tabel 4.1 Lingkungan Pengembangan
- Tabel 4.2 Daftar Implementasi Fitur Sistem
- Tabel 5.1 Hasil Pengujian Black-Box
- Tabel 5.2 Ringkasan Hasil Pengujian
- Tabel 5.3 Temuan Bug dan Perbaikan
- Tabel L.1 Format Logbook Mingguan
- Tabel L.2 Pembagian Tugas dan Kontribusi Anggota

---

## BAB I PENDAHULUAN

### 1.1 Latar Belakang

Pengelolaan kehadiran tenaga pendidik merupakan komponen penting dalam menjamin kedisiplinan dan kelancaran kegiatan belajar mengajar di tingkat sekolah dasar. Di SD Muhammadiyah 25 Medan, terdapat aturan jadwal kehadiran yang bervariasi setiap harinya dari Senin hingga Sabtu sesuai dokumen *Jadwal Piket Guru SD Muhammadiyah 25 Medan Tahun Pelajaran 2026/2027* (tertanggal 21 Juli 2026, ditandatangani Kepala Sekolah Lidya Zahara, S.Pd). Guru yang bertugas piket pagi di gerbang depan wajib hadir paling lambat pukul 06.45 WIB, sedangkan guru yang tidak bertugas piket pagi wajib hadir paling lambat pukul 07.00 WIB.

Pencatatan kehadiran yang masih dilakukan secara manual pada buku presensi menimbulkan sejumlah permasalahan operasional. Operator sekolah harus memeriksa kesesuaian jam datang setiap guru terhadap jadwal piket harian secara manual, merekapitulasi data bulanan satu per satu, dan menyimpan surat izin/sakit secara fisik yang rentan tercecer. Di sisi lain, Kepala Sekolah memerlukan akses cepat terhadap laporan rekapitulasi kehadiran secara berkala tanpa risiko mengubah data operasional.

Oleh karena itu, diperlukan sebuah Sistem Informasi Absensi Guru berbasis web yang mengotomatisasi pencatatan kehadiran dengan waktu server, memastikan kehadiran benar-benar dilakukan di lingkungan sekolah melalui validasi lokasi GPS (*geofencing*) dan verifikasi biometrik wajah (`face-api.js`), serta menyediakan rekapitulasi otomatis mingguan, bulanan, dan tahunan yang dapat diekspor ke PDF dan Excel.

### 1.2 Identifikasi Masalah

**Tabel 1.1 Identifikasi Masalah dan Dampaknya**

| No. | Permasalahan | Dampak |
|---|---|---|
| 1 | Pencatatan kehadiran guru masih dilakukan secara manual pada lembar kertas. | Rentan terjadi manipulasi jam datang, tulisan tidak terbaca, serta berkas fisik mudah rusak atau hilang. |
| 2 | Penentuan keterlambatan bergantung pada jadwal piket pagi (06.45 WIB) dan non-piket (07.00 WIB) yang berbeda tiap hari. | Operator kesulitan memeriksa keterlambatan secara akurat setiap hari sehingga rawan terjadi kesalahan klasifikasi status *Hadir* vs *Terlambat*. |
| 3 | Pengajuan izin/sakit dan berkas lampiran belum terintegrasi dengan data absensi. | Proses persetujuan dan sinkronisasi status izin/sakit ke rekap kehadiran memakan waktu lama dan tidak memiliki jejak perubahan (*audit log*). |
| 4 | Penyusunan rekap mingguan, bulanan, dan tahunan masih dilakukan secara manual. | Keterlambatan pelaporan kepada Kepala Sekolah dan tingginya beban kerja administratif operator. |

### 1.3 Rumusan Masalah

1. Bagaimana merancang dan membangun sistem absensi guru berbasis web yang mampu mencatat kehadiran secara akurat berdasarkan jadwal piket harian dan waktu server?
2. Bagaimana memastikan bahwa absensi guru hanya dapat dilakukan di lingkungan sekolah serta oleh guru yang bersangkutan?
3. Bagaimana menyediakan pengelolaan izin/sakit, koreksi absensi berjejak (*audit log*), pembatasan hak akses Kepala Sekolah (baca-saja), serta rekapitulasi laporan mingguan, bulanan, dan tahunan dalam format PDF dan Excel?

### 1.4 Tujuan Project

1. Membangun Sistem Informasi Absensi Guru SD Muhammadiyah 25 Medan berbasis web yang responsif menggunakan CodeIgniter 4 dan MariaDB.
2. Menerapkan penentuan status kehadiran otomatis (*Hadir*/*Terlambat*) sesuai jadwal piket pagi (06.45 WIB) dan jadwal normal (07.00 WIB) untuk 12 guru resmi sesuai jadwal piket TP 2026/2027.
3. Menerapkan validasi lokasi berbasis GPS (*geofencing* radius sekolah) dan verifikasi pengenalan wajah berbasis `face-api.js` pada proses absensi masuk.
4. Menyediakan modul pengajuan izin/sakit dengan lampiran, persetujuan dan koreksi oleh Operator yang tercatat di *audit log*, serta laporan rekapitulasi mingguan, bulanan, dan tahunan dalam format PDF dan Excel yang dapat dipantau secara baca-saja oleh Kepala Sekolah.

### 1.5 Manfaat Project

- **Bagi Guru:** Mempermudah pencatatan kehadiran langsung dari ponsel/browser maksimal dalam beberapa klik, melihat jadwal piket pribadi, melihat riwayat kehadiran dengan filter tanggal, serta mengajukan izin/sakit beserta lampiran surat secara daring.
- **Bagi Operator Sekolah:** Mengurangi beban rekapitulasi manual, mempermudah pengelolaan data guru dan jadwal piket, menyediakan kontrol persetujuan izin dan koreksi absensi yang tercatat pada *audit log*, serta menghasilkan laporan PDF/Excel secara instan.
- **Bagi Kepala Sekolah:** Memperoleh transparansi pemantauan kehadiran harian dan rekapitulasi mingguan/bulanan/tahunan secara *real-time* dengan hak akses baca-saja yang aman.
- **Bagi Mahasiswa:** Menerapkan prinsip Rekayasa Perangkat Lunak secara utuh mulai dari analisis kebutuhan (SRS), pemodelan UML/ERD, implementasi aplikasi web modern, hingga pengujian *Black-Box*.

### 1.6 Ruang Lingkup dan Batasan

**Termasuk dalam ruang lingkup versi ini:**
- Autentikasi (login/logout) dan otorisasi berbasis 3 peran: **Operator**, **Guru**, dan **Kepala Sekolah** (baca-saja).
- Pengelolaan data akun & profil guru, jadwal piket pagi & istirahat tangga (Senin–Sabtu), serta pengaturan aturan jam masuk, toleransi, dan koordinat *geofencing* sekolah.
- Pencatatan absensi masuk guru (maksimal 1 kali per hari) menggunakan waktu server, validasi GPS (*geofencing* Haversine), dan verifikasi wajah (`face-api.js` 128-dimensi).
- Pengajuan izin/sakit oleh guru lengkap dengan unggah lampiran (JPG/PNG/PDF maks. 2 MB), persetujuan/penolakan serta koreksi absensi oleh Operator, dan pencatatan *audit log*.
- Riwayat kehadiran pribadi (dengan filter rentang tanggal) serta rekapitulasi **mingguan, bulanan, dan tahunan** disertai filter nama/NIP dan ekspor **PDF** serta **Excel (.xlsx)**.

**Di luar ruang lingkup versi ini:**
- Absensi pulang (sesuai kesepakatan pengguna, difokuskan pada absensi masuk dan lampiran).
- Integrasi mesin *fingerprint* fisik, sistem penggajian (*payroll*), notifikasi WhatsApp otomatis, serta pencatatan pengawasan shalat duha/dzuhur.

### 1.7 Metode Pengembangan Perangkat Lunak

Proyek dikembangkan menggunakan pendekatan **Iterative / Incremental SDLC** yang dibagi dalam empat fase terstruktur:
1. **Fase Analisis Kebutuhan:** Penyusunan dokumen *Software Requirements Specification* (SRS) berdasarkan dokumen jadwal piket resmi dan studi kebutuhan operasional sekolah.
2. **Fase Perancangan:** Pemodelan sistem menggunakan UML (*Use Case*, *Activity*, *Sequence*, *Class Diagram*), perancangan basis data relasional (ERD), dan perancangan antarmuka *mobile-first*.
3. **Fase Implementasi Bertahap:** Pengembangan modul inti (autentikasi, data guru, jadwal piket, absensi, izin, laporan) dilanjutkan iterasi penambahan fitur validasi *geofencing*, `face-api.js`, unggah/unduh lampiran, pembatasan baca-saja Kepala Sekolah, sinkronisasi 12 guru jadwal piket resmi, serta rekap mingguan/bulanan/tahunan.
4. **Fase Pengujian dan Evaluasi:** Verifikasi sintaks, pengujian *Black-Box* end-to-end seluruh endpoint peran pada lingkungan lokal, dan perbaikan bug yang ditemukan.

Alasan pemilihan metode iteratif adalah fleksibilitasnya untuk mengakomodasi penyempurnaan kebutuhan dari pemangku kepentingan (seperti penambahan *geofencing*, `face-api.js`, dan rekap mingguan/tahunan) tanpa merombak arsitektur dasar.

### 1.8 Sistematika Penulisan

- **BAB I PENDAHULUAN:** Latar belakang, identifikasi masalah, rumusan masalah, tujuan, manfaat, ruang lingkup, metode pengembangan, dan sistematika penulisan.
- **BAB II ANALISIS KEBUTUHAN PERANGKAT LUNAK:** Gambaran umum objek, teknik pengumpulan kebutuhan, proses berjalan (*As-Is*), aktor, kebutuhan fungsional dan nonfungsional, serta aturan bisnis.
- **BAB III PERANCANGAN PERANGKAT LUNAK:** Solusi usulan (*To-Be*), diagram UML, perancangan basis data (ERD), arsitektur MVC, modul, antarmuka UI/UX, dan matriks *traceability*.
- **BAB IV IMPLEMENTASI PERANGKAT LUNAK:** Lingkungan pengembangan, struktur kode, implementasi basis data, fitur, keamanan, dan kesesuaian terhadap rancangan.
- **BAB V PENGUJIAN DAN EVALUASI:** Strategi uji, tabel *Black-Box Testing*, ringkasan hasil, temuan bug dan perbaikan, evaluasi kebutuhan, serta keterbatasan sistem.
- **BAB VI PENUTUP:** Kesimpulan dan saran pengembangan lanjutan.

---

## BAB II ANALISIS KEBUTUHAN PERANGKAT LUNAK

### 2.1 Gambaran Umum Objek dan Proses Bisnis

SD Muhammadiyah 25 Medan merupakan lembaga pendidikan tingkat sekolah dasar di Kota Medan yang menjalankan hari kerja **Senin hingga Sabtu**. Proses bisnis presensi melibatkan tiga pihak utama: **Guru** yang melaksanakan tugas mengajar serta piket pagi/istirahat, **Operator Sekolah** yang mengelola administrasi kepegawaian, jadwal piket, izin, koreksi absensi, dan laporan, serta **Kepala Sekolah** (Lidya Zahara, S.Pd) yang memantau tingkat kedisiplinan guru melalui rekapitulasi laporan.

### 2.2 Teknik Pengumpulan Kebutuhan

Sesuai catatan validasi pada dokumen SRS, pengumpulan kebutuhan dilakukan melalui **analisis dokumen resmi sekolah** dan **diskusi penyelarasan kebutuhan proyek**. Tidak dibuat data wawancara fiktif; parameter kebijakan yang belum dikonfirmasi langsung ke sekolah ditandai sebagai asumsi terukur yang dapat dikonfigurasi melalui menu Pengaturan Operator.

**Tabel 2.1 Teknik Pengumpulan Kebutuhan**

| Teknik | Tanggal | Narasumber/Objek | Temuan Utama |
|---|---|---|---|
| Analisis Dokumen | 21 Juli 2026 *(tanggal dokumen)* / Nov 2026 *(analisis)* | Dokumen *Jadwal Piket Guru SD Muhammadiyah 25 Medan TP 2026/2027* | Ditetapkan 12 guru pada jadwal piket Senin–Sabtu, terbagi atas Piket Pagi di Gerbang Depan (batas 06.45 WIB, 4 guru/hari) dan Piket Istirahat di Tangga (2 guru/hari, tidak mengubah batas datang). Guru non-piket datang maksimal 07.00 WIB. |
| Analisis Proposal & SRS | November 2026 | Dokumen Proposal & SRS Minggu ke-2 | Kebutuhan inti mencakup 3 peran (Operator, Guru, Kepsek baca-saja), 12 kebutuhan fungsional (FR-01 s.d. FR-12), audit log, serta ekspor PDF/Excel. |
| Evaluasi Iteratif Pemangku Kepentingan | Nov – Des 2026 | Pengujian Prototipe & Kebutuhan Tambahan | Penambahan validasi lokasi sekolah (*geofencing* GPS), verifikasi wajah (`face-api.js`), unggah/unduh lampiran izin, dan dukungan rekap Mingguan, Bulanan, serta Tahunan. |

### 2.3 Analisis Proses Berjalan (*As-Is*)

Pada kondisi berjalan sebelum sistem diterapkan, guru datang ke sekolah dan menandatangani buku kehadiran manual. Pada akhir bulan, Operator menyalin data dari buku absensi ke lembar kerja, mencocokkan secara manual dengan jadwal piket, dan menyusun laporan bagi Kepala Sekolah.

![Gambar 2.1 Flowchart Proses Berjalan (As-Is) Absensi Manual](laporan_gambar/gambar_2_1_flowchart_as_is.png)
*Gambar 2.1 Flowchart Proses Berjalan (As-Is) Absensi Manual*

### 2.4 Permasalahan dan Kebutuhan Pengguna

- **Guru** membutuhkan cara absensi cepat melalui perangkat pribadi yang otomatis membaca status piket hari berjalan, serta riwayat kehadiran dan pengajuan izin daring.
- **Operator Sekolah** membutuhkan kontrol penuh atas data guru, jadwal piket, validasi pengajuan izin, koreksi absensi yang tercatat pada *audit log*, pengaturan aturan jam/lokasi, dan rekap otomatis.
- **Kepala Sekolah** membutuhkan tampilan ringkasan dan laporan rekap mingguan/bulanan/tahunan secara baca-saja tanpa tombol ubah atau hapus.

### 2.5 Identifikasi Aktor

**Tabel 2.2 Identifikasi Aktor Sistem**

| Aktor | Deskripsi | Tanggung Jawab / Hak Akses |
|---|---|---|
| **Operator** | Staf administrasi sekolah (tidak ada peran Admin terpisah). | Akses penuh: kelola akun & data guru, jadwal piket, aturan absensi & geofence, setujui/tolak izin, koreksi absensi, lihat lampiran & audit log, rekap & ekspor laporan. |
| **Guru** | Tenaga pendidik SD Muhammadiyah 25 Medan. | Akses data pribadi: daftar wajah, cek lokasi & catat kehadiran (maks. 1x/hari), lihat jadwal piket pribadi, lihat riwayat dengan filter tanggal, ajukan izin/sakit + lampiran, ubah kata sandi. |
| **Kepala Sekolah** | Pimpinan sekolah (pemantau kedisiplinan). | Akses **baca-saja**: melihat ringkasan harian, rekap mingguan/bulanan/tahunan, serta mencetak/mengekspor laporan PDF/Excel tanpa hak ubah/hapus. |

### 2.6 Kebutuhan Fungsional

**Tabel 2.3 Kebutuhan Fungsional Sistem**

| ID | Kebutuhan Fungsional | Aktor | Prioritas |
|---|---|---|---|
| FR-01 | Sistem menyediakan login dan logout serta membatasi akses halaman berdasarkan peran pengguna. | Semua | Must |
| FR-02 | Operator dapat menambah, mengubah, mereset data wajah, menonaktifkan, dan menghapus akun/data guru. | Operator | Must |
| FR-03 | Guru dapat mencatat kehadiran masuk (maksimal 1 kali per hari) dengan penentuan batas datang otomatis dari jadwal piket hari itu (06.45 piket pagi / 07.00 non-piket). | Guru | Must |
| FR-04 | Guru dapat mengajukan izin/sakit beserta alasan dan berkas lampiran (JPG/PNG/PDF maks. 2 MB). | Guru | Should |
| FR-05 | Operator dapat memeriksa, menyetujui/menolak pengajuan izin (otomatis sinkron ke tabel absensi), dan mengoreksi catatan absensi dengan pencatatan audit log. | Operator | Must |
| FR-06 | Sistem menampilkan riwayat kehadiran pribadi (filter rentang tanggal) dan rekap kehadiran (filter periode mingguan/bulanan/tahunan dan pencarian nama/NIP guru). | Guru, Operator, Kepsek | Must |
| FR-07 | Sistem dapat mengekspor laporan rekapitulasi ke format PDF dan Excel (`.xlsx`) sesuai periode dan filter aktif. | Operator, Kepsek | Should |
| FR-08 | Operator dapat mengatur aturan absensi (batas datang piket, batas datang normal, jam pulang, toleransi menit, serta koordinat & radius geofence sekolah). | Operator | Must |
| FR-09 | Kepala Sekolah dapat melihat ringkasan dan rekap laporan secara baca-saja tanpa akses ubah/hapus data. | Kepala Sekolah | Should |
| FR-10 | Operator dapat melihat *audit log* aktivitas penting (pengguna, aksi, modul, detail perubahan, dan waktu). | Operator | Should |
| FR-11 | Operator dapat mengelola jadwal piket guru (piket pagi gerbang dan piket istirahat tangga) untuk Senin–Sabtu. | Operator | Must |
| FR-12 | Guru dapat melihat jadwal piket miliknya (tugas hari ini dan jadwal mingguan) pada Beranda Guru. | Guru | Should |
| FR-13* | Sistem memvalidasi lokasi GPS guru terhadap koordinat & radius sekolah (*geofencing*) sebelum menyimpan absensi. | Guru | Must |
| FR-14* | Sistem memverifikasi identitas guru menggunakan *face descriptor* 128-dimensi (`face-api.js`) sebelum menyimpan absensi. | Guru | Must |

*\*FR-13 dan FR-14 merupakan penyempurnaan iteratif atas permintaan pemangku kepentingan untuk memperkuat keabsahan kehadiran.*

### 2.7 Kebutuhan Nonfungsional

**Tabel 2.4 Kebutuhan Nonfungsional Sistem**

| ID | Kategori | Pernyataan Kebutuhan | Cara Verifikasi |
|---|---|---|---|
| NFR-01 | Security | Kata sandi disimpan menggunakan hash `bcrypt`; proteksi CSRF aktif pada setiap request POST; otorisasi peran dicek di sisi server pada setiap permintaan. | Inspeksi tabel `pengguna`, pengujian akses silang peran (Kepsek → route Operator harus ditolak/302), dan uji CSRF. |
| NFR-02 | Usability | Antarmuka responsif (*mobile-first*) untuk ponsel dan desktop dengan warna status konsisten (Hadir hijau, Terlambat kuning, Izin/Sakit biru, Alpa merah). | Inspeksi visual antarmuka pada layar desktop dan tampilan mobile. |
| NFR-03 | Reliability | Validasi input sisi server (duplikat username, absen ganda, format/ukuran file lampiran, koordinat GPS, dan descriptor wajah). | Pengujian skenario input tidak valid pada *Black-Box Testing*. |
| NFR-04 | Performance | Pemuatan halaman rekap dan ekspor laporan berjalan lancar dan responsif (target ≤ 3 detik pada data operasional sekolah). | Pengukuran waktu respons HTTP pada endpoint `/operator/rekap` dan ekspor PDF/Excel. |
| NFR-05 | Privacy | Data kehadiran dan berkas lampiran disimpan di direktori `writable/uploads` (bukan folder publik langsung) dan hanya dapat diakses oleh pengguna terautentikasi. | Pengujian akses langsung ke `/guru/lampiran/{file}` tanpa sesi login (ditolak/redirect ke `/login`). |

### 2.8 Aturan Bisnis dan Batasan Sistem

- Satu guru hanya diperbolehkan memiliki satu catatan absensi per tanggal.
- Hari kerja operasional mengikuti jadwal piket Senin–Sabtu; batas datang piket pagi 06.45 WIB dan non-piket 07.00 WIB ditambah toleransi (default 0 menit, dapat diatur Operator).
- Status absensi terdiri atas: `Hadir`, `Terlambat`, `Izin`, `Sakit`, dan `Alpa`.
- Pengajuan izin/sakit yang disetujui Operator otomatis memperbarui/membuat baris absensi pada rentang tanggal yang diajukan.
- Guru tidak dapat mengubah atau menghapus catatan absensi yang sudah tersimpan; koreksi hanya dilakukan oleh Operator dan tercatat pada `audit_log`.
- Akses kamera dan GPS melalui browser ponsel memerlukan protokol HTTPS saat dideploy ke jaringan publik (untuk pengujian lokal dapat berjalan pada `http://localhost:8080`).

### 2.9 Spesifikasi Kebutuhan Perangkat Lunak (SRS)

Seluruh kebutuhan pada Tabel 2.3 dan Tabel 2.4 mengacu langsung pada dokumen *SRS Sistem Informasi Absensi Guru SD Muhammadiyah 25* (Minggu ke-2) yang telah disempurnakan dengan fitur verifikasi lokasi GPS, pengenalan wajah, unggah/unduh lampiran, serta rekapitulasi tiga periode (mingguan, bulanan, tahunan).

---

## BAB III PERANCANGAN PERANGKAT LUNAK

### 3.1 Gambaran Solusi yang Diusulkan (*To-Be*)

Sistem yang diusulkan menggantikan buku absensi manual dengan aplikasi web responsif berbasis CodeIgniter 4. Guru login melalui browser, membuka menu absensi untuk verifikasi lokasi GPS dalam radius sekolah, lalu melakukan verifikasi wajah melalui kamera. Server mengambil waktu sistem secara langsung, memeriksa jadwal piket pagi hari tersebut, menentukan status `Hadir` atau `Terlambat`, menyimpan bukti foto, dan mencatat ke *audit log*. Operator mengelola guru, jadwal piket, izin/sakit, koreksi absen, serta mengekspor rekap mingguan/bulanan/tahunan yang juga dapat dipantau secara baca-saja oleh Kepala Sekolah.

### 3.2 Use Case Diagram

![Gambar 3.1 Use Case Diagram Sistem Informasi Absensi Guru](laporan_gambar/gambar_3_1_use_case.png)
*Gambar 3.1 Use Case Diagram Sistem Informasi Absensi Guru*

### 3.3 Deskripsi Use Case

**Tabel 3.1 Deskripsi Use Case Utama**

| ID / Nama Use Case | Aktor | Prakondisi | Alur Utama | Kondisi Akhir |
|---|---|---|---|---|
| UC-01 Login / Logout | Semua | Akun terdaftar & berstatus aktif. | Pengguna memilih tab peran (Guru/Operator), memasukkan username/NIP dan kata sandi, sistem memverifikasi hash `bcrypt` dan membuat sesi. | Pengguna diarahkan ke beranda sesuai peran. |
| UC-03 Catat Kehadiran | Guru | Guru sudah login dan belum absen hari ini. | 1) Guru buka Cek Lokasi (GPS). 2) Jika dalam radius sekolah, lanjut ke Rekam Muka (`face-api.js`). 3) Sistem memvalidasi ulang geofence & jarak Euclidean wajah (`≤ 0.6`). 4) Sistem cek jadwal piket pagi hari itu (06.45 vs 07.00), menentukan status Hadir/Terlambat, lalu menyimpan ke DB. | Catatan absensi, foto bukti, dan audit log tersimpan. |
| UC-04 Ajukan Izin / Sakit | Guru | Guru sudah login. | Guru memilih jenis (Izin/Sakit), rentang tanggal, alasan, dan lampiran opsional (JPG/PNG/PDF ≤ 2 MB), lalu mengirim pengajuan. | Pengajuan tersimpan dengan status `Menunggu`. |
| UC-05 Setujui / Tolak Izin & Koreksi | Operator | Operator login; ada pengajuan atau data absensi perlu dikoreksi. | Operator memeriksa pengajuan/lampiran lalu klik Setujui/Tolak (jika disetujui, status absensi pada rentang tanggal disinkronkan), atau mengubah status absensi pada tab Koreksi. | Status pengajuan/absensi diperbarui dan tercatat pada `audit_log`. |
| UC-06 & UC-07 Rekap & Ekspor Laporan | Operator, Kepsek | Pengguna login sebagai Operator/Kepsek. | Pengguna memilih periode (Mingguan, Bulanan, atau Tahunan), opsional memfilter nama/NIP guru, lalu klik unduh PDF atau Excel. | Tabel/grafik tampil sesuai filter dan file PDF/Excel terunduh. |

### 3.4 Activity Diagram

![Gambar 3.2 Activity Diagram Pencatatan Kehadiran Guru](laporan_gambar/gambar_3_2_activity.png)
*Gambar 3.2 Activity Diagram Pencatatan Kehadiran Guru*

### 3.5 Sequence Diagram

![Gambar 3.3 Sequence Diagram Login dan Catat Kehadiran](laporan_gambar/gambar_3_3_sequence.png)
*Gambar 3.3 Sequence Diagram Login dan Catat Kehadiran (GPS & Wajah)*

### 3.6 Class Diagram

![Gambar 3.4 Class Diagram Sistem Informasi Absensi Guru](laporan_gambar/gambar_3_4_class.png)
*Gambar 3.4 Class Diagram Sistem Informasi Absensi Guru*

### 3.7 Perancangan Basis Data dan ERD

![Gambar 3.5 Entity Relationship Diagram (ERD)](laporan_gambar/gambar_3_5_erd.png)
*Gambar 3.5 Entity Relationship Diagram (ERD)*

**Tabel 3.2 Perancangan Tabel Basis Data**

| Tabel | Primary Key | Atribut Penting | Relasi |
|---|---|---|---|
| `pengguna` | `id` | `username` (Unique), `password` (Bcrypt), `role` (`operator`/`guru`/`kepsek`), `status_aktif` | 1:1 ke `guru`, 1:N ke `audit_log` |
| `guru` | `id_guru` | `id_pengguna`, `nip`, `nama_lengkap`, `jabatan`, `no_hp`, `face_descriptor`, `foto_wajah` | FK `id_pengguna` → `pengguna.id` |
| `jadwal_piket` | `id_piket` | `id_guru`, `hari` (Senin–Sabtu), `jenis_piket` (`piket_pagi`/`piket_istirahat`) | FK `id_guru` → `guru.id_guru` |
| `aturan_absensi` | `id_aturan` | `jam_masuk_piket`, `jam_masuk_normal`, `jam_pulang`, `toleransi_menit`, `latitude_sekolah`, `longitude_sekolah`, `radius_meter` | 1:N ke `absensi` |
| `absensi` | `id` | `id_guru`, `id_aturan`, `tanggal`, `waktu_masuk`, `status`, `lat_absen`, `lng_absen`, `jarak_meter`, `skor_wajah`, `foto_capture`, `lampiran`, `keterangan` | FK `id_guru` → `guru.id_guru`, FK `id_aturan` → `aturan_absensi.id_aturan` |
| `pengajuan_izin` | `id` | `id_guru`, `tanggal_mulai`, `tanggal_selesai`, `jenis`, `alasan`, `lampiran`, `status_persetujuan`, `diproses_oleh` | FK `id_guru` → `guru.id_guru`, FK `diproses_oleh` → `pengguna.id` |
| `audit_log` | `id` | `id_pengguna`, `aksi`, `modul`, `detail_perubahan`, `ip_address`, `waktu` | FK `id_pengguna` → `pengguna.id` |

### 3.8 Perancangan Arsitektur Perangkat Lunak

Aplikasi menerapkan arsitektur **Model-View-Controller (MVC)** tiga lapis di atas CodeIgniter 4:
1. **Presentation Layer (Views & Assets):** Template PHP responsif (*mobile-first*), CSS kustom (`custom.css`), JavaScript (`app.js`), serta model AI sisi klien (`face-api.js`) dan HTML5 Geolocation API.
2. **Application Layer (Routes, Filters, Controllers, Helpers):** Middleware `AuthFilter`, `RoleFilter`, dan `CSRF` memeriksa setiap permintaan sebelum diproses oleh `AuthController`, `GuruController`, `OperatorController`, dan `Files`.
3. **Data Layer (Models & MariaDB):** Query terstruktur melalui CodeIgniter Model (`AbsensiModel`, `GuruModel`, `JadwalPiketModel`, dll.) yang terhubung ke basis data `db_absensi_sdm25` dan penyimpanan berkas `writable/uploads`.

![Gambar 3.6 Diagram Arsitektur Tiga Lapis (MVC CodeIgniter 4)](laporan_gambar/gambar_3_6_arsitektur.png)
*Gambar 3.6 Diagram Arsitektur Tiga Lapis (MVC CodeIgniter 4)*

### 3.9 Perancangan Komponen dan Modul

**Tabel 3.3 Perancangan Komponen dan Modul**

| Modul / Komponen | Tanggung Jawab | Input | Output / Komunikasi |
|---|---|---|---|
| `AuthController` | Autentikasi login/logout dan pengalihan halaman sesuai peran. | Username/NIP, password, tab peran | Sesi login, redirect ke `/guru/beranda` atau `/operator/beranda` |
| `GuruController` | Beranda guru, cek lokasi, rekam muka, submit absensi, riwayat, izin, profil, daftar wajah, unggah lampiran. | Koordinat GPS, descriptor 128-d, foto base64, form izin, file lampiran | View HTML atau JSON status + pesan validasi |
| `OperatorController` | Beranda ringkasan, CRUD guru, jadwal piket, persetujuan izin, koreksi absen, rekap (mingguan/bulanan/tahunan), ekspor PDF/Excel, pengaturan aturan. | Form guru, jadwal, keputusan izin, koreksi, filter periode/nama | View HTML, berkas `.pdf` (Dompdf), berkas `.xlsx` (PhpSpreadsheet) |
| `Files` | Mengunduh berkas lampiran secara aman dari `writable/uploads/lampiran`. | Nama berkas (disanitasi dengan `basename`) | Stream unduhan file atau HTTP 404 |
| `AuthFilter` & `RoleFilter` | Validasi sesi login dan hak akses peran (`guru`, `operator`, `kepsek`). | Request HTTP & data sesi | Lanjut ke controller atau redirect/HTTP 401/403 |

### 3.10 Perancangan Antarmuka (UI/UX)

Antarmuka dirancang dengan pendekatan *mobile-first* (lebar kontainer 460px terpusat pada layar desktop dan penuh pada layar ponsel) menggunakan palet warna hijau zamrud (`#136B3D`) dan aksen emas (`#F5C400`) khas Muhammadiyah:
- **Layar 1 (Login):** Dilengkapi latar belakang foto sekolah dengan animasi gerak halus (*Ken Burns*), tab pilihan **Guru** dan **Operator**, serta pesan umpan balik kesalahan kredensial.
- **Layar 2 (Beranda Guru):** Menampilkan sapaan waktu, tanggal, status kehadiran hari ini, info batas datang piket/normal, tombol utama **Absen masuk sekarang**, kartu **Jadwal piket saya**, dan ringkasan kehadiran bulan ini.
- **Layar 2a & 2b (Cek Lokasi & Rekam Muka):** Pengecekan jarak GPS real-time terhadap sekolah, diikuti kamera oval dengan deteksi `face-api.js`.
- **Layar 3 (Riwayat & Pengajuan Izin):** Dua tab terpisah (Riwayat dengan filter rentang tanggal; Pengajuan Izin/Sakit dengan unggah lampiran dan tautan lihat lampiran).
- **Layar 4–8 (Panel Operator & Kepsek):** Navigasi bawah (*bottom navigation*) yang otomatis menyesuaikan peran—Kepala Sekolah hanya melihat tab **Beranda** dan **Rekap**, sedangkan Operator memiliki akses penuh ke **Beranda**, **Guru**, **Jadwal**, **Persetujuan** (Izin/Koreksi/Audit Log), **Rekap** (Mingguan/Bulanan/Tahunan + PDF/Excel), dan **Pengaturan**.

### 3.11 Traceability Kebutuhan ke Desain

**Tabel 3.4 Matriks Traceability Kebutuhan ke Desain**

| ID Kebutuhan | Use Case / Diagram | Modul / Halaman Terkait |
|---|---|---|
| FR-01 | UC-01 Login / Logout | `AuthController`, `AuthFilter`, `RoleFilter`, `auth/login.php` |
| FR-02 | UC-02 Kelola Akun & Data Guru | `OperatorController::dataGuru/simpanGuru/hapusGuru`, `operator/data_guru.php` |
| FR-03, FR-13, FR-14 | UC-03 Catat Kehadiran (GPS & Wajah) | `GuruController::cekLokasi/rekamMuka/submitAbsen`, `guru/cek_lokasi.php`, `guru/rekam_muka.php` |
| FR-04 | UC-04 Ajukan Izin / Sakit & Lampiran | `GuruController::ajukanIzin/uploadLampiran`, `Files::downloadLampiran`, `guru/riwayat.php` |
| FR-05 | UC-05 Setujui/Tolak Izin & Koreksi | `OperatorController::prosesIzin/koreksiAbsen`, `operator/persetujuan.php` |
| FR-06 | UC-06 Lihat Riwayat & Rekap | `AbsensiModel`, `GuruController::riwayat`, `OperatorController::rekap`, `operator/rekap.php` |
| FR-07 | UC-07 Ekspor Laporan PDF/Excel | `OperatorController::exportPdf/exportExcel`, `operator/export_pdf.php` |
| FR-08 | UC-08 Atur Aturan Absensi | `OperatorController::pengaturan/simpanPengaturan`, `operator/pengaturan.php` |
| FR-09 | UC-06 & UC-07 (Kepsek Baca-Saja) | `Config/Routes.php` (`role:operator` vs `role:operator,kepsek`), `partials/nav_operator.php` |
| FR-10 | UC-10 Lihat Audit Log | `AuditLogModel`, `OperatorController::persetujuan/pengaturan`, `operator/persetujuan.php` |
| FR-11 | UC-09 Kelola Jadwal Piket | `JadwalPiketModel`, `OperatorController::jadwalPiket/simpanJadwal/hapusJadwal`, `operator/jadwal_piket.php` |
| FR-12 | UC-11 Lihat Jadwal Piket Pribadi | `GuruController::beranda`, `guru/beranda.php` |

---

## BAB IV IMPLEMENTASI PERANGKAT LUNAK

### 4.1 Lingkungan Pengembangan

**Tabel 4.1 Lingkungan Pengembangan**

| Komponen | Teknologi / Versi | Keterangan |
|---|---|---|
| Bahasa pemrograman | PHP 8.2.12 (CLI & Built-in Server) | Runtime utama aplikasi server-side (XAMPP). |
| Framework / library | CodeIgniter 4.7.0, Dompdf 3.1, PhpSpreadsheet 5.12, `face-api.js` | Framework MVC, ekspor PDF, ekspor Excel, dan deteksi biometrik wajah sisi klien. |
| DBMS | MariaDB 10.4.32 (driver MySQLi) | Penyimpanan basis data relasional `db_absensi_sdm25`. |
| Tools pendukung | Composer, XAMPP, Chrome DevTools, Git, Visual Studio Code | Manajemen dependensi, server lokal, debugging, dan pengujian. |

### 4.2 Struktur Proyek dan Source Code

```text
Absensi-SD-Muhammadiyah-25/
├── app/
│   ├── Config/         # Routes.php, Filters.php, Database.php, Session.php
│   ├── Controllers/    # AuthController, GuruController, OperatorController, Files
│   ├── Database/
│   │   ├── Migrations/ # 8 file migrasi tabel (termasuk AddLampiranToAbsensi)
│   │   └── Seeds/      # PenggunaSeeder, GuruSeeder (15 guru), JadwalPiketSeeder (36 jadwal), AturanAbsensiSeeder
│   ├── Filters/        # AuthFilter.php, RoleFilter.php
│   ├── Helpers/        # Helper tanggal Indonesia, geofence Haversine, audit log
│   ├── Models/         # 7 model sesuai ERD
│   └── Views/          # auth/, guru/, operator/, layouts/, partials/
├── public/
│   └── assets/         # css/custom.css, js/app.js, img/bg-login-sd.jpg, vendor/face-api/
├── writable/           # logs/, session/, uploads/ (lampiran, absensi, wajah)
└── .env                # Konfigurasi environment & koneksi MariaDB
```

### 4.3 Implementasi Basis Data

Skema basis data disiapkan secara terotomasi menggunakan **8 file Migration** CodeIgniter (`php spark migrate`) dan **4 file Seeder** (`php spark db:seed DatabaseSeeder`):
1. `CreatePenggunaTable`, `CreateGuruTable`, `CreateJadwalPiketTable`, `CreateAturanAbsensiTable`, `CreateAbsensiTable`, `CreatePengajuanIzinTable`, `CreateAuditLogTable`, serta `AddLampiranToAbsensi`.
2. Data awal mencakup 1 akun `operator`, 1 akun `kepsek`, 3 akun guru uji awal, serta **12 guru resmi** dan **36 jadwal piket** (24 piket pagi gerbang depan + 12 piket istirahat tangga) sesuai dokumen jadwal piket SD Muhammadiyah 25 Medan TP 2026/2027.

### 4.4 Implementasi Fitur

**Tabel 4.2 Daftar Implementasi Fitur Sistem**

| Fitur | Deskripsi Implementasi | Status | Bukti / Endpoint |
|---|---|---|---|
| Login & RBAC | Autentikasi hash `bcrypt`, pemisahan tab Guru/Operator, serta latar belakang foto sekolah dengan animasi CSS. | Selesai | `/login`, `/logout` |
| Beranda & Piket Guru | Menampilkan status absen hari ini, batas jam masuk (piket/normal), jadwal piket pribadi, dan rekap bulan ini. | Selesai | `/guru/beranda` |
| Absensi GPS & Wajah | Validasi jarak Haversine terhadap koordinat & radius sekolah (`validate_geofence`), dilanjutkan ekstraksi descriptor 128-dimensi `face-api.js` dan pencocokan jarak Euclidean `≤ 0.6`. | Selesai | `/guru/cek-lokasi`, `/guru/rekam-muka`, `POST /guru/absen-masuk` |
| Riwayat & Izin + Lampiran | Riwayat pribadi dengan filter rentang tanggal (`dari`–`sampai`), form pengajuan izin/sakit + unggah lampiran (JPG/PNG/PDF maks. 2 MB), dan unduh lampiran aman. | Selesai | `/guru/riwayat`, `POST /guru/izin`, `/guru/lampiran` |
| Kelola Guru & Jadwal Piket | CRUD guru, reset data wajah guru, serta pengelolaan jadwal piket pagi & istirahat per hari (Senin–Sabtu). | Selesai | `/operator/guru`, `/operator/jadwal` |
| Persetujuan, Koreksi & Audit Log | Persetujuan/penolakan izin (sinkron otomatis ke `absensi`), koreksi absensi harian, pratinjau lampiran, dan tab Audit Log. | Selesai | `/operator/persetujuan` |
| Rekap Mingguan, Bulanan, Tahunan & Ekspor | Grafik & tabel rekap untuk 3 periode (Mingguan, Bulanan, Tahunan), pencarian nama/NIP, ekspor PDF (Dompdf) & Excel (PhpSpreadsheet), serta akses baca-saja untuk Kepsek. | Selesai | `/operator/rekap`, `/operator/rekap/export-pdf`, `/operator/rekap/export-excel` |
| Pengaturan Sistem | Konfigurasi jam masuk piket/normal, jam pulang, toleransi menit, latitude/longitude sekolah, dan radius geofence. | Selesai | `/operator/pengaturan` |

### 4.5 Implementasi Keamanan dan Validasi

- **Password Hashing:** Seluruh kata sandi dienkripsi dengan `PASSWORD_BCRYPT` (`password_hash` dan `password_verify`).
- **CSRF Protection:** Filter global `csrf` aktif pada seluruh request POST (`csrf_field()` pada form HTML dan header/meta CSRF pada AJAX JSON `App.postJson`).
- **Role-Based Access Control (RBAC):** Filter `auth` dan `role` pada `app/Config/Routes.php` memisahkan rute `guru`, rute baca-saja `operator,kepsek`, dan rute kelola khusus `operator`.
- **Keamanan Berkas & Input:** Sanitasi nama berkas lampiran menggunakan `basename()` pada `Files::downloadLampiran`, validasi ekstensi (`jpg`, `jpeg`, `png`, `pdf`) serta batas ukuran `2 MB`, dan pencegahan absensi ganda (HTTP `409`) maupun lokasi/wajah tidak valid (HTTP `422`).

### 4.6 Kesesuaian Implementasi dengan Rancangan

Seluruh kebutuhan fungsional pada SRS (FR-01 hingga FR-12) telah diimplementasikan sesuai rancangan. Terdapat beberapa penyempurnaan dari dokumen SRS awal atas permintaan pengguna:
1. Penambahan validasi **geofencing GPS** (FR-13) dan **pengenalan wajah `face-api.js`** (FR-14) yang pada SRS awal semula berada di luar ruang lingkup, kini diintegrasikan penuh pada alur absensi masuk.
2. Penambahan **unggah dan unduh lampiran** serta perluasan fitur rekap menjadi **Mingguan, Bulanan, dan Tahunan**.
3. Penggunaan basis data **MariaDB (MySQLi)** menggantikan konfigurasi awal PostgreSQL agar kompatibel langsung dengan lingkungan XAMPP lokal.

---

## BAB V PENGUJIAN DAN EVALUASI

### 5.1 Strategi Pengujian

Pengujian dilakukan menggunakan metode **Black-Box Testing** dan verifikasi sintaks (`php -l`) pada lingkungan lokal (`http://localhost:8080`, PHP 8.2.12, MariaDB 10.4.32). Pengujian mencakup seluruh peran pengguna (`guru.ahmad`, `operator`, dan `kepsek`), validasi skenario positif maupun negatif, pembatasan hak akses, serta pengujian pengunduhan berkas PDF dan Excel.

### 5.2 Black Box Testing

**Tabel 5.1 Hasil Pengujian Black-Box**

| ID | Fitur / Skenario | Langkah / Data Uji | Hasil Diharapkan | Hasil Aktual | Status |
|---|---|---|---|---|---|
| TC-01 | Login Guru valid | POST `/login` dengan `guru.ahmad` / `guru123` (tab Guru) | Redirect ke `/guru/beranda` (HTTP 200) | Redirect ke `/guru/beranda`, HTTP 200 | **Pass** |
| TC-02 | Login Operator valid | POST `/login` dengan `operator` / `operator123` (tab Operator) | Redirect ke `/operator/beranda` (HTTP 200) | Redirect ke `/operator/beranda`, HTTP 200 | **Pass** |
| TC-03 | Login Kepsek valid | POST `/login` dengan `kepsek` / `kepsek123` (tab Operator) | Redirect ke `/operator/beranda` (HTTP 200) | Redirect ke `/operator/beranda`, HTTP 200 | **Pass** |
| TC-04 | Akses tanpa login | GET `/guru/beranda` tanpa sesi | Redirect ke `/login` (HTTP 302) | HTTP 302 redirect ke `/login` | **Pass** |
| TC-05 | Hak akses baca-saja Kepsek | Login `kepsek`, akses `/operator/rekap` lalu `/operator/guru`, `/operator/persetujuan`, `/operator/pengaturan` | `/operator/rekap` HTTP 200; rute kelola ditolak (HTTP 302) | `/operator/rekap` HTTP 200; 3 rute kelola HTTP 302 | **Pass** |
| TC-06 | Halaman Cek Lokasi & Rekam Muka | Login Guru, GET `/guru/cek-lokasi` & `/guru/rekam-muka` | Halaman tampil beserta aset `face-api.js` (HTTP 200) | Kedua halaman & aset model HTTP 200 | **Pass** |
| TC-07 | Validasi Geofence di luar radius | Submit absensi dengan koordinat di luar radius sekolah | Ditolak HTTP 422 dengan pesan jarak | Ditolak HTTP 422 dengan pesan jarak & batas radius | **Pass** |
| TC-08 | Filter Riwayat Guru | GET `/guru/riwayat?dari=2026-11-01&sampai=2026-11-30` | Menampilkan riwayat sesuai rentang tanggal (HTTP 200) | HTTP 200, filter tanggal diterapkan | **Pass** |
| TC-09 | Form Unggah Lampiran | GET `/guru/lampiran` (sesi Guru) | Form upload tampil dengan CSRF (HTTP 200) | HTTP 200, form tampil normal | **Pass** |
| TC-10 | Jadwal Piket Resmi | GET `/operator/jadwal?hari=Senin` & `hari=Sabtu` | Menampilkan 4 piket pagi & 2 piket istirahat per hari | HTTP 200, 12 guru & 36 jadwal piket tersaji lengkap | **Pass** |
| TC-11 | Audit Log pada Persetujuan | GET `/operator/persetujuan?tab=audit` | Tab Audit Log menampilkan aksi, modul, detail, waktu | HTTP 200, log tampil sesuai kolom DB | **Pass** |
| TC-12 | Rekap Mingguan, Bulanan, Tahunan | GET `/operator/rekap?periode=mingguan`, `bulanan`, `tahunan` + `?q=ahmad` | Grafik & tabel sesuai periode & filter nama | Ketiga periode mengembalikan HTTP 200 | **Pass** |
| TC-13 | Ekspor Laporan PDF | GET `/operator/rekap/export-pdf?periode=mingguan` | File PDF valid terunduh (HTTP 200) | HTTP 200, ukuran berkas 26.226 byte | **Pass** |
| TC-14 | Ekspor Laporan Excel | GET `/operator/rekap/export-excel?periode=tahunan` | File `.xlsx` valid terunduh (HTTP 200) | HTTP 200, ukuran berkas 7.287 byte | **Pass** |

### 5.3 Ringkasan Hasil Pengujian

**Tabel 5.2 Ringkasan Hasil Pengujian**

| Jumlah Test Case | Pass | Fail | Belum Diuji | Persentase Pass |
|---|---|---|---|---|
| 14 | 14 | 0 | 0 | **100%** |

### 5.4 Temuan Bug dan Perbaikan

**Tabel 5.3 Temuan Bug dan Perbaikan**

| ID Bug | Deskripsi | Dampak | Perbaikan | Status |
|---|---|---|---|---|
| BUG-01 | Konfigurasi `.env` awal mengarah ke PostgreSQL sehingga migrasi gagal pada lingkungan XAMPP. | Tinggi | Mengubah driver database ke `MySQLi` (MariaDB `db_absensi_sdm25`) dan menjalankan migrasi & seeder. | Selesai |
| BUG-02 | Duplikasi definisi rute pada `app/Config/Routes.php` menyebabkan `ParseError` saat routing. | Tinggi | Merapikan `Routes.php` dan menghapus blok rute duplikat. | Selesai |
| BUG-03 | Method `lampiranForm()` dan `uploadLampiran()` terlampir di luar tanda `}` penutup class `GuruController`. | Tinggi | Memindahkan kedua method ke dalam class `GuruController` dan memverifikasi dengan `php -l`. | Selesai |
| BUG-04 | Tag `<?php` berlebih pada baris pertama `app/Views/guru/lampiran_form.php`. | Sedang | Menghapus tag `<?php` berlebih sebelum `<?= $this->extend(...) ?>`. | Selesai |
| BUG-05 | Peran `kepsek` semula tergabung pada grup rute kelola Operator sehingga bisa mengakses menu ubah/hapus. | Tinggi | Memisahkan rute baca-saja (`role:operator,kepsek`) dan rute kelola (`role:operator`) serta menyembunyikan tombol/menu kelola bagi Kepsek. | Selesai |
| BUG-06 | Nama kolom audit log pada `operator/persetujuan.php` memakai `detail`/`created_at` alih-alih `detail_perubahan`/`waktu`. | Rendah | Menyesuaikan nama kolom view dengan skema `AuditLogModel.php`. | Selesai |

### 5.5 Evaluasi terhadap Kebutuhan

Seluruh 14 kebutuhan fungsional (FR-01 hingga FR-14) dan 5 kebutuhan nonfungsional (NFR-01 hingga NFR-05) telah terpenuhi dan dibuktikan melalui pengujian *Black-Box* serta pemeriksaan kode. File contoh bawaan yang tidak relevan (`Home.php`, `Api/Sales.php`, `SalesModel.php`, `smartphoneModel.php`, `welcome_message.php`) juga telah dibersihkan untuk menjaga kebersihan repositori.

### 5.6 Keterbatasan Sistem

1. **Penandaan Status Alpa Otomatis:** Belum tersedia *scheduled job* harian otomatis untuk menandai guru yang tidak hadir tanpa keterangan menjadi `Alpa`; saat ini status Alpa dicatat melalui fitur Koreksi Absen Operator.
2. **Kebutuhan HTTPS untuk Perangkat Mobile:** Akses kamera (`getUserMedia`) dan GPS (`geolocation`) pada browser HP memerlukan sertifikat SSL/HTTPS saat digunakan di luar `localhost`.
3. **Koordinat Lokasi Uji:** Saat ini koordinat geofence pada database disetel ke lokasi simulasi uji coba (Gg. Susuk 5, Jl. Abdul Hakim, Medan Selayang, radius 150 m) dan perlu disesuaikan kembali ke koordinat gedung SD Muhammadiyah 25 Medan melalui menu Pengaturan Operator sebelum dipakai secara operasional.

---

## BAB VI PENUTUP

### 6.1 Kesimpulan

1. Sistem Informasi Absensi Guru SD Muhammadiyah 25 Medan berbasis web telah berhasil dirancang dan diimplementasikan menggunakan CodeIgniter 4.7.0 dan MariaDB 10.4.32, mencakup 3 peran pengguna (Operator, Guru, dan Kepala Sekolah baca-saja) serta 12 guru beserta 36 jadwal piket resmi TP 2026/2027.
2. Keabsahan kehadiran guru berhasil diperkuat melalui validasi lokasi GPS (*geofencing*) dan verifikasi pengenalan wajah (`face-api.js`) disertai penentuan keterlambatan otomatis berdasarkan jadwal piket pagi (06.45 WIB) dan jadwal normal (07.00 WIB).
3. Modul pengajuan izin/sakit beserta unggah lampiran, persetujuan dan koreksi berjejak (*audit log*), serta rekapitulasi mingguan, bulanan, dan tahunan dengan ekspor PDF dan Excel telah berfungsi dengan tingkat keberhasilan pengujian *Black-Box* sebesar 100% (14 dari 14 skenario *Pass*).

### 6.2 Saran Pengembangan

1. Menambahkan fitur penutupan absensi harian otomatis (*cron job* atau tombol *"Tandai Alpa Hari Ini"*) bagi guru yang tidak hadir tanpa keterangan pada hari kerja Senin–Sabtu.
2. Menambahkan penampil foto bukti kehadiran (`foto_capture`) pada halaman detail/koreksi Operator serta filter tahun pelajaran pada jadwal piket.
3. Melakukan *deployment* aplikasi ke server produksi berprotokol HTTPS agar seluruh guru dapat mengakses kamera dan GPS langsung dari perangkat ponsel masing-masing, serta menjadwalkan pencadangan basis data berkala.

---

## DAFTAR PUSTAKA

- CodeIgniter Foundation. (2026). *CodeIgniter 4 User Guide*. https://codeigniter.com/user_guide/
- Dompdf Contributors. (2025). *Dompdf: HTML to PDF Converter for PHP*. https://github.com/dompdf/dompdf
- Mühler, V. (2020). *face-api.js: JavaScript API for Face Detection and Face Recognition in the Browser*. https://github.com/justadudewhohacks/face-api.js
- PHPOffice. (2026). *PhpSpreadsheet Documentation*. https://phpspreadsheet.readthedocs.io/
- Pressman, R. S., & Maxim, B. R. (2020). *Software Engineering: A Practitioner's Approach* (9th ed.). McGraw-Hill Education.
- SD Muhammadiyah 25 Medan. (2026). *Jadwal Piket Guru SD Muhammadiyah 25 Medan Tahun Pelajaran 2026/2027*. Medan.
- Sommerville, I. (2016). *Software Engineering* (10th ed.). Pearson Education.

---

## LAMPIRAN

### Lampiran A. Instrumen dan Bukti Pengumpulan Kebutuhan
Sumber utama pengumpulan kebutuhan berasal dari dokumen resmi *Jadwal Piket Guru SD Muhammadiyah 25 Medan Tahun Pelajaran 2026/2027* (ditandatangani Kepala Sekolah Lidya Zahara, S.Pd, Medan 21 Juli 2026) serta dokumen *SRS Sistem Informasi Absensi Guru SD Muhammadiyah 25*.

### Lampiran B. Dokumen SRS Lengkap
Dokumen SRS lengkap telah dirangkum pada Bab II (Tabel 2.3 dan Tabel 2.4) dan tersimpan terpisah sebagai dokumen Minggu ke-2.

### Lampiran C. Diagram UML dan ERD
Diagram Use Case, Activity, Sequence, Class, ERD, dan Arsitektur tersaji pada Bab III (Gambar 3.1 s.d. Gambar 3.6).

### Lampiran D. Tautan Prototype dan Repository
- Repository lokal proyek: `d:\Absensi-SD-Muhammadiyah-25`
- URL aplikasi lokal: `http://localhost:8080`

### Lampiran E. Petunjuk Instalasi dan Penggunaan
1. **Prasyarat:** XAMPP (PHP ≥ 8.2 dengan ekstensi `gd`, `intl`, `mbstring`, `mysqli` aktif, dan MariaDB/MySQL) serta Composer.
2. **Instalasi Dependensi:** `composer install`
3. **Konfigurasi `.env`:** Atur `database.default.database = db_absensi_sdm25`, `username = root`, `DBDriver = MySQLi`, `app.baseURL = 'http://localhost:8080/'`.
4. **Migrasi & Seeder:** Buat database `db_absensi_sdm25`, lalu jalankan `php spark migrate` dan `php spark db:seed DatabaseSeeder`.
5. **Menjalankan Server:** `php -d extension=gd spark serve --host localhost --port 8080`.
6. **Akun Demo:**
   - Operator: `operator` / `operator123` *(tab Operator)*
   - Kepala Sekolah: `kepsek` / `kepsek123` *(tab Operator)*
   - Guru: `guru.ahmad` / `guru123` atau 12 akun guru jadwal piket (`guru.putri`, `guru.sutan`, `guru.maryam`, `guru.jermina`, `guru.rana`, `guru.qadri`, `guru.maisarah`, `guru.firman`, `guru.mawarni`, `guru.anggi`, `guru.atun`, `guru.rusmaliyah` dengan kata sandi default `guru123`, pilih *tab Guru*).

### Lampiran F. Bukti Pengujian
Hasil pengujian *Black-Box* lengkap tersaji pada Tabel 5.1 (14 *test case*, 100% *Pass*) disertai hasil lint `php -l` tanpa error sintaks pada seluruh berkas PHP di direktori `app/`.

### Lampiran G. Pembagian Tugas dan Kontribusi Anggota

**Tabel L.2 Format Kontribusi Anggota**

| Nama / NIM | Tanggung Jawab | Pekerjaan Diselesaikan | Bukti Kontribusi |
|---|---|---|---|
| Leo Sahaputra Perangin Angin / 2405181041 | Ketua Kelompok & Arsitektur Sistem | Koordinasi tim, perancangan arsitektur MVC, integrasi autentikasi & RBAC, finalisasi laporan. | `AuthController`, `Routes.php`, `Filters/` |
| Afidah Hafizah Lubis / 2405181121 | Analisis Kebutuhan & UI/UX | Penyusunan SRS, desain antarmuka *mobile-first*, halaman login beranimasi, tampilan guru & operator. | Dokumen SRS, `app/Views/`, `custom.css` |
| Muhammad Hafitz Maulana / 240518101 | Basis Data & Modul Operator | Perancangan ERD, migrasi & seeder 12 guru/36 jadwal piket, modul kelola guru, jadwal, & pengaturan. | `app/Database/`, `OperatorController` |
| Rio Widha Wijaya / 2405181101 | Modul Absensi, Geofencing & Wajah | Implementasi validasi GPS Haversine, integrasi `face-api.js`, unggah/unduh lampiran izin. | `GuruController`, `Files`, `rekam_muka.php` |
| Fikri Alkhairie Kaseamo Berutu / 2405181096 | Modul Laporan & Pengujian | Implementasi rekap Mingguan/Bulanan/Tahunan, ekspor PDF/Excel, pengujian *Black-Box* & pelacakan bug. | `AbsensiModel`, `export_pdf.php`, Tabel Pengujian |

### Lampiran H. Logbook Mingguan

**Tabel L.1 Format Logbook Mingguan**

| Minggu / Tanggal | Aktivitas | Anggota Terlibat | Hasil / Bukti | Kendala / Tindak Lanjut |
|---|---|---|---|---|
| Minggu 1 | Inisiasi proyek, identifikasi masalah, pengumpulan dokumen jadwal piket SD Muhammadiyah 25 Medan. | Seluruh anggota | Proposal proyek & data jadwal piket TP 2026/2027 | Observasi lapangan langsung belum tersedia; parameter asumsi ditandai di SRS. |
| Minggu 2 | Penyusunan SRS final, pemodelan UML (*Use Case*, *Activity*, *Sequence*, *Class*), ERD, dan desain UI/UX. | Seluruh anggota | Dokumen SRS Final (14 halaman) | Penyesuaian struktur tabel piket pagi dan istirahat tangga. |
| Minggu 3 | Implementasi basis data MariaDB, autentikasi, modul Guru & Operator, integrasi `face-api.js` dan *geofencing*. | Seluruh anggota | Aplikasi web berjalan di `localhost:8080` | Konfigurasi awal PostgreSQL dialihkan ke MySQLi (XAMPP) dan ekstensi `gd` diaktifkan. |
| Minggu 4 | Penambahan lampiran izin, pembatasan baca-saja Kepsek, input 12 guru & 36 jadwal piket resmi, rekap Mingguan/Bulanan/Tahunan, serta desain latar login beranimasi. | Seluruh anggota | Fitur lengkap sesuai SRS + tambahan permintaan | Perbaikan bug *parse error* pada `Routes.php` & `GuruController.php` dan penyesuaian kolom audit log. |
| Minggu 5 | Pengujian *Black-Box* (14 skenario), pembersihan file template tidak terpakai, dan penyusunan Laporan Final Project. | Seluruh anggota | 14/14 test case *Pass* (100%) & Laporan Final Project lengkap | Pengujian GPS disimulasikan pada koordinat Medan Selayang; siap disesuaikan ke koordinat sekolah saat produksi. |
