@extends('layouts.base')
@section('title', 'لوحة المعيد')

@section('content')
@php $me = auth()->user(); @endphp
<div class="shell page">
  <div class="page-head"><div><h1>أهلاً، {{ \Illuminate\Support\Str::before($me->name, ' ') }}</h1><p>معيد · {{ $me->department->name_ar ?? '' }}</p></div></div>
  @include('partials.flash')
  <div class="grid g-3">
    @foreach ($courses as $course)
      <div class="card course reveal">
        <div class="rowline"><span class="code">{{ $course->code }}</span><div class="spacer"></div><span class="pill mute">السنة {{ $course->year_level }}</span></div>
        <h3>{{ $course->name_ar }}</h3>
        <div class="meta"><span class="pill info">{{ $course->students_count }} طالب</span></div>
        <a class="btn btn-sm btn-primary" href="{{ route('assistant.course', $course) }}">فتح</a>
      </div>
    @endforeach
    @if ($courses->isEmpty())
      <div class="card"><div class="empty">لا توجد مقررات مسندة إليك.</div></div>
    @endif
  </div>
</div>
@endsection
