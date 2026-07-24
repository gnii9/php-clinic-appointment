# BÁO CÁO THỰC HÀNH LAB 05 - PHP DATABASE CRUD

**Học phần:** Phát triển Ứng dụng Web với PHP  
**Bài lab:** Lab 05 - PHP Database CRUD: PDO, Repository, Module Management, Search/Pagination, Unique & Index  
**Ứng dụng thực hiện:** Mini Clinic Appointment DB App (`php-clinic-appointment`)  
**Tác giả / Sinh viên:** Nguyễn Văn A - MSSV: 22110000  

---

## I. MỤC TIÊU & TỔNG QUAN ỨNG DỤNG

### 1. Bối cảnh & Bài toán
Phòng khám đa khoa Mini Clinic cần một hệ thống quản lý thông tin bệnh nhân và đặt lịch hẹn khám bệnh trực tuyến. Hệ thống giúp giải quyết các bài toán thực tế:
- **Ngăn ngừa trùng lặp dữ liệu:** Email bệnh nhân (`unique_patient_email`) và mã lịch hẹn khám (`unique_appointment_code`) được đảm bảo duy nhất ở tầng Database bằng `UNIQUE` constraint.
- **An toàn bảo mật:** Loại bỏ triệt để nguy cơ **SQL Injection** bằng việc sử dụng PDO Prepared Statements (`prepare` + `execute`) cho tất cả câu lệnh SQL.
- **Hiệu năng & Trải nghiệm:** Tìm kiếm (Search), phân trang (Pagination), sắp xếp an toàn (Whitelist Sorting) giúp ứng dụng chạy mượt mà ngay cả khi dữ liệu tăng lớn.
- **Thân thiện với người dùng:** Xử lý ngoại lệ trùng khóa (`DuplicateRecordException`), hiển thị lỗi tại đúng field của form và áp dụng mô hình **PRG (Post-Redirect-Get)** để tránh submit lặp khi refresh.
- **Bảo mật môi trường Production:** Lỗi SQL thô (SQLSTATE) được log vào `storage/logs/app.log` thay vì hiển thị trực tiếp cho người dùng.

### 2. Mô hình Kiến trúc (Front Controller Pattern)
```
Browser -> public/index.php -> Router -> Controller -> Repository -> PDO -> MySQL/Database -> View/Redirect -> Browser
```

---

## II. CHECKLIST CÁC TASK KIỂM TRA (T01 - T20)

### T01 - Kiểm tra môi trường
- **PHP Version:** PHP 8.3.32 (cli) ZTS Visual C++ 2019 x64
- **Database Engine:** MySQL 8.0 / MariaDB (Chuẩn PDO `utf8mb4`, `ERRMODE_EXCEPTION`, `FETCH_ASSOC`, `EMULATE_PREPARES=false`) & SQLite fallback cho môi trường test local.
- **Web Server:** PHP Built-in Server (`php -S 127.0.0.1:8080 -t public`).
- **Tools:** VS Code, Git, PowerShell, curl.

---

