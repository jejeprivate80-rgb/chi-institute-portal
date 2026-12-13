@php
  $user = auth()->user();
  $role = $user->role;
  $items = match ($role) {
      'admin' => [
          ['route' => 'admin.dashboard', 'label' => 'الرئيسية', 'icon' => 'home'],
          ['route' => 'admin.applications', 'label' => 'طلبات الترشيح', 'icon' => 'shield'],
          ['route' => 'admin.users', 'label' => 'الحسابات', 'icon' => 'users'],
          ['route' => 'admin.courses', 'label' => 'المقررات', 'icon' => 'book'],
          ['route' => 'admin.timetable', 'label' => 'الجدول', 'icon' => 'calendar'],
      ],
      'doctor' => [
          ['route' => 'doctor.dashboard', 'label' => 'الرئيسية', 'icon' => 'home'],
          ['route' => 'doctor.courses', 'label' => 'مقرراتي', 'icon' => 'book'],
          ['route' => 'doctor.schedule', 'label' => 'جدولي', 'icon' => 'calendar'],
      ],
      'assistant' => [
          ['route' => 'assistant.dashboard', 'label' => 'الرئيسية', 'icon' => 'home'],
          ['route' => 'assistant.courses', 'label' => 'مقرراتي', 'icon' => 'book'],
          ['route' => 'doctor.schedule', 'label' => 'جدولي', 'icon' => 'calendar'],
      ],
      default => [
          ['route' => 'student.dashboard', 'label' => 'الرئيسية', 'icon' => 'home'],
          ['route' => 'student.courses', 'label' => 'المقررات والتسجيل', 'icon' => 'layers'],
          ['route' => 'student.attendance', 'label' => 'الحضور', 'icon' => 'check'],
          ['route' => 'student.transcript', 'label' => 'النتائج', 'icon' => 'chart'],
          ['route' => 'student.timetable', 'label' => 'الجدول', 'icon' => 'calendar'],
      ],
  };
@endphp
<header class="topbar">
  <div class="shell topbar-inner">
    <a class="brand" href="{{ route($items[0]['route']) }}">
      <span class="brand-mark">@include('partials.logo')</span>
      <span class="brand-text">
        <b>{{ config('chi.name_short_ar') }}</b>
        <span>بوابة الطالب · {{ config('chi.academic_year') }}</span>
      </span>
    </a>

    <nav class="nav" aria-label="التنقل الرئيسي">
      @foreach ($items as $item)
        @php $active = request()->routeIs($item['route']) || request()->routeIs(str_replace('.dashboard', '.*', $item['route'])); @endphp
        <a href="{{ route($item['route']) }}" class="{{ $active ? 'active' : '' }}" @if($active) aria-current="page" @endif>
          @include('partials.icon', ['name' => $item['icon'], 'size' => 16])
          <span>{{ $item['label'] }}</span>
        </a>
      @endforeach
    </nav>

    <div class="menu-wrap">
      <button class="user-chip" data-menu-toggle="user-menu" aria-expanded="false" aria-haspopup="true">
        <span class="avatar">{{ $user->initials() }}</span>
        <span class="who">
          <b>{{ \Illuminate\Support\Str::limit($user->name, 22) }}</b>
          <span>{{ $user->roleLabel() }}@if($user->student_id) · {{ $user->student_id }}@endif</span>
        </span>
      </button>
      <div class="menu" id="user-menu" role="menu">
        <div style="padding:8px 11px 10px">
          <div style="font-weight:800;font-size:13px">{{ $user->name }}</div>
          <div style="font-size:11.5px;color:var(--muted-2)">{{ $user->username }}@if($user->department) · {{ $user->department->name_ar }}@endif</div>
        </div>
        <div class="sep"></div>
        @if ($user->isStudent())
          <a href="{{ route('student.transcript') }}">@include('partials.icon', ['name' => 'chart']) السجل الأكاديمي</a>
          <a href="{{ route('student.attendance') }}">@include('partials.icon', ['name' => 'check']) الحضور والغياب</a>
        @endif
        <form method="post" action="{{ route('logout') }}">
          @csrf
          <button type="submit">@include('partials.icon', ['name' => 'logout']) تسجيل الخروج</button>
        </form>
      </div>
    </div>
  </div>
</header>
