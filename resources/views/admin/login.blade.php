<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Admin login — {{ setting('site_name_en', 'Sajilo Bachat') }}</title>
    <link rel="icon" href="{{ site_favicon() }}">
    @vite(['resources/css/app.css', 'resources/js/admin.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-gradient-to-br from-brand-900 to-brand-600 p-4">
    <div class="w-full max-w-md">
        <div class="mb-6 text-center text-white">
            <img src="{{ site_logo() }}" alt="" class="mx-auto h-20 w-20 rounded-full bg-white/95 object-contain p-1.5 shadow-lg">
            <h1 class="mt-4 text-xl font-extrabold !text-white">{{ setting('site_name_en', 'Sajilo Bachat') }}</h1>
            <p class="text-sm text-brand-100">Administrator sign-in</p>
        </div>
        <form method="POST" action="{{ route('admin.login.attempt') }}" class="card space-y-5 p-6 shadow-2xl sm:p-8">
            @csrf
            <div>
                <label class="label" for="email">Email address</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" @class(['field', 'field-error' => $errors->has('email')])>
                @error('email')<p class="err" role="alert">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="label" for="password">Password</label>
                <input id="password" type="password" name="password" required autocomplete="current-password" class="field">
            </div>
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-slate-300 text-brand-600"> Keep me signed in</label>
            <button class="btn btn-primary w-full py-3">Sign in</button>
            <a href="{{ route('home') }}" class="block text-center text-sm font-semibold text-brand-700 hover:underline">← Back to website</a>
        </form>
    </div>
<script>
/* PW-EYE: show/hide toggle for password fields */
document.addEventListener('DOMContentLoaded', function () {
  var eye = '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>';
  var eyeOff = '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17.9 17.9A10.9 10.9 0 0112 19C5.5 19 2 12 2 12a18.4 18.4 0 015.1-5.9M9.9 5.2A10.4 10.4 0 0112 5c6.5 0 10 7 10 7a18.5 18.5 0 01-2.2 3.2M1 1l22 22"/><path d="M14.1 14.1a3 3 0 11-4.2-4.2"/></svg>';
  document.querySelectorAll('input[type="password"]').forEach(function (inp) {
    var wrap = document.createElement('div');
    wrap.style.position = 'relative';
    inp.parentNode.insertBefore(wrap, inp);
    wrap.appendChild(inp);
    inp.style.paddingRight = '2.75rem';
    var b = document.createElement('button');
    b.type = 'button';
    b.innerHTML = eye;
    b.setAttribute('aria-label', 'Show password');
    b.setAttribute('aria-pressed', 'false');
    b.style.cssText = 'position:absolute;top:50%;right:.6rem;transform:translateY(-50%);background:none;border:0;padding:.25rem;cursor:pointer;color:#64748b;line-height:0;';
    b.addEventListener('click', function () {
      var show = inp.type === 'password';
      inp.type = show ? 'text' : 'password';
      b.innerHTML = show ? eyeOff : eye;
      b.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
      b.setAttribute('aria-pressed', show ? 'true' : 'false');
    });
    wrap.appendChild(b);
  });
});
</script>
</body>
</html>
