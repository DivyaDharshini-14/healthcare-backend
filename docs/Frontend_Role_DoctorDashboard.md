# Frontend Integration: Role Redirect + Doctor Dashboard

## Login & Role Redirect
HTML:
```html
<form id="loginForm">
  <input type="email" id="email" placeholder="Email">
  <input type="password" id="password" placeholder="Password">
  <button>Login</button>
  <div id="error"></div>
  <script src="auth.js"></script>
</form>
```

auth.js:
```javascript
const API = "http://localhost:8000/api";

async function login(email, password) {
  const res = await fetch(`${API}/login`, {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ email, password })
  });
  if (!res.ok) {
    document.getElementById("error").textContent = "Invalid credentials";
    return;
  }
  const data = await res.json();
  localStorage.setItem("token", data.token);
  localStorage.setItem("role", data.user.role);
  redirectByRole(data.user.role);
}

function redirectByRole(role) {
  switch (role) {
    case "doctor":
      window.location.href = "/doctor-dashboard.html";
      break;
    case "admin":
      window.location.href = "/admin-dashboard.html";
      break;
    default:
      window.location.href = "/dashboard.html";
  }
}

document.getElementById("loginForm").addEventListener("submit", function (e) {
  e.preventDefault();
  login(document.getElementById("email").value, document.getElementById("password").value);
});
```

## Auth Guard
guard.js:
```javascript
const TOKEN = localStorage.getItem("token");
if (!TOKEN) {
  window.location.href = "/login.html";
}
```

## Sidebar By Role
sidebar.js:
```javascript
const role = localStorage.getItem("role");
const menus = {
  admin: ["Dashboard", "Doctors", "Patients", "Staff", "Beds", "Bills"],
  doctor: ["Dashboard", "My Appointments", "My Patients", "Prescriptions", "Schedule"],
  user: ["Dashboard", "Appointments"]
};
function loadSidebar() {
  const list = menus[role] || menus.user;
  const el = document.getElementById("sidebarMenu");
  el.innerHTML = list.map(i => `<li>${i}</li>`).join("");
}
loadSidebar();
```

HTML include:
```html
<ul id="sidebarMenu"></ul>
<script src="sidebar.js"></script>
```

## Doctor Dashboard
doctor-dashboard.html:
```html
<div>
  <h1>Doctor Dashboard</h1>
  <div id="cards">
    <div>Today Appointments: <span id="todayAppointments">0</span></div>
    <div>Pending Consultations: <span id="pendingConsultations">0</span></div>
    <div>Completed Consultations: <span id="completedConsultations">0</span></div>
  </div>
  <h2>Today Appointments</h2>
  <table>
    <thead><tr><th>Patient</th><th>Time</th></tr></thead>
    <tbody id="apptBody"></tbody>
  </table>
  <script src="guard.js"></script>
  <script src="doctor-dashboard.js"></script>
  <script src="sidebar.js"></script>
  <ul id="sidebarMenu"></ul>
  <script>loadSidebar();</script>
  <style>table,td,th{border:1px solid #ccc;border-collapse:collapse;padding:6px}</style>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Doctor Dashboard</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <style>body{font-family:Inter,system-ui,-apple-system,Segoe UI,Roboto}</style>
  <script>
    if (!localStorage.getItem("role") || localStorage.getItem("role") !== "doctor") {
      window.location.href = "/login.html";
    }
  </script>
</div>
```

doctor-dashboard.js:
```javascript
const API_BASE = "http://localhost:8000/api";
const token = localStorage.getItem("token");
const headers = { "Authorization": `Bearer ${token}` };

async function loadStats() {
  const res = await fetch(`${API_BASE}/doctor/dashboard`, { headers });
  if (!res.ok) return;
  const data = await res.json();
  document.getElementById("todayAppointments").textContent = data.todayAppointments ?? 0;
  document.getElementById("pendingConsultations").textContent = data.pendingConsultations ?? 0;
  document.getElementById("completedConsultations").textContent = data.completedConsultations ?? 0;
}

async function loadAppointments() {
  const res = await fetch(`${API_BASE}/doctor/appointments`, { headers });
  if (!res.ok) return;
  const items = await res.json();
  const tbody = document.getElementById("apptBody");
  tbody.innerHTML = "";
  (items || []).forEach(a => {
    const tr = document.createElement("tr");
    const patient = a.patient?.name || "Unknown";
    const time = a.appointment_date || "";
    tr.innerHTML = `<td>${patient}</td><td>${time}</td>`;
    tbody.appendChild(tr);
  });
}

loadStats();
loadAppointments();
```

## API Reference
- POST /api/login → returns { token, user:{ role } }
- GET /api/doctor/dashboard (role:doctor)
- GET /api/doctor/appointments (role:doctor)
- All requests require Authorization: Bearer token

