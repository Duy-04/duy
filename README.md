# 🎓 Hệ thống Quản lý Sinh viên (Student Management System)

Giai đoạn 1: Quản lý Đăng nhập, Đăng ký & Cơ sở dữ liệu Lớp học. 
Kiến trúc xây dựng: **Laravel (MVC) + Eloquent ORM + UI Hiện đại (Bootstrap 5 / TailwindCSS)**.

---

## 🚀 1. Phân tích & Kiến trúc Hệ thống

### 🛠 Các lệnh Artisan cần thiết
Để khởi tạo các thành phần cốt lõi, chạy các lệnh sau trong Terminal:

```bash
# 1. Bảng User thường có sẵn trong Laravel, nhưng nếu cần tạo controller xử lý Auth:
php artisan make:controller AuthController

# 2. Xây dựng CRUD cho Lớp học (Tạo Model, Migration và Resource Controller cùng lúc):
php artisan make:model Classroom -mcr

# 3. (Tùy chọn) Tạo Seeder để có tài khoản test:
php artisan make:seeder DatabaseSeeder
```

### 🗄 Thiết kế Cấu trúc Database (Schema)

**1. Bảng `users` (Quản lý tài khoản):**
- `id`: unsigned BigInt (Primary Key, Auto Increment)
- `name`: string (Họ tên)
- `email`: string (Email đăng nhập, Unique)
- `email_verified_at`: timestamp (Xác thực email - nullable)
- `password`: string (Mật khẩu đã mã hóa Hash / Bcrypt)
- `remember_token`: string
- `created_at`, `updated_at`: timestamps

**2. Bảng `classrooms` (Quản lý Lớp học):**
- `id`: unsigned BigInt (Primary Key, Auto Increment)
- `name`: string (Tên lớp học, vd: "Công nghệ thông tin 1")
- `code`: string (Mã lớp, Unique, vd: "CNTT01")
- `description`: text (Mô tả ngành/lớp, Nullable)
- `status`: boolean (Trạng thái hoạt động, Mặc định: 1 - Đang mở)
- `created_at`, `updated_at`: timestamps

### 🌐 Danh sách Routes (RESTful API Standard)

File: `routes/web.php`

```php
// --- BÀI 1: AUTHENTICATION ---
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// --- BÀI 2: CLASSROOM CRUD ---
// Middleware auth bắt buộc user phải đăng nhập mới được quản lý lớp
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () { return view('dashboard'); })->name('dashboard');
    
    // Tạo toàn bộ routes: index, create, store, show, edit, update, destroy
    Route::resource('classrooms', ClassroomController::class);
});
```

---

## 📂 2. Cấu trúc File & Template Inheritance

Giao diện sẽ được thiết kế hiện đại (Modern UI) với bóng đổ (shadow), hiệu ứng kính (glassmorphism), và border-radius bo góc mềm mại.

**1. Layout Tổng (`resources/views/layouts/app.blade.php`):**
Đây là file bộ khung xương. Chứa các thành phần dùng chung:
- **Header/Navbar:** Logo, liên kết menu, tên user đang đăng nhập, nút Logout.
- **Sidebar (Tùy chọn):** Điều hướng tới menu "Quản lý lớp học".
- **Flash Messages:** Khu vực hiển thị thông báo (Thêm thành công, lỗi validation, v.v).
- **Phần nội dung động (`@yield('content')`):** Nơi các trang con sẽ "bơm" nội dung vào.
- **Footer:** Bản quyền, links.

**2. Các trang con kế thừa Layout:**
Mọi trang con đều sử dụng `@extends('layouts.app')` và bỏ nội dung vào `@section('content')`.
- Tách thư mục Auth: `views/auth/login.blade.php`, `views/auth/register.blade.php` (Giao diện form dạng card căn giữa màn hình, bóng đổ nổi bật).
- Tách thư mục Classroom: 
  - `views/classrooms/index.blade.php`: Table hiển thị danh sách lớp (Styles hiện đại không viền thô, table hover effect) + Phân trang (`{{ $classrooms->links() }}`).
  - `views/classrooms/create.blade.php` & `edit.blade.php`: Sử dụng chung một layout form chuẩn chỉnh, cấu trúc input đẹp (Floating labels).

