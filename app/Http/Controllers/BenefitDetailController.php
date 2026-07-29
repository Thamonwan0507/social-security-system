<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class BenefitDetailController extends Controller
{
    public function show()
    {
        if (!session('unemployment_is_eligible', false)) {
            return redirect()
                ->route('assessment.show', ['step' => 1])
                ->with(
                    'error',
                    'กรุณาผ่านการประเมินเบื้องต้นก่อนดูรายละเอียดสิทธิ'
                );
        }

        $benefit = DB::table('benefits')
            ->where('benefit_code', 'UNEMPLOYMENT')
            ->first();

        abort_if(!$benefit, 404);

        $sections = DB::table('benefit_sections')
            ->join(
                'sections',
                'benefit_sections.section_id',
                '=',
                'sections.section_id'
            )
            ->where(
                'benefit_sections.benefit_id',
                $benefit->benefit_id
            )
            ->select(
                'sections.section_code',
                'sections.section_name'
            )
            ->get();

        return view(
            'benefits.detail',
            compact('benefit', 'sections')
        );
    }
}