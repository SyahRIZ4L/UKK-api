# 📝 Changelog - Update Role System

## Perubahan yang Dilakukan

### ✅ Role System Disederhanakan

**SEBELUM:**
- 5 Role: Project_Admin, Team_Lead, Developer, Designer, member
- Role berbeda memiliki akses berbeda

**SESUDAH:**
- **1 Role: Admin**
- Semua user memiliki akses penuh

---

## 📄 File yang Diubah

### 1. **api/auth/register.php**
- ✅ Hapus validasi role
- ✅ Semua user otomatis role = 'Admin'
- ✅ Field role dihapus dari request body

### 2. **api/home/dashboard.php**
- ✅ Hapus kondisi role untuk query project
- ✅ Semua user bisa lihat semua project

### 3. **api/task/update_status.php**
- ✅ Hapus validasi role untuk update status
- ✅ Semua user bisa update status task

### 4. **api/task/submit_task.php**
- ✅ Notifikasi dikirim ke semua admin (bukan hanya Team_Lead)

### 5. **index.php**
- ✅ Update tampilan role di landing page

### 6. **README.md**
- ✅ Update dokumentasi role system
- ✅ Update contoh register (hapus field role)

### 7. **POSTMAN_GUIDE.md**
- ✅ Update panduan register
- ✅ Hapus daftar role

### 8. **TESTING.md**
- ✅ Update credentials untuk testing
- ✅ Semua user credentials sekarang role Admin

### 9. **dummy_data.sql**
- ✅ Update INSERT users dengan role 'Admin'
- ✅ Update username menjadi lebih generic (user1, user2, user3)
- ✅ Update assignment dan notification sesuai user baru

---

## 🔄 Cara Update Database

Jika Anda sudah punya data lama, jalankan query ini:

```sql
-- Update semua user menjadi Admin
UPDATE users SET role = 'Admin';

-- Atau hapus semua user dan insert ulang dari dummy_data.sql
TRUNCATE TABLE users;
TRUNCATE TABLE card_assignments;
TRUNCATE TABLE notifications;

-- Kemudian jalankan file dummy_data.sql
```

---

## 🧪 Testing Setelah Update

### 1. Register User Baru

```json
POST http://localhost:8000/api/auth/register.php

{
    "username": "newuser",
    "password": "password123",
    "full_name": "New User",
    "email": "newuser@test.com"
}
```

**Response:** User otomatis dapat role "Admin"

### 2. Login

```json
POST http://localhost:8000/api/auth/login.php

{
    "username": "admin",
    "password": "password"
}
```

### 3. Akses Dashboard

```
GET http://localhost:8000/api/home/dashboard.php
Authorization: Bearer {token}
```

Semua user bisa lihat semua project dan task.

---

## 📊 Perubahan Database Schema

**Tidak ada perubahan di struktur tabel!**

Kolom `role` di tabel `users` tetap ada, hanya isinya yang di-set ke 'Admin' untuk semua user.

Jika ingin mengubah ENUM di database (opsional):

```sql
-- Ubah kolom role menjadi VARCHAR
ALTER TABLE users MODIFY COLUMN role VARCHAR(50) NOT NULL DEFAULT 'Admin';

-- Atau tetap pakai ENUM tapi update valuenya
ALTER TABLE users MODIFY COLUMN role ENUM('Admin') NOT NULL DEFAULT 'Admin';
```

**Note:** Perubahan ini opsional, API tetap berfungsi tanpa mengubah struktur tabel.

---

## ✨ Keuntungan Sistem 1 Role

1. **Lebih Sederhana** - Tidak perlu manage permission per role
2. **Fleksibel** - Semua user bisa melakukan semua aksi
3. **Mudah di-maintain** - Tidak ada logic kondisional berdasarkan role
4. **Cocok untuk tim kecil** - Semua member adalah admin

---

## 🔜 Jika Ingin Tambah Role Lagi (Future)

Jika suatu saat ingin menambahkan role lagi:

1. Update file `api/auth/register.php` - tambahkan validasi role
2. Update file `api/home/dashboard.php` - tambahkan kondisi query based on role
3. Update file `middleware/auth.php` - tambahkan function `checkRole()`
4. Update dokumentasi

---

**Updated:** November 5, 2025  
**Version:** 1.1.0 (Single Role System)
