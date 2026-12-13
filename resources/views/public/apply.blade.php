@extends('layouts.base')
@section('title', 'تقديم ببطاقة الترشيح')

@section('content')
<div class="shell page" style="max-width:980px">
  <div class="page-head">
    <div>
      <h1>تقديم طالب جديد</h1>
      <p>أدخل بيانات بطاقة الترشيح. تظهر بيانات الحساب بعد موافقة شؤون الطلاب، ثم تعيّن كلمة المرور بنفسك.</p>
    </div>
    <div class="spacer"></div>
    <a class="btn btn-ghost" href="{{ route('login') }}">لديك حساب؟ تسجيل الدخول</a>
  </div>

  @include('partials.flash')

  <div class="grid g-2-1">
    <form class="card form" method="post" action="{{ route('apply.submit') }}">
      @csrf
      <h2 style="margin-bottom:12px">بيانات بطاقة الترشيح</h2>

      <div class="form-row">
        <label class="field dissolve">
          <input name="full_name" value="{{ old('full_name') }}" placeholder="الاسم" required>
          <span class="lab">الاسم بالكامل</span>
        </label>
        <label class="field dissolve">
          <input name="nomination_card" value="{{ old('nomination_card') }}" placeholder="رقم البطاقة" required>
          <span class="lab">رقم بطاقة الترشيح</span>
        </label>
      </div>

      <div class="form-row">
        <label class="field dissolve">
          <input name="national_id" value="{{ old('national_id') }}" placeholder="الرقم القومي" required minlength="14" maxlength="14">
          <span class="lab">الرقم القومي (١٤ رقمًا)</span>
        </label>
        <label class="field dissolve">
          <input name="phone" value="{{ old('phone') }}" placeholder="الموبايل" required inputmode="tel">
          <span class="lab">رقم الموبايل</span>
        </label>
      </div>

      <div class="form-row">
        <label class="field">
          <select name="department_id" required>
            <option value="">اختر الشعبة</option>
            @foreach ($departments as $dept)
              <option value="{{ $dept->id }}" @selected(old('department_id') == $dept->id)>{{ $dept->name_ar }} — {{ $dept->years }} سنوات</option>
            @endforeach
          </select>
          <span class="lab">الشعبة</span>
        </label>
        <label class="field dissolve">
          <input type="email" name="email" value="{{ old('email') }}" placeholder="البريد">
          <span class="lab">البريد الإلكتروني (اختياري)</span>
        </label>
      </div>

      <div class="form-row">
        <label class="field dissolve">
          <input name="high_school" value="{{ old('high_school') }}" placeholder="المدرسة">
          <span class="lab">اسم المدرسة</span>
        </label>
        <label class="field dissolve">
          <input name="high_school_grade" value="{{ old('high_school_grade') }}" placeholder="الدرجة" inputmode="decimal">
          <span class="lab">درجة الثانوية (٪)</span>
        </label>
      </div>

      <div class="form-row">
        <label class="field">
          <input type="date" name="birth_date" value="{{ old('birth_date') }}" placeholder="تاريخ الميلاد">
          <span class="lab">تاريخ الميلاد</span>
        </label>
        <label class="field">
          <select name="gender">
            <option value="">—</option>
            <option value="male" @selected(old('gender') === 'male')>ذكر</option>
            <option value="female" @selected(old('gender') === 'female')>أنثى</option>
          </select>
          <span class="lab">النوع</span>
        </label>
      </div>

      <label class="field dissolve">
        <input name="address" value="{{ old('address') }}" placeholder="العنوان">
        <span class="lab">العنوان (اختياري)</span>
      </label>

      <button class="btn btn-primary" type="submit">إرسال الطلب</button>
    </form>

    <div class="grid" style="align-content:start">
      <div class="card soft">
        <h2>كيف يعمل؟</h2>
        <p class="sub">ثلاث خطوات فقط.</p>
        <ol style="margin:0;padding-inline-start:18px;font-size:13px;color:var(--muted);display:grid;gap:8px">
          <li>ترسل بيانات بطاقة الترشيح من هنا.</li>
          <li>شؤون الطلاب تراجع الطلب وتعتمده.</li>
          <li>يصلك اسم المستخدم ورقم الطالب، ثم تعيّن كلمة المرور بنفسك.</li>
        </ol>
      </div>
      <div class="card soft">
        <h2>متابعة طلب</h2>
        <form method="get" action="{{ route('apply.status') }}" class="form">
          <label class="field dissolve">
            <input name="card" placeholder="رقم البطاقة" required>
            <span class="lab">رقم بطاقة الترشيح</span>
          </label>
          <button class="btn btn-ghost" type="submit">عرض حالة الطلب</button>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
