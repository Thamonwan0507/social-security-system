@extends('layouts.app')

@section('title', 'หน้าแรก | ระบบแนะนำสิทธิประกันสังคม')

@section('content')

<section class="hero-section">
    <div class="main-container hero-container">

        <div class="hero-text">
            <h1>
                ระบบแนะนำ<br>

                <span class="benefit-heading">
                    สิทธิประโยชน์ประกันสังคม
                </span><br>

                ที่คุณพึงได้รับ
            </h1>

            <p class="hero-description">
                ตอบแบบประเมินเพื่อให้ระบบวิเคราะห์ข้อมูลของคุณ<br>

                อย่างเหมาะสม พร้อมแนะนำสิทธิประโยชน์ที่คุณอาจได้รับ<br>

                รวมถึงรายละเอียด ขั้นตอน และเอกสารที่ใช้ยืนยันในการขอรับสิทธิ
            </p>

            <a href="{{ route('benefits.index') }}"
   class="hero-button">
    <span>เริ่มตรวจสอบสิทธิของฉัน</span>
    <span class="hero-button-arrow">→</span>
</a>
        </div>

        <div class="hero-image">
            <img
                src="{{ asset('images/logo2.png') }}"
                alt="ภาพแนะนำสิทธิประโยชน์ประกันสังคม"
            >
        </div>

    </div>
</section>

<section class="features-section">
    <div class="main-container">

        <h2 class="features-title">
            ระบบนี้ช่วยอะไรคุณได้บ้าง ?
        </h2>

        <div class="feature-grid">

            <article class="feature-card">
                <div class="feature-icon">
                    🔍
                </div>

                <h3>แนะนำสิทธิที่คุณมี</h3>

                <p>
                    วิเคราะห์ข้อมูลของคุณอย่างเหมาะสม<br>
                    เพื่อแนะนำสิทธิประโยชน์ที่คุณอาจได้รับ
                </p>
            </article>

            <article class="feature-card">
                <div class="feature-icon">
                    📄
                </div>

                <h3>บอกเอกสารที่ต้องใช้</h3>

                <p>
                    แสดงรายการเอกสารทั้งหมดที่จำเป็น<br>
                    ในการยื่นขอรับสิทธิอย่างเป็นระบบ
                </p>
            </article>

            <article class="feature-card">
                <div class="feature-icon">
                    💡
                </div>

                <h3>บอกขั้นตอนการยื่น</h3>

                <p>
                    แนะนำขั้นตอนการดำเนินการอย่างละเอียด<br>
                    เข้าใจง่าย และทำตามได้สะดวก
                </p>
            </article>

            <article class="feature-card">
                <div class="feature-icon">
                    📍
                </div>

                <h3>ช่องทางการดำเนินการ</h3>

                <p>
                    รวบรวมช่องทางยื่นสิทธิที่หลากหลาย<br>
                    เพื่อให้เลือกใช้งานได้ตามความสะดวก
                </p>
            </article>

        </div>

    </div>
</section>

@endsection