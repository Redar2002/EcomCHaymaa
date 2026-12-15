<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · BZ Homewear</title>
    <meta name="robots" content="noindex">
    {{-- Styles autonomes : la page doit s'afficher même si l'application est en erreur. --}}
    <style>
        *{box-sizing:border-box}body{margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:24px;font-family:Inter,system-ui,-apple-system,Segoe UI,Roboto,sans-serif;color:#403C38;background:#FBF7F1}
        .card{position:relative;max-width:520px;width:100%;background:#fff;border-radius:24px;padding:56px 36px 48px;text-align:center;box-shadow:0 1px 2px rgba(23,23,23,.04),0 18px 40px -16px rgba(23,23,23,.18);overflow:hidden}
        .card:before{content:"";position:absolute;width:220px;height:220px;border-radius:50%;background:#F8E9DB;top:-120px;right:-80px}
        .card:after{content:"";position:absolute;width:140px;height:140px;border-radius:50%;background:#E3EEEA;bottom:-90px;left:-50px}
        .card>*{position:relative;z-index:1}
        .eyebrow{font-size:11px;font-weight:600;letter-spacing:.18em;text-transform:uppercase;color:#7E5737;margin:0 0 12px}
        .code{font-family:Poppins,Inter,sans-serif;font-size:80px;font-weight:500;line-height:1;margin:0;color:#171717;letter-spacing:-.02em}
        h1{font-family:Poppins,Inter,sans-serif;font-size:24px;font-weight:500;color:#171717;margin:20px 0 8px}p{color:#736C65;line-height:1.65;margin:0}
        .actions{margin-top:32px;display:flex;gap:12px;justify-content:center;flex-wrap:wrap}
        a.btn{display:inline-block;padding:12px 24px;border-radius:999px;font-weight:500;font-size:14px;text-decoration:none;transition:all .2s}
        .primary{background:#1E847F;color:#fff}.primary:hover{background:#165F5B}.secondary{border:1px solid #CBC2B7;color:#171717}.secondary:hover{border-color:#171717}
        a.btn:focus-visible{outline:2px solid #1E847F;outline-offset:3px}
        .brand{margin-bottom:28px;font-family:Poppins,Inter,sans-serif;font-weight:600;font-size:15px;letter-spacing:.04em;color:#171717}.brand span{display:block;font-size:10px;font-weight:500;letter-spacing:.32em;color:#A0714A;margin-top:2px}
    </style>
</head>
<body>
    <main class="card">
        <div class="brand">BZ<span>HOMEWEAR</span></div>
        <p class="eyebrow">Erreur</p>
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
