@extends('layouts.base')
@section('title', $user->exists ? 'تعديل حساب' : 'إضافة حساب')
@section('content')
<div class="shell page" style="max-width:760px">
  <div class="page-head"><div><h1>{{ $user->exists ? 'تعديل حساب' : 'إضافة حساب جديد' }}</h1><p>طلاب، دكاترة، معيدون، أو مسؤولون.</p></div></div>
  @include('partials.flash')

  <form class="card form" method="post" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}">
    @csrf
    <div class="form-row">
      <label class="field dissolve"><input name="name" value="{{ old('name', $user->name) }}" required><span class="lab">الاسم بالكامل</span></label>
      <label class="field dissolve"><input name="username" value="{{ old('username', $user->username) }}" @if($user->exists) readonly @endif required><span class="lab">اسم المستخدم</span></label>
    </div>

    @unless ($user->exists)
      <label class="field">
        <select name="role" required>
          <option value="student">طالب</option>
          <option value="doctor">دكتور</option>
          <option value="assistant">معيد</option>
          <option value="admin">مسؤول</option>
        </select>
        <span class="lab">نوع الحساب</span>
      </label>
    @endunless

    <div class="form-row">
      <label class="field dissolve"><input type="email" name="email" value="{{ old('email', $user->email) }}"><span class="lab">البريد الإلكتروني</span></label>
      <label class="field dissolve"><input name="phone" value="{{ old('phone', $user->phone) }}"><span class="lab">الموبايل</span></label>
    </div>

    <div class="form-row">
      <label class="field">
        <select name="department_id">
          <option value="">—</option>
          @foreach ($departments as $dept)
            <option value="{{ $dept->id }}" @selected(old('department_id', $user->department_id) == $dept->id)>{{ $dept->name_ar }}</option>
          @endforeach
        </select>
        <span class="lab">الشعبة</span>
      </label>
      <label class="field dissolve"><input name="year_level" value="{{ old('year_level', $user->year_level) }}" inputmode="numeric"><span class="lab">السنة الدراسية (للطلاب)</span></label>
    </div>

    <label class="field dissolve"><input name="job_title" value="{{ old('job_title', $user->job_title) }}"><span class="lab">المسمى الوظيفي (للدكاترة والمعيدين)</span></label>

    <label class="field dissolve">
      <input type="password" name="password" @unless($user->exists) required @endunless minlength="8" autocomplete="new-password">
      <span class="lab">{{ $user->exists ? 'كلمة مرور جديدة (اختياري)' : 'كلمة المرور' }}</span>
    </label>

    <button class="btn btn-primary" type="submit">{{ $user->exists ? 'حفظ التعديلات' : 'إنشاء الحساب' }}</button>
  </form>
</div>
@endsection
