@extends('layouts.base')
@section('title', 'الجدول الدراسي')

@section('content')
<div class="shell page">
  <div class="page-head">
    <div><h1>الجدول الدراسي</h1><p>{{ $scheduled }} من {{ $total }} مقرر له موعد · القاعات والفترات قابلة للتعديل من قاعدة البيانات.</p></div>
    <div class="spacer"></div>
    <form method="post" action="{{ route('admin.timetable.generate') }}" data-confirm="سيُعاد توليد الجدول بالكامل. متابعة؟">
      @csrf
      <button class="btn btn-primary" type="submit">@include('partials.icon', ['name' => 'spark']) توليد الجدول تلقائيًا</button>
    </form>
  </div>

  @include('partials.flash')

  @foreach ($courses as $dept => $list)
    <div class="card" style="margin-bottom:16px">
      <h2>{{ $dept }}</h2>
      <p class="sub">{{ $list->count() }} مقرر</p>
      <div class="tt-admin">
        @foreach ($list as $course)
          @php $row = $course->schedules->firstWhere('kind', 'lecture'); @endphp
          <form method="post" action="{{ route('admin.timetable.save', $course) }}" class="tt-row">
            @csrf
            <div class="tt-name">
              <b>{{ $course->name_ar }}</b>
              <span class="mono">{{ $course->code }} · السنة {{ $course->year_level }}</span>
            </div>
            <label class="tt-field"><span>اليوم</span>
              <select name="day">
                @foreach ($days as $num => $label)
                  <option value="{{ $num }}" @selected(($row->day ?? 1) == $num)>{{ $label }}</option>
                @endforeach
              </select>
            </label>
            <label class="tt-field"><span>الوقت</span>
              <select name="time_slot_id">
                @foreach ($slots as $slot)
                  <option value="{{ $slot->id }}" @selected(($row->time_slot_id ?? 0) == $slot->id)>{{ "\u{2066}".$slot->label."\u{2069}" }}</option>
                @endforeach
              </select>
            </label>
            <label class="tt-field"><span>القاعة</span>
              <select name="room_id">
                @foreach ($rooms as $room)
                  <option value="{{ $room->id }}" @selected(($row->room_id ?? 0) == $room->id)>{{ $room->name }}</option>
                @endforeach
              </select>
            </label>
            <label class="tt-field"><span>الدكتور</span>
              <select name="doctor_id">
                <option value="">—</option>
                @foreach ($doctors as $doctor)
                  <option value="{{ $doctor->id }}" @selected(($row->doctor_id ?? $course->doctor_id) == $doctor->id)>{{ $doctor->name }}</option>
                @endforeach
              </select>
            </label>
            <div class="tt-actions">
              <button class="btn btn-sm btn-primary" type="submit">{{ $row ? 'تحديث' : 'حفظ' }}</button>
            </div>
          </form>
          @if ($row)
            <form method="post" action="{{ route('admin.timetable.clear', $course) }}" class="tt-clear" data-confirm="حذف موعد {{ $course->name_ar }}؟">
              @csrf @method('delete')
              <span class="pill ok">{{ \App\Models\CourseSchedule::dayName((int) $row->day) }} · {{ "\u{2066}".($row->slot->label ?? "")."\u{2069}" }} · {{ $row->room->name ?? '' }}</span>
              <button class="btn btn-sm btn-ghost" type="submit">حذف الموعد</button>
            </form>
          @endif
        @endforeach
      </div>
    </div>
  @endforeach
</div>
@endsection
