# Database Seeder - Toko Listrik

Dokumentasi lengkap untuk seeder database aplikasi POS Toko Listrik.

## 📋 Daftar Seeder

### 1. ElectricalUnitSeeder
Membuat data satuan yang umum digunakan di toko listrik:
- Pcs (Pieces)
- Meter
- Roll
- Box
- Set
- Pack
- Unit
- Lusin
- Kg

### 2. ElectricalCategorySeeder
Membuat 14 kategori produk toko listrik:
- Kabel Listrik
- MCB & ELCB
- Stop Kontak & Saklar
- Lampu
- Fitting & Holder
- Pipa & Conduit
- Box Panel & MCB Box
- Konektor & Terminal
- Stabilizer & UPS
- Extension & Kabel Roll
- Timer & Relay
- Alat Ukur Listrik
- Motor Listrik
- Isolasi & Perlengkapan

### 3. ElectricalOutletSeeder
Membuat 3 outlet toko:
- Toko Listrik Cahaya - Pusat (Jakarta Pusat)
- Toko Listrik Cahaya - Cabang Bekasi
- Toko Listrik Cahaya - Cabang Tangerang

### 4. SupplierSeeder
Membuat 10 supplier toko listrik dengan data lengkap:
- PT Schneider Electric Indonesia
- PT Panasonic Gobel Indonesia
- CV Mitra Elektrik Jaya
- PT Broco Indonesia
- PT Supreme Cable Manufacturing
- PT Philips Indonesia
- CV Cahaya Elektrik
- PT Eaton Indonesia
- PT ABB Sakti Industri
- CV Sumber Listrik Abadi

### 5. CustomerSeeder
Membuat 11 customer termasuk:
- Toko/CV/PT (pelanggan korporat dengan diskon member)
- Customer perorangan (dengan data lengkap)
- Customer Umum (untuk transaksi tanpa identitas)

### 6. ElectricalProductSeeder
Membuat 40+ produk toko listrik dengan detail lengkap:
- Kabel NYA, NYM berbagai ukuran
- MCB dan ELCB Schneider berbagai ampere
- Stop kontak dan saklar Panasonic
- Lampu LED dan TL Philips
- Fitting dan holder
- Pipa PVC
- Box panel
- Terminal block dan skun
- Stabilizer
- Kabel roll dan extension
- Timer dan kontaktor
- Alat ukur (multimeter, tang ampere, tespen)
- Isolasi dan cable ties

### 8. PurchaseSeeder (transaksi dummy)
Membuat 10 transaksi pembelian dalam 3 bulan terakhir dengan:
- 3-8 item per transaksi
- Status: completed (semua)
- Update stock otomatis
- Stock movement tercatat

### 9. SaleSeeder (transaksi dummy)
Membuat 30 transaksi penjualan dalam 30 hari terakhir dengan:
- 1-5 item per transaksi
- Status: completed (semua)
- Diskon member otomatis
- Update stock dan loyalty points
- Stock movement tercatat

## 🚀 Cara Menggunakan

### 1. Reset Database dan Jalankan Seeder

```bash
php artisan migrate:fresh --seed
```

Perintah ini akan:
- Menghapus semua tabel
- Membuat ulang struktur database
- Menjalankan semua seeder

### 2. Jalankan Seeder Saja (tanpa reset migration)

```bash
php artisan db:seed
```

### 3. Jalankan Seeder Tertentu

```bash
# Hanya unit
php artisan db:seed --class=ElectricalUnitSeeder

# Hanya kategori
php artisan db:seed --class=ElectricalCategorySeeder

# Hanya produk
php artisan db:seed --class=ElectricalProductSeeder

# Hanya supplier
php artisan db:seed --class=SupplierSeeder

# Hanya customer
php artisan db:seed --class=CustomerSeeder

# Hanya outlet
php artisan db:seed --class=ElectricalOutletSeeder
```

## 📊 Data yang Dihasilkan

Setelah menjalankan seeder lengkap, database akan berisi:

