# 🔗 Cara Menghubungkan Database → API → Flutter

## ✅ SUDAH TERHUBUNG! Berikut Cara Kerjanya:

---

## 📊 ALUR DATA: Database → API → Flutter

```
┌─────────────┐      ┌─────────────┐      ┌─────────────┐
│   MySQL     │ ───► │   PHP API   │ ───► │   Flutter   │
│  Database   │      │  (Backend)  │      │  (Frontend) │
└─────────────┘      └─────────────┘      └─────────────┘
     ▲                      ▲                     ▲
     │                      │                     │
 manajemen-         localhost:8000         localhost:XXXX
 proyek-ukk            (PHP)                  (Flutter)
```

---

## 🎯 STEP 1: Pastikan Database Sudah Ada Data

### Cek Data di Database

Jalankan query ini di MySQL:

```sql
-- Cek users
SELECT user_id, username, full_name, email, role 
FROM users 
ORDER BY user_id DESC 
LIMIT 5;

-- Cek projects
SELECT project_id, project_name, status, created_at 
FROM projects 
LIMIT 5;

-- Cek cards (tasks)
SELECT card_id, card_title, status, priority 
FROM cards 
LIMIT 10;

-- Cek notifications
SELECT notification_id, title, message, created_at 
FROM notifications 
ORDER BY created_at DESC 
LIMIT 5;
```

**Jika data masih kosong, jalankan:**
```sql
-- Import dummy data
SOURCE C:/laragon/www/UKK-api/dummy_data.sql;
```

---

## 🎯 STEP 2: Test API - Pastikan Data Muncul

### 1. Jalankan PHP Server

```powershell
cd C:\laragon\www\UKK-api
php -S localhost:8000
```

**Biarkan terminal ini running!**

---

### 2. Test Endpoint Login (Ambil Token)

Buka PowerShell baru, jalankan:

```powershell
$body = @{
    username = "admin"
    password = "password"
} | ConvertTo-Json

$response = Invoke-RestMethod -Uri "http://localhost:8000/api/auth/login.php" -Method POST -Body $body -ContentType "application/json"

# Tampilkan response
$response | ConvertTo-Json -Depth 5

# Simpan token
$token = $response.data.token
Write-Host "Token: $token"
```

**Expected Output:**
```json
{
  "status": "success",
  "message": "Login berhasil",
  "data": {
    "token": "eyJ0eXAiOiJKV1Qi...",
    "user": {
      "user_id": 51,
      "username": "admin",
      "role": "Admin"
    }
  }
}
```

---

### 3. Test Dashboard API (Lihat Data dari Database)

```powershell
$headers = @{
    "Authorization" = "Bearer $token"
    "Content-Type" = "application/json"
}

$dashboard = Invoke-RestMethod -Uri "http://localhost:8000/api/home/dashboard.php" -Method GET -Headers $headers

# Tampilkan hasil
$dashboard | ConvertTo-Json -Depth 10
```

**Expected Output:**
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
      "total_tasks": 25,
      "assigned_tasks": 5,
      "in_progress_tasks": 3,
      "completed_tasks": 17
    },
    "new_tasks": [
      {
        "card_id": 15,
        "card_title": "Task Baru",
        "status": "todo",
        "priority": "high",
        "project_name": "Website E-Commerce"
      }
    ],
    "history_tasks": [
      {
        "card_id": 12,
        "card_title": "Fix Bug Login",
        "status": "done",
        "completed_at": "2025-11-04 15:30:00"
      }
    ]
  }
}
```

---

### 4. Test Get Tasks (Lihat Semua Task)

```powershell
$tasks = Invoke-RestMethod -Uri "http://localhost:8000/api/task/get_my_tasks.php" -Method GET -Headers $headers

$tasks.data.tasks | Format-Table -Property card_id, card_title, status, priority
```

---

### 5. Test Get Notifications

```powershell
$notif = Invoke-RestMethod -Uri "http://localhost:8000/api/notification/get_notifications.php" -Method GET -Headers $headers

