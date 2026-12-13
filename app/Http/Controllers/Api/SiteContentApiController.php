<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SiteLink;
use App\Models\SiteSetting;
use Illuminate\Http\JsonResponse;

class SiteContentApiController extends Controller
{
    public function __invoke(): JsonResponse
    {
        $heroSlides = SiteSetting::getJson('hero_slides');

        if (empty($heroSlides)) {
            $heroSlides = [
                [
                    'image' => SiteSetting::get('hero_image', '/nasir.jpg'),
                    'alt' => SiteSetting::get('hero_image_alt', 'Nasir Uddin'),
                    'link' => '',
                ],
            ];
        }

        return response()->json([
            'success' => true,
            'site' => [
                'name' => SiteSetting::get('site_name', 'Nas Digital'),
                'tagline' => SiteSetting::get('site_tagline', ''),
                'copyright' => SiteSetting::get('footer_copyright', ''),
            ],
            'hero' => [
                'image' => SiteSetting::get('hero_image', '/nasir.jpg'),
                'image_alt' => SiteSetting::get('hero_image_alt', 'Nasir Uddin'),
                'name' => SiteSetting::get('hero_name', ''),
                'title' => SiteSetting::get('hero_title', ''),
                'subtitle' => SiteSetting::get('subtitle_html', ''),
            ],
            'hero_slides' => $heroSlides,
            'pills' => SiteSetting::getJson('pills'),
            'social_links' => SiteSetting::getJson('social_links'),
            'coffee_enabled' => (bool) SiteSetting::get('coffee_enabled', true),
            'sections' => \App\Http\Controllers\Admin\SiteContentController::sectionSettings(),
            'links' => SiteLink::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(['id', 'title', 'sub', 'url', 'about', 'icon'])
                ->map(fn (SiteLink $link) => [
                    'title' => $link->title,
                    'sub' => $link->sub,
                    'url' => $link->url,
                    'about' => $link->about,
                    'icon' => $link->icon,
                ]),
        ]);
    }
}
