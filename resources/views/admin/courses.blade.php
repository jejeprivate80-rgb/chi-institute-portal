@extends('layouts.base')
@section('title', 'المقررات')
@section('content')
<div class="shell page">
  <div class="page-head">
    <div><h1>المقررات</h1><p>خمسة مقررات لكل سنة دراسية، والسنة الخامسة هندسة مشروع تخرج فقط.</p></div>
    <div class="spacer"></div>
    <div class="chip-tabs">
      <a href="{{ route('admin.courses') }}" class="{{ ! $selected ? 'on' : '' }}">الكل</a>
      @foreach ($departments as $dept)
        <a href="{{ route('admin.courses', ['department' => $dept->code]) }}" class="{{ $selected === $dept->code ? 'on' : '' }}">{{ $dept->name_ar }}</a>
      @endforeach
    </div>
  </div>
  @include('partials.flash')

  <div class="card">
    <div class="table-wrap">
      <table class="tbl">
        <thead><tr><th>الكود</th><th>المقرر</th><th>السنة</th><th>الساعات</th><th>الدكتور</th><th>المعيد</th></tr></thead>
        <tbody>
        @foreach ($courses as $course)
          <tr>
            <td class="mono">{{ $course->code }}</td>
            <td>{{ $course->name_ar }}<div style="font-size:11px;color:var(--muted-2)">{{ $course->department->name_ar }}@if($course->is_project) · مشروع تخرج @endif</div></td>
            <td class="num">{{ $course->year_level }}</td>
            <td class="num">{{ $course->credits }}</td>
            <td>
              <form method="post" action="{{ route('admin.courses.assign', $course) }}" class="rowline">
                @csrf
                <select name="doctor_id" style="padding:6px 8px;border-radius:9px;border:1px solid var(--line);background:rgba(255,255,255,.8);font-size:12px">
                  <option value="">—</option>
                  @foreach ($doctors->where('role', 'doctor') as $d)
                    <option value="{{ $d->id }}" @selected($course->doctor_id === $d->id)>{{ $d->name }}</option>
                  @endforeach
                </select>
                <select name="assistant_id" style="padding:6px 8px;border-radius:9px;border:1px solid var(--line);background:rgba(255,255,255,.8);font-size:12px">
                  <option value="">—</option>
                  @foreach ($doctors->where('role', 'assistant') as $a)
                    <option value="{{ $a->id }}" @selected($course->assistant_id === $a->id)>{{ $a->name }}</option>
                  @endforeach
                </select>
                <button class="btn btn-sm btn-ghost" type="submit">حفظ</button>
              </form>
            </td>
            <td>{{ $course->assistant->name ?? '—' }}</td>
          </tr>
        @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
