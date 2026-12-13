@extends('layouts.base')
@section('title', $course->name_ar)

@section('content')
<div class="shell page">
  <div class="page-head">
    <div>
      <h1>{{ $course->name_ar }}</h1>
      <p>{{ $course->code }} · {{ $course->name_en }} · {{ $course->credits }} ساعات · {{ $course->department->name_ar ?? '' }}</p>
    </div>
    <div class="spacer"></div>
    <a class="btn btn-ghost" href="{{ route('student.courses') }}">@include('partials.icon', ['name' => 'arrow']) كل المقررات</a>
  </div>

  @include('partials.flash')

  @unless ($enrolled)
    <div class="alert info" style="margin-bottom:16px">@include('partials.icon', ['name' => 'bell']) <div>أنت غير مسجّل في هذا المقرر. سجّله أولًا لتتمكن من تسليم الحلول.</div></div>
  @endunless

  <div class="grid g-2-1">
    <div class="grid">
      <div class="card reveal">
        <h2>الشيتات والمحاضرات</h2>
        <p class="sub">نزّل الشيت بصيغة PDF، ثم ارفع حلك.</p>
        @forelse ($sheets as $sheet)
          @php $sub = $sheet->submissions->first(); @endphp
          <div style="padding:14px 0;border-bottom:1px solid var(--line-2)">
            <div class="rowline">
              <div style="min-width:0">
                <div style="font-weight:700">{{ $sheet->title }}</div>
                <div style="font-size:11.5px;color:var(--muted-2)">
                  {{ $sheet->created_at->format('Y-m-d') }} · درجة {{ $sheet->max_score }}
                  @if ($sheet->due_at) · آخر موعد {{ $sheet->due_at->format('Y-m-d') }} @endif
                </div>
              </div>
              <div class="spacer"></div>
              <a class="btn btn-sm btn-ghost" href="{{ asset($sheet->file_path) }}" target="_blank" rel="noopener">@include('partials.icon', ['name' => 'download']) تحميل الشيت</a>
            </div>
            @if ($sheet->description)<p style="font-size:12.5px;color:var(--muted);margin-top:6px">{{ $sheet->description }}</p>@endif

            @if ($sub)
              <div class="alert ok" style="margin-top:10px">
                @include('partials.icon', ['name' => 'check'])
                <div>
                  تم تسليم حلّك ({{ $sub->file_name }}) في {{ $sub->submitted_at?->format('Y-m-d H:i') }}.
                  @if ($sub->score !== null) الدرجة: <b class="num">{{ $sub->score }}</b> / {{ $sheet->max_score }} @endif
                  @if ($sub->feedback) — {{ $sub->feedback }} @endif
                </div>
              </div>
            @endif

            <form method="post" action="{{ route('student.sheet.submit', $sheet) }}" enctype="multipart/form-data" class="rowline" style="margin-top:10px">
              @csrf
              <label class="file-drop" style="flex:1;min-width:220px">
                <input type="file" name="file" accept="application/pdf" required hidden>
                <b data-file-name data-empty="لم يتم اختيار ملف">{{ $sub ? 'استبدال الحل' : 'اختر ملف الحل (PDF)' }}</b>
                <span>اضغط للاختيار أو أفلت الملف هنا · بحد أقصى ١٠ ميجابايت</span>
              </label>
              <button class="btn btn-primary btn-sm" type="submit" @disabled(! $enrolled)>رفع الحل</button>
            </form>
          </div>
        @empty
          <div class="empty">@include('partials.icon', ['name' => 'doc', 'size' => 30])<div>لا توجد شيتات مرفوعة بعد.</div></div>
        @endforelse
      </div>

      <div class="card reveal">
        <div class="rowline"><h2>حضور المقرر</h2><div class="spacer"></div>
          <button class="btn btn-sm btn-ghost" data-print>@include('partials.icon', ['name' => 'printer']) حفظ PDF</button>
        </div>
        <p class="sub">سجل حضورك في محاضرات هذا المقرر.</p>
        <div class="table-wrap">
          <table class="tbl">
            <thead><tr><th>التاريخ</th><th>المحاضرة</th><th>الحالة</th></tr></thead>
            <tbody>
            @forelse ($sessions as $session)
              @php $rec = $records[$session->id] ?? null; @endphp
              <tr>
                <td class="num">{{ $session->session_date->format('Y-m-d') }}</td>
                <td>{{ $session->title ?: 'محاضرة' }}</td>
                <td>
                  @if (! $rec) <span class="pill mute">—</span>
                  @elseif ($rec->status === 'present') <span class="pill ok">حاضر</span>
                  @elseif ($rec->status === 'absent') <span class="pill bad">غائب</span>
                  @elseif ($rec->status === 'late') <span class="pill warn">متأخر</span>
                  @else <span class="pill info">بعذر</span> @endif
                </td>
              </tr>
            @empty
              <tr><td colspan="3"><div class="empty">لا توجد محاضرات مسجّلة.</div></td></tr>
            @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="grid" style="align-content:start">
      <div class="card soft reveal">
        <h2>بيانات المقرر</h2>
        <div style="display:grid;gap:9px;margin-top:10px;font-size:13px">
          <div class="rowline"><span style="color:var(--muted)">الدكتور</span><div class="spacer"></div><b>{{ $course->doctor->name ?? '—' }}</b></div>
          <div class="rowline"><span style="color:var(--muted)">المعيد</span><div class="spacer"></div><b>{{ $course->assistant->name ?? '—' }}</b></div>
          <div class="rowline"><span style="color:var(--muted)">الساعات</span><div class="spacer"></div><b class="num">{{ $course->credits }}</b></div>
          <div class="rowline"><span style="color:var(--muted)">السنة</span><div class="spacer"></div><b>{{ $course->year_level }}</b></div>
        </div>
        @if ($course->prerequisites->isNotEmpty())
          <div class="divider"></div>
          <div style="font-size:12px;color:var(--muted)">المتطلبات السابقة</div>
          @foreach ($course->prerequisites as $p)
            <span class="pill warn" style="margin-top:6px">{{ $p->name_ar }}</span>
          @endforeach
        @endif
      </div>
    </div>
  </div>
</div>
@endsection
