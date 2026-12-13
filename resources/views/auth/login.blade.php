@extends('layouts.base')
@section('title', 'تسجيل الدخول')

@section('content')
<div class="auth-wrap">
  <aside class="auth-side">
    <span class="glow"></span>
    <div>
      <div class="brand" style="margin-bottom:38px">
        <span class="brand-logo"><img src="{{ asset('assets/logo.png') }}" alt="شعار معهد القاهرة العالي" width="52" height="52"></span>
        <span class="brand-text">
          <b style="color:#fff">{{ config('chi.name_short_ar') }}</b>
          <span style="color:#a5b4fc">{{ config('chi.name_en') }}</span>
        </span>
      </div>
      <h1>بوابة الطالب<br><em>في مكان واحد</em></h1>
      <p>{{ config('chi.name_ar') }} — تسجيل المقررات، المحاضرات والمواد، الجدول والامتحانات، والنتائج.</p>
      <div class="points">
        <div><i>١</i><span>سجّل مقررات الفصل وتابع المتطلبات والحد الأقصى للساعات</span></div>
        <div><i>٢</i><span>نزّل المحاضرات والشيتات، وسلّم حلولك إلكترونيًا</span></div>
        <div><i>٣</i><span>تابع حضورك ونتائجك ومعدلك التراكمي</span></div>
      </div>
    </div>
    <div style="font-size:11.5px;color:#93a2d8;position:relative;z-index:1">{{ config('chi.name_ar') }} · {{ config('chi.academic_year') }}</div>
  </aside>

  <section class="auth-main">
    <div class="auth-card">
      <div class="card">
        <div class="login-logo">
          <img src="{{ asset('assets/logo.png') }}" alt="شعار معهد القاهرة العالي" width="88" height="88">
        </div>
        <h2>تسجيل الدخول</h2>
        <p class="sub">استخدم اسم المستخدم أو رقم الطالب مع كلمة المرور.</p>

        @include('partials.flash')

        <form method="post" action="{{ route('login.post') }}" class="form login-form" style="margin-top:14px" autocomplete="on">
          @csrf
          <label class="field dissolve">
            <input type="text" name="username" value="{{ old('username') }}" placeholder="اسم المستخدم" required autofocus autocomplete="username" @error('username') class="shake" @enderror>
            <span class="lab">اسم المستخدم أو رقم الطالب</span>
          </label>
          <label class="field dissolve">
            <input type="password" name="password" placeholder="كلمة المرور" required autocomplete="current-password">
            <span class="lab">كلمة المرور</span>
          </label>
          <label class="check">
            <input type="checkbox" name="remember" value="1">
            <span>تذكّرني على هذا الجهاز</span>
          </label>
          <button class="btn btn-primary" type="submit" style="width:100%">دخول</button>
        </form>

        <div class="contact-row">
          <a href="https://wa.me/{{ preg_replace('/\D/', '', config('chi.whatsapp')) }}?text={{ rawurlencode('السلام عليكم، أريد الاستفسار عن بوابة الطالب في معهد القاهرة العالي') }}" target="_blank" rel="noopener">
            @include('partials.icon', ['name' => 'whatsapp']) واتساب المعهد: {{ config('chi.phone_display') }}
          </a>
          <a href="tel:{{ preg_replace('/[^\d+]/', '', config('chi.phone')) }}">
            @include('partials.icon', ['name' => 'phone']) هاتف المعهد: {{ config('chi.phone_display') }}
          </a>
        </div>

        <div class="divider"></div>
        <p style="font-size:12.5px;color:var(--muted)">
          طالب جديد؟ <a href="{{ route('apply') }}">قدّم ببطاقة الترشيح</a> — يظهر حسابك بعد موافقة شؤون الطلاب.
        </p>
      </div>
    </div>
  </section>
</div>
@endsection
