@extends('layouts.base')
@section('title', 'لوحة الإدارة')
@section('content')
<div class="shell page">
  <div class="page-head">
    <div><h1>لوحة الإدارة</h1><p>الحسابات، طلبات الترشيح، والمقررات.</p></div>
    <div class="spacer"></div>
    <a class="btn btn-primary" href="{{ route('admin.users.create') }}">@include('partials.icon', ['name' => 'plus']) إضافة حساب</a>
  </div>
  @include('partials.flash')

  <div class="grid g-4" style="margin-bottom:16px">
    <div class="card stat reveal"><span class="ico">@include('partials.icon', ['name' => 'users'])</span><div class="label">الطلاب</div><div class="value num">{{ number_format($students) }}</div><div class="hint">حساب طالب</div></div>
    <div class="card stat reveal"><span class="ico">@include('partials.icon', ['name' => 'user'])</span><div class="label">الدكاترة</div><div class="value num">{{ $doctors }}</div><div class="hint">{{ $assistants }} معيد</div></div>
    <div class="card stat reveal"><span class="ico">@include('partials.icon', ['name' => 'book'])</span><div class="label">المقررات الدراسية</div><div class="value num">{{ $courses }}</div><div class="hint">مقرر في ثلاث شعب</div></div>
    <div class="card stat reveal"><span class="ico">@include('partials.icon', ['name' => 'shield'])</span><div class="label">طلبات تنتظر الاعتماد</div><div class="value num">{{ $pending }}</div><div class="hint">بطاقات ترشيح</div></div>
  </div>

  <div class="grid g-2-1">
    <div class="card reveal">
      <div class="rowline"><h2>أحدث طلبات الترشيح</h2><div class="spacer"></div><a class="btn btn-sm btn-ghost" href="{{ route('admin.applications') }}">كل الطلبات</a></div>
      <div class="table-wrap">
        <table class="tbl"><thead><tr><th>الاسم</th><th>البطاقة</th><th>الشعبة</th><th>الحالة</th></tr></thead><tbody>
        @forelse ($recent as $app)
          <tr><td>{{ $app->full_name }}</td><td class="mono">{{ $app->nomination_card }}</td><td>{{ $app->department->name_ar ?? '—' }}</td><td><span class="pill warn">قيد المراجعة</span></td></tr>
        @empty
          <tr><td colspan="4"><div class="empty">لا توجد طلبات جديدة.</div></td></tr>
        @endforelse
        </tbody></table>
      </div>
    </div>
    <div class="card reveal">
      <h2>الشعب</h2>
      <p class="sub">كل شعبة وعدد مقرراتها.</p>
      @foreach ($departments as $dept)
        <div class="rowline" style="padding:9px 0;border-bottom:1px solid var(--line-2)">
          <b style="font-size:13px">{{ $dept->name_ar }}</b>
          <div class="spacer"></div>
          <span class="pill mute">{{ $dept->years }} سنوات</span>
          <span class="pill info">{{ $dept->courses_count }} مقرر</span>
        </div>
      @endforeach
      <div class="divider"></div>
      <div style="font-size:12px;color:var(--muted-2)">{{ $sheets }} شيت · {{ $sessions }} محاضرة مسجّلة</div>
    </div>
  </div>
</div>
@endsection
