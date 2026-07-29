@extends('layouts.app')

@section('title', 'เลือกสิทธิ | ระบบแนะนำสิทธิประกันสังคม')

@section('content')

<section class="benefits-page">
    <div class="main-container">

        <a href="{{ route('home') }}" class="back-link">
            <span class="back-arrow">←</span>
            ย้อนกลับ
        </a>

        <div class="page-heading">
            <h1>เลือกสิทธิที่ต้องการตรวจสอบ</h1>

            <p>
                กรุณาเลือกสิทธิประโยชน์ที่คุณต้องการตรวจสอบ
                เพื่อดูว่าคุณมีสิทธิที่ได้รับหรือไม่
            </p>
        </div>

        <div class="benefit-grid">

            @foreach ($benefits as $benefit)

                @php
                    $sectionText = match ($benefit->benefit_code) {
                        'UNEMPLOYMENT' => 'สำหรับผู้ประกันตนมาตรา 33',
                        'SICKNESS', 'MATERNITY', 'CHILD_ALLOWANCE'
                            => 'สำหรับผู้ประกันตนมาตรา 33,39',
                        default => 'สำหรับผู้ประกันตนทุกมาตรา',
                    };

                    $icon = match ($benefit->benefit_code) {
                        'UNEMPLOYMENT' => '💼',
                        'SICKNESS' => '🩺',
                        'MATERNITY' => '🤰',
                        'CHILD_ALLOWANCE' => '👶',
                        'OLD_AGE' => '🧓',
                        'DISABILITY' => '♿',
                        'DEATH' => '✝',
                        default => '✓',
                    };
                @endphp

                <article class="benefit-card benefit-{{ strtolower($benefit->benefit_code) }}">

                    <div class="benefit-icon">
                        {{ $icon }}
                    </div>

                    <h2>{{ $benefit->benefit_name }}</h2>

                    <p>{{ $sectionText }}</p>

                    @if ($benefit->benefit_code === 'UNEMPLOYMENT')

    <a href="{{ route('assessment.show', ['step' => 1]) }}"
       class="benefit-button">

        <span>เริ่มประเมินผล</span>
        <span class="button-arrow">→</span>

    </a>

@else

    <a href="javascript:void(0)"
       class="benefit-button benefit-button-disabled">

        <span>ยังไม่เปิดประเมิน</span>

    </a>

@endif

                </article>

            @endforeach

        </div>

        <p class="benefit-note">
            <strong>หมายเหตุ :</strong>
            สิทธิประโยชน์แต่ละประเภทมีเงื่อนไขแตกต่างกัน
            ผลการประเมินเบื้องต้นไม่ถือเป็นการยืนยันสิทธิ
        </p>

    </div>
</section>

@endsection