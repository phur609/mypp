<?php

namespace App\Http\Controllers;

use App\Models\CattleCase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CaseController extends Controller
{
    public function store(Request $request)
    {
        // 1. รับค่าและตรวจสอบ
        $request->validate([
            'animal_id' => 'required',
            'symptoms' => 'required',
            'latitude' => 'required',
            'longitude' => 'required',
            'symptom_image' => 'nullable|image|max:10240', // <-- ต้องมีบรรทัดนี้
        ]);

        // 2. บันทึกรูป (จุดที่มักจะหายไป)
        $imagePath = null;
        if ($request->hasFile('symptom_image')) {
            $imagePath = $request->file('symptom_image')->store('cases', 'public');
        }

        // 3. สร้างข้อมูลลง DB
        CattleCase::create([
            'user_id' => Auth::id(),
            'animal_id' => $request->animal_id,
            'symptoms' => $request->symptoms,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'symptom_image' => $imagePath, // <-- ต้องส่งตัวแปร $imagePath เข้าไปด้วย
            'status' => 'Pending',
        ]);

        return redirect()->back()->with('message', 'แจ้งเหตุสำเร็จ!');
    }
}