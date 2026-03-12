# LAPORAN BUKTI PENGERJAAN PROYEK APLIKASI KEHADIRAN
## Sertifikasi Kompetensi: Junior Programmer (Klaster Pemrograman)
### Tugas Praktik Demonstrasi 2: Dokumentasi, Debugging, & Testing

---

**IDENTITAS ASESI**
- **Nama Lengkap:** [NAMA ANDA]
- **Nomor Peserta:** [NOMOR PESERTA]
- **Skema Sertifikasi:** Junior Programmer
- **Unit Kompetensi:** 
  1. J.620100.016.01 (Menulis Dokumentasi Kode Program)
  2. J.620100.017.02 (Melakukan Debugging)
  3. J.620100.019.02 (Melaksanakan Pengujian Perangkat Lunak)

---

## 1. DOKUMENTASI PROGRAM (GENERATED DOCUMENTATION)
Dokumentasi teknis dikembangkan menggunakan standar **PHPDoc** untuk memastikan kode program dapat dipelihara (*maintainable*) dan dipahami oleh pengembang lain.

### A. Metodologi Dokumentasi
Saya menerapkan dokumentasi pada level:
1. **Class Level**: Menjelaskan tanggung jawab utama dari Controller.
2. **Method Level**: Menjelaskan parameter input (`@param`), nilai kembalian (`@return`), dan logika bisnis singkat.
3. **Property Level**: Menjelaskan tipe data dan kegunaan variabel global.

### B. Komponen Utama yang Didokumentasikan
- **`SiswaController`**: Alur autentikasi scan QR, koordinat GPS, dan validasi radius.
- **`AssessmentController`**: Logika transaksional pendaftaran nilai sikap dan agregasi data untuk Chart.js.

### C. Bukti Eksekusi PHPDoc
> [!IMPORTANT]
> **Prosedur Pembuatan:**
> 1. Mengintegrasikan blok PHPDoc ke dalam struktur MVC Laravel.
> 2. Menggunakan `phpDocumentor.phar` untuk ekstraksi docblocks menjadi format HTML interaktif.
> 3. Alamat akses lokal: `http://localhost:8000/docs/index.html`.
> 
> **Screenshot Terminal (Proses Build):**
> ![Langkah pengerjaan build dokumentasi](PLACEHOLDER_SCREENSHOT_TERMINAL_DOCGEN)
> 
> **Screenshot Tampilan HTML Dokumentasi (Berhasil):**
> ![Hasil dokumentasi yang dihasilkan](PLACEHOLDER_SCREENSHOT_HTML_DOCS)

---

## 2. PROSES DEBUGGING (LOGIKA & TRANSAKSI)
Demonstrasi kemampuan *problem solving* melalui identifikasi bug pada modul **Geofencing & Keamanan Presensi**.

### A. Analisis Masalah (Bug Discovery)
- **Gejala**: Beberapa data presensi memiliki koordinat `0,0` atau kosong, namun status tetap "Hadir".
- **Akar Masalah**: Pengecekan radius GPS di backend didesain bersifat opsional (*conditional*), sehingga jika browser tidak mengirimkan koordinat, sistem langsung memberikan akses sukses tanpa validasi lokasi.

### B. Langkah-Langkah Debugging
1. **Tracing**: Melakukan inspeksi variabel `$request` menggunakan metode `Log::info()` dan `dd()`.
2. **Isolasi**: Menemukan blok kode yang lemah dalam menangani input kosong.
3. **Refactoring**: Mengubah alur dari *Optional Check* menjadi *Strict Physical Check*.

### C. Perbaikan Kode (Solution)
```php
/**
 * PERBAIKAN: Menambahkan validasi wajib GPS
 * Lokasi: app/Http/Controllers/SiswaController.php
 */
public function mark(Request $request, Attendance $attendance) {
    // SEBELUM: if ($lat && $lng) { ... }
    
    // SESUDAH (STRICT):
    if (!$request->latitude || !$request->longitude) {
        return redirect()->back()->with('error', 'Koordinat lokasi tidak ditemukan. Mohon aktifkan GPS!');
    }
    // Lanjutkan ke validasi radius geofence...
}
```

> [!NOTE]
> **Screenshot Snippet Perbaikan Kode:**
> ![Bukti pengerjaan proses debugging kode](PLACEHOLDER_SCREENSHOT_DEBUG_CODE)

---

## 3. PENGUJIAN PROGRAM (PHP UNIT TESTING)
Implementasi pengujian otomatis menggunakan **PHPUnit** untuk memverifikasi fungsionalitas CRUD dan validasi data.

### A. Matriks Rincian Pengujian (Test Cases)
| ID | Skenario Pengujian | Input (Test Data) | Ekspektasi Hasil | Realita |
|----|--------------------|-------------------|------------------|---------|
| TC-01 | **Unauthorized Access** | Non-Admin mencoba akses URL `/admin/assessments` | HTTP 403 (Forbidden) | **SUCCESS** |
| TC-02 | **Input Skor Karakter** | Guru input Skor: `4` pada kategori Disiplin | Data tersimpan di DB & Detail tersimpan | **SUCCESS** |
| TC-03 | **Validasi Jangkauan** | Input Skor: `6` (melebihi batas) | Error: "The scores must be between 1 and 5" | **PASS** |
| TC-04 | **Role Wali Kelas** | Guru A mencoba menilai Siswa di Kelas Guru B | Redirect dengan Pesan Error Akses | **PASS** |
| TC-05 | **Workflow Lanjut** | Klik tombol "Simpan & Lanjut" | Redirect ke form siswa berikutnya (Urutan NIS) | **PASS** |

### B. Bukti Lulus Pengujian
> [!IMPORTANT]
> **Eksekusi Perintah:** `php artisan test`
> 
> **Screenshot Hasil Eksekusi (Hijau/PASS):**
> ![Hasil pengujian aplikasi presensi](PLACEHOLDER_SCREENSHOT_UNIT_TEST)

---

## 4. PENGERJAAN FITUR BARU & UI (PRODUK AKHIR)
Sebagai bukti kemampuan implementasi fitur sesuai spesifikasi user, berikut adalah hasil fitur **Rapor Karakter Digital**.

- **Sidebar Dinamis**: Penambahan akses "Rapor Sikap" pada menu Siswa.
- **Data Visualization**: Implementasi **Radar Chart** menggunakan library Chart.js untuk memetakan kepribadian siswa secara visual.

> [!NOTE]
> **Screenshot Sidebar Siswa:**
> ![Menu baru di bar kiri dashboard](PLACEHOLDER_SCREENSHOT_SIDEBAR)
> 
> **Screenshot Tampilan Rapor & Perkembangan:**
> ![Visualisasi radar chart rapor sikap](PLACEHOLDER_SCREENSHOT_RADAR_CHART)

---

**PENUTUP**
Laporan ini disusun dengan sebenar-benarnya untuk menunjukkan penguasaan kompetensi teknis pada unit kerja Junior Programmer. Seluruh proses mulai dari dokumentasi hingga pengujian telah divalidasi dan siap untuk didemonstrasikan di hadapan penguji.

**Tanggal Pengerjaan:** 12 Maret 2026
**Tanda Tangan Asesi:**

*(.......................................)*