$notif.data.notifications | Format-Table -Property notification_id, title, message, is_read
```

---

## 🎯 STEP 3: Hubungkan ke Flutter

### A. Setup Flutter Project

Sudah dibuat di: `C:\ukk_project_management`

### B. Pastikan Base URL Benar

Edit file `C:\ukk_project_management\lib\utils\constants.dart`:

```dart
class ApiConstants {
  static const String baseUrl = 'http://localhost:8000';
  
  // Untuk Android Emulator gunakan:
  // static const String baseUrl = 'http://10.0.2.2:8000';
  
  // Untuk Physical Device, gunakan IP komputer:
  // static const String baseUrl = 'http://192.168.1.XXX:8000';
  
  // ... endpoints lainnya
}
```

**Cara cek IP komputer:**
```powershell
ipconfig
# Lihat bagian "IPv4 Address" pada Wi-Fi atau Ethernet
```

---

### C. Test Flutter Connect ke API

1. **Buka project Flutter:**
```powershell
cd C:\ukk_project_management
code .
```

2. **Jalankan Flutter:**
```bash
# Untuk Web/Chrome
flutter run -d chrome

# Untuk Windows Desktop
flutter run -d windows

# Untuk Android Emulator
flutter run -d emulator-5554
```

3. **Test Login di Flutter:**
   - Buka aplikasi
   - Masukkan username: `admin`
   - Masukkan password: `password`
   - Klik Login

4. **Jika berhasil, Anda akan melihat:**
   - Dashboard dengan data Time Tracking
   - Task Statistics
   - New Tasks (dari database)
   - History Tasks (dari database)

---

## 🔍 DEBUGGING - Jika Data Tidak Muncul

### 1. Cek Koneksi Database

Edit `C:\laragon\www\UKK-api\config.php`, tambahkan debug:

```php
<?php
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'manajemen-proyek-ukk';

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die(json_encode([
        'status' => 'error',
        'message' => 'Database connection failed: ' . mysqli_connect_error()
    ]));
}

// TEST: Cek jumlah data
$test = mysqli_query($conn, "SELECT COUNT(*) as total FROM users");
$result = mysqli_fetch_assoc($test);
error_log("Total users in database: " . $result['total']);

mysqli_set_charset($conn, 'utf8mb4');
?>
```

### 2. Cek PHP Error Log

Lihat di terminal yang menjalankan `php -S localhost:8000`

Atau buat file `test_db.php`:

```php
<?php
require_once 'config.php';

header('Content-Type: application/json');

// Test query
$query = "SELECT user_id, username, email FROM users LIMIT 5";
$result = mysqli_query($conn, $query);

$users = [];
while ($row = mysqli_fetch_assoc($result)) {
    $users[] = $row;
}

echo json_encode([
    'status' => 'success',
    'total_users' => count($users),
    'users' => $users
]);
?>
```

**Test:**
```
http://localhost:8000/test_db.php
```

---

### 3. Cek CORS di Flutter Web

Jika testing di Chrome dan ada error CORS, tambahkan di semua file API:

```php
<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}
// ... kode lainnya
```

**Sudah ditambahkan di semua file API!** ✅

---

### 4. Cek Network di Flutter

Tambahkan logging di `api_service.dart`:

```dart
static Future<Map<String, dynamic>> getDashboard() async {
  try {
    print('📡 Calling: ${ApiConstants.dashboard}');
    
    final response = await http.get(
      Uri.parse(ApiConstants.dashboard),
      headers: _getHeaders(requiresAuth: true),
    );
    
    print('📥 Response Status: ${response.statusCode}');
    print('📥 Response Body: ${response.body}');
    
    return _handleResponse(response);
  } catch (e) {
    print('❌ Error: $e');
    throw Exception('Gagal mengambil dashboard: $e');
  }
}
```

Lihat output di console Flutter.

---

## 📊 MONITORING DATA FLOW

### Database → API

**Test manual di MySQL:**
```sql
-- Sama seperti query API
SELECT 
    COUNT(*) as total_projects,
    SUM(CASE WHEN status = 'Completed' THEN 1 ELSE 0 END) as completed_projects
