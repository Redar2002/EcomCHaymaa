<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ $title ? $title.' · ' : '' }}{{ config('shop.name') }}</title>
<meta name="description" content="{{ $description ?? 'BZ Homewear — pyjamas, loungewear, peignoirs et chaussons pour femme, homme et enfant. Livraison partout au Maroc, paiement à la livraison.' }}">
<meta name="theme-color" content="#FBF7F1">
<link rel="icon" type="image/png" href="{{ asset(config('shop.logo')) }}">
<link rel="apple-touch-icon" href="{{ asset(config('shop.logo')) }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
@vite(['resources/css/app.css', 'resources/js/app.js'])
