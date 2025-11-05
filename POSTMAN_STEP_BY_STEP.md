# 🎯 Panduan Lengkap Testing di Postman - Step by Step

## ⚠️ PENTING - Baca Ini Dulu!

**Base URL yang BENAR:**
```
http://localhost:8000
```

**JANGAN gunakan:**
- ❌ `http://localhost/UKK-api/`
- ❌ `http://localhost:80/`

---

## 📝 STEP 1: TEST REGISTER (Buat User Baru)

### Di Postman:

1. **Buat New Request** (klik tombol + atau New → HTTP Request)

2. **Setup Method dan URL:**
   - Method: **POST** (dropdown di sebelah kiri URL)
   - URL: `http://localhost:8000/api/auth/register.php`

3. **Setup Headers:**
   - Klik tab **"Headers"**
   - Tambahkan:
     ```
     Key: Content-Type
     Value: application/json
     ```

4. **Setup Body:**
   - Klik tab **"Body"**
   - Pilih **"raw"** (radio button)
   - Di dropdown sebelah kanan, pilih **"JSON"**
   - Paste kode ini (GANTI username dengan nama unik Anda):

   ```json
   {
       "username": "user_nov_2025",
       "password": "password123",
       "full_name": "User November 2025",
       "email": "user_nov_2025@test.com"
   }
   ```

5. **Klik tombol "Send"** (biru, di kanan atas)

### ✅ Response yang BENAR:

```json
{
    "status": "success",
    "message": "Registrasi berhasil",
    "data": {
        "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...",
        "user": {
            "user_id": 56,
            "username": "user_nov_2025",
            "full_name": "User November 2025",
            "email": "user_nov_2025@test.com",
            "role": "Admin",
            "current_task_status": "idle"
        }
    }
}
```

### 🔴 PENTING - COPY TOKEN!

Di bagian response, cari baris:
```json
"token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9..."
```

**COPY SELURUH isi token** (yang panjang setelah "token":) dan simpan di Notepad!

---

## 📝 STEP 2: TEST LOGIN

### Di Postman:

1. **Buat New Request** (klik +)

2. **Setup:**
   - Method: **POST**
   - URL: `http://localhost:8000/api/auth/login.php`

3. **Headers:**
   ```
   Content-Type: application/json
   ```

4. **Body** (raw - JSON):
   ```json
   {
       "username": "user_nov_2025",
       "password": "password123"
   }
   ```

5. **Klik Send**

### ✅ Response yang BENAR:

```json
{
    "status": "success",
    "message": "Login berhasil",
    "data": {
        "token": "eyJ0eXAiOiJKV1Qi...",
        "user": {
            "user_id": 56,
            "username": "user_nov_2025",
            "role": "Admin"
        }
    }
}
```

**COPY TOKEN LAGI!** (untuk request selanjutnya)

---

## 📝 STEP 3: TEST GET PROFILE (Pakai Token)

### Di Postman:

1. **Buat New Request**

2. **Setup:**
   - Method: **GET** ← PENTING! Bukan POST
   - URL: `http://localhost:8000/api/profile/get_profile.php`

3. **Klik tab "Authorization"** ← INI CARA TERMUDAH!
   - Type: Pilih **"Bearer Token"** dari dropdown
   - Token: **Paste token di sini** (TANPA kata "Bearer", langsung paste token panjang)
   
   ![Contoh di Postman]
   ```
   TYPE: Bearer Token
   TOKEN: eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJ1c2VyX2lkIjoiNTYi...
   ```

4. **ATAU** jika pakai Headers (alternatif):
   - Klik tab **"Headers"**
   - Tambahkan:
     ```
     Key: Authorization
     Value: Bearer eyJ0eXAiOiJKV1Qi...
     ```
   - ⚠️ **HARUS ADA SPASI** setelah kata "Bearer"!

5. **Klik Send**

### ✅ Response yang BENAR:

```json
{
    "status": "success",
    "message": "Data profile berhasil diambil",
    "data": {
        "profile": {
            "user_id": 56,
            "username": "user_nov_2025",
            "role": "Admin"
        },
        "statistics": {
            "total_tasks": 0,
            "completed_tasks": 0
        }
    }
}
```

---

## 📝 STEP 4: TEST DASHBOARD (Time Tracking)

### Di Postman:

1. **Buat New Request**

2. **Setup:**
   - Method: **GET**
   - URL: `http://localhost:8000/api/home/dashboard.php`

3. **Authorization:**
   - Tab **"Authorization"**
   - Type: **Bearer Token**
   - Token: Paste token Anda

4. **Klik Send**

### ✅ Response yang BENAR:

