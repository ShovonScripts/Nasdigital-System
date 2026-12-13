<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\JsonResponse;

class FeaturesApiController extends Controller
{
    public function __invoke(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'features' => [
                'image' => SiteSetting::get('features_image', '/nasir.jpg'),
                'image_alt' => SiteSetting::get('features_image_alt', 'Nasir Uddin'),
                'name' => SiteSetting::get('features_name', 'Mr Nas'),
                'title' => SiteSetting::get('features_title', ''),
                'title_enabled' => SiteSetting::get('features_title_enabled', '1') === '1',
                'eyebrow' => SiteSetting::get('features_eyebrow', 'Digital Growth Studio'),
                'description' => SiteSetting::get('features_description', ''),
                'content_enabled' => SiteSetting::get('features_content_enabled', '1') === '1',
                'ticker_enabled' => SiteSetting::get('features_ticker_enabled', '1') === '1',
                'ticker_text' => SiteSetting::get('features_ticker_text', 'Discover smarter digital growth with Nas Digital.'),
                'ticker_link' => SiteSetting::get('features_ticker_link', '/details'),
            ],
            'sections' => \App\Http\Controllers\Admin\FeaturesController::sectionSettings(),
        ]);
    }
}
