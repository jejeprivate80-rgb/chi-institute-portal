@extends('layouts.base')
@section('title', 'تعيين كلمة المرور')

@section('content')
<div class="auth-wrap">
  <aside class="auth-side">
    <span class="glow"></span>
    <div>
      <div class="brand" style="margin-bottom:38px">
        <span class="brand-mark" style="background:rgba(255,255,255,.14);border-color:rgba(255,255,255,.2)">@include('partials.logo')</span>
        <span class="brand-text"><b style="color:#fff">{{ config('chi.name_short_ar') }}</b><span style="color:#a5b4fc">{{ config('chi.name_en') }}</span></span>
      </div>
      <h1>أهلاً بك في<br><em>المعهد</em></h1>
      <p>تم اعتماد بطاقة الترشيح الخاصة بك. حدّد كلمة المرور الخاصة بحسابك، وسيتم تسجيل دخولك مباشرة.</p>
    </div>
  </aside>

  <section class="auth-main">
    <div class="auth-card">
      <div class="card">
        <h2>تعيين كلمة المرور</h2>
        <p class="sub">{{ $user->name }} · {{ $user->username }} @if($user->student_id) · {{ $user->student_id }} @endif</p>
        @include('partials.flash')
        <form method="post" action="{{ route('setup.store', $token) }}" class="form">
          @csrf
          <label class="field dissolve">
            <input type="password" name="password" placeholder="كلمة المرور" required minlength="8" autocomplete="new-password">
            <span class="lab">كلمة المرور الجديدة</span>
            <span class="hint">٨ أحرف على الأقل.</span>
          </label>
          <label class="field dissolve">
            <input type="password" name="password_confirmation" placeholder="تأكيد كلمة المرور" required minlength="8" autocomplete="new-password">
            <span class="lab">تأكيد كلمة المرور</span>
          </label>
          <button class="btn btn-primary" type="submit" style="width:100%">حفظ ودخول</button>
        </form>
      </div>
    </div>
  </section>
</div>
@endsection
