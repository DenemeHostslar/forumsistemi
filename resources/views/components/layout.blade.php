<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $seo['title'] ?? config('app.name') }}</title>
  <meta name="description" content="{{ $seo['description'] ?? '' }}"><link rel="canonical" href="{{ $seo['canonical'] ?? url()->current() }}">
  <meta property="og:title" content="{{ $seo['og:title'] ?? '' }}"><meta property="og:description" content="{{ $seo['og:description'] ?? '' }}"><meta name="twitter:card" content="{{ $seo['twitter:card'] ?? 'summary' }}">
  <meta name="theme-color" content="#2563eb"><link rel="manifest" href="/manifest.webmanifest">
  <script type="application/ld+json">{!! json_encode($seo['schema'] ?? [], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-950 antialiased dark:bg-slate-950 dark:text-slate-50">
<a href="#content" class="sr-only focus:not-sr-only">İçeriğe geç</a>
<header class="sticky top-0 z-20 border-b bg-white/80 backdrop-blur dark:bg-slate-950/80"><nav class="mx-auto flex max-w-7xl items-center justify-between p-4"><a class="text-xl font-bold" href="/">ForumSistemi</a><button id="theme-toggle" aria-label="Tema değiştir">🌗</button></nav></header>
<main id="content" class="mx-auto max-w-7xl p-4">{{ $slot }}</main>
</body>
</html>
