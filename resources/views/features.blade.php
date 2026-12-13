@php
    $siteName = App\Models\SiteSetting::get('site_name', 'Nas Digital');
    $siteTagline = App\Models\SiteSetting::get('site_tagline', 'Digital Growth, NasHub Portfolio Builder & Digital Agency Services');
    $metaTitle = App\Models\SiteSetting::get('meta_title', $siteName . ' — ' . $siteTagline);
    $metaDescription = App\Models\SiteSetting::get('meta_description', 'Nas Digital by Nasir Uddin — UK-based digital growth agency offering web design, portfolio building, creative studio services, business blueprint training, and digital marketing solutions. Build your brand with Nas Digital.');
    $metaAuthor = App\Models\SiteSetting::get('meta_author', 'Nasir Uddin');
    $gaId = trim((string) App\Models\SiteSetting::get('google_analytics_id', ''));
    $favicon = App\Models\SiteSetting::get('favicon', '/fav.png');
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>{{ $metaTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <meta name="author" content="{{ $metaAuthor }}">
    <meta name="theme-color" content="#000000" />
    <link rel="canonical" href="{{ url('/') }}">
    <meta name="robots" content="index, follow">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:locale" content="en_GB">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:image" content="{{ url('/nasir.jpg') }}">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:site" content="@Nasdigitalgrowth">
    <meta name="twitter:title" content="{{ $metaTitle }}">
    <meta name="twitter:description" content="{{ $metaDescription }}">
    <meta name="twitter:image" content="{{ url('/nasir.jpg') }}">

    <meta name="format-detection" content="telephone=no">
    <link rel="icon" href="{{ $favicon }}" type="image/png" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700;900&family=Cormorant+Garamond:wght@300;400;500;600&family=Rajdhani:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    @if ($gaId !== '')
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ $gaId }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag() { dataLayer.push(arguments); }
            gtag('js', new Date());
            gtag('config', '{{ $gaId }}');
        </script>
    @endif

    @include('partials.react-preamble')

    @vite(['resources/css/features.css', 'resources/css/swap.css', 'resources/css/chatbot.css', 'resources/js/features.jsx'])

    @php
        $initFeatures = [
            'image' => App\Models\SiteSetting::get('features_image', '/nasir.jpg'),
            'image_alt' => App\Models\SiteSetting::get('features_image_alt', 'Nasir Uddin'),
            'name' => App\Models\SiteSetting::get('features_name', 'Mr Nas'),
            'title' => App\Models\SiteSetting::get('features_title', ''),
            'title_enabled' => App\Models\SiteSetting::get('features_title_enabled', '1') === '1',
            'eyebrow' => App\Models\SiteSetting::get('features_eyebrow', 'Digital Growth Studio'),
            'description' => App\Models\SiteSetting::get('features_description', ''),
            'content_enabled' => App\Models\SiteSetting::get('features_content_enabled', '1') === '1',
        ];
        $initPills = App\Models\SiteSetting::getJson('pills') ?? [];
        $initSections = App\Http\Controllers\Admin\FeaturesController::sectionSettings();
    @endphp
    <script>
        window.__SWIPE_TARGETS = { left: '/details' };
        window.__INITIAL_FEATURES__ = @json($initFeatures);
        window.__INITIAL_PILLS__ = @json($initPills);
        window.__INITIAL_SECTIONS__ = @json($initSections);
    </script>
</head>
<body>
    <div id="features"></div>

    @include('partials.swipe-swap')

    <noscript>
        <p style="color:#f5f0e0;background:#050505;font-family:sans-serif;padding:20px;text-align:center;">
            Nas Digital requires JavaScript. Please enable it in your browser.
        </p>
    </noscript>
</body>
</html>