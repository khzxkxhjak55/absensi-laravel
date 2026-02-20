# Panduan Penggunaan Sistem Absensi Siswa

Selamat datang di Sistem Absensi Siswa berbasis QR Code dan Geofencing. Dokumen ini menjelaskan secara mendetail cara menggunakan sistem untuk tiga peran utama: **Admin**, **Guru**, dan **Siswa**.

---

## 1. Panduan Untuk Admin (Administrator)
Admin bertanggung jawab atas konfigurasi dasar sekolah dan pengawasan integritas data.

### A. Persiapan Data (Setup Awal)
1.  **Dashboard**: Pantau statistik keseluruhan sekolah (jumlah siswa aktif, guru, dan ringkasan absensi hari ini).
2.  **Manajemen Kelas**: 
    *   Masuk ke menu **Akademik > Kelas**.
    *   Tambahkan kelas baru (contoh: "XI RPL 1", "X-MIPA-2").
3.  **Manajemen Mata Pelajaran**:
    *   Masuk ke menu **Akademik > Mata Pelajaran**.
    *   Tambahkan daftar mata pelajaran (contoh: "Matematika", "Bahasa Inggris").
4.  **Manajemen Pengguna**:
    *   **Guru**: Daftarkan akun guru, tentukan email dan password.
    *   **Siswa**: Daftarkan akun siswa, masukkan NIS dan pastikan kelasnya benar.
5.  **Penugasan Guru**:
    *   Hubungkan Guru dengan Mata Pelajaran dan Kelas yang mereka ampu melalui menu **Penugasan Akademik**.

### B. Pengawasan & Keamanan
1.  **Log Audit Forensik**:
    *   Sistem mencatat setiap perubahan status (misal: dari 'Tutup' menjadi 'Aktif').
    *   Admin dapat melihat siapa yang melakukan aksi, kapan, dan dari alamat IP mana.
    *   Terdapat fitur **Hash Chaining** (Blockchain-style) untuk mendeteksi jika ada orang yang mencoba mengubah database secara ilegal.
2.  **Rekapitulasi**:
    *   Gunakan filter tanggal, kelas, atau mapel untuk menarik laporan.
    *   Ekspor data ke Excel/CSV untuk keperluan administrasi sekolah.

---

## 2. Panduan Untuk Guru (Teacher)
Guru adalah operator utama yang menjalankan sesi absensi di dalam kelas.

### A. Menjalankan Absensi di Kelas
1.  **Pilih Sesi**: Di dashboard, pilih Kelas dan Mata Pelajaran yang sedang diajarkan.
2.  **Buat Sesi (Status: DRAFT)**:
    *   Klik tombol "Buat Absensi Baru". Sesi akan berada dalam status **Draft** (belum bisa di-scan siswa).
3.  **Mulai Sesi (Status: ACTIVE)**:
    *   Klik **"Mulai Absensi Sekarang"**. Status berubah menjadi **Active**.
    *   **QR Code** akan muncul di layar. Tampilkan QR ini melalui proyektor atau tunjukkan ke siswa.
    *   **Penting**: QR Code akan otomatis berubah (rotasi) setiap 60 detik untuk mencegah siswa mengirim foto QR ke teman yang tidak hadir.
4.  **Monitoring**:
    *   Lihat daftar nama siswa yang masuk secara real-time di bawah QR Code.

### B. Mengakhiri Sesi
1.  **Tutup Sesi (Status: CLOSED)**:
    *   Setelah waktu absensi habis, klik **"Tutup Absensi"**.
    *   **Otomatisasi ALPA**: Sistem akan otomatis menandai siswa yang TIDAK scan sebagai **ALPA**.
    *   **Penting (Kasus Siswa Sakit/Izin)**: Jika ada siswa yang sudah Anda tandai sebagai **Sakit** atau **Izin** melalui menu "Input Manual" sebelum sesi ditutup, mereka **TIDAK** akan berubah menjadi Alpa. Sistem hanya memberikan status Alpa kepada siswa yang benar-benar tidak memiliki catatan kehadiran sama sekali di sesi tersebut.
2.  **Koreksi (Jika Perlu)**:
    *   Jika ada siswa yang hadir tapi HP-nya rusak/habis baterai, Guru dapat mengklik tombol "Edit" pada nama siswa tersebut untuk mengubah statusnya dari ALPA ke HADIR.
3.  **Kunci Data (Status: LOCKED)**:
    *   Jika data sudah benar, klik **"Kunci Absensi"**. 
    *   Setelah dikunci, data tidak bisa diubah lagi (hanya Admin yang bisa membuka kunci jika darurat).

---

## 3. Panduan Untuk Siswa (Student)
Siswa menggunakan smartphone mereka untuk melakukan absensi secara mandiri.

### A. Melakukan Absensi
1.  **Pilih Menu Scan**: Klik tombol **"Scan Absensi"** di halaman Dashboard.
2.  **Izin Lokasi (GPS)**:
    *   Pastikan GPS HP aktif.
    *   Jika browser meminta izin lokasi, pilih **"Allow" (Izinkan)**. Sistem perlu memastikan Anda benar-benar berada di sekolah.
3.  **Scanning**:
    *   Arahkan kamera ke QR Code yang ditampilkan oleh Guru di depan kelas.
4.  **Verifikasi Berapis**:
    *   Sistem akan mengecek: Apakah QR-nya masih berlaku? Apakah Anda berada di dalam koordinat sekolah? Apakah Anda menggunakan tool pemalsuan lokasi (Fake GPS)?
5.  **Hasil & Status Ketepatan Waktu**:
    *   **HADIR**: Jika Anda melakukan scan dalam waktu **0 - 15 menit** sejak sesi dimulai oleh Guru.
    *   **TERLAMBAT**: Jika Anda melakukan scan **lebih dari 15 menit** setelah sesi dimulai.
    *   Jika semua valid, muncul halaman sukses berwarna hijau dan status Anda otomatis tercatat.

### B. Melihat Riwayat
1.  Siswa dapat melihat rekap kehadiran mereka selama satu semester di menu **Riwayat Absensi**.
2.  Jika ada ketidakhadiran, pastikan keterangannya sesuai (Sakit/Izin/Alpa).

---

## Tips & Troubleshooting
*   **GPS Gagal**: Jika lokasi gagal dideteksi, coba pindah ke dekat jendela atau area terbuka agar sinyal GPS lebih kuat.
*   **QR Tidak Terbaca**: Pastikan layar Guru cukup terang dan kamera Anda fokus.
*   **Lupa Logout**: Selalu logout jika Anda menggunakan perangkat bersama demi keamanan akun.
