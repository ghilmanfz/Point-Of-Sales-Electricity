# 🔌 Quick Reference - Seeder Toko Listrik

## Reset & Seed Database
```bash
php artisan migrate:fresh --seed
```

## Login Credentials

| Role | Email | Password | Access |
|------|-------|----------|--------|
| Super Admin | admin@pos.com | admin123 | Full Access |
| Kasir | kasir@pos.com | kasir123 | Outlet Pusat |

## Data Summary

| Entity | Count | Description |
|--------|-------|-------------|
| Units | 9 | Pcs, Meter, Roll, Box, Set, Pack, Unit, Lusin, Kg |
| Categories | 14 | Kabel, MCB, Saklar, Lampu, dll |
| Products | 37 | Produk toko listrik lengkap |
| Outlets | 3 | Pusat, Bekasi, Tangerang |
| Suppliers | 10 | Schneider, Panasonic, Philips, Broco, dll |
| Customers | 11 | Mix corporate & personal |
| Purchases | 10 | Transaksi pembelian (3 bulan) |
| Sales | 30 | Transaksi penjualan (30 hari) |
| Stock Movements | 150+ | Audit trail stock |

## Sample Products

**Kabel Listrik**
- Kabel NYA 1.5mm - Rp 3,500/meter
- Kabel NYM 2x2.5mm - Rp 13,000/meter

**MCB & ELCB**
- MCB Schneider 1P 10A - Rp 37,500
- ELCB Schneider 2P 30mA 40A - Rp 250,000

**Lampu**
- Lampu LED Philips 9W - Rp 35,000
- Lampu TL LED 18W 120cm - Rp 62,000

**Stop Kontak**
- Stop Kontak Panasonic - Rp 22,000
- Saklar Panasonic Tunggal - Rp 17,500

**Alat Ukur**
- Multimeter Digital - Rp 170,000
- Tang Ampere - Rp 390,000
- Tespen Ketok - Rp 12,000

## Seeder Commands

```bash
# Reset everything
php artisan migrate:fresh --seed

# Only seed without migration
php artisan db:seed

# Specific seeder
php artisan db:seed --class=ElectricalProductSeeder
php artisan db:seed --class=CustomerSeeder

# Production (without transactions)
php artisan db:seed --class=ElectricalUnitSeeder
php artisan db:seed --class=ElectricalCategorySeeder
php artisan db:seed --class=ElectricalOutletSeeder
php artisan db:seed --class=SupplierSeeder
php artisan db:seed --class=CustomerSeeder
php artisan db:seed --class=ElectricalProductSeeder
php artisan db:seed --class=RolesSeeder
php artisan db:seed --class=AdminUserSeeder
```

## Features

✅ Realistic electrical shop data  
✅ Auto stock update from transactions  
✅ Stock movement tracking  
✅ Member discount auto-applied  
✅ Loyalty points auto-calculated  
✅ Purchase & sales dummy data  
✅ Multiple outlets support  
✅ SKU & Barcode generated  
✅ 3-tier pricing (purchase, wholesale, retail)  

## File Locations

```
database/seeders/
├── ElectricalUnitSeeder.php
├── ElectricalCategorySeeder.php
├── ElectricalOutletSeeder.php
├── ElectricalProductSeeder.php
├── SupplierSeeder.php
├── CustomerSeeder.php
├── PurchaseSeeder.php
├── SaleSeeder.php
├── RolesSeeder.php
├── AdminUserSeeder.php
└── DatabaseSeeder.php

Documentation/
├── SEEDER_README.md (Full documentation)
├── SEEDER_STATUS.md (Summary)
└── QUICK_REFERENCE.md (This file)
```

---
**Status**: ✅ Ready to use  
**Last Updated**: 23 Dec 2025
