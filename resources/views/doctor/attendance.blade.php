@extends('layouts.base')
@section('title', 'تسجيل الحضور')

@section('content')
<div class="shell page" style="max-width:900px">
  <div class="page-head">
    <div><h1>حضور {{ $session->session_date->format('Y-m-d') }}</h1><p>{{ $session->course->name_ar }} · {{ $records->count() }} طالب</p></div>
    <div class="spacer"></div>
    <a class="btn btn-ghost" href="{{ route('staff.attendance.session', $session) }}">@include('partials.icon', ['name' => 'arrow']) تحديث</a>
  </div>
  @include('partials.flash')

  <form method="post" action="{{ route('staff.attendance.save', $session) }}" class="card">
    @csrf
    <div class="table-wrap">
      <table class="tbl">
        <thead><tr><th>رقم الطالب</th><th>الاسم</th><th>الحالة</th></tr></thead>
        <tbody>
        @foreach ($records as $rec)
          <tr>
            <td class="mono">{{ $rec->student->student_id }}</td>
            <td>{{ $rec->student->name }}</td>
            <td>
              <select name="status[{{ $rec->id }}]" class="mono" style="padding:7px 10px;border-radius:10px;border:1px solid var(--line);background:rgba(255,255,255,.8)">
                @foreach (['present' => 'حاضر', 'absent' => 'غائب', 'late' => 'متأخر', 'excused' => 'بعذر'] as $val => $label)
                  <option value="{{ $val }}" @selected($rec->status === $val)>{{ $label }}</option>
                @endforeach
              </select>
            </td>
          </tr>
        @endforeach
        </tbody>
      </table>
    </div>
    <div class="rowline" style="margin-top:14px">
      <button class="btn btn-primary" type="submit">@include('partials.icon', ['name' => 'check']) حفظ الحضور</button>
      <div class="spacer"></div>
      <span style="font-size:12px;color:var(--muted-2)">يظهر للطالب مباشرة بعد الحفظ.</span>
    </div>
  </form>
</div>
@endsection
