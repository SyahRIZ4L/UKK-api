# 🚀 Panduan Testing dengan Postman - Step by Step

## 📥 Langkah 1: Import Collection ke Postman

### Cara 1: Import File JSON

1. **Buka Postman**
   - Download Postman dari https://www.postman.com/downloads/ (jika belum punya)
   - Install dan buka aplikasi Postman

2. **Import Collection**
   - Klik tombol **"Import"** di pojok kiri atas
   - Klik **"Upload Files"** atau drag-drop file
   - Pilih file: `C:\laragon\www\UKK-api\postman_collection.json`
   - Klik **"Import"**

3. **Collection Siap!**
   - Akan muncul folder "UKK API - Manajemen Proyek" di sidebar kiri
   - Expand folder untuk melihat semua endpoint

### Cara 2: Manual (jika import gagal)

Saya akan tunjukkan cara manual di bawah ↓

---

## 🧪 Langkah 2: Testing API - Flow yang Benar

### ✅ Test 1: LOGIN (Paling Penting!)

**Endpoint:** `POST http://localhost/UKK-api/api/auth/login.php`

1. **Buat New Request**
   - Klik **"New"** → **"HTTP Request"**
   - Atau klik **"+"** untuk new tab

2. **Setup Request:**
   ```
   Method: POST
   URL: http://localhost/UKK-api/api/auth/login.php
   ```

3. **Setup Headers:**
   - Klik tab **"Headers"**
   - Tambahkan:
     ```
     Key: Content-Type
     Value: application/json
     ```

4. **Setup Body:**
   - Klik tab **"Body"**
   - Pilih **"raw"**
   - Pilih **"JSON"** dari dropdown (di sebelah kanan)
   - Masukkan:
   ```json
   {
       "username": "admin",
       "password": "password"
   }
   ```

5. **Klik "Send"**

6. **Response yang Diharapkan:**
   ```json
   {
       "status": "success",
       "message": "Login berhasil",
       "data": {
           "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...",
           "user": {
               "user_id": 1,
               "username": "admin",
               "full_name": "Admin Project",
               "email": "admin@project.com",
               "role": "Project_Admin",
               "current_task_status": "idle"
           }
       }
   }
   ```

7. **PENTING - Copy Token!**
   - Copy seluruh isi dari `"token": "..."`
   - Token ini akan digunakan untuk request lainnya

---

### 💡 Langkah 3: Setup Environment Variable (WAJIB!)

Agar tidak perlu copy-paste token terus-menerus:

1. **Buat Environment Baru:**
   - Klik icon ⚙️ (gear) di pojok kanan atas
   - Atau klik dropdown "No Environment" → **"Manage Environments"**
   - Klik **"Add"** atau **"Create Environment"**

2. **Setup Environment:**
   ```
   Environment Name: UKK API Local
   
   Variable:
   ├─ token
   │  Initial Value: (paste token dari login)
   │  Current Value: (paste token dari login)
   │
   └─ base_url
      Initial Value: http://localhost/UKK-api/api
      Current Value: http://localhost/UKK-api/api
   ```

3. **Save dan Activate:**
   - Klik **"Add"** / **"Save"**
   - Pilih environment "UKK API Local" dari dropdown

---

### ✅ Test 2: GET PROFILE (Dengan Token)

**Endpoint:** `GET http://localhost/UKK-api/api/profile/get_profile.php`

1. **New Request:**
   ```
   Method: GET
   URL: http://localhost/UKK-api/api/profile/get_profile.php
   ```

2. **Setup Headers:**
   ```
   Key: Content-Type
   Value: application/json
   
   Key: Authorization
   Value: Bearer {{token}}
   ```
   
   ⚠️ **PENTING:** 
   - Tulis "Bearer " (dengan spasi setelahnya)
   - Jika sudah setup environment, gunakan `{{token}}`
   - Jika tidak, paste token lengkap: `Bearer eyJ0eXAiOiJ...`

3. **Klik "Send"**

