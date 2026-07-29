@extends('layouts.app')

@section('title', 'ผลการวิเคราะห์สิทธิกรณีว่างงาน')

@section('content')

<section class="result-page">
    <div class="main-container result-wrapper">

        <a href="{{ route('benefits.index') }}" class="result-back">
            <span>←</span>
            ย้อนกลับ
        </a>

        <div class="result-heading">
            <p>ผลการวิเคราะห์แบบประเมิน</p>
            <h1>สิทธิกรณีว่างงาน</h1>
        </div>

        <div class="result-card">

            <div class="result-status-icon {{ $isEligible ? 'result-success' : 'result-review' }}">
                {{ $isEligible ? '✓' : '!' }}
            </div>

            @if ($isEligible)

    <p class="result-eyebrow">
        ผลการประเมินเบื้องต้น
    </p>

    <h2>
    คุณมีคุณสมบัติเบื้องต้นสำหรับ<br>
    สิทธิกรณีว่างงาน
</h2>

<p class="result-description">
    ผลการประเมินเบื้องต้นพบว่าข้อมูลของคุณเป็นไปตามเงื่อนไขการประเมินสิทธิกรณีว่างงาน<br>
    กรุณาตรวจสอบรายละเอียดสิทธิ เอกสารที่ต้องใช้ และขั้นตอนการดำเนินการก่อนยื่นขอรับสิทธิ
</p>

@else

    <p class="result-eyebrow">
        ผลการประเมินเบื้องต้น
    </p>

    <h2>
        ข้อมูลของคุณยังไม่ครบตาม<br>
        เงื่อนไขที่ระบบกำหนด
    </h2>

    <p class="result-description">
        คุณยังไม่ผ่านเงื่อนไขเบื้องต้นสำหรับการขอรับสิทธิกรณีว่างงาน
        กรุณาตรวจสอบรายการที่ยังไม่ครบด้านล่าง
        หรือทำแบบประเมินใหม่อีกครั้ง
    </p>

@endif

            <div class="result-reason-box">
                <h3>เหตุผลจากการประเมิน</h3>

                <ul class="result-reason-list">
                    @foreach ($reasons as $reason)
                        <li class="reason-positive">
                            <span>✓</span>
                            {{ $reason }}
                        </li>
                    @endforeach

                    @foreach ($warnings as $warning)
                        <li class="reason-warning">
                            <span>!</span>
                            {{ $warning }}
                        </li>
                    @endforeach
                </ul>
            </div>

            <p class="result-disclaimer">
                ผลลัพธ์นี้เป็นเพียงการประเมินเบื้องต้นจากข้อมูลที่ผู้ใช้งานตอบ
                ไม่ถือเป็นการยืนยันสิทธิอย่างเป็นทางการ
            </p>

            <div class="result-actions">

    <a href="{{ route('assessment.restart') }}"
   class="result-secondary-button">
    <span class="refresh-icon">↻</span>
    ประเมินใหม่
</a>

@if ($isEligible)

<a href="{{ route('benefits.unemployment.detail') }}"
   class="result-primary-button">
    ดูรายละเอียดสิทธิ
    <span>→</span>
</a>

@endif

</div>

        </div>

    </div>
</section>

@endsection