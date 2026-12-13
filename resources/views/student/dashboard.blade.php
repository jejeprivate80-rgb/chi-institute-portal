@extends('layouts.base')
@section('title', 'الرئيسية')

@section('content')
@php $student = auth()->user(); @endphp
<div class="shell page">
  <div class="page-head">
    <div>
      <h1>أهلاً، {{ \Illuminate\Support\Str::before($student->name, ' ') }}</h1>
      <p>{{ $student->department->name_ar ?? '' }} · السنة {{ $student->year_level }} · رقم الطالب {{ $student->student_id }}</p>
    </div>
    <div class="spacer"></div>
    <a class="btn btn-primary" href="{{ route('student.courses') }}">@include('partials.icon', ['name' => 'plus']) تسجيل مقررات</a>
  </div>

  @include('partials.flash')

  <div class="grid g-4" style="margin-bottom:16px">
    <div class="card stat reveal">
      <span class="ico">@include('partials.icon', ['name' => 'layers'])</span>
      <div class="label">الساعات المسجّلة</div>
      <div class="value num">{{ $credits }}<span style="font-size:14px;color:var(--muted-2)"> / {{ $maxCredits }}</span></div>
      <div class="hint">الحد الأقصى {{ $maxCredits }} ساعة معتمدة</div>
    </div>
    <div class="card stat reveal">
      <span class="ico">@include('partials.icon', ['name' => 'chart'])</span>
      <div class="label">المعدل التراكمي</div>
      <div class="value num">{{ number_format($gpa, 2) }}</div>
      <div class="hint">من ٤.٠٠</div>
    </div>
    <div class="card stat reveal">
      <span class="ico">@include('partials.icon', ['name' => 'check'])</span>
      <div class="label">نسبة الحضور</div>
      <div class="value num">{{ $attendanceRate }}<span style="font-size:14px">%</span></div>
      <div class="hint">على كل المحاضرات المسجّلة</div>
    </div>
    <div class="card stat reveal">
      <span class="ico">@include('partials.icon', ['name' => 'doc'])</span>
      <div class="label">الساعات المكتسبة</div>
      <div class="value num">{{ $earned }}</div>
      <div class="hint">{{ $submittedCount }} حل تم تسليمه</div>
    </div>
  </div>

  <div class="grid g-2-1">
    <div class="card reveal">
      <div class="rowline" style="margin-bottom:12px">
        <h2>مقررات هذا الفصل</h2>
        <div class="spacer"></div>
        <a class="btn btn-sm btn-ghost" href="{{ route('student.courses') }}">إدارة التسجيل</a>
      </div>
      @if ($enrollments->isEmpty())
        <div class="empty">@include('partials.icon', ['name' => 'book', 'size' => 34])<div>لم تسجّل أي مقرر بعد.</div></div>
      @else
        <div class="table-wrap">
          <table class="tbl">
            <thead><tr><th>الكود</th><th>المقرر</th><th>الدكتور</th><th>الساعات</th><th></th></tr></thead>
            <tbody>
            @foreach ($enrollments as $e)
              <tr>
                <td class="mono">{{ $e->course->code }}</td>
                <td><b>{{ $e->course->name_ar }}</b><div style="font-size:11.5px;color:var(--muted-2)">{{ $e->course->name_en }}</div></td>
                <td>{{ $e->course->doctor->name ?? '—' }}</td>
                <td class="num">{{ $e->course->credits }}</td>
                <td><a class="btn btn-sm btn-soft" href="{{ route('student.course', $e->course) }}">فتح</a></td>
              </tr>
            @endforeach
            </tbody>
          </table>
        </div>
      @endif
    </div>

    <div class="card reveal">
      <h2>أحدث الشيتات</h2>
      <p class="sub">ملفات PDF من دكاترة مقرراتك.</p>
      @forelse ($sheets as $sheet)
        <div class="rowline" style="padding:10px 0;border-bottom:1px solid var(--line-2)">
          <div style="min-width:0">
            <div style="font-weight:700;font-size:13px">{{ \Illuminate\Support\Str::limit($sheet->title, 40) }}</div>
            <div style="font-size:11.5px;color:var(--muted-2)">{{ $sheet->course->code }} · {{ $sheet->created_at->diffForHumans() }}</div>
          </div>
          <div class="spacer"></div>
          <a class="btn btn-sm btn-ghost" href="{{ route('student.course', $sheet->course) }}">عرض</a>
        </div>
      @empty
        <div class="empty">@include('partials.icon', ['name' => 'doc', 'size' => 30])<div>لا توجد شيتات بعد.</div></div>
      @endforelse
    </div>
  </div>
</div>
@endsection
