<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use App\Models\CattleCase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage; // ✅ เพิ่มเพื่อใช้ลบไฟล์รูป
use Inertia\Inertia;

class AnimalController extends Controller
{
    /**
     * บันทึกข้อมูลสัตว์ตัวใหม่
     */
    public function store(Request $request)
    {
        // 1. ตรวจสอบข้อมูล
        $request->validate([
            'animal_name' => 'required|string|max:255',
            // ✅ ห้ามเบอร์หูซ้ำ (เฉพาะ User คนนี้)
            'animal_ear_tag' => 'required|string|max:50|unique:animals,animal_ear_tag,NULL,animal_id,user_id,'.Auth::id(),
            'animal_species' => 'required|string',
            'animal_image' => 'nullable|image|max:10240', // 10MB
        ]);

        // 2. จัดการรูปภาพ
        $imagePath = null;
        if ($request->hasFile('animal_image')) {
            $imagePath = $request->file('animal_image')->store('animals', 'public');
        }

        // 3. บันทึก
        Animal::create([
            'user_id' => Auth::id(),
            'animal_name' => $request->animal_name,
            'animal_ear_tag' => $request->animal_ear_tag,
            'animal_species' => $request->animal_species,
            'animal_image' => $imagePath,
            'animal_status' => 'Normal',
        ]);

        // ✅ ส่งข้อความกลับไปให้หน้าจอแสดง Alert สีเขียว
        return redirect()->back()->with('message', 'ลงทะเบียนสัตว์เลี้ยงสำเร็จ! 🎉');
    }

    /**
     * แก้ไขข้อมูลสัตว์
     */
    public function update(Request $request, $id)
    {
        // ค้นหาวัวก่อน (เพื่อใช้ตรวจสอบความเป็นเจ้าของ)
        $animal = Animal::findOrFail($id);

        // 🛡️ Security Check: ถ้าไม่ใช่เจ้าของ ให้ Error 403
        if ($animal->user_id !== Auth::id()) {
            abort(403, 'คุณไม่มีสิทธิ์แก้ไขข้อมูลนี้');
        }

        $request->validate([
            'animal_name' => 'required|string|max:255',
            // ✅ เช็คซ้ำเหมือนเดิม แต่ยกเว้น ID ของตัวเอง (ไม่งั้นจะฟ้องว่าซ้ำกับตัวเอง)
            'animal_ear_tag' => 'required|string|max:50|unique:animals,animal_ear_tag,'.$id.',animal_id,user_id,'.Auth::id(),
            'animal_species' => 'required|string',
            'animal_image' => 'nullable|image|max:10240',
        ]);

        // จัดการรูปภาพ
        $imagePath = $animal->animal_image; // ค่าเดิม
        if ($request->hasFile('animal_image')) {
            // 🧹 ลบรูปเก่าทิ้งก่อน (ถ้ามี) เพื่อไม่ให้ขยะล้นเครื่อง
            if ($animal->animal_image && Storage::disk('public')->exists($animal->animal_image)) {
                Storage::disk('public')->delete($animal->animal_image);
            }
            // อัปรูปใหม่
            $imagePath = $request->file('animal_image')->store('animals', 'public');
        }

        $animal->update([
            'animal_name' => $request->animal_name,
            'animal_ear_tag' => $request->animal_ear_tag,
            'animal_species' => $request->animal_species,
            'animal_image' => $imagePath,
        ]);

        return redirect()->back()->with('message', 'แก้ไขข้อมูลเรียบร้อย! ✅');
    }

    /**
     * ลบข้อมูลสัตว์
     */
    public function destroy($id)
    {
        $animal = Animal::findOrFail($id);

        // 🛡️ Security Check
        if ($animal->user_id !== Auth::id()) {
            abort(403, 'คุณไม่มีสิทธิ์ลบข้อมูลนี้');
        }

        // 🧹 ลบไฟล์รูปภาพออกจากเครื่องด้วย
        if ($animal->animal_image && Storage::disk('public')->exists($animal->animal_image)) {
            Storage::disk('public')->delete($animal->animal_image);
        }

        $animal->delete();

        return redirect()->back()->with('message', 'ลบข้อมูลเรียบร้อยแล้ว 🗑️');
    }

    /**
     * ดึงประวัติ (ใช้สำหรับ Modal หน้าเกษตรกร)
     */
    public function history($id)
    {
        // 🛡️ อาจจะเพิ่ม Check ตรงนี้ด้วยก็ได้ แต่ Vet ต้องดูได้ด้วย เลยปล่อยผ่านไปก่อน
        $history = CattleCase::where('animal_id', $id)
                    ->with(['medicalRecord', 'medicalRecord.vet'])
                    ->latest() // เรียงใหม่สุดขึ้นก่อน
                    ->get();
                    
        return response()->json($history);
    }
}