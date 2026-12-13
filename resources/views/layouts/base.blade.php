<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'بوابة الطالب') · {{ config('chi.name_short_ar') }}</title>
<meta name="description" content="{{ config('chi.name_ar') }} — تسجيل المقررات، المحاضرات والشيتات، الحضور والنتائج.">
<link rel="icon" href="{{ asset('assets/logo.svg') }}" type="image/svg+xml">
<link rel="preload" href="{{ asset('assets/fonts/tajawal-800-arabic.woff2') }}" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="{{ asset('assets/fonts/almarai-400-arabic.woff2') }}" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ @filemtime(public_path('css/app.css')) }}">
</head>
<body>
@auth
  @unless (request()->routeIs('login', 'setup.show', 'setup.store'))
    @include('partials.nav')
  @endunless
@endauth

<div id="skeleton-layer" aria-hidden="true">
  <div class="inner">
    <div class="sk sk-line w40" style="height:22px"></div>
    <div class="grid g-4">
      <div class="sk sk-card"></div><div class="sk sk-card"></div><div class="sk sk-card"></div><div class="sk sk-card"></div>
    </div>
    <div class="grid g-2">
      <div class="sk" style="height:220px;border-radius:28px"></div>
      <div class="sk" style="height:220px;border-radius:28px"></div>
    </div>
  </div>
</div>

<main>
  @yield('content')
</main>

@auth
<footer class="foot">{{ config('chi.name_ar') }} · {{ config('chi.academic_year') }}</footer>
@endauth

<script src="{{ asset('js/app.js') }}?v={{ @filemtime(public_path('js/app.js')) }}" defer></script>
@stack('scripts')
</body>
</html>
