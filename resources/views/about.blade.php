@extends('layouts.master')

@section('title', 'من نحن')

@section('hero')
    <h1>من نحن</h1>
    <p>تعرف على فريق العمل والقيم التي نؤمن بها</p>
@endsection

@section('content')
    <div class="row mb-5">
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header">
                    <h4 class="mb-0"><i class="bi bi-building me-2"></i>عن الشركة</h4>
                </div>
                <div class="card-body">
                    <h5 class="card-title text-primary">رسالتنا ورؤيتنا</h5>
                    <p class="card-text">
                        نحن شركة رائدة في مجال تطوير الويب وتصميم التطبيقات، تأسست عام 2015 
                        بهدف تقديم حلول تقنية مبتكرة تساعد الشركات على النمو والتطور.
                    </p>
                    <p class="card-text">
                        نؤمن بأن الجودة والابتكار هما أساس النجاح، لذلك نحرص على استخدام 
                        أحدث التقنيات وأفضل الممارسات في جميع مشاريعنا.
                    </p>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header">
                    <h4 class="mb-0"><i class="bi bi-bullseye me-2"></i>أهدافنا</h4>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled">
                        <li class="mb-3">
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            تقديم حلول تقنية مبتكرة وفعالة
                        </li>
                        <li class="mb-3">
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            تحقيق رضا العملاء بنسبة 100%
                        </li>
                        <li class="mb-3">
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            الالتزام بمواعيد التسليم
                        </li>
                        <li class="mb-3">
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            تطوير مهارات فريق العمل باستمرار
                        </li>
                        <li class="mb-3">
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            التوسع في الأسواق العربية والدولية
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    
    {{-- فريق العمل --}}
    <div class="row mb-5">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0"><i class="bi bi-people-fill me-2"></i>فريق العمل</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 text-center mb-4">
                            <img src="https://via.placeholder.com/150/4361ee/ffffff?text=أ" class="rounded-circle mb-3" width="120" height="120" alt="أحمد">
                            <h5>أحمد محمد</h5>
                            <p class="text-muted">مدير التطوير</p>
                        </div>
                        
                        <div class="col-md-3 text-center mb-4">
                            <img src="https://via.placeholder.com/150/3a0ca3/ffffff?text=س" class="rounded-circle mb-3" width="120" height="120" alt="سارة">
                            <h5>سارة خالد</h5>
                            <p class="text-muted">مصممة واجهات</p>
                        </div>
                        
                        <div class="col-md-3 text-center mb-4">
                            <img src="https://via.placeholder.com/150/4cc9f0/ffffff?text=م" class="rounded-circle mb-3" width="120" height="120" alt="محمد">
                            <h5>محمد علي</h5>
                            <p class="text-muted">مبرمج خلفية</p>
                        </div>
                        
                        <div class="col-md-3 text-center mb-4">
                            <img src="https://via.placeholder.com/150/f72585/ffffff?text=ن" class="rounded-circle mb-3" width="120" height="120" alt="نورة">
                            <h5>نورة أحمد</h5>
                            <p class="text-muted">مديرة مشاريع</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection 