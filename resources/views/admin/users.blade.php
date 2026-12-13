@extends('layouts.base')
@section('title', 'الحسابات')
@section('content')
<div class="shell page">
  <div class="page-head">
    <div><h1>الحسابات</h1><p>إدارة الطلاب والدكاترة والمعيدين والمسؤولين.</p></div>
    <div class="spacer"></div>
    <a class="btn btn-primary" href="{{ route('admin.users.create') }}">@include('partials.icon', ['name' => 'plus']) إضافة حساب</a>
  </div>
  @include('partials.flash')

  <div class="card users-filter" style="margin-bottom:16px">
    <div class="rowline">
      <div class="chip-tabs">
        @foreach (['student' => 'الطلاب', 'doctor' => 'الدكاترة', 'assistant' => 'المعيدون', 'admin' => 'المسؤولون', 'all' => 'الكل'] as $key => $label)
          <a href="{{ route('admin.users', ['role' => $key, 'q' => $search]) }}" class="{{ $role === $key ? 'on' : '' }}">{{ $label }} @if(isset($counts[$key])) ({{ $counts[$key] }}) @endif</a>
        @endforeach
      </div>
      <div class="spacer"></div>
      <form method="get" action="{{ route('admin.users') }}" class="rowline">
        <input type="hidden" name="role" value="{{ $role }}">
        <label class="field dissolve" style="width:260px"><input name="q" value="{{ $search }}" placeholder="بحث"><span class="lab">بحث بالاسم أو الرقم</span></label>
        <button class="btn btn-sm btn-ghost" type="submit">بحث</button>
      </form>
    </div>
  </div>

  <div class="card">
    <div class="table-wrap">
      <table class="tbl tbl-users">
        <thead><tr><th>الاسم</th><th>اسم المستخدم</th><th>رقم الطالب</th><th>الشعبة</th><th>الحالة</th><th></th></tr></thead>
        <tbody>
        @forelse ($users as $user)
          <tr>
            <td class="u-name"><b>{{ $user->name }}</b><div style="font-size:11px;color:var(--muted-2)">{{ $user->roleLabel() }} @if($user->job_title) · {{ $user->job_title }} @endif</div></td>
            <td class="mono" data-label="اسم المستخدم">{{ $user->username }}</td>
            <td class="mono" data-label="رقم الطالب">{{ $user->student_id ?: '—' }}</td>
            <td data-label="الشعبة">{{ $user->department->name_ar ?? '—' }}</td>
            <td data-label="الحالة">@if($user->is_active)<span class="pill ok">نشط</span>@else<span class="pill bad">موقوف</span>@endif</td>
            <td class="u-actions">
              <div class="rowline">
                <a class="btn btn-sm btn-ghost" href="{{ route('admin.users.edit', $user) }}">تعديل</a>
                <form method="post" action="{{ route('admin.users.toggle', $user) }}">@csrf
                  <button class="btn btn-sm btn-{{ $user->is_active ? 'danger' : 'soft' }}" type="submit">{{ $user->is_active ? 'إيقاف' : 'تنشيط' }}</button>
                </form>
                <form method="post" action="{{ route('admin.users.reset', $user) }}">@csrf
                  <button class="btn btn-sm btn-ghost" type="submit">رابط كلمة مرور</button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="6"><div class="empty">لا توجد حسابات.</div></td></tr>
        @endforelse
        </tbody>
      </table>
    </div>
    <div style="margin-top:14px">{{ $users->links() }}</div>
  </div>
</div>
@endsection