```json
{
    "status": "success",
    "message": "Data homepage berhasil diambil",
    "data": {
        "time_tracking": {
            "total_projects": 19,
            "completed_projects": 8,
            "avg_completion_days": 0.5
        },
        "task_statistics": {
            "total_tasks": 0,
            "assigned_tasks": 0,
            "in_progress_tasks": 0,
            "completed_tasks": 0
        }
    }
}
```

---

## ❌ TROUBLESHOOTING - Solusi Error

### Error: "Username sudah digunakan"

**Solusi:** Ganti username di request register Anda!

Contoh username yang bisa dicoba:
- `myuser2025`
- `testing123`
- `namaanda_2025`
- `postman_user_1`

### Error: "Username atau password salah" (saat login)

**Penyebab:**
1. Username yang Anda login belum di-register
2. Password salah
3. Typo di username/password

**Solusi:**
- Register dulu user baru (STEP 1)
- Gunakan username dan password yang SAMA persis dengan yang di-register

### Error: "Token tidak ditemukan"

**Penyebab:** Tidak ada header Authorization

**Solusi:**
1. Pastikan di tab **Authorization**, pilih **Bearer Token**
2. Paste token di kolom Token
3. ATAU di Headers, pastikan ada:
   ```
   Authorization: Bearer {token}
   ```

### Error: "Token tidak valid"

**Penyebab:**
1. Token salah/tidak lengkap
2. Ada spasi extra di depan/belakang token
3. Token expired

**Solusi:**
- Login ulang untuk dapat token baru
- Copy token dengan benar (seluruh string panjang)
- Jangan ada spasi di depan/belakang token

### Error: 404 Not Found

**Penyebab:** URL salah

**Solusi:**
- Pastikan URL: `http://localhost:8000/api/...`
- BUKAN: `http://localhost/UKK-api/api/...`

---

## 🎬 VIDEO TUTORIAL (Step by Step)

### Cara Paste Token yang BENAR di Postman:

**Metode 1: Authorization Tab (RECOMMENDED)**

```
1. Klik tab "Authorization" (di bawah URL)
2. Di dropdown "Type", pilih "Bearer Token"
3. Di kolom "Token", klik kanan → Paste
4. Token akan otomatis ter-set!
```

**Metode 2: Headers Tab**

```
1. Klik tab "Headers"
2. Klik "Key", ketik: Authorization
3. Klik "Value", ketik: Bearer (spasi) lalu paste token
4. Pastikan formatnya: Bearer eyJ0eXAi...
```

---

## 📋 Checklist Sebelum Testing

Sebelum mulai testing, pastikan:

- [x] Terminal dengan `php -S localhost:8000` masih berjalan
- [x] Postman sudah dibuka
- [x] Anda sudah siapkan username UNIK untuk register
- [x] Notepad siap untuk copy-paste token

---

## 🎯 Testing Flow yang Benar

```
1. REGISTER user baru → dapat token → simpan token
2. LOGIN dengan user yang sama → dapat token baru → simpan token
3. GET PROFILE → pakai token dari login → berhasil
4. DASHBOARD → pakai token → lihat time tracking
5. GET TASKS → pakai token → lihat task list
6. GET NOTIFICATIONS → pakai token → lihat notifikasi
```

---

## 💾 Simpan Request ke Collection

Agar tidak perlu setup ulang:

1. Setelah request berhasil, klik **"Save"** di kanan atas
2. Beri nama: misal "Login - UKK API"
3. Create new collection: "UKK API Testing"
4. Save

Lain kali tinggal klik dari collection!

---

## 🔑 Credentials untuk Testing

Jika mau pakai user yang sudah ada:

| Username | Password | Status |
|----------|----------|--------|
| admin | password | ❌ Sudah ada, coba login |
| testuser | password | ❌ Sudah ada, coba login |
| testuser2025 | password123 | ✅ Bisa dipakai |

Atau **LEBIH BAIK**: Buat user baru dengan username unik Anda sendiri!

---

## 📞 Masih Error?

Jika masih ada masalah, cek:

1. **Server running?** 
   - Cek terminal, ada tulisan: `PHP 8.3.10 Development Server (http://localhost:8000) started`

2. **URL benar?**
   - Harus: `http://localhost:8000` bukan `localhost/UKK-api`

3. **Method benar?**
   - Login/Register = POST
   - Get Profile/Dashboard/Tasks/Notifications = GET

4. **Token sudah di-paste?**
   - Cek tab Authorization atau Headers

5. **Body format JSON?**
   - Pilih "raw" dan "JSON" di dropdown

---

**Silakan coba lagi dengan panduan ini! Kalau masih error, kasih tahu saya error message-nya.** 😊