FROM projects;
```

**Test via API:**
```
GET http://localhost:8000/api/home/dashboard.php
Header: Authorization: Bearer {token}
```

### API → Flutter

**Di Flutter, lihat di Debug Console:**
```
flutter: 📡 Calling: http://localhost:8000/api/home/dashboard.php
flutter: 📥 Response Status: 200
flutter: 📥 Response Body: {"status":"success","data":{...}}
```

---

## ✅ CHECKLIST KONEKSI

Pastikan semua ini sudah dilakukan:

- [ ] Database `manajemen-proyek-ukk` ada
- [ ] Tabel users, projects, cards, notifications ada data
- [ ] PHP server running di `localhost:8000`
- [ ] Test login API berhasil (dapat token)
- [ ] Test dashboard API berhasil (dapat data)
- [ ] Flutter base URL sudah benar
- [ ] Flutter bisa login
- [ ] Flutter dashboard menampilkan data dari database

---

## 🚀 FLOW LENGKAP: Login → Lihat Data

### 1. User Login di Flutter

```dart
// Flutter: login_screen.dart
await AuthService.login(
  username: 'admin',
  password: 'password',
);
```

**↓ HTTP Request:**
```
POST http://localhost:8000/api/auth/login.php
Body: {"username":"admin","password":"password"}
```

**↓ PHP API Query Database:**
```php
// api/auth/login.php
$query = "SELECT * FROM users WHERE username = 'admin'";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);
```

**↓ Database Response:**
```
user_id: 51
username: admin
password: $2y$10$hashed...
role: Admin
```

**↓ API Response:**
```json
{
  "status": "success",
  "data": {
    "token": "eyJ0eXAiOiJKV1Qi...",
    "user": {...}
  }
}
```

**↓ Flutter Simpan Token:**
```dart
// storage_service.dart
await _prefs.setString('auth_token', token);
```

---

### 2. Flutter Load Dashboard

```dart
// Flutter: home_screen.dart
final response = await ApiService.getDashboard();
```

**↓ HTTP Request:**
```
GET http://localhost:8000/api/home/dashboard.php
Header: Authorization: Bearer eyJ0eXAi...
```

**↓ PHP API Query Database:**
```php
// api/home/dashboard.php
$projectStatsQuery = "SELECT COUNT(*) as total_projects FROM projects";
$result = mysqli_query($conn, $projectStatsQuery);
```

**↓ Database Response:**
```
total_projects: 19
completed_projects: 8
avg_completion_days: 0.5
```

**↓ API Response:**
```json
{
  "status": "success",
  "data": {
    "time_tracking": {
      "total_projects": 19,
      "completed_projects": 8
    }
  }
}
```

**↓ Flutter Tampilkan Data:**
```dart
// home_screen.dart
Text('${_totalProjects}') // 19
Text('${_completedProjects}') // 8
```

**↓ User Lihat di Layar:**
```
┌─────────────────────┐
│ Total Projects: 19  │
│ Completed: 8        │
└─────────────────────┘
```

---

## 🎯 KESIMPULAN

**SEMUA SUDAH TERHUBUNG!**

✅ Database MySQL → ✅ PHP API → ✅ Flutter App

**Yang perlu Anda lakukan:**

1. **Jalankan PHP Server:**
   ```powershell
   cd C:\laragon\www\UKK-api
   php -S localhost:8000
   ```

2. **Jalankan Flutter:**
   ```bash
   cd C:\ukk_project_management
   flutter run -d chrome
   ```

3. **Login & Lihat Data:**
   - Username: `admin`
   - Password: `password`
   - Data dari database akan muncul otomatis!

**Selamat! Aplikasi sudah berjalan lengkap!** 🎉

---

## 📞 Quick Commands

**Start Backend:**
```powershell
cd C:\laragon\www\UKK-api ; php -S localhost:8000
```

**Start Frontend:**
```bash
cd C:\ukk_project_management ; flutter run -d chrome
```

**Test API:**
```powershell
# Login
Invoke-RestMethod -Uri "http://localhost:8000/api/auth/login.php" -Method POST -Body '{"username":"admin","password":"password"}' -ContentType "application/json"

# Dashboard (ganti {token} dengan token dari login)
$headers = @{"Authorization"="Bearer {token}"}
Invoke-RestMethod -Uri "http://localhost:8000/api/home/dashboard.php" -Method GET -Headers $headers
```

**DONE!** ✨