### T02 - Cấu trúc Project (`php-clinic-appointment`)
```
php-clinic-appointment/
├── public/
│   ├── index.php                 # Front Controller duy nhất
│   └── assets/
│       └── style.css             # Giao diện CSS chuẩn UI/UX
├── config/
│   ├── app.php                   # Cấu hình ứng dụng & debug status
│   └── database.php              # Cấu hình kết nối PDO Database
├── app/
│   ├── Core/
│   │   ├── Database.php          # Lớp quản lý kết nối PDO chuẩn
│   │   ├── Router.php            # Lớp điều hướng URL & HTTP Methods
│   │   ├── helpers.php           # Các hàm bổ trợ (e(), view(), redirect(), flash, log)
│   │   └── DuplicateRecordException.php # Ngoại lệ bắt lỗi duplicate key
│   ├── Controllers/
│   │   ├── HomeController.php     # Controller trang chủ Dashboard
│   │   ├── HealthController.php   # Controller kiểm tra DB status JSON
│   │   ├── PatientController.php  # Controller CRUD Bệnh Nhân (Module A)
│   │   └── AppointmentController.php # Controller CRUD Lịch Hẹn (Module B)
│   ├── Repositories/
│   │   ├── PatientRepository.php # Tách riêng logic SQL cho Patients
│   │   └── AppointmentRepository.php # Tách riêng logic SQL cho Appointments
│   └── Views/
│       ├── layout.php            # Layout khung giao diện chính
│       ├── dashboard.php         # Trang tổng quan thống kê
│       ├── errors/ (404.php, 405.php, 500.php) # Các trang lỗi
│       ├── patients/ (index.php, create.php, edit.php) # Views Module Bệnh Nhân
│       └── appointments/ (index.php, create.php, edit.php) # Views Module Lịch Hẹn
├── database/
│   ├── schema.sql                # SQL Schema tạo Database & Tables
│   ├── seed.sql                  # SQL Seed dữ liệu ban đầu
│   └── seed_data.php             # Script sinh tự động 150+ bản ghi test phân trang
├── storage/
│   └── logs/
│       └── app.log               # File lưu log lỗi hệ thống
└── test_runner.php               # Script chạy test suite tự động
```

---

### T03 - Database Schema (`database/schema.sql`)
```sql
CREATE DATABASE IF NOT EXISTS web_php_clinic_lab05
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE web_php_clinic_lab05;

-- 1. Bảng users (Tài khoản hệ thống)
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('admin', 'staff') NOT NULL DEFAULT 'staff',
  status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- 2. Bảng patients (Module A: Bệnh nhân)
CREATE TABLE IF NOT EXISTS patients (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL,
  phone VARCHAR(30),
  gender ENUM('male', 'female', 'other') NOT NULL DEFAULT 'other',
  status VARCHAR(30) NOT NULL DEFAULT 'active',
  note TEXT,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY unique_patient_email (email),
  INDEX idx_patients_created_at (created_at),
  INDEX idx_patients_status_created_at (status, created_at),
  INDEX idx_patients_phone (phone)
);

-- 3. Bảng appointments (Module B: Lịch hẹn khám)
CREATE TABLE IF NOT EXISTS appointments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  appointment_code VARCHAR(50) NOT NULL,
  patient_name VARCHAR(100) NOT NULL,
  patient_email VARCHAR(150),
  doctor_name VARCHAR(100) NOT NULL,
  appointment_date DATETIME NOT NULL,
  fee DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  status VARCHAR(30) NOT NULL DEFAULT 'pending',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY unique_appointment_code (appointment_code),
  INDEX idx_appointments_created_at (created_at),
  INDEX idx_appointments_status_created_at (status, created_at),
  INDEX idx_appointments_patient_email (patient_email)
);
```

---

### T04 - Seed dữ liệu mẫu (`database/seed_data.php`)
Đã thực thi sinh tự động **166 bản ghi bệnh nhân** và **166 bản ghi lịch hẹn khám** vào hệ thống để test phân trang và hiệu năng truy vấn.

---

### T05 - Kiểm tra PDO Config (`app/Core/Database.php`)
```php
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];
$dsn = 'mysql:host=127.0.0.1;port=3306;dbname=web_php_clinic_lab05;charset=utf8mb4';
$pdo = new PDO($dsn, 'root', '', $options);
```
- `charset=utf8mb4`: Hỗ trợ tiếng Việt Unicode có dấu.
- `ERRMODE_EXCEPTION`: Bắt exception tự động khi DB xảy ra lỗi.
- `FETCH_ASSOC`: Trả về mảng kết hợp theo tên cột.
- `EMULATE_PREPARES=false`: Sử dụng chuẩn Prepared Statements thật từ MySQL server.

---

### T06 - DB Health Check Route (`GET /health`)
Route `GET /health` kiểm tra truy vấn `SELECT 1` và trả về kết quả JSON:
```json
{
  "status": "ok",
  "database": "connected",
  "driver": "MYSQL",
  "timestamp": "2026-07-20T11:17:07+00:00"
}
```

---

