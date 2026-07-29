<?php

namespace App\Http\Controllers;

class ChannelController extends Controller
{
    public function index()
    {
        if (!session('unemployment_is_eligible', false)) {
            return redirect()
                ->route('assessment.show', ['step' => 1])
                ->with(
                    'error',
                    'กรุณาผ่านการประเมินเบื้องต้นก่อนดูช่องทางการดำเนินการ'
                );
        }

        $channels = collect([
            (object) [
                'name' => 'ยื่นด้วยตนเอง',
                'description' => 'ติดต่อสำนักงานประกันสังคมในพื้นที่เพื่อยื่นเอกสารและขอรับบริการ',
                'detail' => 'สำนักงานประกันสังคมกรุงเทพมหานครพื้นที่ หรือสำนักงานประกันสังคมจังหวัด',
                'icon' => 'mdi:office-building-marker-outline',
            ],
            (object) [
                'name' => 'เว็บไซต์',
                'description' => 'ตรวจสอบข้อมูลและดำเนินการผ่านเว็บไซต์ของสำนักงานประกันสังคม',
                'detail' => 'เว็บไซต์สำนักงานประกันสังคม',
                'icon' => 'mdi:web',
            ],
            (object) [
                'name' => 'แอปพลิเคชัน',
                'description' => 'ตรวจสอบข้อมูลสิทธิและบริการที่รองรับผ่านแอปพลิเคชัน',
                'detail' => 'แอปพลิเคชัน SSO Plus',
                'icon' => 'mdi:cellphone',
            ],
            (object) [
                'name' => 'สอบถามข้อมูล',
                'description' => 'ติดต่อเจ้าหน้าที่เพื่อสอบถามรายละเอียด เงื่อนไข และขั้นตอนเพิ่มเติม',
                'detail' => 'สายด่วนประกันสังคม 1506',
                'icon' => 'mdi:headset',
            ],
        ]);

        return view('channels.index', compact('channels'));
    }
}