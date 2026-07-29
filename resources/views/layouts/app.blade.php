<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'ระบบแนะนำสิทธิประโยชน์ประกันสังคม')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@300;400;500;600;700&display=swap"
          rel="stylesheet">

    <link rel="stylesheet"
          href="{{ asset('css/style.css') }}">
</head>

<body>

<header class="site-header">
    <div class="main-container header-inner">

        <a href="{{ url('/') }}" class="brand">
            <img
                src="{{ asset('images/logo1.webp') }}"
                alt="โลโก้สำนักงานประกันสังคม"
                class="brand-logo"
            >

            <div class="brand-text">
                <strong>สิทธิประโยชน์ประกันสังคม</strong>
                <small>Social Security Benefit Advisor</small>
            </div>
        </a>

        <nav class="main-navigation">
            <a href="{{ url('/') }}" class="nav-link active">
                <svg
                    class="nav-home-icon"
                    viewBox="0 0 24 24"
                    aria-hidden="true"
                >
                    <path d="M12 3 3 10.5V21h6v-6h6v6h6V10.5L12 3Z"/>
                </svg>

                <span>หน้าแรก</span>
            </a>

            <a href="{{ route('benefits.index') }}" class="nav-link">
    ตรวจสอบสิทธิของฉัน
</a>

            <a href="#" class="nav-link">
                สิทธิประโยชน์
            </a>

            <a href="#" class="nav-link">
                เอกสารที่ต้องใช้
            </a>

            <a href="#" class="nav-link">
                ช่องทางการดำเนินการ
            </a>
        </nav>

    </div>
</header>

<main>
    @yield('content')
</main>

<script src="https://code.iconify.design/iconify-icon/1.0.8/iconify-icon.min.js"></script>

</body>
</html>