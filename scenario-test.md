# Skenario Pengujian Sistem (QA Test Scenario)
## Lembar Penilaian Finalis – Rubrik Standar Bab IV
### EduTech Festival BTIKP Dinas Pendidikan dan Kebudayaan Sulawesi Tenggara

---

## 1. Konteks Sistem & Arsitektur Bisnis

### 1.1 Kategori Lomba & Peserta
- Terdapat **2 Kategori Lomba**:
  1. **Media Pembelajaran Interaktif (MPI)**: 10 Peserta Finalis Top 10 (`EDUTECH-2026-0001` s.d. `EDUTECH-2026-0010`).
  2. **Gim Edukasi (Gim)**: 10 Peserta Finalis Top 10 (`EDUTECH-2026-0011` s.d. `EDUTECH-2026-0020`).
- Total Data Uji: **20 Peserta Finalis**.

### 1.2 Aktor & Kredensial Pengujian
| Role | Kategori | Peran Rubrik | Username | Email | Password |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **Administrator** | Global (Semua) | Monitoring & Curating | `admin` | `admin@btikp.sultra.go.id` | `adminbtikp2026!` |
| **Juri 1 Gim** | Gim Edukasi | Juri 1 (Bobot 55%) | `juri1_gim` | `juri1.gim@edutech.btikp.id` | `password123` |
| **Juri 2 Gim** | Gim Edukasi | Juri 2 (Bobot 30%) | `juri2_gim` | `juri2.gim@edutech.btikp.id` | `password123` |
| **Juri 3 Gim** | Gim Edukasi | Juri 3 (Bobot 15%) | `juri3_gim` | `juri3.gim@edutech.btikp.id` | `password123` |
| **Juri 1 MPI** | Media Pembelajaran Interaktif | Juri 1 (Bobot 55%) | `juri1_mpi` | `juri1.mpi@edutech.btikp.id` | `password123` |
| **Juri 2 MPI** | Media Pembelajaran Interaktif | Juri 2 (Bobot 30%) | `juri2_mpi` | `juri2.mpi@edutech.btikp.id` | `password123` |
| **Juri 3 MPI** | Media Pembelajaran Interaktif | Juri 3 (Bobot 15%) | `juri3_mpi` | `juri3.mpi@edutech.btikp.id` | `password123` |

---

## 2. Aturan Bisnis & Rumus Penilaian (Rubrik Standar Bab IV)

### 2.1 Pembagian Instrumen Penilaian per Juri
Setiap karya hanya memiliki **satu lembar penilaian bersama**, namun diisi oleh tiga dewan juri sesuai aspek masing-masing:
1. **Juri 1 – Aspek Pedagogis dan Kualitas Teknis**:
   - Bobot: **55%**, 5 Subindikator (Skor maks: 25 poin).
2. **Juri 2 – Aspek Kreativitas dan Desain Visual**:
   - Bobot: **30%**, 4 Subindikator (Skor maks: 20 poin).
3. **Juri 3 – Aspek Presentasi dan Dampak Penerapan**:
   - Bobot: **15%**, 3 Subindikator (Skor maks: 15 poin).
- **Total Instrumen**: 12 Subindikator, Skor maksimal mentah = 60 poin, Total Bobot = 100%.

### 2.2 Input Nilai Skala Likert 1 – 5
- Input nilai menggunakan **sekelompok 5 tombol bernomor 1, 2, 3, 4, 5** (1 = Sangat Kurang, 2 = Kurang, 3 = Cukup, 4 = Baik, 5 = Sangat Baik).
- Nilai hanya berupa **bilangan bulat 1 sampai 5**. Nilai desimal, huruf, negatif, atau nilai di luar rentang 1–5 wajib ditolak di sisi server.
- Juri tidak dapat menyimpan/finalisasi nilai jika subindikator miliknya belum terisi lengkap (validasi progres, misal 5/5, 4/4, 3/3).

### 2.3 Rumus Penghitungan Nilai Tertimbang & Nilai Akhir
$$\text{Nilai Juri} = \left(\frac{\text{Total Skor Subindikator Juri}}{\text{Skor Maksimal Juri}}\right) \times \text{Bobot Juri}$$

$$\text{Nilai Akhir} = \text{Nilai Juri 1} + \text{Nilai Juri 2} + \text{Nilai Juri 3} \quad (\text{Maksimal } 100.00)$$

