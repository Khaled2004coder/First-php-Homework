<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'موقعي')</title>
    
    {{-- خط عربي --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    {{-- Bootstrap مع دعم RTL --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css">
    
    {{-- تنسيقات مخصصة --}}
    <style>
        :root {
            --primary-color: #4361ee;
            --secondary-color: #3a0ca3;
            --accent-color: #4cc9f0;
        }
        
        * {
            font-family: 'Cairo', sans-serif;
        }
        
        body {
            background-color: #f8f9fa;
            color: #333;
            line-height: 1.6;
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--primary-color) !important;
        }
        
        .nav-link {
            font-weight: 500;
            position: relative;
            padding: 8px 15px !important;
            margin: 0 2px;
            border-radius: 5px;
            transition: all 0.3s ease;
        }
        
        .nav-link:hover {
            background-color: rgba(67, 97, 238, 0.1);
            color: var(--primary-color) !important;
        }
        
        .nav-link.active {
            background-color: var(--primary-color);
            color: white !important;
        }
        
        .hero-section {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 80px 0;
            border-radius: 0 0 20px 20px;
            margin-bottom: 40px;
            text-align: center;
        }
        
        .hero-section h1 {
            font-weight: 700;
            margin-bottom: 20px;
            font-size: 2.5rem;
        }
        
        .hero-section p {
            font-size: 1.2rem;
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto;
        }
        
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            margin-bottom: 30px;
            overflow: hidden;
        }
        
        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }
        
        .card-header {
            background-color: var(--primary-color);
            color: white;
            font-weight: 600;
            border: none;
            padding: 15px 20px;
        }
        
        .card-body {
            padding: 25px;
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            border: none;
            padding: 10px 25px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            background-color: var(--secondary-color);
            transform: scale(1.05);
        }
        
        footer {
            background-color: #2b2d42;
            color: white;
            padding: 40px 0 20px;
            margin-top: 60px;
        }
        
        .footer-title {
            color: var(--accent-color);
            margin-bottom: 20px;
            font-weight: 600;
        }
        
        .social-icons a {
            display: inline-block;
            width: 40px;
            height: 40px;
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            text-align: center;
            line-height: 40px;
            margin-left: 10px;
            color: white;
            transition: all 0.3s ease;
        }
        
        .social-icons a:hover {
            background-color: var(--primary-color);
            transform: translateY(-5px);
        }
        
        .feature-box {
            text-align: center;
            padding: 30px 20px;
            background: white;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }
        
        .feature-box i {
            font-size: 2.5rem;
            color: var(--primary-color);
            margin-bottom: 20px;
        }
        
        .feature-box h4 {
            margin-bottom: 15px;
            color: #333;
        }
        
        /* تصميم النماذج */
        .form-control {
            border-radius: 8px;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(67, 97, 238, 0.25);
        }
        
        /* تحسينات للعرض على الجوال */
        @media (max-width: 768px) {
            .hero-section {
                padding: 50px 0;
            }
            
            .hero-section h1 {
                font-size: 2rem;
            }
            
            .card-body {
                padding: 20px;
            }
        }
        
        /* تأثيرات إضافية */
        .pulse-effect {
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(67, 97, 238, 0.7); }
            70% { box-shadow: 0 0 0 10px rgba(67, 97, 238, 0); }
            100% { box-shadow: 0 0 0 0 rgba(67, 97, 238, 0); }
        }
    </style>
    
    @yield('styles')
</head>
<body>
    {{-- شريط التنقل --}}
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm py-3">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                <i class="bi bi-rocket-takeoff-fill me-2"></i>
                موقعي
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">
                            <i class="bi bi-house-door me-1"></i>
                            الرئيسية
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('about') ? 'active' : '' }}" href="{{ url('/about') }}">
                            <i class="bi bi-info-circle me-1"></i>
                            من نحن
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('contact') ? 'active' : '' }}" href="{{ url('/contact') }}">
                            <i class="bi bi-envelope me-1"></i>
                            اتصل بنا
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('services') ? 'active' : '' }}" href="{{ url('/services') }}">
                            <i class="bi bi-briefcase me-1"></i>
                            خدماتنا
                        </a>
                    </li>
                </ul>
                
                <div class="d-flex">
                    <a href="{{ url('/contact') }}" class="btn btn-primary pulse-effect">
                        <i class="bi bi-chat-left-text me-1"></i>
                        تواصل معنا
                    </a>
                </div>
            </div>
        </div>
    </nav>

    {{-- قسم البطل (Hero) --}}
    @hasSection('hero')
        <div class="hero-section">
            <div class="container">
                @yield('hero')
            </div>
        </div>
    @endif

    {{-- المحتوى الرئيسي --}}
    <main class="container py-4">
        @yield('content')
    </main>

    {{-- الفوتر --}}
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h4 class="footer-title">
                        <i class="bi bi-rocket-takeoff-fill me-2"></i>
                        موقعي
                    </h4>
                    <p class="text-white-50">
                        نقدم لكم أفضل الحلول التقنية بجودة عالية وسرعة في التنفيذ. نسعى دائماً لتلبية احتياجات عملائنا.
                    </p>
                    <div class="social-icons mt-3">
                        <a href="#"><i class="bi bi-facebook"></i></a>
                        <a href="#"><i class="bi bi-twitter"></i></a>
                        <a href="#"><i class="bi bi-instagram"></i></a>
                        <a href="#"><i class="bi bi-linkedin"></i></a>
                    </div>
                </div>
                
                <div class="col-md-4 mb-4">
                    <h4 class="footer-title">روابط سريعة</h4>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <a href="{{ url('/') }}" class="text-white-50 text-decoration-none">
                                <i class="bi bi-arrow-left me-2"></i>الرئيسية
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="{{ url('/about') }}" class="text-white-50 text-decoration-none">
                                <i class="bi bi-arrow-left me-2"></i>من نحن
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="{{ url('/services') }}" class="text-white-50 text-decoration-none">
                                <i class="bi bi-arrow-left me-2"></i>خدماتنا
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="{{ url('/contact') }}" class="text-white-50 text-decoration-none">
                                <i class="bi bi-arrow-left me-2"></i>اتصل بنا
                            </a>
                        </li>
                    </ul>
                </div>
                
                <div class="col-md-4 mb-4">
                    <h4 class="footer-title">معلومات الاتصال</h4>
                    <ul class="list-unstyled text-white-50">
                        <li class="mb-3">
                            <i class="bi bi-geo-alt-fill me-2"></i>
                            الرياض، المملكة العربية السعودية
                        </li>
                        <li class="mb-3">
                            <i class="bi bi-telephone-fill me-2"></i>
                            +966 50 123 4567
                        </li>
                        <li class="mb-3">
                            <i class="bi bi-envelope-fill me-2"></i>
                            info@mysite.com
                        </li>
                    </ul>
                </div>
            </div>
            
            <hr class="bg-white-50">
            
            <div class="text-center pt-3">
                <p class="mb-0 text-white-50">
                    @yield('footer', 'جميع الحقوق محفوظة © 2023 موقعي')
                </p>
            </div>
        </div>
    </footer>

    {{-- JavaScript --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
    {{-- سكريبتات إضافية من الصفحات --}}
    @stack('scripts')
</body>
</html>