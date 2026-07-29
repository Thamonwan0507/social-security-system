<?php

namespace App\Http\Controllers;

class DocumentController extends Controller
{
    public function index()
    {
        if (!session('unemployment_is_eligible', false)) {
            return redirect()
                ->route('assessment.show', ['step' => 1])
                ->with(
                    'error',
                    'กรุณาผ่านการประเมินเบื้องต้นก่อนดูเอกสารที่ต้องใช้'
                );
        }

        $documents = collect([
            (object) [
                'document_name' => 'บัตรประจำตัวประชาชน',
                'description' => 'ใช้สำหรับยืนยันตัวตนของผู้ขอรับสิทธิ',
            ],
            (object) [
                'document_name' => 'แบบคำขอรับประโยชน์ทดแทนกรณีว่างงาน',
                'description' => 'กรอกข้อมูลให้ครบถ้วนและลงลายมือชื่อก่อนยื่นคำขอ',
            ],
            (object) [
                'document_name' => 'หนังสือรับรองการออกจากงาน',
                'description' => 'ใช้ประกอบการตรวจสอบสาเหตุและวันที่สิ้นสุดการทำงาน',
            ],
            (object) [
                'document_name' => 'สำเนาสมุดบัญชีธนาคาร',
                'description' => 'ใช้สำหรับรับเงินทดแทน โดยชื่อบัญชีต้องตรงกับผู้ขอรับสิทธิ',
            ],
        ]);

        return view('documents.index', compact('documents'));
    }
}