Perfect 🚀
We’ll now implement:

1️⃣ **Role-Based Login Redirect System**
2️⃣ **Dynamic Sidebar Permission System**
3️⃣ **Convert Dashboards into Laravel Blade Layout Structure**

All frontend-focused. Clean. Production-ready. Interview-level.

---

# 1️⃣ ROLE-BASED LOGIN REDIRECT SYSTEM

### 🎯 Goal

After login:

* System reads `role`
* Redirects to correct dashboard page

---

## 🔐 Expected Login API Response (Backend)

```json
{
  "token": "jwt_token_here",
  "user": {
    "id": 1,
    "name": "Dr. Kumar",
    "role": "doctor"
  }
}
```

---

## 📄 login.html

```html
<form id="loginForm" class="space-y-4">
  <input type="email" id="email" placeholder="Email" class="border p-2 w-full">
  <input type="password" id="password" placeholder="Password" class="border p-2 w-full">
  <button class="bg-blue-600 text-white px-4 py-2 w-full">Login</button>
</form>

<script src="js/auth.js"></script>
```

---

## 📄 js/auth.js

```javascript
const API = "http://localhost:8000/api";

document.getElementById("loginForm").addEventListener("submit", function(e) {
  e.preventDefault();

  fetch(`${API}/login`, {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({
      email: email.value,
      password: password.value
    })
  })
  .then(res => res.json())
  .then(data => {
    localStorage.setItem("token", data.token);
    localStorage.setItem("role", data.user.role);

    redirectByRole(data.user.role);
  });
});

function redirectByRole(role) {
  switch(role) {
    case "doctor":
      window.location.href = "doctor-dashboard.html";
      break;
    case "nurse":
      window.location.href = "nurse-dashboard.html";
      break;
    case "lab":
      window.location.href = "lab-dashboard.html";
      break;
    case "pharmacist":
      window.location.href = "pharmacy-dashboard.html";
      break;
    case "receptionist":
      window.location.href = "receptionist-dashboard.html";
      break;
    case "accountant":
      window.location.href = "accountant-dashboard.html";
      break;
    default:
      window.location.href = "admin-dashboard.html";
  }
}
```

🔥 Interview Tip:

> We store JWT in localStorage and dynamically redirect based on role after authentication.

---

# 2️⃣ DYNAMIC SIDEBAR PERMISSION SYSTEM

Instead of creating separate sidebars for each role —
we generate menu dynamically based on role.

---

## 📄 js/sidebar.js

```javascript
const role = localStorage.getItem("role");

const menus = {
  doctor: [
    "Dashboard",
    "My Appointments",
    "My Patients",
    "Lab Reports",
    "Prescriptions"
  ],
  nurse: [
    "Dashboard",
    "Assigned Patients",
    "Bed Management",
    "Emergency Alerts"
  ],
  lab: [
    "Dashboard",
    "Pending Tests",
    "Completed Reports"
  ],
  pharmacist: [
    "Dashboard",
    "Prescriptions",
    "Inventory"
  ],
  receptionist: [
    "Dashboard",
    "Appointments",
    "Register Patient"
  ],
  accountant: [
    "Dashboard",
    "Payments",
    "Reports"
  ]
};

function loadSidebar() {
  const sidebar = document.getElementById("sidebarMenu");
  sidebar.innerHTML = "";

  menus[role].forEach(item => {
    sidebar.innerHTML += `
      <li class="py-2 hover:bg-gray-200 cursor-pointer">${item}</li>
    `;
  });
}

loadSidebar();
```

---

## 📄 Sidebar HTML

```html
<ul id="sidebarMenu" class="space-y-3"></ul>
<script src="js/sidebar.js"></script>
```

Now:
✔ Same layout
✔ Role-based menu
✔ Scalable
✔ Clean

---

# 3️⃣ CONVERT INTO LARAVEL BLADE STRUCTURE

Even if backend API is separate,
your frontend can use Laravel Blade for UI.

---

## 🏗️ Blade Structure

```bash
resources/views/
│
├── layouts/
│   └── app.blade.php
│
├── dashboards/
│   ├── doctor.blade.php
│   ├── nurse.blade.php
│   ├── lab.blade.php
│   ├── pharmacy.blade.php
│   ├── receptionist.blade.php
│   └── accountant.blade.php
```

---

## 📄 layouts/app.blade.php

```blade
<!DOCTYPE html>
<html>
<head>
    <title>@yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="flex">
    <div class="w-64 bg-gray-800 text-white p-5">
        <h2 class="text-xl font-bold mb-6">Hospital Panel</h2>
        <ul id="sidebarMenu" class="space-y-3"></ul>
    </div>

    <div class="flex-1 p-6">
        @yield('content')
    </div>
</div>

<script src="{{ asset('js/sidebar.js') }}"></script>

</body>
</html>
```

---

## 📄 dashboards/doctor.blade.php

```blade
@extends('layouts.app')

@section('title', 'Doctor Dashboard')

@section('content')
<h1 class="text-2xl font-bold mb-6">Doctor Dashboard</h1>

<div class="grid grid-cols-4 gap-4">
    <div class="bg-white p-4 shadow rounded">
        <h3>Today Appointments</h3>
        <p class="text-2xl font-bold">10</p>
    </div>
</div>
@endsection
```

---

## 🔐 Laravel Route Example

```php
Route::middleware(['auth'])->group(function () {
    Route::view('/doctor/dashboard', 'dashboards.doctor');
    Route::view('/nurse/dashboard', 'dashboards.nurse');
});
```

---

# 🏆 Interview-Level Explanation

If interviewer asks:

> How do you manage multi-role dashboards?

Answer:

> After login, we store the role in token. The frontend dynamically loads dashboard and sidebar menu based on role. Backend verifies role access via middleware. UI layout is shared, content section changes based on role using Blade templates.

🔥 That’s senior-level architecture.

---

# 🎯 Now Your System Has

✔ Role-based redirect
✔ Dynamic sidebar
✔ Shared layout structure
✔ Separate frontend/backend support
✔ Production-ready scalable UI

---

Next Advanced Step:

1️⃣ Complete JWT Auth + Middleware (Secure Production Level)
2️⃣ Role & Permission Matrix System (Granular Control)
3️⃣ Convert Entire Frontend into React SPA Architecture
4️⃣ Multi-Hospital (SaaS) Architecture

Reply with number 🚀
