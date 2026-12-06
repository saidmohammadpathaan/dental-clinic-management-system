<!doctype html>
<html lang="{{ app()->getLocale() }}" dir="{{ in_array(app()->getLocale(), ['ps', 'fa'], true) ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('ui.auth.first_admin_title') }} · SmileCare</title>
    <style>
        body{margin:0;min-height:100vh;display:grid;place-items:center;background:#f4f8fc;font:15px Arial,sans-serif;color:#183452}
        .card{width:min(420px,calc(100% - 40px));padding:30px;background:#fff;border:1px solid #e0e8f0;border-radius:14px;box-shadow:0 10px 35px #17355312}
        h1{margin:0 0 8px;color:#0879f9}p{color:#6e8197;line-height:1.5}label{display:block;margin:16px 0 6px}
        input{box-sizing:border-box;width:100%;padding:12px;border:1px solid #dce5ee;border-radius:7px}
        button{margin-top:20px;width:100%;padding:12px;border:0;border-radius:7px;background:#0879f9;color:#fff;font-weight:bold;cursor:pointer}
        .error{color:#bf3340}
    </style>
</head>
<body>
    <main class="card">
        <h1>SmileCare</h1>
        <p>{{ __('ui.auth.first_admin_help') }}</p>
        <form method="post" action="{{ route('setup.store') }}">
            @csrf
            <label for="name">{{ __('ui.auth.name') }}</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus autocomplete="name">
            @error('name')<p class="error">{{ $message }}</p>@enderror
            <label for="email">{{ __('ui.auth.email') }}</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="username">
            @error('email')<p class="error">{{ $message }}</p>@enderror
            <label for="password">{{ __('ui.auth.password') }}</label>
            <input id="password" name="password" type="password" required minlength="12" autocomplete="new-password">
            @error('password')<p class="error">{{ $message }}</p>@enderror
            <label for="password_confirmation">{{ __('ui.auth.confirm_password') }}</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required minlength="12" autocomplete="new-password">
            <button type="submit">{{ __('ui.auth.create_admin') }}</button>
        </form>
    </main>
</body>
</html>
