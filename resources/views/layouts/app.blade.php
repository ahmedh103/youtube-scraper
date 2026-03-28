<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>جمع الدورات التعليمية</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body>

    <header class="hero-header">
        <div class="container">
            <h2 class="fw-bold">جمع الدورات التعليمية من يوتيوب</h2>
            <p class="opacity-75">أدخل التصنيفات واضغط ابدأ - النظام سيجمع الدورات تلقائياً</p>
        </div>
    </header>

    <div class="container main-container">
        @yield('content')
    </div>

    <footer class="text-center py-4 mt-5 text-muted">
        <small>© 2026 جميع الحقوق محفوظة</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>