*Contoh Verifikasi Standar Bab IV:*
- Juri 1 (total skor 22/25): $\frac{22}{25} \times 55 = 48.40$
- Juri 2 (total skor 17/20): $\frac{17}{20} \times 30 = 25.50$
- Juri 3 (total skor 13/15): $\frac{13}{15} \times 15 = 13.00$
- **Nilai Akhir = $48.40 + 25.50 + 13.00 = 86.90$** (format 2 angka desimal).

### 2.4 Status Realtime & Transisi Nilai
- **Nilai Sementara**: Ditampilkan selama ketiga juri belum lengkap menilai 12 subindikator, disertai label tunggu (contoh: *"Menunggu: Juri 2, Juri 3"*).
- **Nilai Akhir**: Otomatis berubah dari *Nilai Sementara* menjadi *Nilai Akhir* segera setelah seluruh 3 juri melengkapi penilaian.
- **Peringkat Kategori**: Dihitung terpisah per kategori (Top 10 MPI dan Top 10 Gim). Hanya karya yang sudah berstatus lengkap (Nilai Akhir) yang masuk ke peringkat resmi.
- **Pembaruan Realtime**: Sistem memperbarui rekap secara otomatis (polling interval 3.5 detik) tanpa memerlukan refresh halaman manual.

### 2.5 Isolasi Kategori & Tombol Reset Nilai
- **Isolasi Ketat**: Juri kategori Gim hanya melihat dan menilai karya Gim Edukasi. Juri kategori MPI hanya melihat dan menilai karya MPI. Request manipulasi kategori silang menghasilkan status HTTP `403 Forbidden`.
- **Reset Nilai Mandiri**: Tombol "Reset Penilaian" hanya menghapus nilai juri yang bersangkutan pada karya terpilih tanpa mempengaruhi nilai juri lain. Setelah reset, status karya kembali ke *Nilai Sementara*.

---

## 3. Matriks Skenario Pengujian Lengkap (Test Cases)

