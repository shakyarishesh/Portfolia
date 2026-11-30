<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex">
  <title>Forgot password · {{ config('portfolio.platform_name') }}</title>
  <link rel="stylesheet" href="{{ asset('admin-assets/admin.css') }}">@include('admin.partials.theme-init')
  <script src="{{ asset('admin-assets/admin.js') }}" defer></script>
</head>
<body>
<main class="auth">
  <form class="card stack" method="post" action="{{ route('password.email') }}">
    @csrf
    <h1>Forgot password</h1>
    <p class="muted small">Enter your account email and we'll send you a link to set a new password.</p>
    @if (session('status'))<div class="alert ok" role="status">{{ session('status') }}</div>@endif
    @if ($errors->any())<div class="alert bad" role="alert">{{ $errors->first() }}</div>@endif
    <div class="field"><label for="email">Email</label><input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email"></div>
    <button class="btn primary" type="submit" data-loading="Sending…">Email reset link</button>
    <p class="muted small"><a href="{{ route('login') }}">Back to sign in</a></p>
  </form>
</main>
</body>
</html>
