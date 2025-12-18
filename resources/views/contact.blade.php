@extends('layouts.master')

@section('title', 'اتصل بنا')

@section('hero')
    <h1>اتصل بنا</h1>
    <p>نحن هنا للإجابة على جميع استفساراتكم</p>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-8 mb-4">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0"><i class="bi bi-send me-2"></i>أرسل رسالة</h4>
                </div>
                <div class="card-body">
                    <form>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label">الاسم الكامل *</label>
                                <input type="text" class="form-control" id="name" required>
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label">البريد الإلكتروني *</label>
                                <input type="email" class="form-control" id="email" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="subject" class="form-label">الموضوع *</label>
                            <input type="text" class="form-control" id="subject" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="message" class="form-label">الرسالة *</label>
                            <textarea class="form-control" id="message" rows="5" required></textarea>
                        </div>
                        
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-send me-2"></i>إرسال الرسالة
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0"><i class="bi bi-info-circle me-2"></i>معلومات التواصل</h4>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <h5 class="text-primary">
                            <i class="bi bi-geo-alt-fill me-2"></i>
                            العنوان
                        </h5>
                        <p class="mb-0">الرياض، حي العليا</p>
                        <p class="text-muted">شارع الملك فهد، المملكة العربية السعودية</p>
                    </div>
                    
                    <div class="mb-4">
                        <h5 class="text-primary">
                            <i class="bi bi-telephone-fill me-2"></i>
                            الهاتف
                        </h5>
                        <p class="mb-0">+966 50 123 4567</p>
                        <p class="text-muted">من الأحد إلى الخميس، 9 صباحاً - 5 مساءً</p>
                    </div>
                    
                    <div class="mb-4">
                        <h5 class="text-primary">
                            <i class="bi bi-envelope-fill me-2"></i>
                            البريد الإلكتروني
                        </h5>
                        <p class="mb-0">info@mysite.com</p>
                        <p class="text-muted">رد سريع خلال 24 ساعة</p>
                    </div>
                    
                    <div class="mt-4">
                        <h5 class="text-primary">
                            <i class="bi bi-clock-fill me-2"></i>
                            ساعات العمل
                        </h5>
                        <p class="mb-1">الأحد - الخميس: 9:00 ص - 5:00 م</p>
                        <p class="mb-0 text-muted">الجمعة والسبت: إجازة</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    {{-- خريطة --}}
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0"><i class="bi bi-map me-2"></i>موقعنا على الخريطة</h4>
                </div>
                <div class="card-body">
                    <div style="height: 300px; background: #f0f0f0; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                        <div class="text-center">
                            <i class="bi bi-geo-alt" style="font-size: 3rem; color: #4361ee;"></i>
                            <h5 class="mt-3">خريطة تفاعلية للموقع</h5>
                            <p class="text-muted">(هنا تظهر خريطة جوجل)</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('styles')
    <style>
        .form-label {
            font-weight: 600;
            margin-bottom: 8px;
        }
    </style>
@endsection