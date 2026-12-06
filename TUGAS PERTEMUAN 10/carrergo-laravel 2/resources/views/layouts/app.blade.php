<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" href="{{ asset('assets/logo.svg') }}">
  <link rel="stylesheet" href="{{ asset('css/carrergo.css') }}">
  <title>@yield('title')</title>
</head>
<body>
  @include('partials.sidebar')
  <section class="home-section">
    <nav>
      <span class="admin_name">Admin: CarrerGo</span>
    </nav>
    <div class="home-content">
      @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
      @endif

      @yield('content')
    </div>
  </section>
</body>
</html>
