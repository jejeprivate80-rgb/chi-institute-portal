@extends('layouts.base')
@section('title', 'حالة الطلب')

@section('content')
<div class="shell page" style="max-width:720px">
  <div class="page-head"><div><h1>حالة الطلب</h1><p>تابع اعتماد بطاقة الترشيح.</p></div></div>
  @include('partials.flash')

  @if (! $application)
    <div class="card">
      <h2>لا يوجد طلب بهذا الرقم</h2>
      <p class="sub">تأكد من رقم بطاقة الترشيح، أو قدّم طلبًا جديدًا.</p>
      <a class="btn btn-primary" href="{{ route('apply') }}">تقديم طلب</a>
    </div>
  @else
    <div class="card reveal">
      <div class="rowline" style="margin-bottom:10px">
        <h2 style="margin:0">{{ $application->full_name }}</h2>
        <div class="spacer"></div>
        @if ($application->status === 'pending')
          <span class="pill warn">قيد المراجعة</span>
        @elseif ($application->status === 'approved')
          <span class="pill ok">تم الاعتماد</span>
        @else
          <span class="pill bad">مرفوض</span>
        @endif
      </div>
      <p class="sub">بطاقة الترشيح {{ $application->nomination_card }} · {{ $application->department->name_ar ?? '—' }}</p>

      @if ($application->status === 'pending')
        <div class="alert info">@include('partials.icon', ['name' => 'clock']) <div>طلبك وصل إلى شؤون الطلاب. يظهر الحساب هنا فور اعتماده.</div></div>
      @elseif ($application->status === 'approved')
        <div class="grid g-2" style="margin-top:6px">
          <div class="card soft" style="padding:16px">
            <div class="label" style="font-size:12px;color:var(--muted)">اسم المستخدم</div>
            <div class="mono" style="font-size:16px;font-weight:700">{{ $application->generated_username }}</div>
          </div>
          <div class="card soft" style="padding:16px">
            <div style="font-size:12px;color:var(--muted)">رقم الطالب</div>
            <div class="mono" style="font-size:16px;font-weight:700">{{ $application->generated_student_id }}</div>
          </div>
        </div>
        @if ($application->user && $application->user->setup_token)
          <p style="margin-top:14px"><a class="btn btn-primary" href="{{ route('setup.show', $application->user->setup_token) }}">تعيين كلمة المرور الآن</a></p>
        @else
          <p style="margin-top:14px"><a class="btn btn-ghost" href="{{ route('login') }}">تسجيل الدخول</a></p>
        @endif
      @else
        <div class="alert err">@include('partials.icon', ['name' => 'bell']) <div>{{ $application->admin_note ?: 'تم رفض الطلب. راجع شؤون الطلاب.' }}</div></div>
      @endif
    </div>
  @endif
</div>
@endsection