**3. Thư mục cốt lõi cần quan tâm:**
- `app/Models/User.php` & `Classroom.php` (Khai báo `$fillable` để cho phép thao tác sửa).
- `app/Http/Controllers/` (Viết logic điều hướng, xử lý request).
- `resources/views/` (Toàn bộ template HTML/Blade).

---

## ⚙️ 3. Yêu cầu & Hướng dẫn Cài đặt

### Yêu cầu môi trường
- PHP >= 8.1
- Composer
- MySQL / MariaDB

### 🛠 Hướng dẫn chạy dự án (Từng bước)

1. **Clone dự án (hoặc mở folder dự án có sẵn):**
   ```bash
   git clone <repo-url>
   cd ten_du_an
   ```

2. **Cài đặt thư viện (Dependencies):**
   ```bash
   composer install
   npm install && npm run build
   ```

3. **Cấu hình môi trường (.env):**
   Tạo file `.env` từ file mẫu:
   ```bash
   cp .env.example .env
   ```
   *Cấu hình DB trong `.env`:*
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=student_management  # (Lưu ý tạo database tên này trong phpMyAdmin trước)
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Tạo App Key:**
   ```bash
   php artisan key:generate
   ```

5. **Chạy Migration để tạo cấu trúc CSDL:**
   ```bash
   php artisan migrate
   ```

6. **Chạy dự án trên Local server:**
   ```bash
   php artisan serve
   ```
   *Truyền duyệt tới địa chỉ: `http://localhost:8000`*

---

## 🔄 4. Tổng quan Hệ thống (System Overview)

Hệ thống hoạt động tuân thủ chặt chẽ theo mô hình **MVC (Model - View - Controller)** kết hợp **Eloquent ORM** của hệ sinh thái Laravel.

**🔰 Luồng Dữ liệu (Data Flow) - Ví dụ khi Thêm Lớp học mới:**

1. **View (Giao diện):** Người dùng nhập thông tin vào Form thêm lớp học (`create.blade.php`) và nhấn nút "Lưu".
2. **Route:** Trình duyệt gửi Request (Method POST) tới ứng dụng, Route bắt lấy request này và kích hoạt method `store` trong file `ClassroomController`.
3. **Controller:** 
   - Tiếp nhận Request, lập tức Validate dữ liệu đầu vào (còn gọi là kiểm tra tính hợp lệ: bắt buộc nhập tên lớp, mã lớp...).
   - Nếu hợp lệ, hướng dẫn Model thao tác ghi dữ liệu: `Classroom::create($request->all());`
4. **Eloquent Model:** Model `Classroom` nhận dữ liệu, tự động chuyển đổi (map) vào cấu trúc chuẩn sinh cho bảng.
5. **Database (MySQL):** Thực thi câu lệnh `INSERT INTO classrooms...` chạy trực tiếp trên cơ sở dữ liệu và xác nhận thành công.
6. **Controller:** Nhận kết quả thành công từ Model, ra lệnh `redirect` đưa người dùng tự động nhảy về trang danh sách (`index`) kèm thông báo Flash Session "Thêm thành công!".
7. **View:** Trình duyệt tải lại giao diện hiển thị danh sách, đổ các lớp mới sinh ra + Flash message nổi lên góc màn hình (Toast thông báo).

*Luồng Đăng nhập / Đăng ký cũng diễn ra với quy trình trên nhưng thay Model thao tác bằng việc dùng thẳng thư viện `Auth::attempt()` hỗ trợ sẵn của Laravel.*

---
*Developed with Laravel ❤️*
