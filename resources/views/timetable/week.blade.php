@extends('layouts.base')
@section('title', $title)

@section('content')
<div class="shell page">
  <div class="page-head">
    <div><h1>{{ $title }}</h1><p>{{ $subtitle }}</p></div>
  </div>

  @if ($entries->isEmpty())
    <div class="card">
      <div class="empty">@include('partials.icon', ['name' => 'calendar', 'size' => 34])<div>لا توجد محاضرات في جدولك بعد.</div></div>
    </div>
  @else
    @foreach ($entries as $day => $rows)
      <div class="card day-card">
        <div class="day-head">
          <h2>{{ \App\Models\CourseSchedule::dayName((int) $day) }}</h2>
          <span class="pill mute">{{ $rows->count() }} محاضرة</span>
        </div>
        <div class="day-list">
          @foreach ($rows as $row)
            <div class="tt-item">
              <div class="tt-time num">{{ "\u{2066}".($row->slot->label ?? "—")."\u{2069}" }}</div>
              <div class="tt-body">
                <b>{{ $row->course->name_ar }}</b>
                <span class="tt-meta">
                  <span class="mono">{{ $row->course->code }}</span>
                  <span>·</span>
                  <span>{{ $row->room->name ?? '—' }}</span>
                  @if ($showDoctor && $row->doctor)
                    <span>·</span><span>{{ $row->doctor->name }}</span>
                  @endif
                </span>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    @endforeach
  @endif
</div>
@endsection
