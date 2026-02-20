# Absensi Siswa - Production-Ready Attendance System

A modern, high-integrity student attendance system built with Laravel 10. Designed for schools to track attendance securely using dynamic QR codes, geofencing, and forensic audit logs.

## 🚀 Key Features

- **Dynamic QR Code Attendance:** Teachers generate time-sensitive QR codes that rotate automatically to prevent fraud.
- **Geofencing & Accuracy Check:** Students must be within school boundaries (GPS) to mark attendance. Includes accuracy and time-spoofing detection.
- **Forensic Audit Logging:** Every critical action is protected by SHA-256 hash chaining (blockchain-style) for tamper detection.
- **Multi-Role System:**
  - **Admin:** Manage users, classes, subjects, and view comprehensive reports.
  - **Teacher:** Initialize and manage attendance sessions (DRAFT, ACTIVE, CLOSED, LOCKED).
  - **Student:** Fast scan-and-mark attendance with location verification.
- **Session Lifecycle:** Advanced state management to ensure data integrity.
- **Optimized Performance:** Composite indexing and dashboard caching.

## 🛠 Tech Stack

- **Backend:** [Laravel 10](https://laravel.com/) (PHP 8.1+)
- **Database:** MySQL / MariaDB
- **Frontend:** [Tailwind CSS](https://tailwindcss.com/), [Alpine.js](https://alpinejs.dev/), [Vite](https://vitejs.dev/)
- **QR Engine:** QRious & Html5-QRCode
- **Auth:** Laravel Breeze

## 📦 Installation

1. **Clone the repository:**
   ```bash
   git clone https://github.com/khzxkxhjak55/absensi-laravel.git
   cd absensi-laravel
   ```

2. **Install dependencies:**
   ```bash
   composer install
   npm install
   ```

3. **Configure Environment:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Run Migrations & Seeders:**
   ```bash
   php artisan migrate --seed
   ```

5. **Build Assets:**
   ```bash
   npm run build
   ```

6. **Start the server:**
   ```bash
   php artisan serve
   ```

## 🛡 Security Features

- **Signed URLs:** Prevents attendance marking for other students.
- **Audit Hash Chaining:** Detects unauthorized database changes.
- **Pessimistic Locking:** prevents race conditions during high-volume scans.
- **Geofence Enforcement:** Radius-based location verification.

## 📊 Reporting

Detailed attendance reports with classification (Excellent, Good, Risk, Critical) and CSV export functionality.

## ⚖️ License

This project is open-sourced software licensed under the [MIT license](LICENSE).
