@extends('layouts.base')
@section('title', 'رابط غير صالح')
@section('content')
<div class="shell page">
  <div class="card" style="max-width:560px;margin:60px auto;text-align:center">
    <h2>الرابط غير صالح</h2>
    <p class="sub">انتهت صلاحية رابط تعيين كلمة المرور أو أنه مستخدم بالفعل. اطلب من شؤون الطلاب رابطًا جديدًا.</p>
    <a class="btn btn-primary" href="{{ route('login') }}">العودة لتسجيل الدخول</a>
  </div>
</div>
@endsection
