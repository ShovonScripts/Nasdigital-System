@php
    $siteName = App\Models\SiteSetting::get('site_name', 'Nas Digital');
    $siteTagline = App\Models\SiteSetting::get('site_tagline', 'Digital Growth, NasHub Portfolio Builder & Digital Agency Services');
    $metaTitle = App\Models\SiteSetting::get('meta_title', $siteName . ' — ' . $siteTagline);
    $metaDescription = App\Models\SiteSetting::get('meta_description', 'Nas Digital by Nasir Uddin — UK-based digital growth agency offering web design, portfolio building, creative studio services, business blueprint training, and digital marketing solutions. Build your brand with Nas Digital.');
    $metaKeywords = App\Models\SiteSetting::get('meta_keywords', 'Nas Digital, Nasir Uddin, digital agency UK, web design, portfolio builder, NasHub, digital growth, business blueprint, creative studio, NDC Agency, brand building, digital marketing');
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
    <meta name="keywords" content="{{ $metaKeywords }}">
    <meta name="author" content="{{ $metaAuthor }}">
    <meta name="theme-color" content="#000000" />
    <link rel="canonical" href="https://nasdigital.uk/">
    <meta name="robots" content="index, follow">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:locale" content="en_GB">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="https://nasdigital.uk/">
    <meta property="og:image" content="https://nasdigital.uk/nasir.jpg">
    <meta property="og:image:width" content="800">
    <meta property="og:image:height" content="920">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:site" content="@Nasdigitalgrowth">
    <meta name="twitter:title" content="{{ $metaTitle }}">
    <meta name="twitter:description" content="{{ $metaDescription }}">
    <meta name="twitter:image" content="https://nasdigital.uk/nasir.jpg">

    <!-- Mobile / PWA -->
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="mobile-web-app-capable" content="yes">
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

    <script type="application/ld+json">
    @verbatim
    {
        "@context": "https://schema.org",
        "@graph": [
            {
                "@type": "Person",
                "name": "Nasir Uddin",
                "givenName": "Nasir",
                "familyName": "Uddin",
                "jobTitle": "Founder & Digital Growth Strategist",
                "url": "https://nasdigital.uk/",
                "sameAs": [
                    "https://www.youtube.com/@Nasdigitalgrowth",
                    "https://www.facebook.com/NasDigitalGrowth",
                    "https://www.instagram.com/",
                    "https://t.me/NASDITALGROWTH"
                ],
                "worksFor": { "@type": "Organization", "name": "Nas Digital" },
                "image": "https://nasdigital.uk/nasir.jpg",
                "description": "Founder of Nasir Digital Consultancy Ltd UK and creator of Nas Digital Growth — helping entrepreneurs build digital income and grow their brands."
            },
            {
                "@type": "Organization",
                "name": "Nas Digital",
                "alternateName": "Nas Digital Growth",
                "url": "https://nasdigital.uk/",
                "logo": "https://nasdigital.uk/fav.png",
                "description": "UK-based digital growth agency offering portfolio building (NasHub), creative studio services, business blueprint training, and digital marketing solutions.",
                "foundingDate": "2024",
                "address": { "@type": "PostalAddress", "addressCountry": "GB" },
                "sameAs": [
                    "https://www.youtube.com/@Nasdigitalgrowth",
                    "https://www.facebook.com/NasDigitalGrowth",
                    "https://www.instagram.com/",
                    "https://t.me/NASDITALGROWTH",
                    "https://www.linkedin.com/"
                ],
                "contactPoint": [{
                    "@type": "ContactPoint",
                    "contactType": "customer support",
                    "url": "https://t.me/NASDITALGROWTH",
                    "availableLanguage": ["English"]
                }],
                "offers": [
                    { "@type": "Service", "name": "Web Design & Development", "url": "https://wealth-creation.nasdigital.uk/" },
                    { "@type": "Service", "name": "NasHub Portfolio Builder", "url": "https://nashub.uk" },
                    { "@type": "Service", "name": "Creative Studio Services", "url": "https://studio.nasdigital.uk/" },
                    { "@type": "Service", "name": "Digital Growth Blueprint Training", "url": "https://www.nasdigitalgrowth.com/" },
                    { "@type": "Service", "name": "Business Growth Strategy", "url": "https://ndc-agency.co.uk/" }
                ]
            },
            {
                "@type": "WebSite",
                "name": "Nas Digital",
                "url": "https://nasdigital.uk/",
                "potentialAction": {
                    "@type": "SearchAction",
                    "target": "https://nasdigital.uk/?s={search_term_string}",
                    "query-input": "required name=search_term_string"
                }
            },
            {
                "@type": "BreadcrumbList",
                "itemListElement": [{
                    "@type": "ListItem",
                    "position": 1,
                    "name": "Home",
                    "item": "https://nasdigital.uk/"
                }]
            }
        ]
    }
    @endverbatim
    </script>

    @include('partials.react-preamble')

    <script>
        @php
            $heroSlides = App\Models\SiteSetting::getJson('hero_slides');
            if (empty($heroSlides)) {
                $heroSlides = [
                    [
                        'image' => App\Models\SiteSetting::get('hero_image', '/nasir.jpg'),
                        'alt' => App\Models\SiteSetting::get('hero_image_alt', 'Nasir Uddin'),
                        'link' => '',
                    ],
                ];
            }
            
            $siteContent = [
                'success' => true,
                'site' => [
                    'name' => App\Models\SiteSetting::get('site_name', 'Nas Digital'),
                    'tagline' => App\Models\SiteSetting::get('site_tagline', ''),
                    'copyright' => App\Models\SiteSetting::get('footer_copyright', ''),
                ],
                'hero' => [
                    'image' => App\Models\SiteSetting::get('hero_image', '/nasir.jpg'),
                    'image_alt' => App\Models\SiteSetting::get('hero_image_alt', 'Nasir Uddin'),
                    'name' => App\Models\SiteSetting::get('hero_name', 'Mr Nas'),
                    'title' => App\Models\SiteSetting::get('hero_title', ''),
                    'subtitle' => App\Models\SiteSetting::get('subtitle_html', ''),
                ],
                'hero_slides' => $heroSlides,
                'pills' => App\Models\SiteSetting::getJson('pills'),
                'social_links' => App\Models\SiteSetting::getJson('social_links'),
                'coffee_enabled' => (bool) App\Models\SiteSetting::get('coffee_enabled', true),
                'links' => App\Models\SiteLink::query()
                    ->where('is_active', true)
                    ->orderBy('sort_order')->orderBy('id')
                    ->get(['title', 'sub', 'url', 'about', 'icon'])
                    ->toArray(),
            ];

            $sections = App\Http\Controllers\Admin\SiteContentController::sectionSettings();
            
            $features = [
                'ticker_enabled' => App\Models\SiteSetting::get('features_ticker_enabled', '1') === '1',
                'ticker_text' => App\Models\SiteSetting::get('features_ticker_text', 'Discover smarter digital growth with Nas Digital.'),
                'ticker_link' => App\Models\SiteSetting::get('features_ticker_link', '/details'),
            ];
        @endphp
        window.__INITIAL_SITE_CONTENT__ = @json($siteContent);
        window.__INITIAL_FEATURES__ = @json($features);
        window.__INITIAL_SECTIONS__ = @json($sections);
    </script>
    
    @vite(['resources/css/app.css', 'resources/css/swap.css', 'resources/css/chatbot.css', 'resources/js/app.jsx'])
</head>
<body>
    <div id="app"></div>

    <script>
        window.__SWIPE_TARGETS = { right: '/' };
    </script>

    @include('partials.swipe-swap')

    <noscript>
        <p style="color:#f5f0e0;background:#050505;font-family:sans-serif;padding:20px;text-align:center;">
            Nas Digital requires JavaScript. Please enable it in your browser.
        </p>
    </noscript>
</body>
</html>