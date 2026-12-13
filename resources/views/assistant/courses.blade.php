@extends('layouts.base')
@section('title', 'مقرراتي')
@section('content')
<div class="shell page">
  <div class="page-head"><div><h1>مقرراتي</h1><p>كل معيد مسؤول عن مقرراته فقط.</p></div></div>
  @include('partials.flash')
  <div class="grid g-3">
    @foreach ($courses as $course)
      <div class="card course reveal">
        <div class="rowline"><span class="code">{{ $course->code }}</span><div class="spacer"></div><span class="pill mute">{{ $course->department->name_ar }}</span></div>
        <h3>{{ $course->name_ar }}</h3>
        <a class="btn btn-sm btn-primary" href="{{ route('assistant.course', $course) }}">فتح</a>
      </div>
    @endforeach
  </div>
</div>
@endsection
