Perfect 👍 this is the **right approach** — build module-by-module.

We’ll do this like a **real production system + interview-ready architecture**.

---

# 🚀 STEP 1 — ADMIN DASHBOARD (DYNAMIC MODULE)

We’ll complete this module fully:

✅ Backend API
✅ Frontend UI (dynamic)
✅ Clean structure
✅ Scalable for next modules

---

# 🧩 MODULE 1: ADMIN DASHBOARD

---

# 🔹 BACKEND (Laravel API)

You already created controller 👍
We will **refine it properly (production-ready)**

---

## ✅ 1. Controller (FINAL VERSION)

`app/Http/Controllers/Admin/AdminDashboardController.php`

```php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Service;
use App\Models\Patient;
use App\Models\Bed;
use App\Models\Bill;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    public function stats()
    {
        return response()->json([
            'status' => true,
            'data' => [
                'doctors' => Doctor::count(),
                'patients' => Patient::count(),
                'services' => Service::count(),

                'appointments' => Appointment::count(),
                'pending_appointments' => Appointment::where('status', 'pending')->count(),
                'today_appointments' => Appointment::whereDate('appointment_date', Carbon::today())->count(),

                'available_beds' => Bed::where('is_available', true)->count(),
                'pending_payments' => Bill::where('is_paid', false)->count(),

                'doctors_on_duty' => Doctor::where('is_on_duty', true)->count(),
            ]
        ]);
    }
}
```

---

## ✅ 2. API Routes

`routes/api.php`

```php
use App\Http\Controllers\Admin\AdminDashboardController;

Route::prefix('admin')->group(function () {

    Route::get('/dashboard', [AdminDashboardController::class, 'stats']);

});
```

---

## ✅ 3. (Optional but Recommended) Auth Protection

Later add:

```php
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'stats']);
});
```

---

## ✅ 4. CORS (IMPORTANT)

`config/cors.php`

```php
'paths' => ['api/*'],
'allowed_origins' => ['*'],
```