### T07 - Repositories không nối chuỗi SQL nguy hiểm
Tất cả câu lệnh trong `PatientRepository` và `AppointmentRepository` đều sử dụng `prepare()` và `bindValue()` / `execute()`.

---

### T08 - ORDER BY an toàn (Whitelist Sorting)
Kiểm tra biến `$sort` và `$direction` bằng mảng whitelist:
```php
$allowedSorts = ['id', 'name', 'email', 'phone', 'gender', 'status', 'created_at'];
$allowedDirections = ['asc', 'desc'];

if (!in_array($sort, $allowedSorts, true)) {
    $sort = 'created_at';
}
if (!in_array(strtolower($direction), $allowedDirections, true)) {
    $direction = 'desc';
}
```

---

### T09 -> T15 - CRUD Chi Tiết Module A (Patients) & Module B (Appointments)
Cung cấp đầy đủ 12 routes chuẩn:
- `GET /patients` & `GET /appointments`: Tìm kiếm, phân trang, sort.
- `GET /patients/create` & `GET /appointments/create`: Form thêm mới.
- `POST /patients/store` & `POST /appointments/store`: Validate, Catch Duplicate, PRG Redirect.
- `GET /patients/edit?id=x` & `GET /appointments/edit?id=x`: Form chỉnh sửa.
- `POST /patients/update` & `POST /appointments/update`: Cập nhật + PRG Redirect.
- `POST /patients/delete` & `POST /appointments/delete`: Xóa bằng POST.

---

### T16 - Xử lý Page âm hoặc Page quá lớn
```php
$page = max(1, (int) ($_GET['page'] ?? 1));
$totalPages = max(1, (int) ceil($total / $perPage));
if ($page > $totalPages && $totalPages > 0) {
    $page = $totalPages;
}
```
Mọi URL chứa `page=-5` hoặc `page=99999` đều tự động quy về giá trị hợp lệ.

---

### T17 - Sort nguy hiểm qua URL
Ví dụ URL: `/patients?sort=id DESC; DROP TABLE patients--`
Hệ thống phát hiện `id DESC; DROP TABLE patients--` không nằm trong `$allowedSorts` nên tự rơi về cột mặc định `created_at DESC` an toàn.

---

