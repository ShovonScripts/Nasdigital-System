<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FeatureCard;
use Illuminate\Http\JsonResponse;

class FeatureCardsApiController extends Controller
{
    public function __invoke(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'cards' => FeatureCard::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(['id', 'type', 'title', 'image', 'link', 'cta_label', 'options'])
                ->map(fn (FeatureCard $card) => [
                    'id' => $card->id,
                    'type' => $card->type,
                    'title' => $card->title,
                    'image' => $card->image,
                    'link' => $card->link,
                    'cta_label' => $card->cta_label,
                    'options' => $card->options,
                ]),
        ]);
    }
}
