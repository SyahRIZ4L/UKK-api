# API Manajemen Proyek UKK

API ini dibuat dengan PHP Native untuk sistem manajemen proyek berbasis Kanban Board yang akan dihubungkan dengan aplikasi Flutter.

## 📋 Fitur

- **Authentication** (Login & Register dengan JWT)
- **Profile Management** (Get Profile & Edit Profile)
- **Dashboard/Homepage** dengan:
  - Time Tracking (Project Selesai & Rata-rata Waktu Penyelesaian)
  - Update New Task
  - History Task
  - Task Statistics
- **Task Management**:
  - Get Task Details
  - Update Status Task (todo, in_progress, review, done)
  - Start Task
  - Submit Task (untuk review)
  - Get My Tasks (dengan filter)
- **Notification System**:
  - Get Notifications
  - Mark as Read
  - Mark All as Read

## 🔐 Role System

Sistem memiliki **1 role** untuk semua user:
- **Admin** - Semua user adalah Admin dengan akses penuh ke semua fitur

## 📁 Struktur File

```
UKK-api/
├── config.php                          # Konfigurasi database
├── helpers/
│   ├── response.php                    # Helper untuk response API
│   └── jwt.php                         # Helper untuk JWT token
├── middleware/
│   └── auth.php                        # Middleware autentikasi
└── api/
    ├── auth/
    │   ├── login.php                   # POST - Login
    │   └── register.php                # POST - Register
    ├── profile/
    │   ├── get_profile.php             # GET - Ambil data profile
    │   └── update_profile.php          # PUT/POST - Update profile
    ├── home/
    │   └── dashboard.php               # GET - Dashboard homepage
    ├── task/
    │   ├── get_task.php                # GET - Detail task
    │   ├── get_my_tasks.php            # GET - Daftar task saya
    │   ├── update_status.php           # PUT/POST - Update status task
    │   ├── start_task.php              # POST - Mulai mengerjakan task
    │   └── submit_task.php             # POST - Submit task untuk review
    └── notification/
        ├── get_notifications.php       # GET - Ambil notifikasi
        ├── mark_as_read.php            # PUT/POST - Tandai notifikasi dibaca
        └── mark_all_as_read.php        # PUT/POST - Tandai semua dibaca
```

## 🚀 Endpoint API

### Authentication

#### 1. Login
```
POST /api/auth/login.php
Content-Type: application/json

Request Body:
{
    "username": "johndoe",
    "password": "password123"
}

Response:
{
    "status": "success",
    "message": "Login berhasil",
    "data": {
        "token": "eyJ0eXAiOiJKV1QiLCJhbGc...",
        "user": {
            "user_id": 1,
            "username": "johndoe",
            "full_name": "John Doe",
            "email": "john@example.com",
            "role": "Developer",
            "current_task_status": "idle"
        }
    }
}
```

#### 2. Register
```
POST /api/auth/register.php
Content-Type: application/json

Request Body:
{
    "username": "johndoe",
    "password": "password123",
    "full_name": "John Doe",
    "email": "john@example.com"
}

Response: (sama seperti login)
```

### Profile

#### 3. Get Profile
```
GET /api/profile/get_profile.php
Authorization: Bearer {token}

Response:
{
    "status": "success",
    "message": "Data profile berhasil diambil",
    "data": {
        "profile": { ... },
        "statistics": {
            "total_tasks": 10,
            "completed_tasks": 5,
            "in_progress_tasks": 2,
            "assigned_tasks": 3
        }
    }
}
```

#### 4. Update Profile
```
PUT /api/profile/update_profile.php
Authorization: Bearer {token}
Content-Type: application/json

Request Body:
{
    "full_name": "John Doe Updated",
    "email": "newemail@example.com",
    "username": "newusername",
    "current_password": "oldpass",  // Required jika update password
    "new_password": "newpass"       // Optional
}
```

### Dashboard/Homepage

#### 5. Get Dashboard Data
```
GET /api/home/dashboard.php
Authorization: Bearer {token}

Response:
{
    "status": "success",
    "message": "Data homepage berhasil diambil",
    "data": {
        "time_tracking": {
            "total_projects": 5,
            "completed_projects": 2,
            "avg_completion_days": 15.5,
            "in_progress_projects": 3
        },
        "task_statistics": {
            "total_tasks": 20,
            "assigned_tasks": 5,
            "in_progress_tasks": 3,
            "completed_tasks": 10,
            "review_tasks": 2,
            "overdue_tasks": 1
        },
        "current_tasks": [ ... ],
        "new_tasks": [ ... ],
        "history_tasks": [ ... ]
    }
}
```

### Task Management

#### 6. Get Task Detail
```
GET /api/task/get_task.php?card_id=1
Authorization: Bearer {token}

Response:
{
    "status": "success",
    "message": "Detail task berhasil diambil",
    "data": {
        "task": { ... },
        "assignments": [ ... ]
    }
}
```

#### 7. Get My Tasks
```
GET /api/task/get_my_tasks.php?status=in_progress&project_id=1&priority=high
Authorization: Bearer {token}

Query Parameters (Optional):
- status: todo, in_progress, review, done
- project_id: ID project
- priority: low, medium, high
```

#### 8. Update Task Status
```
POST /api/task/update_status.php
Authorization: Bearer {token}
Content-Type: application/json

Request Body:
{
    "card_id": 1,
    "status": "in_progress",  // todo, in_progress, review, done
    "actual_hours": 5.5       // Optional
}
```