4. **Response:**
   ```json
   {
       "status": "success",
       "message": "Data profile berhasil diambil",
       "data": {
           "profile": { ... },
           "statistics": {
               "total_tasks": 10,
               "completed_tasks": 5,
               ...
           }
       }
   }
   ```

---

### ✅ Test 3: GET DASHBOARD

**Endpoint:** `GET http://localhost/UKK-api/api/home/dashboard.php`

```
Method: GET
URL: http://localhost/UKK-api/api/home/dashboard.php

Headers:
├─ Content-Type: application/json
└─ Authorization: Bearer {{token}}
```

**Klik Send** → Akan dapat data dashboard lengkap!

---

### ✅ Test 4: GET MY TASKS

**Endpoint:** `GET http://localhost/UKK-api/api/task/get_my_tasks.php`

**Tanpa Filter:**
```
Method: GET
URL: http://localhost/UKK-api/api/task/get_my_tasks.php

Headers:
├─ Content-Type: application/json
└─ Authorization: Bearer {{token}}
```

**Dengan Filter:**
```
URL dengan filter status:
http://localhost/UKK-api/api/task/get_my_tasks.php?status=in_progress

URL dengan multiple filter:
http://localhost/UKK-api/api/task/get_my_tasks.php?status=todo&priority=high
```

---

### ✅ Test 5: UPDATE TASK STATUS

**Endpoint:** `POST http://localhost/UKK-api/api/task/update_status.php`

```
Method: POST
URL: http://localhost/UKK-api/api/task/update_status.php

Headers:
├─ Content-Type: application/json
└─ Authorization: Bearer {{token}}

Body (raw - JSON):
{
    "card_id": 1,
    "status": "in_progress",
    "actual_hours": 5.5
}
```

**Status yang valid:**
- `todo` - Belum dikerjakan
- `in_progress` - Sedang dikerjakan
- `review` - Menunggu review
- `done` - Selesai

---

### ✅ Test 6: START TASK

**Endpoint:** `POST http://localhost/UKK-api/api/task/start_task.php`

```
Method: POST
URL: http://localhost/UKK-api/api/task/start_task.php

Headers:
├─ Content-Type: application/json
└─ Authorization: Bearer {{token}}

Body (raw - JSON):
{
    "card_id": 1
}
```

---

### ✅ Test 7: SUBMIT TASK

**Endpoint:** `POST http://localhost/UKK-api/api/task/submit_task.php`

```
Method: POST
URL: http://localhost/UKK-api/api/task/submit_task.php

Headers:
├─ Content-Type: application/json
└─ Authorization: Bearer {{token}}

Body (raw - JSON):
{
    "card_id": 1,
    "actual_hours": 8.5,
    "notes": "Task sudah selesai dikerjakan"
}
```

---

### ✅ Test 8: GET NOTIFICATIONS

**Endpoint:** `GET http://localhost/UKK-api/api/notification/get_notifications.php`

**Tanpa Filter:**
```
Method: GET
URL: http://localhost/UKK-api/api/notification/get_notifications.php

Headers:
├─ Content-Type: application/json
└─ Authorization: Bearer {{token}}
```

**Dengan Filter (hanya unread):**
```
URL: http://localhost/UKK-api/api/notification/get_notifications.php?is_read=0&limit=20
```

---

### ✅ Test 9: MARK NOTIFICATION AS READ

**Endpoint:** `POST http://localhost/UKK-api/api/notification/mark_as_read.php`

```
Method: POST
URL: http://localhost/UKK-api/api/notification/mark_as_read.php

Headers:
├─ Content-Type: application/json
└─ Authorization: Bearer {{token}}

Body (raw - JSON):
{
    "notification_id": 1
}
```

---

### ✅ Test 10: REGISTER USER BARU

**Endpoint:** `POST http://localhost/UKK-api/api/auth/register.php`

