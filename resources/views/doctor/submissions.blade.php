@extends('layouts.base')
@section('title', 'حلول الطلاب')

@section('content')
<div class="shell page" style="max-width:1000px">
  <div class="page-head">
    <div><h1>حلول: {{ $sheet->title }}</h1><p>{{ $sheet->course->name_ar }} · درجة الشيت {{ $sheet->max_score }}</p></div>
    <div class="spacer"></div>
    <a class="btn btn-ghost" href="{{ route('doctor.course', $sheet->course) }}">@include('partials.icon', ['name' => 'arrow']) رجوع</a>
  </div>
  @include('partials.flash')

  <div class="card">
    @forelse ($submissions as $sub)
      <div style="padding:14px 0;border-bottom:1px solid var(--line-2)">
        <div class="rowline">
          <div>
            <b>{{ $sub->student->name }}</b>
            <div style="font-size:11.5px;color:var(--muted-2)">{{ $sub->student->student_id }} · {{ $sub->submitted_at?->format('Y-m-d H:i') }}</div>
          </div>
          <div class="spacer"></div>
          <a class="btn btn-sm btn-ghost" href="{{ asset($sub->file_path) }}" target="_blank" rel="noopener">@include('partials.icon', ['name' => 'download']) الحل</a>
          @if ($sub->score !== null) <span class="pill ok">{{ $sub->score }} / {{ $sheet->max_score }}</span> @else <span class="pill warn">بانتظار التصحيح</span> @endif
        </div>
        <form method="post" action="{{ route('staff.submission.grade', $sub) }}" class="rowline" style="margin-top:8px">
          @csrf
          <label class="field" style="width:110px"><input name="score" value="{{ $sub->score }}" inputmode="decimal" required><span class="lab">الدرجة</span></label>
          <label class="field" style="flex:1"><input name="feedback" value="{{ $sub->feedback }}" placeholder="ملاحظة"><span class="lab">ملاحظة للطالب</span></label>
          <button class="btn btn-sm btn-primary" type="submit">حفظ</button>
        </form>
      </div>
    @empty
      <div class="empty">@include('partials.icon', ['name' => 'doc', 'size' => 32])<div>لم يسلّم أي طالب بعد.</div></div>
    @endforelse
  </div>
</div>
@endsection
