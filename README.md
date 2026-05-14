# Dashboard Analitik Penjualan

Aplikasi web berbasis **Laravel** untuk memproses, menganalisis, dan memvisualisasikan data penjualan. Aplikasi mengambil input dari file Excel (`Data Penjualan.xlsx`) yang berisi data mentah (dirty data), melakukan pembersihan data (data cleaning), transformasi, hingga menampilkan analisis melalui grafik interaktif.

## Fitur

- **Import Data** — Upload file Excel dan simpan ke database MySQL
- **Data Cleaning** — Pembersihan data otomatis (hapus NULL, imputasi, standardisasi teks, validasi kalkulasi)
- **Dashboard Interaktif** — Summary cards, insight otomatis, dan 4 jenis grafik (Chart.js):
  - Bar Chart: Total penjualan per produk
  - Line Chart: Tren penjualan mingguan
  - Bar Chart: Penjualan per kategori per bulan
  - Pie Chart: Proporsi revenue per kategori
- **Data Understanding** — Halaman penjelasan struktur dataset dan statistik
- **Export Laporan** — Download data dalam format Excel (.xlsx) dan PDF

## Tech Stack

- PHP 8.1+
- Laravel 13
- MySQL / MariaDB
- TailwindCSS 4
- Chart.js 4
- PhpSpreadsheet (import/export Excel)
- DOMPDF (export PDF)

## Cara Clone & Menjalankan Project

### 1. Clone Repository

```bash
git clone https://github.com/USERNAME/NAMA-REPO.git
cd NAMA-REPO
```

### 2. Install Dependencies

```bash
composer install
npm install
```

### 3. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`:

```bash
cp .env.example .env
```

Edit file `.env` dan sesuaikan konfigurasi database:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=411231147_rikisyahenro
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Buat Database

Buka MySQL dan buat database:

```sql
CREATE DATABASE 411231147_rikisyahenro;
```

### 6. Jalankan Migration

```bash
php artisan migrate
```

### 7. Build Assets Frontend

```bash
npm run build
```

### 8. Jalankan Server

```bash
php artisan serve
```

Buka browser di `http://localhost:8000`

## Cara Penggunaan

1. Buka menu **Import Data** → Upload file `Data Penjualan.xlsx`
2. Klik tombol **Proses Cleaning** untuk membersihkan data
3. Buka **Dashboard** → Lihat summary, insight, dan grafik
4. Buka **Data Understanding** → Lihat struktur dataset dan statistik
5. Buka **Export Laporan** → Download laporan Excel atau PDF

## Struktur Database

| Kolom | Tipe | Deskripsi |
|-------|------|-----------|
| id | Integer (PK) | Identifier unik |
| tanggal | Date | Tanggal transaksi |
| produk | String | Nama produk |
| kategori | String | Kategori produk |
| jumlah | Integer | Kuantitas terjual |
| harga | Integer | Harga satuan (Rp) |
| total | Decimal | Total pendapatan (jumlah × harga) |
| is_cleaned | Boolean | Status data sudah dibersihkan |

## Query Data Cleaning

File SQL untuk proses cleaning tersedia di:

```
database/query/411231147_rikisyahenro.sql
```

## Author

**Riki Syahenro** — 411231147
