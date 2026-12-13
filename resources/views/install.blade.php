<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>تثبيت بوابة معهد القاهرة العالي</title>
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="shell page" style="max-width:720px">
  <div class="card">
    <h1 style="font-size:22px;margin-bottom:6px">تثبيت البوابة</h1>
    <p class="sub">تشغيل الهجرات وبيانات البداية خطوة بخطوة.</p>
    <div id="log" class="mono" style="background:rgba(255,255,255,.6);border-radius:14px;padding:14px;min-height:160px;white-space:pre-wrap"></div>
    <div class="rowline" style="margin-top:14px">
      <button class="btn btn-primary" id="go" data-token="{{ $token }}">بدء التثبيت</button>
      <a class="btn btn-ghost" href="{{ route('login') }}">فتح تسجيل الدخول</a>
    </div>
  </div>
</div>
<script>
const log = document.getElementById('log');
const out = (m) => { log.textContent += m + '\n'; log.scrollTop = log.scrollHeight; };
document.getElementById('go').addEventListener('click', async (e) => {
  const btn = e.currentTarget; btn.disabled = true;
  const token = btn.dataset.token;
  for (const step of ['migrate', 'core', 'students', 'optimize']) {
    out('> ' + step + ' …');
    try {
      const res = await fetch('{{ route('install.run') }}?token=' + encodeURIComponent(token), {
        method: 'POST',
        headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}'},
        body: JSON.stringify({step, token})
      });
      const data = await res.json();
      if (!data.ok) { out('✗ ' + step + ': ' + (data.error || 'فشل')); btn.disabled = false; return; }
      out('✓ ' + step + (data.users !== undefined ? ' — users: ' + data.users + ', courses: ' + data.courses + ', enrollments: ' + data.enrollments : ''));
    } catch (err) { out('✗ ' + step + ': ' + err.message); btn.disabled = false; return; }
  }
  out('تم التثبيت. يمكنك تسجيل الدخول الآن.');
  btn.textContent = 'تم';
});
</script>
</body>
</html>
