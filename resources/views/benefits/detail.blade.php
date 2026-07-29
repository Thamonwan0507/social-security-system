@extends('layouts.app')

@section('title', 'รายละเอียดสิทธิกรณีว่างงาน')

@section('content')

<section class="detail-page">
    <div class="main-container detail-wrapper">

        <a href="{{ route('assessment.complete') }}" class="detail-back">
            <span>←</span>
            ย้อนกลับ
        </a>

        <div class="detail-heading">
            <p>รายละเอียดสิทธิประโยชน์</p>
            <h1>{{ $benefit->benefit_name }}</h1>

            <span class="detail-section-badge">
                สำหรับผู้ประกันตนมาตรา
                @foreach ($sections as $section)
                    {{ $section->section_code }}{{ !$loop->last ? ',' : '' }}
                @endforeach
            </span>
        </div>

        <div class="detail-summary-card">
            <div class="detail-summary-icon">💼</div>

            <div>
                <h2>สิทธิกรณีว่างงาน</h2>

                <p>
                    สิทธิประโยชน์สำหรับผู้ประกันตนที่สิ้นสุดการทำงาน
                    และมีคุณสมบัติตามเงื่อนไขของสำนักงานประกันสังคม
                </p>
            </div>
        </div>

        <div class="detail-content-grid">

            <article class="detail-information-card">
                <div class="detail-card-title">
                    <span class="detail-title-icon">✓</span>
                    <h2>คุณสมบัติเบื้องต้น</h2>
                </div>

                <ul class="detail-list">
                    <li>
                        เป็นผู้ประกันตนตามมาตรา 33
                    </li>

                    <li>
                        สิ้นสุดสถานะการเป็นลูกจ้าง และอยู่ในสถานะว่างงาน
                    </li>

                    <li>
                        ส่งเงินสมทบครบตามเงื่อนไขที่สำนักงานประกันสังคมกำหนด
                    </li>

                    <li>
                        ขึ้นทะเบียนผู้ว่างงานตามช่องทางที่กำหนด
                    </li>

                    <li>
                        มีความพร้อมที่จะทำงาน และรายงานตัวตามกำหนด
                    </li>
                </ul>
            </article>

            <article class="detail-information-card">
                <div class="detail-card-title">
                    <span class="detail-title-icon detail-blue-icon">฿</span>
                    <h2>สิทธิประโยชน์ที่อาจได้รับ</h2>
                </div>

                <ul class="detail-list">
                    <li>
                        เงินทดแทนระหว่างการว่างงานตามเงื่อนไขที่กำหนด
                    </li>

                    <li>
                        ระยะเวลาและจำนวนเงินขึ้นอยู่กับสาเหตุการสิ้นสุดการทำงาน
                    </li>

                    <li>
                        สามารถรับคำแนะนำและบริการจัดหางานจากหน่วยงานที่เกี่ยวข้อง
                    </li>

                    <li>
                        ตรวจสอบสถานะและรายงานตัวตามรอบเวลาที่กำหนด
                    </li>
                </ul>
            </article>

        </div>

        <div class="detail-condition-card">
            <div class="detail-condition-icon">!</div>

            <div>
                <h2>ข้อควรรู้</h2>

                <p>
                    ผลการประเมินในระบบนี้เป็นเพียงข้อมูลเบื้องต้น
                    การได้รับสิทธิจริงขึ้นอยู่กับการตรวจสอบข้อมูล
                    ประวัติการส่งเงินสมทบ และเงื่อนไขของสำนักงานประกันสังคม
                </p>
            </div>
        </div>

        <div class="detail-actions">
            <a href="{{ route('assessment.restart') }}"
               class="detail-secondary-button">
                ↻ ประเมินใหม่
            </a>

            <a href="{{ route('benefits.unemployment.documents') }}"
   class="detail-primary-button">
                เอกสารที่ต้องใช้
                <span>→</span>
            </a>
        </div>

    </div>
</section>

@endsection