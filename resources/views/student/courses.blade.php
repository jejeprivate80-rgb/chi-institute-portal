@extends('layouts.base')
@section('title', 'المقررات والتسجيل')

@section('content')
<div class="shell page">
  <div class="page-head">
    <div><h1>المقررات والتسجيل</h1><p>الحد الأقصى {{ $maxCredits }} ساعة معتمدة · المتطلبات السابقة تمنع التسجيل تلقائيًا.</p></div>
    <div class="spacer"></div>
    <div class="card soft" style="padding:10px 16px;border-radius:var(--r-pill)">
      <span style="font-size:12.5px;font-weight:700">الساعات الحالية: <span class="num">{{ $credits }}</span> / {{ $maxCredits }}</span>
    </div>
  </div>

  <form method="get" action="{{ route('student.courses') }}" class="card picker no-print" style="margin-bottom:16px">
    <label class="field">
      <select name="semester" onchange="this.form.submit()">
        <option value="first" @selected($semester === 'first')>الفصل الأول</option>
        <option value="second" @selected($semester === 'second')>الفصل الثاني</option>
      </select>
      <span class="lab">الفصل الدراسي</span>
    </label>
    <noscript><button class="btn btn-primary" type="submit">عرض</button></noscript>
  </form>

  @include('partials.flash')

  <div class="grid g-2" style="margin-bottom:16px">
    @foreach ($rows as $row)
      @php $c = $row['course']; @endphp
      <div class="card course reveal">
        <div class="rowline">
          <span class="code">{{ $c->code }}</span>
          <div class="spacer"></div>
          @if ($row['registered'])
            <span class="pill ok">مسجّل</span>
          @elseif ($row['blocked'])
            <span class="pill bad">مغلق</span>
          @else
            <span class="pill info">متاح</span>
          @endif
        </div>
        <h3>{{ $c->name_ar }}</h3>
        <div style="font-size:12px;color:var(--muted-2)">{{ $c->name_en }}</div>
        <div class="meta">
          <span class="pill mute">{{ $c->credits }} ساعات</span>
          <span class="pill mute">{{ $c->doctor->name ?? 'بدون دكتور' }}</span>
          @foreach ($c->prerequisites as $p)
            <span class="pill warn">متطلب: {{ $p->name_ar }}</span>
          @endforeach
        </div>
        @if ($row['blocked'] && ! $row['registered'])
          <div class="alert err" style="margin-top:10px">@include('partials.icon', ['name' => 'bell']) <div>{{ $row['blocked'] }}</div></div>
        @endif
        <div class="rowline" style="margin-top:10px">
          @if ($row['registered'])
            <form method="post" action="{{ route('student.drop', $c) }}" data-no-skeleton>
              @csrf @method('delete')
              <input type="hidden" name="semester" value="{{ $semester }}">
              <button class="btn btn-sm btn-danger" type="submit" data-confirm="إلغاء تسجيل {{ $c->name_ar }}؟">إلغاء التسجيل</button>
            </form>
            <a class="btn btn-sm btn-ghost" href="{{ route('student.course', $c) }}">فتح المقرر</a>
          @else
            <form method="post" action="{{ route('student.register', $c) }}">
              @csrf
              <input type="hidden" name="semester" value="{{ $semester }}">
              <button class="btn btn-sm btn-primary" type="submit" @disabled($row['blocked'] !== null)>تسجيل المقرر</button>
            </form>
          @endif
        </div>
      </div>
    @endforeach
  </div>

  <div class="card reveal">
    <h2>مقرراتي المسجّلة · {{ $semester === 'first' ? 'الفصل الأول' : 'الفصل الثاني' }}</h2>
    <p class="sub">تظهر هنا كل المقررات التي أضافك إليها الدكتور أو سجّلتها بنفسك.</p>
    <div class="table-wrap">
      <table class="tbl">
        <thead><tr><th>الكود</th><th>المقرر</th><th>الدكتور</th><th>الساعات</th><th>الحالة</th></tr></thead>
        <tbody>
        @forelse ($enrollments as $e)
          <tr>
            <td class="mono">{{ $e->course->code }}</td>
            <td>{{ $e->course->name_ar }}</td>
            <td>{{ $e->course->doctor->name ?? '—' }}</td>
            <td class="num">{{ $e->course->credits }}</td>
            <td><span class="pill ok">{{ $e->statusLabel() }}</span></td>
          </tr>
        @empty
          <tr><td colspan="5"><div class="empty">لا توجد مقررات مسجّلة.</div></td></tr>
        @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
