@if (session('ok'))
  <div class="alert ok reveal" role="status">@include('partials.icon', ['name' => 'check']) <div>{{ session('ok') }}</div></div>
@endif
@if ($errors->any())
  <div class="alert err reveal" role="alert">
    @include('partials.icon', ['name' => 'bell'])
    <div>
      @foreach ($errors->all() as $error)
        <div>{{ $error }}</div>
      @endforeach
    </div>
  </div>
@endif
