<?php

namespace App\Http\Controllers;

use App\Models\MedicalRecord;
use App\Models\CattleCase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MedicalRecordController extends Controller
{
    public function store(Request $request)
    {
        // 1. รับค่า (หน้าเว็บส่งมาเป็นชื่อสั้น)
        $request->validate([
            'case_id' => 'required',
            'diagnosis' => 'required|string',
            'treatment' => 'required|string',
            'cost' => 'required|numeric',
        ]);

        // 2. บันทึก (แต่ต้อง map ใส่ช่องชื่อยาวใน DB)
        MedicalRecord::create([
            'case_id' => $request->case_id,
            'vet_id' => Auth::id(),
            
            // 👇 จุดที่แก้: ฝั่งซ้ายต้องเป็นชื่อใน DB (ยาว) = ฝั่งขวาคือค่าจากฟอร์ม (สั้น)
            'diagnosis_details' => $request->diagnosis, 
            'treatment_details' => $request->treatment,
            
            'cost' => $request->cost,
        ]);

        // 3. ปิดเคส
        $case = CattleCase::findOrFail($request->case_id);
        $case->status = 'Completed';
        $case->save();

        return redirect()->back()->with('message', 'บันทึกการรักษาเรียบร้อย ปิดเคสสำเร็จ! ✅');
    }
}