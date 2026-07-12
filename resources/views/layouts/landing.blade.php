<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $metaTitle ?? 'DevLaunch AI — Build. Showcase. Sell. Grow.' }}</title>
    <meta name="description" content="{{ $metaDescription ?? 'DevLaunch AI is the all-in-one platform for developers to build portfolios, showcase projects, publish blogs, sell AI prompts, and grow their personal brand.' }}">
    <meta name="keywords" content="developer portfolio, AI prompts marketplace, developer blog, SaaS, personal brand, templates">
    <meta name="author" content="DevLaunch AI">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ $canonicalUrl ?? url('/') }}">

    {{-- Open Graph --}}
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ $canonicalUrl ?? url('/') }}">
    <meta property="og:title" content="{{ $metaTitle ?? 'DevLaunch AI — Build. Showcase. Sell. Grow.' }}">
    <meta property="og:description" content="{{ $metaDescription ?? 'The all-in-one platform where developers build portfolios, sell AI prompts, publish blogs, and grow their personal brand.' }}">
    <meta property="og:image" content="{{ $ogImage ?? asset('images/og-image.png') }}">
    <meta property="og:site_name" content="DevLaunch AI">

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $metaTitle ?? 'DevLaunch AI — Build. Showcase. Sell. Grow.' }}">
    <meta name="twitter:description" content="{{ $metaDescription ?? 'The all-in-one platform where developers build portfolios, sell AI prompts, publish blogs, and grow their personal brand.' }}">
    <meta name="twitter:image" content="{{ $ogImage ?? asset('images/og-image.png') }}">

    {{-- Favicon placeholder --}}
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/apple-touch-icon.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen overflow-x-hidden">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:top-4 focus:left-4 focus:z-[100] focus:rounded-lg focus:bg-primary focus:px-4 focus:py-2 focus:text-white">
        Skip to main content
    </a>

    <x-landing.navbar />

    <main id="main-content">
        {{ $slot }}
    </main>

    <x-landing.footer />
</body>
</html>
