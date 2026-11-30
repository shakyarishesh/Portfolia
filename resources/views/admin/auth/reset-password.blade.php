<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex">
  <title>Reset password · {{ config('portfolio.platform_name') }}</title>
  <link rel="stylesheet" href="{{ asset('admin-assets/admin.css') }}">@include('admin.partials.theme-init')
  <script src="{{ asset('admin-assets/admin.js') }}" defer></script>
</head>
<body>
<main class="auth">
  <form class="card stack" method="post" action="{{ route('password.update') }}">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">
    <h1>Set a new password</h1>
    @if ($errors->any())<div class="alert bad" role="alert">{{ $errors->first() }}</div>@endif
    <div class="field"><label for="email">Email</label><input type="email" id="email" name="email" value="{{ old('email', $email) }}" required autocomplete="email"></div>
    <div class="field"><label for="password">New password</label><input type="password" id="password" name="password" required minlength="8" autofocus autocomplete="new-password"></div>
    <div class="field"><label for="password_confirmation">Confirm new password</label><input type="password" id="password_confirmation" name="password_confirmation" required minlength="8" autocomplete="new-password"></div>
    <button class="btn primary" type="submit" data-loading="Saving…">Update password</button>
  </form>
</main>
</body>
</html>
