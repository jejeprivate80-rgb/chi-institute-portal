@extends('layouts.base')
@section('title', 'طلبات الترشيح')
@section('content')
<div class="shell page">
  <div class="page-head">
    <div><h1>طلبات الترشيح</h1><p>اعتماد بطاقة الترشيح ينشئ الحساب برقم طالب واسم مستخدم.</p></div>
    <div class="spacer"></div>
    <div class="chip-tabs">
      <a href="{{ route('admin.applications', ['status' => 'pending']) }}" class="{{ $status === 'pending' ? 'on' : '' }}">قيد المراجعة ({{ $counts['pending'] }})</a>
      <a href="{{ route('admin.applications', ['status' => 'approved']) }}" class="{{ $status === 'approved' ? 'on' : '' }}">معتمدة ({{ $counts['approved'] }})</a>
      <a href="{{ route('admin.applications', ['status' => 'rejected']) }}" class="{{ $status === 'rejected' ? 'on' : '' }}">مرفوضة ({{ $counts['rejected'] }})</a>
    </div>
  </div>
  @include('partials.flash')

  <div class="card">
    <div class="table-wrap">
      <table class="tbl">
        <thead><tr><th>الاسم</th><th>بطاقة الترشيح</th><th>الشعبة</th><th>الموبايل</th><th>الحالة</th><th></th></tr></thead>
        <tbody>
        @forelse ($applications as $app)
          <tr>
            <td><b>{{ $app->full_name }}</b><div style="font-size:11px;color:var(--muted-2)">{{ $app->national_id }}</div></td>
            <td class="mono">{{ $app->nomination_card }}</td>
            <td>{{ $app->department->name_ar ?? '—' }}</td>
            <td class="mono">{{ $app->phone }}</td>
            <td>
              @if ($app->status === 'pending') <span class="pill warn">قيد المراجعة</span>
              @elseif ($app->status === 'approved') <span class="pill ok">{{ $app->generated_student_id }}</span>
              @else <span class="pill bad">مرفوض</span> @endif
            </td>
            <td>
              <div class="rowline">
                @if ($app->status !== 'approved')
                  <form method="post" action="{{ route('admin.applications.approve', $app) }}">@csrf
                    <button class="btn btn-sm btn-primary" type="submit">اعتماد</button>
                  </form>
                @endif
                @if ($app->status !== 'rejected')
                  <form method="post" action="{{ route('admin.applications.reject', $app) }}">@csrf
                    <input type="hidden" name="admin_note" value="بيانات غير مكتملة">
                    <button class="btn btn-sm btn-danger" type="submit" data-confirm="رفض الطلب؟">رفض</button>
                  </form>
                @endif
                @if ($app->user && $app->user->setup_token)
                  <a class="btn btn-sm btn-soft" href="{{ route('setup.show', $app->user->setup_token) }}" target="_blank">رابط كلمة المرور</a>
                @endif
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="6"><div class="empty">لا توجد طلبات في هذه الحالة.</div></td></tr>
        @endforelse
        </tbody>
      </table>
    </div>
    <div style="margin-top:14px">{{ $applications->links() }}</div>
  </div>
</div>
@endsection
