@extends('layouts.base')
@section('title', 'لوحة الدكتور')

@section('content')
@php $me = auth()->user(); @endphp
<div class="shell page">
  <div class="page-head">
    <div><h1>أهلاً، {{ \Illuminate\Support\Str::before($me->name, ' ') }}</h1><p>{{ $me->job_title }} · {{ $me->department->name_ar ?? '' }}</p></div>
    <div class="spacer"></div>
    <a class="btn btn-primary" href="{{ route('doctor.courses') }}">@include('partials.icon', ['name' => 'book']) مقرراتي</a>
  </div>
  @include('partials.flash')

  <div class="grid g-4" style="margin-bottom:16px">
    <div class="card stat"><div class="label">مقرراتي</div><div class="value num">{{ $courses->count() }}</div></div>
    <div class="card stat"><div class="label">الطلاب</div><div class="value num">{{ $students }}</div></div>
    <div class="card stat"><div class="label">الشيتات</div><div class="value num">{{ $sheets }}</div></div>
    <div class="card stat"><div class="label">حلول تنتظر التصحيح</div><div class="value num">{{ $submissions }}</div></div>
  </div>

  <div class="grid g-3">
    @foreach ($courses as $course)
      <div class="card course reveal">
        <div class="rowline"><span class="code">{{ $course->code }}</span><div class="spacer"></div><span class="pill mute">السنة {{ $course->year_level }}</span></div>
        <h3>{{ $course->name_ar }}</h3>
        <div style="font-size:12px;color:var(--muted-2)">{{ $course->name_en }}</div>
        <div class="meta">
          <span class="pill info">{{ $course->students_count }} طالب</span>
          <span class="pill mute">{{ $course->credits }} ساعات</span>
        </div>
        <a class="btn btn-sm btn-primary" href="{{ route('doctor.course', $course) }}">إدارة المقرر</a>
      </div>
    @endforeach
  </div>
</div>
@endsection
