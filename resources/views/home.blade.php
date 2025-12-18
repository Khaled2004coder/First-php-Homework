@extends('layouts.master')

@section('title', 'الصفحة الرئيسية')

@section('hero')
    <h1>مرحباً بكم في موقعنا</h1>
    <p>نحن نقدم لكم أفضل الحلول التقنية والتصميمية التي تلبي جميع احتياجاتكم</p>
    <a href="{{ url('/services') }}" class="btn btn-light btn-lg mt-3">
        اكتشف خدماتنا <i class="bi bi-arrow-left ms-2"></i>
    </a>
@endsection

@section('content')
    {{-- ميزات الموقع --}}
    <div class="row mb-5">
        <div class="col-md-12 text-center mb-4">
            <h2 class="display-5 fw-bold">لماذا تختارنا؟</h2>
            <p class="text-muted">نحن نتميز بالعديد من المميزات التي تجعلنا الخيار الأفضل</p>
        </div>
        
        <div class="col-md-3">
            <div class="feature-box">
                <i class="bi bi-lightning-charge-fill"></i>
                <h4>سرعة التنفيذ</h4>
                <p>ننفذ مشاريعنا بسرعة وجودة عالية مع الالتزام بمواعيد التسليم</p>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="feature-box">
                <i class="bi bi-shield-check"></i>
                <h4>جودة عالية</h4>
                <p>نستخدم أفضل التقنيات وأحدث الأساليب لضمان جودة المنتج النهائي</p>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="feature-box">
                <i class="bi bi-headset"></i>
                <h4>دعم فني</h4>
                <p>نقدم دعم فني على مدار الساعة لحل أي مشكلة تواجهك</p>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="feature-box">
                <i class="bi bi-cash-stack"></i>
                <h4>أسعار مناسبة</h4>
                <p>نقدم خدماتنا بأسعار تنافسية تناسب جميع العملاء</p>
            </div>
        </div>
    </div>
    
    {{-- قسم المشاريع --}}
    <div class="row mb-5">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0"><i class="bi bi-briefcase me-2"></i>مشاريعنا الأخيرة</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-4">
                            <div class="card h-100">
                                <img src="https://via.placeholder.com/400x250/4361ee/ffffff?text=مشروع+1" class="card-img-top" alt="مشروع 1">
                                <div class="card-body">
                                    <h5 class="card-title">موقع تجارة إلكترونية</h5>
                                    <p class="card-text">تصميم وتطوير موقع متكامل للتجارة الإلكترونية</p>
                                    <a href="#" class="btn btn-outline-primary">عرض التفاصيل</a>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4 mb-4">
                            <div class="card h-100">
                                <img src="https://via.placeholder.com/400x250/3a0ca3/ffffff?text=مشروع+2" class="card-img-top" alt="مشروع 2">
                                <div class="card-body">
                                    <h5 class="card-title">تطبيق جوال</h5>
                                    <p class="card-text">تطوير تطبيق جوال لنظامي iOS و Android</p>
                                    <a href="#" class="btn btn-outline-primary">عرض التفاصيل</a>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4 mb-4">
                            <div class="card h-100">
                                <img src="https://via.placeholder.com/400x250/4cc9f0/ffffff?text=مشروع+3" class="card-img-top" alt="مشروع 3">
                                <div class="card-body">
                                    <h5 class="card-title">نظام إدارة</h5>
                                    <p class="card-text">برمجة نظام متكامل لإدارة الشركات والمؤسسات</p>
                                    <a href="#" class="btn btn-outline-primary">عرض التفاصيل</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection