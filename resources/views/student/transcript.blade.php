@extends('layouts.base')
@section('title', 'السجل الأكاديمي')

@section('content')
<div class="shell page">
  <div class="page-head no-print">
    <div><h1>السجل الأكاديمي</h1><p>النتائج والمعدل التراكمي (GPA).</p></div>
    <div class="spacer"></div>
    <button class="btn btn-primary" data-print>@include('partials.icon', ['name' => 'printer']) حفظ كـ PDF</button>
  </div>

  <div class="print-head">
    <div style="font-family:var(--ff-head);font-weight:800;font-size:18px">{{ config('chi.name_ar') }}</div>
    <div style="font-size:12px;color:#555">السجل الأكاديمي · {{ $student->name }} · {{ $student->student_id }} · {{ $student->department->name_ar ?? '' }}</div>
    <div style="font-size:12px;color:#555">السنة {{ $year }} · {{ $semesters[$semester] }}</div>
  </div>

  <form method="get" action="{{ route('student.transcript') }}" class="card picker no-print" id="result-picker">
    <label class="field">
      <select name="year" onchange="this.form.submit()">
        @for ($y = 1; $y <= $maxYear; $y++)
          <option value="{{ $y }}" @selected($y === $year)>السنة {{ $y }}</option>
        @endfor
      </select>
      <span class="lab">السنة الدراسية</span>
    </label>
    <label class="field">
      <select name="semester" onchange="this.form.submit()">
        @foreach ($semesters as $key => $label)
          <option value="{{ $key }}" @selected($key === $semester)>{{ $label }}</option>
        @endforeach
      </select>
      <span class="lab">الفصل الدراسي</span>
    </label>
    <noscript><button class="btn btn-primary" type="submit">عرض</button></noscript>
  </form>

  <div class="grid g-2 no-print" style="margin-bottom:16px">
    <div class="card stat">
      <div class="label">المعدل التراكمي · كل السنوات</div>
      <div class="value num">{{ number_format($transcript->gpa(), 2) }}<small> / 4.00</small></div>
      <div class="hint">{{ $transcript->earnedCredits() }} ساعة مكتسبة</div>
    </div>
    <div class="card stat">
      <div class="label">معدل السنة {{ $year }} · {{ $semesters[$semester] }}</div>
      <div class="value num">{{ $selectedGpa !== null ? number_format($selectedGpa, 2) : '—' }}@if ($selectedGpa !== null)<small> / 4.00</small>@endif</div>
      <div class="hint">
        @if ($selectedGpa !== null)
          {{ $selectedCredits }} ساعات مكتسبة في هذا الفصل
        @else
          لا توجد درجات مسجّلة في هذا الفصل بعد
        @endif
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-head">
      <h2>نتائج السنة {{ $year }} · {{ $semesters[$semester] }}</h2>
      <p class="sub">{{ $rows->count() }} مقرر</p>
    </div>
    @if ($rows->isEmpty())
      <div class="empty">@include('partials.icon', ['name' => 'chart', 'size' => 34])<div>لا توجد نتائج مسجّلة لهذه السنة وهذا الفصل.</div></div>
    @else
      <div class="table-wrap">
        <table class="tbl tbl-results">
          <thead><tr><th>الكود</th><th>المقرر</th><th>الساعات</th><th>الدرجة</th><th>التقدير</th><th>نقاط</th><th>الحالة</th></tr></thead>
          <tbody>
          @foreach ($rows as $e)
            <tr>
              <td class="mono r-code" data-label="الكود">{{ $e->course->code }}</td>
              <td class="r-name" data-label="المقرر">{{ $e->course->name_ar }}</td>
              <td class="num" data-label="الساعات">{{ $e->course->credits }}</td>
              <td class="num" data-label="الدرجة">{{ $e->final_score !== null ? number_format($e->final_score, 0) : '—' }}</td>
              <td data-label="التقدير"><b>{{ $e->grade ?: '—' }}</b></td>
              <td class="num" data-label="النقاط">{{ $e->grade_points !== null ? number_format($e->grade_points, 2) : '—' }}</td>
              <td data-label="الحالة">
                @if ($e->status === 'passed') <span class="pill ok">ناجح</span>
                @elseif ($e->status === 'failed') <span class="pill bad">راسب</span>
                @else <span class="pill info">{{ $e->statusLabel() }}</span> @endif
              </td>
            </tr>
          @endforeach
          </tbody>
        </table>
      </div>
    @endif
  </div>
</div>
@endsection
