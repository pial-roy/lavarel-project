<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>@yield('title', 'Laravel HTML/CSS Project')</title>
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>
<body>
  <header class="site-header">
    <div class="container">
      <h1 class="brand">My Laravel HTML/CSS App</h1>
      <nav class="nav">
        <a href="{{ route('home') }}">Home</a>
      </nav>
    </div>
  </header>

  <main class="container">
    @yield('content')
  </main>

  <footer class="site-footer">
    <div class="container">© {{ date('Y') }} • Built in Laravel</div>
  </footer>
</body>
</html>