| ID | Modul / Area | Skenario Pengujian | Prasyarat | Langkah Pengujian | Data Uji | Hasil yang Diharapkan | Prioritas |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| **TC-AUTH-01** | Autentikasi | Login juri dengan kredensial valid | Berada di halaman `/admin/login` | 1. Masukkan identifier juri<br>2. Masukkan kata sandi<br>3. Klik "Masuk ke Akun" | Username: `juri1_gim`<br>Pass: `password123` | Berhasil login, diarahkan ke `/judge/dashboard`, badge penugasan menampilkan *Kategori Tugas: Gim Edukasi* dan peran Juri 1. | **High** |
| **TC-AUTH-02** | Autentikasi | Login juri menggunakan email | Berada di halaman `/admin/login` | 1. Masukkan email juri<br>2. Masukkan password | Email: `juri1.mpi@edutech.btikp.id`<br>Pass: `password123` | Berhasil login, diarahkan ke `/judge/dashboard` dengan kategori Media Pembelajaran Interaktif. | **High** |
| **TC-AUTH-03** | Autentikasi | Login dengan kredensial salah | Berada di halaman `/admin/login` | 1. Masukkan username valid<br>2. Masukkan password salah | Username: `juri1_gim`<br>Pass: `wrongpass!` | Login ditolak, pesan error *"Kredensial yang diberikan tidak cocok dengan data kami."* muncul. | **High** |
| **TC-AUTH-04** | Hak Akses | Proteksi halaman juri tanpa autentikasi | Browser belum login (Guest) | Akses URL `http://localhost:8085/judge/dashboard` secara langsung | - | Diarahkan otomatis (*redirect 302*) ke `/admin/login`. | **High** |
| **TC-AUTH-05** | Hak Akses | Isolasi kategori karya dewan juri | Login sebagai Juri Gim (`juri1_gim`) | 1. Buka tab "Finalis Top 10"<br>2. Periksa daftar nama karya | Akun: `juri1_gim` | Hanya 10 peserta Gim Edukasi (`EDUTECH-2026-0011` s.d. `0020`) yang tampil. Peserta MPI tidak terlihat sama sekali. | **High** |
| **TC-AUTH-06** | Hak Akses | Percobaan lintas kategori di server (Security) | Login sebagai Juri Gim (`juri1_gim`) | Kirim request POST penilaian ke karya MPI ID 1 via HTTP | URL: `/judge/works/1/score`<br>Body: subindikator 1–5 | Server merespons `403 Forbidden` / error kategori tidak diizinkan. Data MPI tidak termodifikasi. | **High** |
| **TC-UI-01** | Responsivitas | Tampilan kartu penilaian pada layar mobile (< 376px) | Layar diatur lebar 320px – 375px | 1. Buka tab "Finalis Top 10"<br>2. Amati susunan kartu peserta | Resolusi: 360x740 / 375x667 | Kartu fit sempurna tanpa horizontal scroll. Teks nama ter-truncate rapi. Tombol Reset dan Ubah Nilai memiliki touch-target aman ($\ge 36\text{px}$). | **Medium** |
| **TC-UI-02** | Navigasi | Peralihan View Grid dan View List pada tab Finalis | Berada di tab Finalis Top 10 | 1. Klik ikon "List/Tabel"<br>2. Klik ikon "Grid" | View switcher | Tampilan berganti antara format kartu grid responsif dan tabel rekapitulasi multi-juri yang detail. | **Medium** |
| **TC-INPUT-01** | Input Nilai | Pembatasan subindikator sesuai peran juri | Login sebagai Juri 1, buka modal penilaian | Klik tombol "📝 Nilai" pada karya | Karya: `EDUTECH-2026-0011` | Modal hanya menampilkan **5 subindikator** aspek pedagogis & kualitas teknis. Aspek juri lain tidak dapat diisi. | **High** |
| **TC-INPUT-02** | Input Nilai | Pembatasan subindikator untuk Juri 2 dan Juri 3 | Login sebagai Juri 2 dan Juri 3 | Buka modal penilaian pada karya | Juri 2 & Juri 3 | Juri 2 hanya melihat **4 subindikator**. Juri 3 hanya melihat **3 subindikator**. | **High** |
| **TC-INPUT-03** | Input Nilai | Interaksi tombol Likert 1 – 5 | Modal penilaian terbuka | 1. Klik tombol 4 pada subindikator 1<br>2. Ubah dengan mengklik tombol 5 | Tombol 1 s.d. 5 | Tombol yang dipilih mendapat highlight aktif (`bg-gradient indigo/purple`), pratinjau skor live diperbarui. | **High** |
| **TC-INPUT-04** | Validasi Input | Upaya submit sebelum seluruh subindikator terisi | Modal penilaian terbuka | Isi 3 dari 5 subindikator, coba simpan | Progres: 3/5 | Tombol "Simpan Nilai Resmi" dinonaktifkan (*disabled*) dengan label progres *"Lengkapi 3/5"*. | **High** |
| **TC-INPUT-05** | Validasi Server | Penolakan nilai di luar rentang 1–5 di backend | Login juri | Kirim request POST dengan skor 0 atau 6 via API | `subindicators: [0, 6, 3, 4, 5]` | Server menolak request dengan status validasi HTTP 422 (*Unprocessable Content*). | **High** |
| **TC-CALC-01** | Penghitungan | Akurasi nilai tertimbang Juri 1 (Bobot 55%) | Login Juri 1 | Beri nilai: 5, 4, 5, 4, 4 (Total = 22) | Total: 22/25 | Nilai Juri 1 terhitung tepat: $\frac{22}{25} \times 55 = \mathbf{48.40}$. | **High** |
| **TC-CALC-02** | Penghitungan | Akurasi nilai tertimbang Juri 2 (Bobot 30%) | Login Juri 2 | Beri nilai: 5, 4, 4, 4 (Total = 17) | Total: 17/20 | Nilai Juri 2 terhitung tepat: $\frac{17}{20} \times 30 = \mathbf{25.50}$. | **High** |
| **TC-CALC-03** | Penghitungan | Akurasi nilai tertimbang Juri 3 (Bobot 15%) | Login Juri 3 | Beri nilai: 5, 4, 4 (Total = 13) | Total: 13/15 | Nilai Juri 3 terhitung tepat: $\frac{13}{15} \times 15 = \mathbf{13.00}$. | **High** |
| **TC-CALC-04** | Penghitungan | Akurasi Nilai Akhir Gabungan (Standar 86.90) | Ketiga juri telah mengisi nilai | Buka panel rekapitulasi karya | Gabungan TC-CALC 1, 2, 3 | Nilai Akhir tampil presisi: **86.90 / 100**, chip kelengkapan berlabel *"Lengkap (3 Juri)"*. | **High** |
| **TC-POPUP-01** | UI / Pop-up | Pop-up selesai penilaian dapat diklik tanpa reload | Modal penilaian terisi lengkap | Klik "Simpan Nilai Resmi" | Nilai 5/5 | Muncul modal hijau *"Penilaian Berhasil Disimpan!"*. Tombol **"Selesai"** dapat diklik langsung, modal tertutup, dan data tersinkronisasi. | **High** |
| **TC-POPUP-02** | UI / Pop-up | Pop-up selesai reset dapat diklik tanpa reload | Karya sudah pernah dinilai oleh juri | 1. Klik tombol "🗑️ Reset"<br>2. Klik "Ya, Reset Nilai" | Konfirmasi Reset | Muncul pop-up *"Nilai Berhasil Direset!"*. Tombol **"Selesai"** langsung merespons saat diklik tanpa membuat layar macet. | **High** |
| **TC-RESET-01** | Reset Nilai | Reset mandiri tidak menghapus nilai juri lain | Karya telah dinilai Juri 1 dan Juri 2 | Juri 2 melakukan Reset Penilaian | Akun: `juri2_gim` | Nilai Juri 2 terhapus (kembali 0/4). Nilai Juri 1 tetap utuh sebesar 48.40. Status karya kembali menjadi *Nilai Sementara*. | **High** |
| **TC-RESET-02** | Reset Admin | Admin mereset nilai juri tertentu dari panel admin | Login sebagai Admin | Buka tab Rekap Nilai, klik Reset pada Juri 1 | Admin Panel | Nilai Juri 1 untuk karya tersebut terhapus, data rekapitulasi langsung menyesuaikan secara realtime. | **Medium** |
| **TC-REALTIME-01** | Realtime | Pembaruan rekap realtime antar layar juri & admin | Layar Juri 1 dan Admin terbuka berdampingan | Juri 1 menyimpan nilai pada karya 11 | Skor Juri 1 | Dalam waktu $\le 3.5$ detik, layar Admin dan juri lain otomatis memperbarui kolom Juri 1 dan nilai sementara tanpa refresh browser. | **High** |
| **TC-RANK-01** | Peringkat | Pemisahan pemeringkatan antar kategori | Karya MPI dan Gim telah dinilai lengkap | Buka tab Rekap Nilai di Admin | Nilai beragam | Peringkat #1 s.d. #10 dihitung mandiri per kategori (Rank 1 MPI terpisah dari Rank 1 Gim). | **High** |
| **TC-RANK-02** | Peringkat | Karya belum lengkap tidak masuk peringkat final | 1 karya baru dinilai 2 juri, 1 karya dinilai 3 juri | Periksa nomor peringkat | Status parsial | Karya yang belum lengkap ketiga jurinya diberi tanda peringkat `-` dan tidak menggeser peringkat finalis yang sudah lengkap. | **Medium** |

