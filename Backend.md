Perfect 👍
Since:

* ✅ You are running **frontend & backend on different ports**
* ✅ Backend = **Pure PHP + MySQL (API based)**
* ✅ Departments module already completed
* ✅ Now you need backend for:

> ✔ Doctors
> ✔ Staff
> ✔ Patients
> ✔ Dashboard KPIs
> ✔ Hospital monitoring

I will now give you **complete backend structure from scratch**
(API style, clean, interview-ready architecture)

---

# 🏗️ BACKEND ARCHITECTURE (Pure PHP + MySQL API)

```
backend/
│
├── config/
│   └── database.php
│
├── core/
│   ├── Database.php
│   ├── Response.php
│   └── AuthMiddleware.php
│
├── modules/
│   ├── doctors/
│   ├── staff/
│   ├── patients/
│   ├── dashboard/
│   └── appointments/
│
├── routes/
│   └── api.php
│
└── public/
    └── index.php
```

---

# 1️⃣ DATABASE STRUCTURE (MySQL Tables)

---

## 🧑‍⚕️ doctors

```sql
CREATE TABLE doctors (
    id INT PRIMARY KEY AUTO_INCREMENT,
    hospital_id INT NOT NULL,
    department_id INT NOT NULL,
    name VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    phone VARCHAR(20),
    specialization VARCHAR(100),
    opd_start TIME,
    opd_end TIME,
    is_on_duty BOOLEAN DEFAULT 0,
    status BOOLEAN DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

---

## 👩‍⚕️ staff

```sql
CREATE TABLE staff (
    id INT PRIMARY KEY AUTO_INCREMENT,
    hospital_id INT NOT NULL,
    name VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    phone VARCHAR(20),
    role ENUM('nurse','lab_tech','receptionist','pharmacist'),
    shift_start TIME,
    shift_end TIME,
    status BOOLEAN DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

---

## 🧑 patients

```sql
CREATE TABLE patients (
    id INT PRIMARY KEY AUTO_INCREMENT,
    hospital_id INT NOT NULL,
    name VARCHAR(100),
    phone VARCHAR(20),
    gender ENUM('male','female','other'),
    dob DATE,
    address TEXT,
    status BOOLEAN DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

---

## 📅 appointments

```sql
CREATE TABLE appointments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    hospital_id INT NOT NULL,
    patient_id INT,
    doctor_id INT,
    appointment_date DATE,
    appointment_time TIME,
    status ENUM('scheduled','completed','cancelled','no_show') DEFAULT 'scheduled',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

---

## 💳 payments

```sql
CREATE TABLE payments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    hospital_id INT,
    patient_id INT,
    amount DECIMAL(10,2),
    status ENUM('paid','pending') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

---

## 🛏 beds

```sql
CREATE TABLE beds (
    id INT PRIMARY KEY AUTO_INCREMENT,
    hospital_id INT,
    room_number VARCHAR(20),
    is_occupied BOOLEAN DEFAULT 0
);
```

---

## 🧪 lab_reports

```sql
CREATE TABLE lab_reports (
    id INT PRIMARY KEY AUTO_INCREMENT,
    hospital_id INT,
    patient_id INT,
    status ENUM('pending','completed') DEFAULT 'pending'
);
```

---

# 2️⃣ CORE FILES

---

## config/database.php

```php
<?php
class DatabaseConfig {
    public static function getConnection() {
        return new PDO(
            "mysql:host=localhost;dbname=healthcare",
            "root",
            "",
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
    }
}
```

---

## core/Response.php

```php
<?php
class Response {
    public static function json($data, $status = 200) {
        http_response_code($status);
        header("Content-Type: application/json");
        echo json_encode($data);
        exit;
    }
}
```

---

# 3️⃣ DOCTORS MODULE

---

## modules/doctors/DoctorController.php

```php
<?php
require_once '../../config/database.php';
require_once '../../core/Response.php';

class DoctorController {

    public static function index() {
        $db = DatabaseConfig::getConnection();
        $stmt = $db->query("SELECT * FROM doctors");
        Response::json($stmt->fetchAll(PDO::FETCH_ASSOC));
    }

    public static function store($data) {
        $db = DatabaseConfig::getConnection();
        $stmt = $db->prepare("
            INSERT INTO doctors 
            (hospital_id, department_id, name, email, phone, specialization, opd_start, opd_end)
            VALUES (?,?,?,?,?,?,?,?)
        ");
        $stmt->execute([
            $data['hospital_id'],
            $data['department_id'],
            $data['name'],
            $data['email'],
            $data['phone'],
            $data['specialization'],
            $data['opd_start'],
            $data['opd_end']
        ]);

        Response::json(["message" => "Doctor Created"]);
    }

    public static function update($id, $data) {
        $db = DatabaseConfig::getConnection();
        $stmt = $db->prepare("
            UPDATE doctors 
            SET name=?, phone=?, specialization=?, status=? 
            WHERE id=?
        ");
        $stmt->execute([
            $data['name'],
            $data['phone'],
            $data['specialization'],
            $data['status'],
            $id
        ]);

        Response::json(["message" => "Doctor Updated"]);
    }
}
```

---

# 4️⃣ STAFF MODULE

---

## modules/staff/StaffController.php

```php
<?php
require_once '../../config/database.php';
require_once '../../core/Response.php';

class StaffController {

    public static function index() {
        $db = DatabaseConfig::getConnection();
        $stmt = $db->query("SELECT * FROM staff");
        Response::json($stmt->fetchAll(PDO::FETCH_ASSOC));
    }

    public static function store($data) {
        $db = DatabaseConfig::getConnection();
        $stmt = $db->prepare("
            INSERT INTO staff 
            (hospital_id, name, email, phone, role, shift_start, shift_end)
            VALUES (?,?,?,?,?,?,?)
        ");
        $stmt->execute([
            $data['hospital_id'],
            $data['name'],
            $data['email'],
            $data['phone'],
            $data['role'],
            $data['shift_start'],
            $data['shift_end']
        ]);

        Response::json(["message" => "Staff Created"]);
    }
}
```

---

# 5️⃣ PATIENT MODULE

---

## modules/patients/PatientController.php

```php
<?php
require_once '../../config/database.php';
require_once '../../core/Response.php';

class PatientController {

    public static function index() {
        $db = DatabaseConfig::getConnection();
        $stmt = $db->query("SELECT * FROM patients");
        Response::json($stmt->fetchAll(PDO::FETCH_ASSOC));
    }

    public static function store($data) {
        $db = DatabaseConfig::getConnection();
        $stmt = $db->prepare("
            INSERT INTO patients
            (hospital_id, name, phone, gender, dob, address)
            VALUES (?,?,?,?,?,?)
        ");
        $stmt->execute([
            $data['hospital_id'],
            $data['name'],
            $data['phone'],
            $data['gender'],
            $data['dob'],
            $data['address']
        ]);

        Response::json(["message" => "Patient Registered"]);
    }
}
```

---

# 6️⃣ DASHBOARD MODULE (VERY IMPORTANT 🔥)

---

## modules/dashboard/DashboardController.php

```php
<?php
require_once '../../config/database.php';
require_once '../../core/Response.php';

class DashboardController {

    public static function stats($hospital_id) {

        $db = DatabaseConfig::getConnection();

        $totalPatients = $db->query("
            SELECT COUNT(*) FROM patients WHERE hospital_id=$hospital_id
        ")->fetchColumn();

        $todayAppointments = $db->query("
            SELECT COUNT(*) FROM appointments 
            WHERE hospital_id=$hospital_id 
            AND appointment_date = CURDATE()
        ")->fetchColumn();

        $doctorsOnDuty = $db->query("
            SELECT COUNT(*) FROM doctors 
            WHERE hospital_id=$hospital_id AND is_on_duty=1
        ")->fetchColumn();

        $availableBeds = $db->query("
            SELECT COUNT(*) FROM beds 
            WHERE hospital_id=$hospital_id AND is_occupied=0
        ")->fetchColumn();

        $pendingPayments = $db->query("
            SELECT COUNT(*) FROM payments 
            WHERE hospital_id=$hospital_id AND status='pending'
        ")->fetchColumn();

        $labPending = $db->query("
            SELECT COUNT(*) FROM lab_reports 
            WHERE hospital_id=$hospital_id AND status='pending'
        ")->fetchColumn();

        Response::json([
            "total_patients" => $totalPatients,
            "today_appointments" => $todayAppointments,
            "doctors_on_duty" => $doctorsOnDuty,
            "available_beds" => $availableBeds,
            "pending_payments" => $pendingPayments,
            "lab_reports_pending" => $labPending
        ]);
    }
}
```

---

# 7️⃣ API ROUTER (Separate Port Ready)

---

## public/index.php

```php
<?php
$request = $_SERVER['REQUEST_URI'];
$method = $_SERVER['REQUEST_METHOD'];

if ($request == "/api/doctors" && $method == "GET") {
    require "../modules/doctors/DoctorController.php";
    DoctorController::index();
}

if ($request == "/api/dashboard" && $method == "GET") {
    require "../modules/dashboard/DashboardController.php";
    DashboardController::stats($_GET['hospital_id']);
}
```

---

# 🌐 HOW TO CONNECT FROM FRONTEND (Different Port)

Example:

```
http://localhost:8000/api/dashboard?hospital_id=1
```

Your frontend (React / Blade / Vue) will call this via:

```
http://localhost:8001/api/dashboard?hospital_id=1
```

Enable CORS in PHP:

```php
header("Access-Control-Allow-Origin: *");
```

---

# 🎯 What You Now Have

✔ Doctors CRUD
✔ Staff Management
✔ Patient Registration
✔ Dashboard KPIs
✔ Real hospital flow
✔ Separate frontend/backend ready

---

If you want next level production-ready upgrade,
I can now give you:

1️⃣ Role & Permission backend
2️⃣ Appointment full workflow
3️⃣ Billing module complete
4️⃣ Bed allocation logic
5️⃣ Complete Auth system (JWT based)

Tell me the number 🚀
