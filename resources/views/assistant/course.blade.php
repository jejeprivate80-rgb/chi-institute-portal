@extends('layouts.base')
@section('title', $course->name_ar)
@section('content')
<div class="shell page">
  <div class="page-head">
    <div><h1>{{ $course->name_ar }}</h1><p>{{ $course->code }} · الدكتور {{ $course->doctor->name ?? '—' }}</p></div>
    <div class="spacer"></div>
    <a class="btn btn-ghost" href="{{ route('assistant.courses') }}">@include('partials.icon', ['name' => 'arrow']) مقرراتي</a>
  </div>
  @include('partials.flash')
  <div class="grid g-2">
    <div class="card">
      <h2>الطلاب</h2>
      <p class="sub">{{ $students->count() }} طالب</p>
      <div class="table-wrap">
        <table class="tbl"><thead><tr><th>رقم الطالب</th><th>الاسم</th></tr></thead><tbody>
        @foreach ($students as $s)<tr><td class="mono">{{ $s->student_id }}</td><td>{{ $s->name }}</td></tr>@endforeach
        @if ($students->isEmpty())<tr><td colspan="2"><div class="empty">لا يوجد طلاب.</div></td></tr>@endif
        </tbody></table>
      </div>
    </div>
    <div class="card">
      <h2>المحاضرات والحضور</h2>
      <form method="post" action="{{ route('assistant.course.sessions.create', $course) }}" class="rowline" style="margin:10px 0 14px">
        @csrf
        <label class="field"><input type="date" name="session_date" value="{{ now()->toDateString() }}" required><span class="lab">التاريخ</span></label>
        <button class="btn btn-primary btn-sm" type="submit">@include('partials.icon', ['name' => 'plus']) إنشاء محاضرة</button>
      </form>
      <div class="table-wrap">
        <table class="tbl"><thead><tr><th>التاريخ</th><th></th></tr></thead><tbody>
        @foreach ($sessions as $session)
          <tr><td class="num">{{ $session->session_date->format('Y-m-d') }}</td>
          <td><a class="btn btn-sm btn-soft" href="{{ route('staff.attendance.session', $session) }}">تسجيل الحضور</a></td></tr>
        @endforeach
        @if ($sessions->isEmpty())<tr><td colspan="2"><div class="empty">لا توجد محاضرات.</div></td></tr>@endif
        </tbody></table>
      </div>
    </div>
  </div>
  <div class="card" style="margin-top:16px">
    <h2>الشيتات</h2>
    <div class="table-wrap">
      <table class="tbl"><thead><tr><th>الشيت</th><th>الحلول</th><th></th></tr></thead><tbody>
      @foreach ($sheets as $sheet)
        <tr><td>{{ $sheet->title }}</td><td><span class="pill info">{{ $sheet->submissions_count }}</span></td>
        <td><a class="btn btn-sm btn-soft" href="{{ route('staff.sheet.submissions', $sheet) }}">الحلول</a></td></tr>
      @endforeach
      @if ($sheets->isEmpty())<tr><td colspan="3"><div class="empty">لا توجد شيتات.</div></td></tr>@endif
      </tbody></table>
    </div>
  </div>
</div>
@endsection