---

## 4. Data Uji Sampel & Simulasi Perhitungan Ranking (Top 10 Finalis)

### 4.1 Simulasi Penilaian Kategori Gim Edukasi (10 Peserta)
| No. Reg | Nama Peserta | Skor J1 (Maks 25) | Nilai J1 (55%) | Skor J2 (Maks 20) | Nilai J2 (30%) | Skor J3 (Maks 15) | Nilai J3 (15%) | **Nilai Akhir** | **Peringkat** |
| :--- | :--- | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: |
| `EDUTECH-2026-0011` | Wa Ode Sitti Aminah, S.Kom. | 25 | 55.00 | 20 | 30.00 | 14 | 14.00 | **99.00** | **#1** |
| `EDUTECH-2026-0012` | Ilham Jaya Perkasa, S.Kom. | 24 | 52.80 | 19 | 28.50 | 15 | 15.00 | **96.30** | **#2** |
| `EDUTECH-2026-0015` | Farhan Alamsyah, S.Kom. | 23 | 50.60 | 18 | 27.00 | 14 | 14.00 | **91.60** | **#3** |
| `EDUTECH-2026-0013` | Rahmat Hidayat, S.Pd. | 22 | 48.40 | 17 | 25.50 | 13 | 13.00 | **86.90** | **#4** |
| `EDUTECH-2026-0017` | La Ode Safaruddin, S.Pd. | 21 | 46.20 | 17 | 25.50 | 13 | 13.00 | **84.70** | **#5** |
| `EDUTECH-2026-0014` | Dian Permatasari, S.Pd. | 20 | 44.00 | 16 | 24.00 | 12 | 12.00 | **80.00** | **#6** |
| `EDUTECH-2026-0019` | Agung Prasetyo, S.Kom. | 19 | 41.80 | 15 | 22.50 | 12 | 12.00 | **76.30** | **#7** |
| `EDUTECH-2026-0016` | Wa Ode Rosmini, S.Pd. | 18 | 39.60 | 14 | 21.00 | 11 | 11.00 | **71.60** | **#8** |
| `EDUTECH-2026-0018` | Eka Putri Lestari, S.Pd. | 17 | 37.40 | 13 | 19.50 | 10 | 10.00 | **66.90** | **#9** |
| `EDUTECH-2026-0020` | Sri Wahyuni, S.Pd. | 16 | 35.20 | 12 | 18.00 | 10 | 10.00 | **63.20** | **#10** |

