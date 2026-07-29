@extends('layouts.app')

@section('title', 'ช่องทางการดำเนินการ | สิทธิกรณีว่างงาน')

@section('content')

<section class="channels-page">
    <div class="main-container channels-wrapper">

        <a href="{{ route('benefits.unemployment.documents') }}"
           class="channels-back">
            <span>←</span>
            ย้อนกลับ
        </a>

        <div class="channels-heading">
            <p>ช่องทางการติดต่อและยื่นขอรับสิทธิ</p>

            <h1>ช่องทางการดำเนินการ</h1>

            <span class="channels-badge">
                สิทธิกรณีว่างงาน
            </span>
        </div>

        <div class="channels-intro-card">
            <div class="channels-intro-icon">
                <iconify-icon icon="mdi:map-marker-path"></iconify-icon>
            </div>

            <div>
                <h2>เลือกช่องทางที่สะดวกสำหรับคุณ</h2>

                <p>
                    สามารถตรวจสอบข้อมูล ติดต่อสอบถาม
                    หรือดำเนินการขอรับสิทธิผ่านช่องทางที่เหมาะสม
                </p>
            </div>
        </div>

        <div class="channels-grid">

            @foreach ($channels as $index => $channel)

                <article class="channel-card">

                    <div class="channel-number">
                        {{ $index + 1 }}
                    </div>

                    <div class="channel-icon">
                        <iconify-icon icon="{{ $channel->icon }}"></iconify-icon>
                    </div>

                    <div class="channel-content">
                        <h2>{{ $channel->name }}</h2>

                        <p>{{ $channel->description }}</p>

                        <div class="channel-detail">
                            {{ $channel->detail }}
                        </div>
                    </div>

                </article>

            @endforeach

        </div>

        <div class="channels-note">
            <div class="channels-note-icon">!</div>

            <div>
                <h2>ข้อควรทราบ</h2>

                <p>
                    ช่องทางและบริการที่รองรับอาจเปลี่ยนแปลงได้
                    กรุณาตรวจสอบข้อมูลล่าสุดจากสำนักงานประกันสังคมก่อนดำเนินการ
                </p>
            </div>
        </div>

        <div class="channels-actions">
            <a href="{{ route('benefits.unemployment.documents') }}"
               class="channels-secondary-button">
                ← กลับไปดูเอกสาร
            </a>

            <a href="{{ route('home') }}"
               class="channels-primary-button">
                กลับหน้าหลัก
                <span>→</span>
            </a>
        </div>

    </div>
</section>

@endsection