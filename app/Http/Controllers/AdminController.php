<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    // 1. หน้าแสดงรายชื่อสมาชิกทั้งหมด
    public function index()
    {
        // ตรวจสอบว่าเป็น Admin จริงไหม
        if (Auth::user()->user_role !== 'Admin') {
            return abort(403);
        }

        // เริ่มต้น Query
        $query = User::latest();

        // 🔍 ระบบค้นหา: ค้นหาจาก user_name อย่างเดียว
        if (request('search')) {
            $term = request('search');
            
            // ✅ แก้ไข: ลบการค้นหา email ออก (เหลือแค่ user_name)
            // เพราะ Database ของคุณไม่มีคอลัมน์ email
            $query->where('user_name', 'LIKE', "%{$term}%");
        }

        // 📄 แบ่งหน้า: หน้าละ 10 คน
        $users = $query->paginate(10)->withQueryString();

        return Inertia::render('Admin/Users', [
            'users' => $users,
            'filters' => request()->only(['search']), // ส่งคำที่ค้นหากลับไปหน้าจอ
        ]);
    }

    // 2. ฟังก์ชันลบสมาชิก (Kick)
    public function destroy($id)
    {
        if (Auth::user()->user_role !== 'Admin') {
            return abort(403);
        }

        $user = User::findOrFail($id);

        if ($user->id === Auth::id()) {
            return redirect()->back()->with('error', 'คุณจะลบตัวเองไม่ได้!');
        }

        $user->delete();

        return redirect()->back()->with('message', 'ลบสมาชิกเรียบร้อยแล้ว');
    }
}