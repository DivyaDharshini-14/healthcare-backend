# Frontend Integration Guide

## Auth & Roles
- Use Sanctum for auth; on login store the Bearer token
- User roles are enum: user | admin | doctor
- For doctor features, ensure the user has role=doctor and is linked to a Doctor record via user_id

## Base Headers
- Authorization: Bearer <token>
- Content-Type: application/json

## Admin Endpoints
- Departments
  - GET /api/admin/departments
  - POST /api/admin/departments { name, description, status }
  - Alternative plain path: GET/POST /api/departments
- Doctors
  - api/admin/doctors CRUD
  - Create body: { name, email?, phone?, department_id?, specialization?, is_on_duty?, status?, user_id? }
- Patients
  - api/admin/patients CRUD { name, phone, age, gender }
- Staff
  - api/admin/staff CRUD { name, email, role, status }
- Beds
  - api/admin/beds CRUD { room_number, is_available }
- Bills
  - api/admin/bills CRUD { patient_id, amount, is_paid }
- Dashboard KPIs
  - GET /api/admin/dashboard/stats
  - GET /api/admin/dashboard/recent-appointments
  - GET /api/admin/dashboard/upcoming-appointments
  - GET /api/admin/dashboard/recent-messages

## Doctor Endpoints
- Dashboard
  - GET /api/doctor/dashboard
  - Returns: { todayAppointments, pendingConsultations, completedConsultations }
- Today’s Appointments
  - GET /api/doctor/appointments
  - Returns appointment list with patient
- Consultation (complete and create prescriptions)
  - POST /api/doctor/consultations
  - Body:
    - { appointment_id, patient_id, diagnosis?, notes?, medicines: [{ medicine_name, dosage, duration, instructions? }] }
- Schedule
  - GET /api/doctor/schedules
  - POST /api/doctor/schedules { day_of_week, start_time(HH:mm), end_time(HH:mm), is_available? }

## Typical Flows
- Admin creates a Doctor and links a User:
  - Create user with role=doctor
  - Create doctor via /api/admin/doctors and set user_id to the created user’s id
- Doctor dashboard rendering:
  - Fetch /api/doctor/dashboard and map values to UI cards
- Doctor appointments page:
  - Fetch /api/doctor/appointments and render patient + appointment_date
- Start consultation:
  - Post to /api/doctor/consultations with the appointment and patient; include medicines array to auto-create prescriptions
- Manage schedule:
  - List schedules with GET; save new slot with POST

## Error Handling
- 401/403 indicates missing/invalid token or role mismatch (is_admin/role:doctor)
- 422 indicates validation errors; surface messages next to inputs
- 404 indicates missing resource id

## Sample Fetch (JS)
```javascript
async function createConsultation(token, payload) {
  const res = await fetch('/api/doctor/consultations', {
    method: 'POST',
    headers: {
      'Authorization': `Bearer ${token}`,
      'Content-Type': 'application/json',
    },
    body: JSON.stringify(payload),
  });
  if (!res.ok) throw new Error(await res.text());
  return res.json();
}
```

## References
- Routes: [api.php](file:///c:/Divi/healthcare_backend/routes/api.php)
- Middleware aliases: [app.php](file:///c:/Divi/healthcare_backend/bootstrap/app.php#L20-L22)
- Role middleware: [RoleMiddleware.php](file:///c:/Divi/healthcare_backend/app/Http/Middleware/RoleMiddleware.php#L16)
- Doctor controllers: [Controllers/Doctor](file:///c:/Divi/healthcare_backend/app/Http/Controllers/Doctor)
- Admin controllers: [Controllers/Admin](file:///c:/Divi/healthcare_backend/app/Http/Controllers/Admin)
