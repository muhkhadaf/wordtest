# Panduan Deployment ke Server

## 📋 Informasi Project
- PHPWord Version: **0.17.0**
- PHP Minimum: **5.3.3**
- PHP Target Server: **7.2.6** ✅

## 🚀 Cara Upload ke Server

### File dan Folder yang HARUS Diupload:

```
wordtest/
├── vendor/                 ✅ WAJIB (semua folder dan file di dalamnya)
├── template/              ✅ WAJIB (berisi template.docx)
├── composer.json          ✅ WAJIB
├── generate.php           ✅ WAJIB
├── index.php              ✅ WAJIB
└── .htaccess              ⚠️  (jika ada)
```

### File yang TIDAK PERLU Diupload:

```
❌ .git/
❌ composer.lock (opsional, boleh diupload boleh tidak)
❌ DEPLOYMENT.md (file panduan ini)
```

## ⚠️ PENTING: Folder `vendor/`

**Folder `vendor/` WAJIB diupload ke server!**

- Ukuran folder: ~10-15 MB (tergantung dependencies)
- Berisi semua library PHPWord 0.17.0 dan dependensinya
- Server Anda TIDAK perlu menjalankan `composer install`
- Semuanya sudah siap pakai langsung!

## 🔧 Testing di Server

Setelah upload, test dengan akses:
```
http://domain-anda.com/wordtest/index.php
```

## 📝 Catatan Teknis

### Kenapa Bisa Install di Lokal dengan PHP 8.2?

Kita menggunakan flag `--ignore-platform-reqs` saat install:
```bash
composer install --ignore-platform-reqs
```

Ini memaksa Composer untuk menginstall PHPWord 0.17 meskipun PHP lokal adalah 8.2.12.

### Apakah Aman?

- ✅ **Di Server (PHP 7.2.6)**: 100% aman dan kompatibel
- ⚠️ **Di Lokal (PHP 8.2.12)**: Jangan jalankan, hanya untuk development/upload ke server

## 🐛 Troubleshooting

### Error "Class not found"?
Pastikan folder `vendor/` sudah terupload lengkap.

### Error "Permission denied"?
Set permission folder:
```bash
chmod 755 wordtest/
chmod -R 755 wordtest/vendor/
chmod 777 wordtest/  # untuk folder tempat save file hasil
```

### File tidak ter-download?
Cek permission folder untuk write access.

## 📞 Struktur Project

```
template/template.docx  → Template Word dengan placeholder
index.php               → Form input
generate.php           → Logic generate & download dokumen
vendor/                → Library PHPWord (WAJIB upload)
```

---

**✅ Siap Deploy!** Upload semua file termasuk folder `vendor/` ke server Anda.
