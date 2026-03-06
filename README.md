# 🍅 IoT Tomato Sorting System

Perancangan Sistem IoT Klasifikasi Grading Tomat Sayur (*Solanum lycopersicum*) bertujuan menghadirkan proses penyortiran tomat yang lebih modern, efisien, dan bebas dari penilaian subjektif. Kamera digunakan untuk menangkap citra setiap tomat, lalu data visual tersebut diproses sebagai dasar penentuan kualitas. Melalui pendekatan ini, proses sortir yang sebelumnya lambat dan kurang konsisten dapat ditingkatkan menjadi lebih cepat dan stabil.

Sistem ini menggunakan metode **Backpropagation Neural Network** untuk mempelajari pola kualitas dari data pelatihan dan mengklasifikasikan tomat ke dalam grade yang sesuai. Hasil klasifikasi kemudian dikirim melalui jaringan **Internet of Things (IoT)** ke perangkat pengendali sehingga proses pemilahan dapat berlangsung secara otomatis dan real-time. Dengan integrasi teknologi ini, sistem mampu memberikan kinerja yang lebih cepat, akurat, dan efisien.

---

# 🖥️ Preview Sistem (Laravel)

### Dashboard
Dashboard![alt text](https://github.com/notyourtype12/iot-semester5/blob/main/public/assets/img/screenshot_6936cc15c9fd7.jpg?raw=true)

---

## 🎯 Tujuan Sistem
- Mengotomatisasi proses penyortiran tomat.
- Mengurangi subjektivitas dalam penilaian kualitas tomat.
- Meningkatkan kecepatan dan konsistensi proses grading.
- Mengintegrasikan sistem klasifikasi dengan perangkat IoT secara real-time.

---

## ⚙️ Teknologi yang Digunakan

### Backend
- Laravel
- MySQL

### Machine Learning
- Backpropagation Neural Network

### IoT & Hardware
- ESP32 / Mikrokontroler
- Camera Module / Webcam
- Motor Servo / Aktuator Pemilah

### Frontend
- Blade Template (Laravel)
- Bootstrap
- JavaScript / AJAX

---

## 🏗️ Arsitektur Sistem

Alur kerja sistem:

1. Kamera menangkap citra tomat pada jalur konveyor.
2. Citra diproses untuk mendapatkan fitur visual tomat.
3. Sistem melakukan klasifikasi menggunakan metode Backpropagation.
4. Tomat dikategorikan ke dalam beberapa grade (misal: Grade A, B, C).
5. Hasil klasifikasi dikirim melalui jaringan IoT.
6. Mikrokontroler mengaktifkan aktuator untuk memisahkan tomat sesuai grade.
7. Data hasil klasifikasi disimpan pada database dan dapat dimonitor melalui web Laravel.

---

## 📊 Fitur Sistem

### Dashboard Monitoring
Menampilkan informasi jumlah tomat yang telah disortir serta statistik hasil klasifikasi.

### Data Hasil Klasifikasi
Menyimpan data hasil klasifikasi tomat berdasarkan grade yang dihasilkan sistem.

### Integrasi IoT
Menghubungkan sistem klasifikasi dengan perangkat mikrokontroler untuk proses pemilahan otomatis.

## 📷 Komponen Sistem

Sistem terdiri dari beberapa komponen utama:

- Kamera untuk menangkap citra tomat
- Model klasifikasi berbasis Backpropagation
- Server Laravel untuk pengolahan data dan monitoring
- Mikrokontroler IoT untuk mengendalikan aktuator pemilah tomat

---

## 👨‍💻 Pengembang
Project ini dikembangkan sebagai bagian dari penelitian / tugas akhir pada bidang **Internet of Things dan Machine Learning dalam Pertanian Cerdas**.