---

### 4.2 Simulasi Penilaian Kategori Media Pembelajaran Interaktif / MPI (10 Peserta)
| No. Reg | Nama Peserta | Skor J1 (Maks 25) | Nilai J1 (55%) | Skor J2 (Maks 20) | Nilai J2 (30%) | Skor J3 (Maks 15) | Nilai J3 (15%) | **Nilai Akhir** | **Peringkat** |
| :--- | :--- | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: |
| `EDUTECH-2026-0001` | Dr. La Ode Muhammad Rizal, M.Pd. | 25 | 55.00 | 19 | 28.50 | 15 | 15.00 | **98.50** | **#1** |
| `EDUTECH-2026-0002` | Sitti Rahmawati, S.Pd., M.Pd. | 24 | 52.80 | 19 | 28.50 | 14 | 14.00 | **95.30** | **#2** |
| `EDUTECH-2026-0005` | Hendra Kurniawan, S.Kom. | 23 | 50.60 | 18 | 27.00 | 14 | 14.00 | **91.60** | **#3** |
| `EDUTECH-2026-0003` | Ahmad Fauzi, S.Si. | 22 | 48.40 | 18 | 27.00 | 13 | 13.00 | **88.40** | **#4** |
| `EDUTECH-2026-0004` | Nur Hikmah, S.Pd. | 21 | 46.20 | 17 | 25.50 | 13 | 13.00 | **84.70** | **#5** |
| `EDUTECH-2026-0007` | Muhammad Firman, S.Pd.Gr. | 20 | 44.00 | 16 | 24.00 | 12 | 12.00 | **80.00** | **#6** |
| `EDUTECH-2026-0006` | Wa Ode Nurlina, S.Pd. | 19 | 41.80 | 15 | 22.50 | 12 | 12.00 | **76.30** | **#7** |
| `EDUTECH-2026-0008` | Andi Tenri Bau, S.Pd. | 18 | 39.60 | 15 | 22.50 | 11 | 11.00 | **73.10** | **#8** |
| `EDUTECH-2026-0009` | Dewi Sartika, S.Pd. | 17 | 37.40 | 14 | 21.00 | 11 | 11.00 | **69.40** | **#9** |
| `EDUTECH-2026-0010` | Fathur Rahman, S.Pd., M.Si. | 16 | 35.20 | 13 | 19.50 | 10 | 10.00 | **64.70** | **#10** |

---

## 5. Keputusan Teknis & Batasan Sistem yang Ditegaskan

1. **Format Skala Penilaian**:
   - Skala Likert tombol 1 sampai 5 (bukan 0–100 bebas).
   - Validasi server menolak nilai $< 1$ atau $> 5$, serta nilai desimal.
2. **Aturan Penentuan Juara & Tie-Breaker**:
   - Peringkat utama diurutkan berdasarkan **Nilai Akhir Tertinggi**.
   - Jika terdapat nilai akhir yang identik (*tie score*), prioritas pertama diberikan kepada peserta dengan **Nilai Juri 1 (Aspek Pedagogis & Teknis - Bobot 55%) yang lebih tinggi**, diikuti Nilai Juri 2 (Bobot 30%), lalu waktu input tercepat.
3. **Mekanisme Realtime**:
   - Menggunakan sinkronisasi polling background otomatis 3.5 detik dengan indikator koneksi pulse hijau (*Realtime Terhubung*).
   - Seluruh perhitungan bobot dan nilai akhir dilakukan di sisi server (*Single Source of Truth*) agar selalu konsisten setelah aksi simpan maupun reset.