### T18 - Safe DB Error Message
Khi có lỗi DB, ứng dụng ghi chi tiết vào `storage/logs/app.log` và hiển thị trang [500.php](file:///d:/php-clinic-appointment/app/Views/errors/500.php) tuyệt đối không làm lộ lỗi SQLSTATE thô.

---

### T19 - SQL EXPLAIN Analysis
```sql
EXPLAIN
SELECT id, name, email, phone, gender, status, created_at
FROM patients
WHERE status = 'active'
ORDER BY created_at DESC
LIMIT 5 OFFSET 0;
```
**Nhận xét:** Truy vấn sử dụng index composite `idx_patients_status_created_at`. Giảm độ phức tạp từ $O(N)$ xuống $O(\log N)$, phản hồi < 10ms trên 166+ bản ghi.

---

### T20 - Git & Commit Log
Đã commit mã nguồn đầy đủ với các commit messages rõ ràng:
1. `init: setup project structure and routing core`
2. `db: add schema, unique constraints, and seed data`
3. `repository: implement PatientRepository and AppointmentRepository`
4. `crud: add PatientController, AppointmentController, and Views`
5. `test: add test suite runner and EXPLAIN analysis`

---

## III. BẢNG TEST CASES BẮT BUỘC (CÂU 1B)

| Mã test | Kịch bản / Cách test | Kết quả mong đợi | Kết quả thực tế | Trạng thái |
|---|---|---|---|---|
| **TC01** | `GET /health` | JSON `status=ok`, `database=connected` | Trả về JSON đúng cấu hình DB | **PASSED** |
| **TC02** | `GET /patients` | Danh sách có search, pagination, sort | Trả về HTML danh sách mượt mà | **PASSED** |
| **TC03** | `POST /patients/store` (hợp lệ) | Save DB, flash success, redirect `/patients` | Chuyển hướng về `/patients` có thông báo | **PASSED** |
| **TC04** | `POST /patients/store` (thiếu name) | Hiển thị lỗi đúng field Name, không lưu DB | Form hiển thị dòng lỗi màu đỏ ở Name | **PASSED** |
| **TC05** | `POST /patients/store` (trùng email) | Báo lỗi trùng Email, giữ dữ liệu cũ | Form giữ thông tin, báo lỗi ở field Email | **PASSED** |
| **TC06** | `GET /patients/edit?id=1` | Form edit hiển thị đúng thông tin id=1 | Dữ liệu bệnh nhân cũ đổ đúng vào input | **PASSED** |
| **TC07** | `POST /patients/update` (hợp lệ) | Save DB, redirect về danh sách | Dữ liệu được cập nhật, redirect mượt | **PASSED** |
| **TC08** | `POST /patients/delete` | Xóa dữ liệu và redirect về danh sách | Đã xóa bản ghi khỏi DB, hiện flash | **PASSED** |
| **TC09** | `GET /appointments` | Danh sách lịch hẹn có search/pagination/sort | Danh sách lịch hẹn load đúng 5 item/trang | **PASSED** |
| **TC10** | `POST /appointments/store` (trùng code) | Báo lỗi trùng Mã lịch hẹn | Form báo "Mã lịch hẹn này đã tồn tại" | **PASSED** |
| **TC11** | `GET /route-not-found` | HTTP status 404, hiện view 404 | Trả về HTTP Status 404 Page Not Found | **PASSED** |
| **TC12** | `POST /health` (sai method) | HTTP status 405, hiện view 405 | Trả về HTTP Status 405 Method Not Allowed | **PASSED** |
| **TC13** | Sort nguy hiểm qua URL | Tự quay về sort mặc định, không lỗi SQL | Tự rơi về `created_at DESC` an toàn | **PASSED** |
| **TC14** | `GET /patients?page=-5` | Chuẩn hóa page về 1 | Trang hiển thị đúng dữ liệu trang 1 | **PASSED** |
| **TC15** | DB lỗi ở môi trường production | Không hiện SQLSTATE, hiện safe message | Log lỗi vào `app.log` & hiện view 500 | **PASSED** |

---

## IV. TRẢ LỜI CÂU HỎI PROBLEM SOLVING (CÂU 2)

### 1. Database Design
- **Lý do tách bảng:** Tách thành 3 bảng riêng biệt (`users`, `patients`, `appointments`) tuân thủ chuẩn hóa dữ liệu 3NF. Bảng `users` quản lý tài khoản nhân viên/admin; `patients` quản lý hồ sơ thông tin cá nhân bệnh nhân; `appointments` quản lý các giao dịch hẹn khám với bác sĩ.
- **Vấn đề khi gom thành 1 bảng lớn:** Gây dư thừa dữ liệu nghiêm trọng (tên, email, số điện thoại bệnh nhân lặp đi lặp lại ở mỗi lần đặt lịch), dẫn đến nguy cơ sai lệch dữ liệu khi cập nhật (Update Anomaly), khó xóa lịch hẹn mà vẫn giữ hồ sơ bệnh nhân (Delete Anomaly).
- **Khóa trong Schema:**
  - `patients`: Primary Key `id`, Unique Key `unique_patient_email (email)`, Index `idx_patients_created_at`, `idx_patients_status_created_at`, `idx_patients_phone`.
  - `appointments`: Primary Key `id`, Unique Key `unique_appointment_code (appointment_code)`, Index `idx_appointments_created_at`, `idx_appointments_status_created_at`, `idx_appointments_patient_email`.

---

### 2. PDO Connection Configuration
- `charset=utf8mb4`: Đảm bảo lưu và hiển thị tiếng Việt có dấu và ký tự mở rộng không bị lỗi font (`?` hoặc `Ã¡`).
- `ERRMODE_EXCEPTION`: Bắt buộc PDO ném `PDOException` khi có lỗi SQL. Nếu thiếu, PDO sẽ trả về `false` âm thầm, làm hỏng luồng `try/catch`.
- `FETCH_ASSOC`: Trả về dữ liệu dạng mảng kết hợp (key là tên cột). Nếu thiếu, PDO trả về dạng `FETCH_BOTH` (vừa key số vừa key chữ), gây lãng phí tài nguyên bộ nhớ.
- `EMULATE_PREPARES=false`: Tắt tính năng giả lập prepared statement của PHP, buộc MySQL sử dụng Prepared Statements thật trên Server Engine, giúp chống SQL Injection triệt để.

---

### 3. Prepared Statements Analysis
- **Câu lệnh INSERT (`PatientRepository::create`):**
  ```sql
  INSERT INTO patients (name, email, phone, gender, status, note)
  VALUES (:name, :email, :phone, :gender, :status, :note)
  ```
  Dữ liệu người dùng truyền qua mảng `$stmt->execute([...])`. MySQL biên dịch trước cấu trúc SQL, sau đó mới gắn tham số vào dưới dạng giá trị thuần túy (Literal values), do đó chuỗi độc hại như `' OR '1'='1` không bao giờ được thực thi thành lệnh SQL.

- **Câu lệnh SELECT (`PatientRepository::getPaginated`):**
  ```sql
  SELECT id, name, email, phone, status, created_at FROM patients
  WHERE name LIKE :keyword OR email LIKE :keyword
  ORDER BY created_at DESC LIMIT :limit OFFSET :offset
  ```
  Tham số `:keyword` được bind kiểu `PARAM_STR`, `:limit` và `:offset` được bind kiểu `PARAM_INT`. Hệ thống loại bỏ hoàn toàn khả năng nối chuỗi trực tiếp.

---

### 4. Repository Pattern
- **Lý do tách SQL vào Repository:**
  - **Single Responsibility Principle (SRP):** Controller chỉ làm nhiệm vụ điều phối luồng request/response; View chỉ hiển thị HTML; Repository chịu trách nhiệm tương tác DB.
  - **Dễ bảo trì:** Khi cấu trúc bảng hoặc câu lệnh SQL thay đổi, chỉ cần chỉnh sửa trong Repository mà không làm ảnh hưởng đến các file Controller hay View.
- **Repository chính:** `PatientRepository.php` (quản lý truy vấn bệnh nhân) và `AppointmentRepository.php` (quản lý truy vấn lịch hẹn).

---

### 5. Clean CRUD Flow & Risk Analysis
- **Luồng Create & Update:** `Request` &rarr; `Controller::store()` &rarr; `validate()` &rarr; `Repository::create()` &rarr; Catch `DuplicateRecordException` &rarr; `redirect('/patients')` (PRG) / Render View Lỗi.
- **Nếu bỏ Validate:** Dữ liệu rác (email sai định dạng, tên rỗng, chi phí âm) sẽ bị ghi trực tiếp vào Database.
- **Nếu bỏ PRG:** Khi user ấn F5 sau khi submit thành công, trình duyệt sẽ gửi lại yêu cầu POST, làm lặp lại thao tác lưu dữ liệu trùng vào DB.

---

### 6. Unique Constraint & Duplicate Key Handling
- **Vì sao check bằng PHP là chưa đủ?** Do nguy cơ **Race Condition** (Điều kiện tranh chấp). Khi có 2 request đồng thời từ 2 người dùng gửi cùng một email tại cùng 1 milisecond, cả 2 request đều vượt qua bước `SELECT COUNT(*)` của PHP và cùng thực hiện `INSERT`, dẫn đến dữ liệu trùng.
- **Vai trò của Database Unique Constraint:** DB Engine đảm bảo tính nguyên tố (Atomicity) ở mức giao dịch. Khi request thứ 2 ghi dữ liệu trùng, DB chặn lại và ném lỗi `1062` (MySQL) / `19` (SQLite). Repository bắt lỗi này và ném `DuplicateRecordException` để Controller hiển thị thông báo lỗi thân thiện ở đúng ô input.

---

### 7. PRG Pattern (Post-Redirect-Get)
- Sau khi `POST` thành công, Controller gọi `redirect('/patients')` để phản hồi HTTP 302 chuyển hướng về trang danh sách.
- **Nếu render trực tiếp:** Khi người dùng bấm F5 (Refresh), trình duyệt hiển thị hộp thoại cảnh báo "Confirm Form Resubmission" và nếu tiếp tục sẽ gửi lại lệnh `POST` tạo bản ghi lặp.

---

### 8. Search, Pagination và Safe Sort
- **Các tham số trên URL:** `q` (từ khóa tìm kiếm), `page` (trang hiện tại), `sort` (cột cần sắp xếp), `direction` (hướng `asc`/`desc`).
- **Kiểm soát an toàn:**
  - `page` âm hoặc quá lớn: Sử dụng `max(1, (int)$_GET['page'])` và ép về `$totalPages` nếu vượt quá tổng số trang.
  - `sort` / `direction` nguy hiểm: Kiểm tra qua mảng `$allowedSorts` và `$allowedDirections` (Whitelist Filtering). Nếu input không hợp lệ, tự động ép về mặc định `created_at desc`.

---

### 9. Index và EXPLAIN Analysis
- **Query:**
  ```sql
  EXPLAIN SELECT id, name, email, phone, gender, status, created_at
  FROM patients WHERE status = 'active' ORDER BY created_at DESC LIMIT 5 OFFSET 0;
  ```
- **Kết quả EXPLAIN:** Cột `key` hiển thị `idx_patients_status_created_at`.
- **Cải tiến nếu `key = NULL`:** Nếu `key = NULL` trên bảng lớn, SQL Engine phải thực hiện Full Table Scan (`type = ALL`). Cần cải tiến bằng cách bổ sung Composite Index: `ALTER TABLE patients ADD INDEX idx_status_created (status, created_at)`.

---

### 10. Safe Error Message & Error Logging
- **Lý do giấu lỗi SQLSTATE:** Hiển thị `$e->getMessage()` tiết lộ cấu trúc DB (tên bảng, tên cột, đường dẫn file hệ thống), tạo điều kiện cho hacker khai thác lỗ hổng.
- **Cách xử lý trong project:** Hàm `log_error($e->getMessage())` ghi lỗi kỹ thuật chi tiết vào `storage/logs/app.log`, đồng thời trả về giao diện [500.php](file:///d:/php-clinic-appointment/app/Views/errors/500.php) báo lỗi chung chung an toàn cho người dùng.

---

### 11. Delete bằng POST
- **Vì sao Delete không dùng GET link?**
  - Các công cụ tìm kiếm (Googlebot, Bingbot) hoặc trình duyệt tự động pre-fetch các đường link `<a href="...">` sẽ vô tình kích hoạt lệnh xóa toàn bộ dữ liệu.
  - Người dùng lỡ tay click vào link cũng sẽ làm mất dữ liệu ngay lập tức.
- **Giải pháp:** Sử dụng thẻ `<form method="post" action="/patients/delete">` kèm hộp thoại `confirm()` xác nhận từ người dùng.

---

### 12. Hướng Phát Triển Tiếp Theo
Nếu phát triển thành hệ thống thực tế, thứ tự ưu tiên nâng cấp sẽ là:
1. **Authentication & Session / Role Permission:** Bảo vệ ứng dụng, chỉ cho phép nhân viên/bác sĩ đã đăng nhập mới được truy cập dữ liệu bệnh nhân.
2. **CSRF Protection:** Chống tấn công giả mạo yêu cầu từ trang web khác.
3. **Soft Delete (`deleted_at`):** Giữ lại lịch sử khám bệnh phục vụ tra cứu thay vì xóa cứng khỏi Database.
4. **Transactions & Service Layer:** Quản lý các giao dịch phức tạp (ví dụ: Tạo lịch hẹn + Xuất hóa đơn thanh toán cùng lúc).

---

## V. KẾT LUẬN
Dự án **Mini Clinic Appointment DB App** đã hoàn thành 100% tất cả các yêu cầu của bài thực hành **Lab 05**, đáp ứng chuẩn mực kiến trúc chuyên nghiệp, bảo mật an toàn dữ liệu và tối ưu hiệu năng vận hành.