### Master Data
- **Units**: 9 satuan (Pcs, Meter, Roll, Box, Set, Pack, Unit, Lusin, Kg)
- **Categories**: 14 kategori produk listrik
- **Outlets**: 3 outlet toko
- **Products**: 37+ produk toko listrik dengan stock

### Relasi
- **Suppliers**: 10 supplier dengan data lengkap
- **Customers**: 11 customer (termasuk Customer Umum)

### Users
- **Users**: 2 users (super-admin dan kasir)
- **Roles**: 2 roles dengan permissions lengkap

### Transaksi (Data Dummy)
- **Purchases**: 10 transaksi pembelian (3 bulan terakhir)
- **Purchase Items**: ~50+ item pembelian
- **Sales**: 30 transaksi penjualan (30 hari terakhir)
- **Sale Items**: ~90+ item penjualan
- **Stock Movements**: ~150+ catatan pergerakan stock

**Catatan**: Stock produk sudah terupdate otomatis berdasarkan transaksi pembelian dan penjualan.

## 👤 User Default

### Super Admin
- **Email**: admin@pos.com
- **Password**: admin123
- **Role**: super-admin
- **Akses**: Full access ke semua fitur

### Kasir
- **Email**: kasir@pos.com
- **Password**: kasir123
- **Role**: kasir
- **Akses**: Terbatas sesuai permission kasir
- **Outlet**: Outlet pertama (Pusat)

## 💡 Tips Penggunaan

### Untuk Development
```bash
# Reset database dan isi dengan data dummy
php artisan migrate:fresh --seed
```

### Untuk Production
```bash
# Jalankan migration saja, kemudian seeder manual yang dibutuhkan
php artisan migrate
php artisan db:seed --class=ElectricalUnitSeeder
php artisan db:seed --class=ElectricalCategorySeeder
php artisan db:seed --class=RolesSeeder
php artisan db:seed --class=AdminUserSeeder
```

### Untuk Testing
```bash
# Tambah data produk dan customer untuk testing
php artisan db:seed --class=ElectricalProductSeeder
php artisan db:seed --class=CustomerSeeder
php artisan db:seed --class=SupplierSeeder
```

## 🔄 Urutan Eksekusi Seeder

Seeder dijalankan dalam urutan berikut (sesuai DatabaseSeeder.php):

1. **ElectricalUnitSeeder** - Data master satuan
2. **ElectricalCategorySeeder** - Data master kategori
3. **ElectricalOutletSeeder** - Data outlet toko
4. **SupplierSeeder** - Data supplier
5. **CustomerSeeder** - Data customer
6. **ElectricalProductSeeder** - Data produk (butuh category & unit)
7. **RolesSeeder** - Roles & permissions
8. **AdminUserSeeder** - User admin & kasir (butuh outlet & roles)
9. **PurchaseSeeder** - Transaksi pembelian dummy (butuh supplier, product, user)
10. **SaleSeeder** - Transaksi penjualan dummy (butuh customer, product, user)

⚠️ **Penting**: Urutan ini tidak boleh diubah karena ada dependency antar seeder.

## 📝 Catatan

- Semua harga dalam seeder adalah contoh dan dapat disesuaikan
- Barcode menggunakan format dummy (8991234500xxx)
- SKU menggunakan format yang mudah dibaca
- Stock awal sudah diisi dengan nilai yang realistis
- Customer "Customer Umum" digunakan untuk transaksi tanpa identitas customer

## 🛠️ Kustomisasi

Untuk menambah atau mengubah data:

1. Edit file seeder yang sesuai di `database/seeders/`
2. Jalankan seeder spesifik atau reset database

Contoh menambah produk baru:
```php
// Edit ElectricalProductSeeder.php
// Tambahkan array produk baru dalam $products
```

## ⚡ Troubleshooting

### Error: "Class not found"
```bash
composer dump-autoload
php artisan db:seed
```

### Error: Foreign key constraint
Pastikan menjalankan seeder dengan urutan yang benar atau gunakan:
```bash
php artisan migrate:fresh --seed
```

### Error: Duplicate entry
Reset database terlebih dahulu:
```bash
php artisan migrate:fresh --seed
```
