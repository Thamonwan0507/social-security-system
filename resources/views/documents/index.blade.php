@extends('layouts.app')

@section('title', 'เอกสารที่ต้องใช้ | สิทธิกรณีว่างงาน')

@section('content')

<section class="documents-page">
    <div class="main-container documents-wrapper">

        <a href="{{ route('benefits.unemployment.detail') }}"
           class="documents-back">
            <span>←</span>
            ย้อนกลับ
        </a>

        <div class="documents-heading">
            <p>เอกสารประกอบการขอรับสิทธิ</p>

            <h1>เอกสารที่ต้องใช้</h1>

            <span class="documents-badge">
                สิทธิกรณีว่างงาน
            </span>
        </div>

        <div class="documents-intro-card">
            <div class="documents-intro-icon">📄</div>

            <div>
                <h2>เตรียมเอกสารให้ครบก่อนดำเนินการ</h2>

                <p>
                    กรุณาตรวจสอบเอกสารที่ต้องใช้ให้ครบถ้วน
                    เพื่อช่วยให้การยื่นขอรับสิทธิเป็นไปอย่างสะดวกและรวดเร็ว
                </p>
            </div>
        </div>

        <div class="documents-grid">

            @forelse ($documents as $index => $document)

                @php
    $icons = [
        'mdi:card-account-details-outline',
        'mdi:file-document-outline',
        'mdi:briefcase-outline',
        'mdi:bank-outline',
    ];

    $icon = $icons[$index % count($icons)];
@endphp

                <article class="document-card">

                    <div class="document-number">
                        {{ $index + 1 }}
                    </div>

                    <div class="document-icon">
    <iconify-icon icon="{{ $icon }}"></iconify-icon>
</div>

                    <div class="document-content">
                        <h2>{{ $document->document_name }}</h2>

                        <p>
                            {{ $document->description ?: 'ใช้เป็นเอกสารประกอบการตรวจสอบและยืนยันข้อมูลในการขอรับสิทธิ' }}
                        </p>
                    </div>

                </article>

            @empty

               <article class="document-card">

    <div class="document-number">1</div>

    <div class="document-icon">
        <iconify-icon icon="mdi:card-account-details-outline"></iconify-icon>
    </div>

    <div class="document-content">
        <h2>บัตรประจำตัวประชาชน</h2>
        <p>ใช้สำหรับยืนยันตัวตนของผู้ขอรับสิทธิ</p>
    </div>
</article>

                <article class="document-card">

    <div class="document-number">2</div>

    <div class="document-icon">
        <iconify-icon icon="mdi:file-document-outline"></iconify-icon>
    </div>

    <div class="document-content">
        <h2>แบบคำขอรับประโยชน์ทดแทน</h2>
        <p>กรอกข้อมูลให้ครบถ้วนและลงลายมือชื่อก่อนยื่นคำขอ</p>
    </div>
</article>

                <article class="document-card">
                    <div class="document-number">3</div>

                    <div class="document-icon">
    <iconify-icon icon="mdi:briefcase-outline"></iconify-icon>
</div>

                    <div class="document-content">
                        <h2>หนังสือรับรองการออกจากงาน</h2>
                        <p>ใช้ประกอบการตรวจสอบสาเหตุและวันที่สิ้นสุดการทำงาน</p>
                    </div>
                </article>

                <article class="document-card">
                    <div class="document-number">4</div>

                <div class="document-icon">
    <iconify-icon icon="mdi:bank-outline"></iconify-icon>
</div>

                    <div class="document-content">
                        <h2>สำเนาสมุดบัญชีธนาคาร</h2>
                        <p>ใช้สำหรับรับเงินทดแทน โดยชื่อบัญชีต้องตรงกับผู้ขอรับสิทธิ</p>
                    </div>
                </article>

            @endforelse

        </div>

        <div class="documents-note">
            <div class="documents-note-icon">!</div>

            <div>
                <h2>หมายเหตุ</h2>

                <p>
                    เอกสารที่ต้องใช้อาจแตกต่างกันตามกรณีและข้อมูลของผู้ประกันตน
                    ควรตรวจสอบข้อมูลล่าสุดจากสำนักงานประกันสังคมก่อนดำเนินการ
                </p>
            </div>
        </div>

        <div class="documents-actions">
            <a href="{{ route('benefits.unemployment.detail') }}"
               class="documents-secondary-button">
                ← กลับไปดูรายละเอียดสิทธิ
            </a>

            <a href="{{ route('benefits.unemployment.channels') }}"
   class="documents-primary-button">
    ช่องทางการดำเนินการ
    <span>→</span>
</a>
        </div>

    </div>
</section>

@endsection