<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · BZ Homewear</title>
    <meta name="robots" content="noindex">
    {{-- Styles autonomes : la page doit s'afficher même si l'application est en erreur. --}}
    <style>
        *{box-sizing:border-box}body{margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:24px;font-family:Inter,system-ui,-apple-system,Segoe UI,Roboto,sans-serif;color:#3B2A20;background:linear-gradient(135deg,#FEF4EE 0%,#FBF4EC 50%,#FCE4EA 100%)}
        .card{max-width:520px;width:100%;background:#fff;border-radius:32px;padding:48px 32px;text-align:center;box-shadow:0 12px 40px -12px rgba(59,42,32,.18)}
        .code{font-family:Poppins,Inter,sans-serif;font-size:72px;font-weight:700;line-height:1;margin:0;background:linear-gradient(120deg,#E8622A,#F2A6B8);-webkit-background-clip:text;background-clip:text;color:transparent}
        h1{font-family:Poppins,Inter,sans-serif;font-size:24px;margin:16px 0 8px}p{color:#8A6F60;line-height:1.6;margin:0}
        .actions{margin-top:28px;display:flex;gap:12px;justify-content:center;flex-wrap:wrap}
        a.btn{display:inline-block;padding:12px 24px;border-radius:999px;font-weight:600;font-size:14px;text-decoration:none}
        .primary{background:#E8622A;color:#fff}.primary:hover{background:#D14E19}.secondary{border:1px solid #EFD9C3;color:#3B2A20}.secondary:hover{border-color:#F4A583;color:#D14E19}
        .brand{margin-bottom:28px;font-family:Poppins,Inter,sans-serif;font-weight:600;font-size:18px}.brand span{color:#E8622A}
    </style>
</head>
<body>
    <main class="card">
        <div class="brand">BZ <span>Homewear</span></div>
        <p class="code">@yield('code')</p>
        <h1>@yield('title')</h1>
        <p>@yield('message')</p>
        <div class="actions">
            <a href="{{ url('/') }}" class="btn primary">Retour à l'accueil</a>
            @yield('actions')
        </div>
    </main>
</body>
</html>