#### 9. Start Task
```
POST /api/task/start_task.php
Authorization: Bearer {token}
Content-Type: application/json

Request Body:
{
    "card_id": 1
}
```

#### 10. Submit Task (untuk review)
```
POST /api/task/submit_task.php
Authorization: Bearer {token}
Content-Type: application/json

Request Body:
{
    "card_id": 1,
    "actual_hours": 8.5,    // Optional
    "notes": "Task selesai" // Optional
}
```

### Notifications

#### 11. Get Notifications
```
GET /api/notification/get_notifications.php?limit=20&is_read=0
Authorization: Bearer {token}

Query Parameters (Optional):
- limit: Jumlah notifikasi (default: 50)
- is_read: 0 (unread) atau 1 (read)

Response:
{
    "status": "success",
    "message": "Notifikasi berhasil diambil",
    "data": {
        "notifications": [ ... ],
        "total": 20,
        "unread_count": 5
    }
}
```

#### 12. Mark Notification as Read
```
POST /api/notification/mark_as_read.php
Authorization: Bearer {token}
Content-Type: application/json

Request Body:
{
    "notification_id": 1
}
```

#### 13. Mark All Notifications as Read
```
POST /api/notification/mark_all_as_read.php
Authorization: Bearer {token}
```

## 🔧 Setup & Instalasi

1. **Clone/Copy** folder ini ke dalam direktori web server (Laragon/XAMPP)
   ```
   C:\laragon\www\UKK-api
   ```

2. **Import Database** (pastikan sudah ada database `manajemen-proyek-ukk`)

3. **Konfigurasi Database** di `config.php`:
   ```php
   $host = "localhost";
   $user = "root";
   $pass = "";
   $db   = "manajemen-proyek-ukk";
   ```

4. **Ubah Secret Key JWT** di `helpers/jwt.php` (untuk production):
   ```php
   private static $secret_key = "your-secret-key-change-this-in-production-2024";
   ```

5. **Test API** menggunakan Postman atau tools lainnya:
   ```
   http://localhost/UKK-api/api/auth/login.php
   ```

## 📱 Integrasi dengan Flutter

### 1. Setup HTTP Package
```yaml
dependencies:
  http: ^1.1.0
```

### 2. Contoh Service Class
```dart
import 'package:http/http.dart' as http;
import 'dart:convert';

class ApiService {
  static const String baseUrl = 'http://localhost/UKK-api/api';
  
  // Login
  Future<Map<String, dynamic>> login(String username, String password) async {
    final response = await http.post(
      Uri.parse('$baseUrl/auth/login.php'),
      headers: {'Content-Type': 'application/json'},
      body: json.encode({
        'username': username,
        'password': password,
      }),
    );
    
    return json.decode(response.body);
  }
  
  // Get Dashboard (with token)
  Future<Map<String, dynamic>> getDashboard(String token) async {
    final response = await http.get(
      Uri.parse('$baseUrl/home/dashboard.php'),
      headers: {
        'Content-Type': 'application/json',
        'Authorization': 'Bearer $token',
      },
    );
    
    return json.decode(response.body);
  }
  
  // Update Task Status
  Future<Map<String, dynamic>> updateTaskStatus(
    String token, 
    int cardId, 
    String status
  ) async {
    final response = await http.post(
      Uri.parse('$baseUrl/task/update_status.php'),
      headers: {
        'Content-Type': 'application/json',
        'Authorization': 'Bearer $token',
      },
      body: json.encode({
        'card_id': cardId,
        'status': status,
      }),
    );
    
    return json.decode(response.body);
  }
}
```

## 📊 Status Task Flow

```
todo → in_progress → review → done
```

- **todo**: Task baru di-assign
- **in_progress**: Task sedang dikerjakan
- **review**: Task selesai, menunggu review
- **done**: Task sudah di-approve

## 🔔 Notification Types

- `task_status_update` - Perubahan status task
- `task_completed` - Task selesai dan menunggu review
- `task_assigned` - Task baru di-assign (bisa ditambahkan)
- `task_approved` - Task di-approve (bisa ditambahkan)

## 🛡️ Security Notes

1. **JWT Token**: Token berlaku selama 30 hari. Untuk production, sesuaikan duration sesuai kebutuhan.
2. **Password**: Di-hash menggunakan `password_hash()` dengan algoritma bcrypt.
3. **SQL Injection**: Sudah menggunakan `mysqli_real_escape_string()` untuk sanitasi input.
4. **CORS**: Sudah diaktifkan dengan `Access-Control-Allow-Origin: *`. Untuk production, ganti dengan domain spesifik.

## 📝 To-Do / Enhancement

- [ ] Tambahkan API untuk create/update/delete task (untuk admin/team lead)
- [ ] Tambahkan API untuk project management
- [ ] Tambahkan API untuk board management
- [ ] Tambahkan file upload untuk task attachment
- [ ] Implementasi refresh token
- [ ] Rate limiting
- [ ] API documentation dengan Swagger/OpenAPI
- [ ] Unit testing

## 👨‍💻 Developer Notes

- Semua endpoint mengembalikan format JSON konsisten
- Status code HTTP sesuai standar (200, 201, 400, 401, 403, 404, 500)
- Error handling menggunakan try-catch dan transaction untuk operasi kompleks
- Notifikasi otomatis dibuat saat ada update task

## 📞 Support

Jika ada pertanyaan atau issue, silakan hubungi developer atau buat issue di repository.

---
**Last Updated**: November 2025
**Version**: 1.0.0