```
Method: POST
URL: http://localhost/UKK-api/api/auth/register.php

Headers:
└─ Content-Type: application/json

Body (raw - JSON):
{
    "username": "testuser123",
    "password": "password123",
    "full_name": "User Testing",
    "email": "testuser@example.com"
}
```

**Note:** Semua user otomatis memiliki role **Admin**.

---

## 🎯 Quick Test - Copy Paste Langsung!

### 1️⃣ Login (Copy ini ke Postman)

```
POST http://localhost/UKK-api/api/auth/login.php
Content-Type: application/json

{
    "username": "admin",
    "password": "password"
}
```

### 2️⃣ Setelah dapat token, test Get Profile

```
GET http://localhost/UKK-api/api/profile/get_profile.php
Content-Type: application/json
Authorization: Bearer [PASTE_TOKEN_DISINI]
```

### 3️⃣ Test Dashboard

```
GET http://localhost/UKK-api/api/home/dashboard.php
Content-Type: application/json
Authorization: Bearer [PASTE_TOKEN_DISINI]
```

---

## ⚠️ Troubleshooting

### Error: "Token tidak ditemukan"
**Solusi:** 
- Pastikan header `Authorization` sudah ada
- Format: `Bearer [token]` (ada spasi setelah Bearer)

### Error: "Token tidak valid"
**Solusi:** 
- Token mungkin expired, login ulang
- Copy token yang benar (seluruh string)

### Error: "Method tidak diizinkan"
**Solusi:** 
- Cek HTTP method (GET, POST, PUT)
- Login & Register = POST
- Get Profile, Dashboard, Tasks, Notifications = GET
- Update/Submit = POST

### Error: Connection failed
**Solusi:** 
- Pastikan Laragon sudah running
- Test buka: http://localhost/UKK-api/
- Cek Apache & MySQL di Laragon

### Error: "Semua field harus diisi"
**Solusi:** 
- Cek Body request, pastikan semua field required ada
- Pastikan format JSON benar (tidak ada koma di akhir)

---

## 📊 Status Code yang Mungkin Muncul

| Code | Meaning | Keterangan |
|------|---------|------------|
| 200 | OK | Request berhasil |
| 201 | Created | Data berhasil dibuat (register) |
| 400 | Bad Request | Input tidak valid |
| 401 | Unauthorized | Token tidak valid/tidak ada |
| 403 | Forbidden | Tidak punya akses |
| 404 | Not Found | Data tidak ditemukan |
| 405 | Method Not Allowed | HTTP method salah |
| 500 | Server Error | Error di server |

---

## 💡 Tips Pro

1. **Simpan Request ke Collection**
   - Klik "Save" setelah setup request
   - Beri nama yang jelas
   - Organize dalam folder

2. **Gunakan Environment Variable**
   - Buat variable untuk `base_url` dan `token`
   - Ganti URL jadi: `{{base_url}}/auth/login.php`

3. **Pre-request Script (Advanced)**
   - Bisa auto-login dan ambil token
   - Postman Pro feature

4. **Test Script**
   - Tambahkan test untuk validasi response
   - Contoh:
   ```javascript
   pm.test("Status code is 200", function () {
       pm.response.to.have.status(200);
   });
   ```

---

## 📱 Testing untuk Flutter Integration

Setelah API sudah OK di Postman, untuk test dari Flutter:

1. **Ganti URL di Flutter:**
   ```dart
   // Untuk emulator Android
   static const String baseUrl = 'http://10.0.2.2/UKK-api/api';
   
   // Untuk device real (cek IP komputer di cmd: ipconfig)
   static const String baseUrl = 'http://192.168.1.100/UKK-api/api';
   ```

2. **Test dengan device real:**
   - Pastikan komputer dan HP dalam satu WiFi
   - Cek IP komputer: `ipconfig` (Windows) atau `ifconfig` (Mac/Linux)
   - Gunakan IP tersebut di Flutter

---

**Selamat Testing! 🎉**

Jika ada error atau pertanyaan, cek section Troubleshooting di atas atau hubungi developer.
