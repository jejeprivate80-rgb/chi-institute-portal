@extends('layouts.base')
@section('title', $course->name_ar)

@section('content')
<div class="shell page">
  <div class="page-head">
    <div><h1>{{ $course->name_ar }}</h1><p>{{ $course->code }} · {{ $course->name_en }} · {{ $course->credits }} ساعات · السنة {{ $course->year_level }}</p></div>
    <div class="spacer"></div>
    <a class="btn btn-ghost" href="{{ route('doctor.courses') }}">@include('partials.icon', ['name' => 'arrow']) مقرراتي</a>
  </div>

  @include('partials.flash')

  <div class="grid g-2-1">
    <div class="grid">
      <div class="card reveal">
        <div class="rowline"><h2>طلاب المقرر</h2><div class="spacer"></div><span class="pill info">{{ $students->count() }} طالب</span></div>
        <p class="sub">تستطيع إضافة طالب من المعهد إلى مقرراتك فقط.</p>

        @if ($canManage)
        <form method="post" action="{{ route('doctor.course.students.add', $course) }}" class="rowline" style="margin-bottom:12px">
          @csrf
          <label class="field dissolve" style="flex:1">
            <input name="student" required>
            <span class="lab">رقم الطالب أو اسم المستخدم</span>
          </label>
          <button class="btn btn-primary btn-sm" type="submit">@include('partials.icon', ['name' => 'plus']) إضافة</button>
        </form>
        @endif

        <div class="table-wrap">
          <table class="tbl">
            <thead><tr><th>رقم الطالب</th><th>الاسم</th><th>المجموعة</th><th></th></tr></thead>
            <tbody>
            @forelse ($students as $student)
              <tr>
                <td class="mono">{{ $student->student_id }}</td>
                <td>{{ $student->name }}</td>
                <td class="mono">{{ $student->group_code }}</td>
                <td>
                  @if ($canManage)
                    <form method="post" action="{{ route('doctor.course.students.remove', [$course, $student]) }}" data-no-skeleton>
                      @csrf @method('delete')
                      <button class="btn btn-sm btn-danger" type="submit" data-confirm="إزالة {{ $student->name }} من المقرر؟">إزالة</button>
                    </form>
                  @endif
                </td>
              </tr>
            @empty
              <tr><td colspan="4"><div class="empty">لا يوجد طلاب في المقرر بعد.</div></td></tr>
            @endforelse
            </tbody>
          </table>
        </div>
      </div>

      <div class="card reveal">
        <div class="rowline"><h2>الشيتات</h2><div class="spacer"></div><span class="pill mute">{{ $sheets->count() }}</span></div>
        <p class="sub">ارفع الشيت بصيغة PDF ليظهر للطلاب مع إمكانية تسليم الحل.</p>

        @if ($canManage)
        <form method="post" action="{{ route('doctor.course.sheets.upload', $course) }}" enctype="multipart/form-data" class="form" style="margin-bottom:14px">
          @csrf
          <div class="form-row">
            <label class="field dissolve"><input name="title" placeholder="العنوان" required><span class="lab">عنوان الشيت</span></label>
            <label class="field dissolve"><input type="date" name="due_at"><span class="lab">آخر موعد (اختياري)</span></label>
          </div>
          <label class="field dissolve"><input name="description" placeholder="الوصف"><span class="lab">وصف قصير (اختياري)</span></label>
          <label class="file-drop">
            <input type="file" name="file" accept="application/pdf" required hidden>
            <b data-file-name data-empty="اختر ملف PDF">اختر ملف PDF</b>
            <span>بحد أقصى ١٥ ميجابايت</span>
          </label>
          <button class="btn btn-primary btn-sm" type="submit">@include('partials.icon', ['name' => 'upload']) رفع الشيت</button>
        </form>
        @endif

        <div class="table-wrap">
          <table class="tbl">
            <thead><tr><th>الشيت</th><th>الحلول</th><th>الملف</th><th></th></tr></thead>
            <tbody>
            @foreach ($sheets as $sheet)
              <tr>
                <td><b>{{ $sheet->title }}</b><div style="font-size:11px;color:var(--muted-2)">{{ $sheet->created_at->format('Y-m-d') }}</div></td>
                <td><span class="pill info">{{ $sheet->submissions_count }}</span></td>
                <td><a class="btn btn-sm btn-ghost" href="{{ asset($sheet->file_path) }}" target="_blank" rel="noopener">PDF</a></td>
                <td><a class="btn btn-sm btn-soft" href="{{ route('staff.sheet.submissions', $sheet) }}">الحلول</a></td>
              </tr>
            @endforeach
            @if ($sheets->isEmpty())
              <tr><td colspan="4"><div class="empty">لا توجد شيتات.</div></td></tr>
            @endif
            </tbody>
          </table>
        </div>
      </div>

      <div class="card reveal">
        <div class="rowline"><h2>المحاضرات والحضور</h2><div class="spacer"></div><span class="pill mute">{{ $sessions->count() }}</span></div>
        <form method="post" action="{{ route('doctor.course.sessions.create', $course) }}" class="rowline" style="margin:10px 0 14px">
          @csrf
          <label class="field"><input type="date" name="session_date" value="{{ now()->toDateString() }}" required><span class="lab">التاريخ</span></label>
          <label class="field" style="flex:1"><input name="title" placeholder="محاضرة"><span class="lab">العنوان</span></label>
          <button class="btn btn-primary btn-sm" type="submit">@include('partials.icon', ['name' => 'plus']) إنشاء محاضرة</button>
        </form>
        <div class="table-wrap">
          <table class="tbl">
            <thead><tr><th>التاريخ</th><th>العنوان</th><th>حاضر</th><th></th></tr></thead>
            <tbody>
            @foreach ($sessions as $session)
              <tr>
                <td class="num">{{ $session->session_date->format('Y-m-d') }}</td>
                <td>{{ $session->title }}</td>
                <td><span class="pill ok">{{ $session->present_count }}</span></td>
                <td><a class="btn btn-sm btn-soft" href="{{ route('staff.attendance.session', $session) }}">تسجيل الحضور</a></td>
              </tr>
            @endforeach
            @if ($sessions->isEmpty())
              <tr><td colspan="4"><div class="empty">لا توجد محاضرات.</div></td></tr>
            @endif
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="grid" style="align-content:start">
      <div class="card soft reveal">
        <h2>بيانات المقرر</h2>
        <div style="display:grid;gap:9px;margin-top:10px;font-size:13px">
          <div class="rowline"><span style="color:var(--muted)">القسم</span><div class="spacer"></div><b>{{ $course->department->name_ar }}</b></div>
          <div class="rowline"><span style="color:var(--muted)">المعيد</span><div class="spacer"></div><b>{{ $course->assistant->name ?? '—' }}</b></div>
          <div class="rowline"><span style="color:var(--muted)">الساعات</span><div class="spacer"></div><b class="num">{{ $course->credits }}</b></div>
        </div>
        @if ($course->prerequisites->isNotEmpty())
          <div class="divider"></div>
          <div style="font-size:12px;color:var(--muted)">المتطلبات السابقة</div>
          @foreach ($course->prerequisites as $p)<span class="pill warn" style="margin-top:6px">{{ $p->name_ar }}</span>@endforeach
        @endif
      </div>
    </div>
  </div>
</div>
@endsection
