@extends('layouts.base')
@section('title', 'الحضور والغياب')

@section('content')
@php $student = auth()->user(); @endphp
<div class="shell page">
  <div class="page-head no-print">
    <div><h1>الحضور والغياب</h1><p>سجل حضورك في كل مقرراتك.</p></div>
    <div class="spacer"></div>
    <button class="btn btn-primary" data-print>@include('partials.icon', ['name' => 'printer']) حفظ كـ PDF</button>
  </div>

  <div class="print-head">
    <div style="font-family:var(--ff-head);font-weight:800;font-size:18px">{{ config('chi.name_ar') }}</div>
    <div style="font-size:12px;color:#555">سجل الحضور والغياب · {{ $student->name }} · {{ $student->student_id }} · {{ config('chi.academic_year') }}</div>
  </div>

  <div class="grid g-4 no-print" style="margin-bottom:16px">
    <div class="card stat"><div class="label">إجمالي المحاضرات</div><div class="value num">{{ $total }}</div></div>
    <div class="card stat"><div class="label">حاضر</div><div class="value num" style="color:var(--ok)">{{ $present }}</div></div>
    <div class="card stat"><div class="label">غائب</div><div class="value num" style="color:var(--bad)">{{ $absent }}</div></div>
    <div class="card stat"><div class="label">متأخر</div><div class="value num" style="color:var(--warn)">{{ $late }}</div></div>
  </div>

  @forelse ($byCourse as $courseName => $rows)
    <div class="card reveal" style="margin-bottom:16px">
      <h2>{{ $courseName }}</h2>
      <p class="sub">{{ $rows->count() }} محاضرة · حضور {{ $rows->where('status','present')->count() }} · غياب {{ $rows->where('status','absent')->count() }}</p>
      <div class="table-wrap">
        <table class="tbl">
          <thead><tr><th>التاريخ</th><th>المحاضرة</th><th>الحالة</th><th>ملاحظات</th></tr></thead>
          <tbody>
          @foreach ($rows->sortByDesc(fn($r) => $r->session->session_date) as $r)
            <tr>
              <td class="num">{{ $r->session->session_date->format('Y-m-d') }}</td>
              <td>{{ $r->session->title ?: 'محاضرة' }}</td>
              <td>
                @if ($r->status === 'present') <span class="pill ok">حاضر</span>
                @elseif ($r->status === 'absent') <span class="pill bad">غائب</span>
                @elseif ($r->status === 'late') <span class="pill warn">متأخر</span>
                @else <span class="pill info">بعذر</span> @endif
              </td>
              <td>{{ $r->note ?: '—' }}</td>
            </tr>
          @endforeach
          </tbody>
        </table>
      </div>
    </div>
  @empty
    <div class="card"><div class="empty">@include('partials.icon', ['name' => 'calendar', 'size' => 34])<div>لا يوجد سجل حضور بعد.</div></div></div>
  @endforelse
</div>
@endsection
