<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />

{{--Meta--}}
<title>@yield('title', config('app.name'))</title>
<meta name="description"
      content="@yield('description', config('app.name').' is a simple boilerplate for quickly building Laravel applications')"/>
<meta property="og:image" content="{{ url('assets/images/core/ogimage.jpg') }}">
<meta property="og:image:width" content="1200"/>
<meta property="og:image:height" content="630"/>

<meta property="og:url" content="https://example.com"/>
<meta property="og:title" content="@yield('og:title', config('app.name').' - Laravel Boilerplate')">
<meta property="og:site_name" content="{{ config('app.name') }}"/>

<meta name="keywords" content="@yield('keywords', config('app.name'))"/>

<meta property="og:locale" content="en_GB"/>
<meta name="theme-color" content="#31EA98"/>
<script type="application/ld+json">
    {
      "@@context": "https://schema.org",
      "@type": "WebPage",
      "name": @json(config('app.name')),
      "description": @json(config('app.name').' is a simple boilerplate')
    }
</script>

{{--Icons--}}
<link rel="icon" type="image/png" href="/assets/images/core/favicon-96x96.png" sizes="96x96"/>
<link rel="icon" type="image/svg+xml" href="/favicon.svg"/>
<link rel="shortcut icon" href="/favicon.ico"/>
<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png"/>
<meta name="apple-mobile-web-app-title" content="{{ config('app.name') }}"/>
<link rel="manifest" href="/assets/images/core/site.webmanifest"/>

<link rel="canonical" href="{{ request()->fullUrl() }}">

@fonts

@vite(['resources/css/app.css', 'resources/js/app.js'])
@fluxAppearance
