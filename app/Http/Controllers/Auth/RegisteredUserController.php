<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     * (ส่วนที่ขาดหายไป: ฟังก์ชันแสดงหน้าฟอร์มสมัครสมาชิก)
     */
    public function create(): InertiaResponse
    {
        return Inertia::render('Auth/Register');
    }

    /**
     * Handle an incoming registration request.
     * (ส่วนบันทึกข้อมูล)
     */
    public function store(Request $request): Response
    {
        // 1. ตรวจสอบความถูกต้องของข้อมูล (Validation)
        $request->validate([
            'user_name' => ['required', 'string', 'max:255'],
            'user_phone' => ['required', 'string', 'max:15', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'user_role' => ['required', 'in:Owner,Vet,Admin'],
            
            // ข้อมูลที่อยู่
            'address_detail' => ['nullable', 'string'],
            'moo' => ['nullable', 'string'],
            'sub_district' => ['required', 'string'],
            'district' => ['required', 'string'],
            'province' => ['required', 'string'],
        ]);

        // 2. บันทึกลงฐานข้อมูล
        $user = User::create([
            'user_name' => $request->user_name,
            'user_phone' => $request->user_phone,
            'password' => Hash::make($request->password),
            'user_role' => $request->user_role,
            'address_detail' => $request->address_detail,
            'moo' => $request->moo,
            'sub_district' => $request->sub_district,
            'district' => $request->district,
            'province' => $request->province,
        ]);

        event(new Registered($user));

        Auth::login($user);

        return response()->noContent();
    }
}