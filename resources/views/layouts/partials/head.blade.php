<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ $title ? $title.' · ' : '' }}{{ config('shop.name') }}</title>
<meta name="description" content="{{ $description ?? 'BZ Homewear — pyjamas, loungewear, peignoirs et chaussons pour femme, homme et enfant. Livraison partout au Maroc, paiement à la livraison.' }}">
<meta name="theme-color" content="#FBF7F1">
<link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 40 40'%3E%3Ccircle cx='20' cy='20' r='20' fill='%23FBF7F1'/%3E%3Ccircle cx='20' cy='20' r='18' fill='none' stroke='%23171717' stroke-width='1.5'/%3E%3Cpath d='M20 5a15 15 0 0 1 0 30' fill='none' stroke='%231E847F' stroke-width='2'/%3E%3Ctext x='20' y='25' text-anchor='middle' font-family='Arial' font-weight='700' font-size='13' fill='%23171717'%3EBZ%3C/text%3E%3C/svg%3E">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
@vite(['resources/css/app.css', 'resources/js/app.js'])
