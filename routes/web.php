<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;

// Import Controllers และ Models ที่ต้องใช้
use App\Http\Controllers\AnimalController;
use App\Http\Controllers\CaseController;
use App\Http\Controllers\MedicalRecordController;
use App\Http\Controllers\AdminController; 
use App\Models\Animal;
use App\Models\CattleCase; 
use App\Models\User;


Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

// === ส่วนแยกหน้า Dashboard ตามบทบาท (Logic หลัก) ===
Route::get('/dashboard', function () {
    $user = Auth::user(); 

    // 1. ถ้าเป็น "สัตวแพทย์" (Vet)
    if ($user->user_role === 'Vet') {
        $cases = CattleCase::with(['animal', 'reporter'])
                    ->where('status', '!=', 'Completed')
                    ->latest()
                    ->get();

        return Inertia::render('Vet/Dashboard', [
            'cases' => $cases
        ]);
    } 
    // 2. ถ้าเป็น "แอดมิน" (Admin)
    elseif ($user->user_role === 'Admin') {
        return Inertia::render('Admin/Dashboard', [
            'total_users' => User::count(),
            'total_animals' => Animal::count(),
            'total_cases' => CattleCase::count(),
            'pending_cases' => CattleCase::where('status', 'Pending')->count(),
            'completed_cases' => CattleCase::where('status', 'Completed')->count(),
        ]);
    } 
    // 3. ถ้าเป็น "เกษตรกร" (Owner) - [⚡️ ปรับแก้ตรงนี้ครับ]
    else {
        // เริ่มต้น Query วัวของตัวเอง
        $query = Animal::where('user_id', $user->user_id);

        // 🔍 เพิ่มระบบค้นหา (ถ้ามีการพิมพ์ช่องค้นหามา)
        if (request('search')) {
            $term = request('search');
            $query->where(function($q) use ($term) {
                $q->where('animal_name', 'LIKE', "%{$term}%")
                  ->orWhere('animal_ear_tag', 'LIKE', "%{$term}%");
            });
        }

        // 📄 เปลี่ยนจาก get() เป็น paginate(5) เพื่อแบ่งหน้า (หน้าละ 5 ตัว)
        // withQueryString() จะช่วยให้เวลาเปลี่ยนหน้า ค่า search ไม่หาย
        $animals = $query->latest()->paginate(5)->withQueryString();

        return Inertia::render('Owner/Dashboard', [
            'animals' => $animals,
            // ส่งค่า search กลับไปที่หน้าจอด้วย (เพื่อให้ช่องค้นหายังมีข้อความค้างอยู่)
            'filters' => request()->only(['search']),
        ]);
    }
})->middleware(['auth', 'verified'])->name('dashboard');


// === กลุ่ม Route ที่ต้อง Login ก่อนถึงจะเข้าได้ ===
Route::middleware('auth')->group(function () {
    // จัดการ Profile (ของเดิม Laravel)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Route สำหรับการทำงานต่างๆ
    Route::post('/animals', [AnimalController::class, 'store'])->name('animals.store'); // เพิ่มสัตว์
    
    Route::post('/cases', [CaseController::class, 'store'])->name('cases.store');       // แจ้งป่วย
    Route::post('/medical-records', [MedicalRecordController::class, 'store'])->name('medical-records.store'); // บันทึกรักษา (ของหมอ)
    
    // ดึงประวัติการรักษาของวัวตัวนั้นๆ (คืนค่าเป็น JSON)
    Route::get('/animals/{id}/history', [AnimalController::class, 'history'])->name('animals.history');
    Route::put('/animals/{id}', [AnimalController::class, 'update'])->name('animals.update');   // แก้ไข
    Route::delete('/animals/{id}', [AnimalController::class, 'destroy'])->name('animals.destroy'); // ลบ

    // ==========================================
    // 👇👇 ส่วนของ Admin Users 👇👇
    // ==========================================
    Route::get('/admin/users', [AdminController::class, 'index'])->name('admin.users');
    Route::delete('/admin/users/{id}', [AdminController::class, 'destroy'])->name('admin.users.destroy');
    
    // === ส่วนของหมอ (Vet) ===
    Route::get('/vet/history', function () {
        // เช็คว่าเป็นหมอไหม
        if (Illuminate\Support\Facades\Auth::user()->user_role !== 'Vet') {
            return abort(403);
        }

        // ดึงเคสที่สถานะ = Completed (เสร็จแล้ว) พร้อมข้อมูลการรักษา
        $cases = App\Models\CattleCase::where('status', 'Completed')
                    ->with(['animal', 'reporter', 'medicalRecord'])
                    ->latest()
                    ->get();

        return Inertia::render('Vet/History', [
            'cases' => $cases
        ]);
    })->name('vet.history');
});

require __DIR__.'/auth.php';