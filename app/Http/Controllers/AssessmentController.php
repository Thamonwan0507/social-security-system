<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AssessmentController extends Controller
{
    private function unemploymentQuestions(): array
    {
        return [
            [
                'question' => 'ปัจจุบันคุณเป็นผู้ประกันตนมาตราใด?',
                'help' => 'เลือกสถานะผู้ประกันตนที่ตรงกับคุณ',
                'name' => 'section',
                'choices' => [
                    '33' => 'มาตรา 33',
                    '39' => 'มาตรา 39',
                    '40' => 'มาตรา 40',
                    'unknown' => 'ไม่แน่ใจ',
                ],
            ],
            [
                'question' => 'ขณะนี้คุณอยู่ในสถานะว่างงานหรือไม่?',
                'help' => 'ตอบตามสถานะการทำงานในปัจจุบัน',
                'name' => 'employment_status',
                'choices' => [
                    'unemployed' => 'ว่างงาน',
                    'employed' => 'ยังมีงานทำ',
                    'new_job' => 'เริ่มงานใหม่แล้ว',
                ],
            ],
            [
                'question' => 'สาเหตุที่สิ้นสุดการทำงานคืออะไร?',
                'help' => 'เลือกเหตุผลที่ตรงกับสถานการณ์ของคุณมากที่สุด',
                'name' => 'unemployment_reason',
                'choices' => [
                    'terminated' => 'ถูกเลิกจ้าง',
                    'resigned' => 'ลาออก',
                    'contract_ended' => 'สิ้นสุดสัญญาจ้าง',
                    'other' => 'เหตุผลอื่น',
                ],
            ],
            [
                'question' => 'คุณส่งเงินสมทบครบตามเงื่อนไขเบื้องต้นหรือไม่?',
                'help' => 'หากไม่ทราบประวัติการส่งเงินสมทบ ให้เลือกไม่แน่ใจ',
                'name' => 'contribution_status',
                'choices' => [
                    'yes' => 'ครบ',
                    'no' => 'ไม่ครบ',
                    'unknown' => 'ไม่แน่ใจ',
                ],
            ],
            [
                'question' => 'คุณได้ขึ้นทะเบียนผู้ว่างงานแล้วหรือไม่?',
                'help' => 'ตอบตามสถานะการขึ้นทะเบียนในปัจจุบัน',
                'name' => 'registered_unemployed',
                'choices' => [
                    'yes' => 'ขึ้นทะเบียนแล้ว',
                    'no' => 'ยังไม่ได้ขึ้นทะเบียน',
                    'unknown' => 'ไม่แน่ใจ',
                ],
            ],
            [
                'question' => 'คุณพร้อมที่จะทำงานใหม่หรือไม่?',
                'help' => 'ใช้สำหรับประเมินความพร้อมในการกลับเข้าสู่การทำงาน',
                'name' => 'ready_to_work',
                'choices' => [
                    'yes' => 'พร้อมทำงาน',
                    'no' => 'ยังไม่พร้อม',
                ],
            ],
            [
                'question' => 'คุณสามารถรายงานตัวตามกำหนดได้หรือไม่?',
                'help' => 'ตอบตามความสามารถในการดำเนินการตามขั้นตอน',
                'name' => 'reporting_status',
                'choices' => [
                    'yes' => 'สามารถรายงานตัวได้',
                    'no' => 'ไม่สามารถรายงานตัวได้',
                    'unknown' => 'ไม่แน่ใจ',
                ],
            ],
            [
                'question' => 'ข้อมูลที่ตอบทั้งหมดเป็นข้อมูลปัจจุบันและถูกต้องหรือไม่?',
                'help' => 'กรุณาตรวจสอบก่อนส่งแบบประเมิน',
                'name' => 'information_confirmation',
                'choices' => [
                    'yes' => 'ถูกต้อง',
                    'no' => 'ต้องการกลับไปแก้ไข',
                ],
            ],
        ];
    }

    public function show(Request $request, int $step = 1)
    {
        $questions = $this->unemploymentQuestions();
        $totalQuestions = count($questions);

        if ($step < 1 || $step > $totalQuestions) {
            return redirect()->route('assessment.show', ['step' => 1]);
        }

        return view('assessment.show', [
            'question' => $questions[$step - 1],
            'step' => $step,
            'totalQuestions' => $totalQuestions,
            'answers' => session('unemployment_answers', []),
        ]);
    }

    public function store(Request $request, int $step)
    {
        $questions = $this->unemploymentQuestions();
        $totalQuestions = count($questions);

        if ($step < 1 || $step > $totalQuestions) {
            return redirect()->route('assessment.show', ['step' => 1]);
        }

        $question = $questions[$step - 1];

        $request->validate([
            'answer' => ['required', 'string'],
        ], [
            'answer.required' => 'กรุณาเลือกคำตอบก่อนดำเนินการต่อ',
        ]);

        $answers = session('unemployment_answers', []);
        $answers[$question['name']] = $request->answer;

        session(['unemployment_answers' => $answers]);

        if ($step < $totalQuestions) {
            return redirect()->route('assessment.show', [
                'step' => $step + 1,
            ]);
        }

        return redirect()->route('assessment.complete');
    }

    
    public function complete()
{
    $answers = session('unemployment_answers', []);

    if (count($answers) < 8) {
        return redirect()
            ->route('assessment.show', ['step' => 1])
            ->with('error', 'กรุณาทำแบบประเมินให้ครบทุกข้อ');
    }

    $reasons = [];
    $warnings = [];

    if (($answers['section'] ?? null) === '33') {
        $reasons[] = 'คุณระบุว่าเป็นผู้ประกันตนมาตรา 33';
    } else {
        $warnings[] = 'สิทธิกรณีว่างงานของระบบต้นแบบนี้ประเมินสำหรับผู้ประกันตนมาตรา 33';
    }

    if (($answers['employment_status'] ?? null) === 'unemployed') {
        $reasons[] = 'ปัจจุบันคุณอยู่ในสถานะว่างงาน';
    } else {
        $warnings[] = 'สถานะปัจจุบันของคุณไม่ใช่สถานะว่างงาน';
    }

    if (in_array(
        $answers['unemployment_reason'] ?? null,
        ['terminated', 'resigned', 'contract_ended'],
        true
    )) {
        $reasons[] = 'สาเหตุการสิ้นสุดการทำงานอยู่ในกลุ่มที่ระบบสามารถประเมินได้';
    } else {
        $warnings[] = 'สาเหตุการสิ้นสุดการทำงานยังต้องตรวจสอบเพิ่มเติม';
    }

    if (($answers['contribution_status'] ?? null) === 'yes') {
        $reasons[] = 'คุณระบุว่าส่งเงินสมทบครบตามเงื่อนไขเบื้องต้น';
    } else {
        $warnings[] = 'ยังไม่สามารถยืนยันประวัติการส่งเงินสมทบได้';
    }

    if (($answers['registered_unemployed'] ?? null) === 'yes') {
        $reasons[] = 'คุณได้ขึ้นทะเบียนผู้ว่างงานแล้ว';
    } else {
        $warnings[] = 'คุณยังไม่ได้ขึ้นทะเบียนผู้ว่างงานหรือยังไม่แน่ใจ';
    }

    if (($answers['ready_to_work'] ?? null) === 'yes') {
        $reasons[] = 'คุณระบุว่าพร้อมเริ่มงานใหม่';
    } else {
        $warnings[] = 'คุณระบุว่ายังไม่พร้อมเริ่มงานใหม่';
    }

    if (($answers['reporting_status'] ?? null) === 'yes') {
        $reasons[] = 'คุณสามารถรายงานตัวตามกำหนดได้';
    } else {
        $warnings[] = 'การรายงานตัวตามกำหนดยังมีข้อจำกัด';
    }

    if (($answers['information_confirmation'] ?? null) !== 'yes') {
        return redirect()
            ->route('assessment.show', ['step' => 1])
            ->with('error', 'กรุณาตรวจสอบและแก้ไขคำตอบก่อนส่งแบบประเมิน');
    }

    $isEligible =
        ($answers['section'] ?? null) === '33'
        && ($answers['employment_status'] ?? null) === 'unemployed'
        && in_array(
            $answers['unemployment_reason'] ?? null,
            ['terminated', 'resigned', 'contract_ended'],
            true
        )
        && ($answers['contribution_status'] ?? null) === 'yes'
        && ($answers['registered_unemployed'] ?? null) === 'yes'
        && ($answers['ready_to_work'] ?? null) === 'yes'
        && ($answers['reporting_status'] ?? null) === 'yes';

    session([
        'unemployment_is_eligible' => $isEligible,
    ]);

    return view('assessment.result', [
        'isEligible' => $isEligible,
        'reasons' => $reasons,
        'warnings' => $warnings,
    ]);
}

public function restart()
{
    session()->forget([
        'unemployment_answers',
        'unemployment_is_eligible',
    ]);

    return redirect()->route('assessment.show', ['step' => 1]);
}
}