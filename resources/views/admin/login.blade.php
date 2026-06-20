<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>تسجيل الدخول | Ultra Lens</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&family=Poppins:ital,wght@1,900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body dir="rtl">
  <div class="login-page">
    <div class="login-card">
      <div class="brand">
        <span class="logo-text">Ultra<span>Lens</span></span>
      </div>
      <p class="subtitle">لوحة تحكم الإدارة — تسجيل الدخول</p>

      @if ($errors->any())
        <div class="alert alert-error">{{ $errors->first() }}</div>
      @endif

      <form method="POST" action="{{ route('admin.login.attempt') }}">
        @csrf
        <div class="field">
          <label for="email">البريد الإلكتروني</label>
          <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus placeholder="admin@ultralens.com">
        </div>
        <div class="field">
          <label for="password">كلمة المرور</label>
          <input type="password" id="password" name="password" required placeholder="••••••••">
        </div>
        <div class="field checkbox-row">
          <input type="checkbox" id="remember" name="remember" value="1">
          <label for="remember" style="margin:0">تذكرني</label>
        </div>
        <button type="submit" class="btn">دخول</button>
      </form>
    </div>
  </div>
</body>
</html>