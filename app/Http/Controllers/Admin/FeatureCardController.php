<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FeatureCard;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class FeatureCardController extends Controller
{
    public const TYPES = ['promo', 'carousel', 'youtube', 'quote'];

    public function index(): View
    {
        return view('admin.features.cards.index', [
            'cards' => FeatureCard::query()
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
            'settings' => [
                'cards_enabled' => SiteSetting::get('features_cards_enabled', '1') === '1',
                'cards_eyebrow' => SiteSetting::get('features_cards_eyebrow', 'Explore'),
                'cards_heading' => SiteSetting::get('features_cards_heading', 'Featured'),
                'contact_enabled' => SiteSetting::get('features_contact_enabled', '1') === '1',
                'contact_title' => SiteSetting::get('features_contact_title', 'Get in Touch'),
                'contact_subtitle' => SiteSetting::get("features_contact_subtitle", "Have a project in mind or need assistance? We're here to help."),
                'contact_button' => SiteSetting::get('features_contact_button', 'Start a Conversation'),
            ],
        ]);
    }

    public function settings(Request $request): RedirectResponse
    {
        $request->validate([
            'cards_eyebrow' => ['nullable', 'string', 'max:100'],
            'cards_heading' => ['nullable', 'string', 'max:100'],
            'contact_title' => ['nullable', 'string', 'max:100'],
            'contact_subtitle' => ['nullable', 'string', 'max:300'],
            'contact_button' => ['nullable', 'string', 'max:60'],
        ]);

        SiteSetting::set('features_cards_enabled', $request->boolean('cards_enabled') ? '1' : '0');
        SiteSetting::set('features_cards_eyebrow', trim(strip_tags((string) $request->input('cards_eyebrow', ''))));
        SiteSetting::set('features_cards_heading', trim(strip_tags((string) $request->input('cards_heading', ''))));
        SiteSetting::set('features_contact_enabled', $request->boolean('contact_enabled') ? '1' : '0');
        SiteSetting::set('features_contact_title', trim(strip_tags((string) $request->input('contact_title', ''))));
        SiteSetting::set('features_contact_subtitle', trim(strip_tags((string) $request->input('contact_subtitle', ''))));
        SiteSetting::set('features_contact_button', trim(strip_tags((string) $request->input('contact_button', ''))));

        return redirect()->route('admin.features.cards.index')
            ->with('success', 'Section settings updated.');
    }

    public function create(): View
    {
        return view('admin.features.cards.form', [
            'card' => new FeatureCard,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request, new FeatureCard);

        $image = $data['type'] === 'promo' ? $this->uploadPromoImage($request) : null;
        $options = $this->collectOptions($request, []);

        $card = FeatureCard::create([
            'type' => $data['type'],
            'title' => $data['title'] ?? null,
            'image' => $image,
            'link' => $data['type'] === 'promo' && $request->input('promo_link') ? trim($request->input('promo_link')) : null,
            'cta_label' => $data['type'] === 'promo' ? ($data['cta_label'] ?? null) : null,
            'options' => $options,
            'is_active' => $request->boolean('is_active'),
            'sort_order' => (FeatureCard::max('sort_order') ?? 0) + 1,
        ]);

        return redirect()->route('admin.features.cards.edit', $card)
            ->with('success', 'Card created.');
    }

    public function edit(FeatureCard $card): View
    {
        return view('admin.features.cards.form', [
            'card' => $card,
        ]);
    }

    public function update(Request $request, FeatureCard $card): RedirectResponse
    {
        $data = $this->validated($request, $card);

        if ($card->type !== $data['type']) {
            if ($card->type === 'carousel') {
                foreach ((array) ($card->options['carousel_images'] ?? []) as $path) {
                    $this->deleteStoredImage($path);
                }
            }
            if ($card->type === 'promo') {
                $this->deleteStoredImage($card->image);
            }
        }

        $image = $data['type'] === 'promo' ? $card->image : null;
        if ($request->boolean('remove_promo_image')) {
            $this->deleteStoredImage($image);
            $image = null;
        }
        if ($request->hasFile('promo_image')) {
            $this->deleteStoredImage($image);
            $image = $this->uploadPromoImage($request);
        }

        $options = $this->collectOptions($request, $data['type'] === 'carousel' ? (array) $card->options : []);

        $card->update([
            'type' => $data['type'],
            'title' => $data['title'] ?? null,
            'image' => $image,
            'link' => $data['type'] === 'promo' && $request->input('promo_link') ? trim($request->input('promo_link')) : null,
            'cta_label' => $data['type'] === 'promo' ? ($data['cta_label'] ?? null) : null,
            'options' => $options,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.features.cards.edit', $card)
            ->with('success', 'Card updated.');
    }

    public function destroy(FeatureCard $card): RedirectResponse
    {
        $this->deleteStoredImage($card->image);
        foreach ((array) ($card->options['carousel_images'] ?? []) as $path) {
            $this->deleteStoredImage($path);
        }

        $card->delete();

        return redirect()->route('admin.features.cards.index')
            ->with('success', 'Card deleted.');
    }

    public function toggle(FeatureCard $card): RedirectResponse
    {
        $card->update(['is_active' => ! $card->is_active]);

        return redirect()->back()
            ->with('success', $card->is_active ? 'Card shown.' : 'Card hidden.');
    }

    public function move(FeatureCard $card, Request $request): RedirectResponse
    {
        $direction = (string) $request->string('direction');
        if (! in_array($direction, ['up', 'down'], true)) {
            abort(422);
        }

        $ordered = FeatureCard::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->pluck('id');

        $index = $ordered->search($card->id);
        if ($index === false) {
            return redirect()->back();
        }

        $target = $direction === 'up' ? $index - 1 : $index + 1;
        if ($target < 0 || $target >= $ordered->count()) {
            return redirect()->back();
        }

        DB::transaction(function () use ($ordered, $index, $target): void {
            $current = FeatureCard::lockForUpdate()->findOrFail($ordered[$index]);
            $other = FeatureCard::lockForUpdate()->findOrFail($ordered[$target]);

            $tmp = $current->sort_order;
            $current->update(['sort_order' => $other->sort_order]);
            $other->update(['sort_order' => $tmp]);
        });

        return redirect()->back()->with('success', 'Order updated.');
    }

    private function validated(Request $request, FeatureCard $card): array
    {
        $type = (string) $request->input('type');

        $rules = [
            'type' => ['required', 'string', 'in:'.implode(',', self::TYPES)],
            'title' => ['nullable', 'string', 'max:200'],
            'remove_promo_image' => ['sometimes', 'boolean'],
            'promo_link' => ['nullable', 'string', 'max:2048', 'regex:/^(https?:\\/\\/|\\/(?!\\/))/i'],
            'cta_label' => ['nullable', 'string', 'max:60'],
            'remove_carousel_image' => ['nullable', 'array'],
            'remove_carousel_image.*' => ['string', Rule::in((array) ($card->options['carousel_images'] ?? []))],
            'quote_author' => ['nullable', 'string', 'max:200'],
            'is_active' => ['nullable', 'boolean'],
        ];

        if ($type === 'promo') {
            $needsImage = ! $card->exists || ! $card->image || $request->boolean('remove_promo_image');
            $rules['promo_image'] = $needsImage
                ? ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048']
                : ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'];
        } else {
            $rules['promo_image'] = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'];
        }

        if ($type === 'carousel') {
            $rules['carousel_images'] = ['nullable', 'array', 'max:12'];
            $rules['carousel_images.*'] = ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'];
        }

        if ($type === 'youtube') {
            $rules['youtube'] = ['required', 'string', 'max:500'];
        }

        if ($type === 'quote') {
            $rules['quote'] = ['required', 'string', 'max:2000'];
        }

        $validated = $request->validate($rules);

        if ($type === 'carousel') {
            $existing = (array) ($card->options['carousel_images'] ?? []);
            $removed = array_intersect($existing, (array) $request->input('remove_carousel_image', []));
            $newCount = count($request->file('carousel_images', []));
            $total = count($existing) - count($removed) + $newCount;

            if ($total < 1 || $total > 12) {
                throw ValidationException::withMessages([
                    'carousel_images' => 'A carousel must contain between 1 and 12 images.',
                ]);
            }
        }

        return $validated;
    }

    private function collectOptions(Request $request, array $existing = []): array
    {
        $type = (string) $request->input('type');
        $options = [];

        if ($type === 'carousel') {
            $kept = [];
            $existing = (array) ($existing['carousel_images'] ?? []);
            $removed = (array) $request->input('remove_carousel_image', []);
            foreach ($existing as $path) {
                if (in_array($path, $removed, true)) {
                    $this->deleteStoredImage($path);
                } else {
                    $kept[] = $path;
                }
            }
            if ($request->hasFile('carousel_images')) {
                foreach ($request->file('carousel_images') as $file) {
                    $kept[] = $this->storeImage($file);
                }
            }
            $options['carousel_images'] = $kept;
        } elseif ($type === 'youtube') {
            $options['youtube'] = trim((string) $request->input('youtube'));
        } elseif ($type === 'quote') {
            $options['quote'] = trim((string) $request->input('quote'));
            $options['author'] = trim((string) $request->input('quote_author'));
        }

        return $options;
    }

    private function uploadPromoImage(Request $request): ?string
    {
        if (! $request->hasFile('promo_image')) {
            return null;
        }

        return $this->storeImage($request->file('promo_image'));
    }

    private function storeImage(UploadedFile $file): string
    {
        return '/storage/'.$file->store('site', 'public');
    }

    private function deleteStoredImage(?string $path): void
    {
        if ($path && str_starts_with($path, '/storage/')) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $path));
        }
    }
}
