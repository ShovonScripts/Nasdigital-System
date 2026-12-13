<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
 use App\Models\SiteLink;
 use App\Models\SiteSetting;
 use Illuminate\Http\RedirectResponse;
 use Illuminate\Http\Request;
 use Illuminate\Support\Facades\DB;
 use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SiteContentController extends Controller
{
    public function redirectToHero(): RedirectResponse
    {
        return redirect()->route('admin.site-content.hero');
    }

    public static function sectionSettings(): array
    {
        $on = fn (string $key) => SiteSetting::get($key, '1') === '1';

        return [
            'hero_enabled' => $on('details_hero_enabled'),
            'title_enabled' => $on('details_title_enabled'),
            'subtitle_enabled' => $on('details_subtitle_enabled'),
            'links_enabled' => $on('details_links_enabled'),
            'socials_enabled' => $on('details_socials_enabled'),
            'coffee_enabled' => (bool) SiteSetting::get('coffee_enabled', true),
            'chatbot_enabled' => $on('features_chatbot_enabled'),
            'chatbot_welcome' => SiteSetting::get('features_chatbot_welcome', "Hello! I'm Mr. Nas's AI Assistant. How can I help you today? Feel free to ask me about his businesses, services, training programs, or anything else about Nas Digital."),
            'chatbot_questions' => SiteSetting::getJson('features_chatbot_questions', [
                'Who is Mr. Nas?',
                'Tell me about Nas Digital.',
                'What is NasHub?',
                'How can you help my business?',
                'Can you build my website?',
                'How do I contact Mr. Nas?',
                'Can I schedule a consultation?',
            ]),
        ];
    }

    public function updateSections(Request $request): RedirectResponse
    {
        foreach (['details_hero_enabled', 'details_title_enabled', 'details_subtitle_enabled', 'details_links_enabled', 'details_socials_enabled'] as $key) {
            SiteSetting::set($key, $request->boolean($key) ? '1' : '0');
        }

        return redirect()->route('admin.site-content.hero')
            ->with('success', 'Details page sections updated.');
    }

    public function hero(): View
    {
        $heroSlides = SiteSetting::getJson('hero_slides');
        if (empty($heroSlides)) {
            $heroSlides = [];
        }

        return view('admin.site-content.hero', [
            'heroSlides' => $heroSlides,
            'sections' => self::sectionSettings(),
            'heroTitle' => SiteSetting::get('hero_title', ''),
        ]);
    }

    public function updateHero(Request $request): RedirectResponse
    {
        $request->validate([
            'slide_image' => ['nullable', 'array', 'max:10'],
            'slide_image.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'slide_alt' => ['nullable', 'array', 'max:10'],
            'slide_alt.*' => ['nullable', 'string', 'max:200'],
            'slide_link' => ['nullable', 'array', 'max:10'],
            'slide_link.*' => ['nullable', 'string', 'max:500', 'regex:/^(https?:\/\/|\/|mailto:)/i'],
            'remove_slide' => ['nullable', 'array'],
            'hero_title' => ['nullable', 'string', 'max:100'],
            'subtitle_html' => ['nullable', 'string', 'max:5000'],
        ]);

        // Handle hero slides
        $existingSlides = SiteSetting::getJson('hero_slides');
        if (empty($existingSlides)) {
            $existingSlides = [];
        }

        $removeIndices = array_map('intval', $request->input('remove_slide', []));
        $slideImages = $request->file('slide_image') ?? [];
        $slideAlts = $request->input('slide_alt', []);
        $slideLinks = $request->input('slide_link', []);

        $newSlides = [];
        foreach ($existingSlides as $i => $slide) {
            if (in_array($i, $removeIndices, true)) {
                $this->deleteStoredImage($slide['image'] ?? '');

                continue;
            }
            $newSlides[] = $slide;
        }

        // Iterate over the ACTUAL keys present in the upload array.
        // Laravel drops empty file inputs and re-keys nothing, so the array
        // may be sparse (e.g. [1 => uploaded new slide] when the existing
        // "replace" input at position 0 was left empty). A contiguous 0..n
        // for-loop would skip those, silently dropping new slides.
        foreach ($slideImages as $i => $file) {
            if ($file instanceof \Illuminate\Http\UploadedFile && $file->isValid()) {
                $path = '/storage/'.$file->store('site', 'public');
                $newSlides[] = [
                    'image' => $path,
                    'alt' => trim((string) ($slideAlts[$i] ?? '')),
                    'link' => trim((string) ($slideLinks[$i] ?? '')),
                ];
            }
        }

        SiteSetting::setJson('hero_slides', $newSlides);
        SiteSetting::set('hero_title', trim(strip_tags((string) $request->input('hero_title', ''))));
        SiteSetting::set('subtitle_html', $this->sanitizeHtml(trim((string) $request->input('subtitle_html', ''))));

        return redirect()->route('admin.site-content.hero')
            ->with('success', 'Banner slides updated.');
    }

    public function socials(): View
    {
        return view('admin.site-content.socials', [
            'socials' => SiteSetting::getJson('social_links'),
        ]);
    }

    public function updateSocials(Request $request): RedirectResponse
    {
        $request->validate([
            'social_links' => ['nullable', 'array', 'max:12'],
            'social_links.*.label' => ['nullable', 'string', 'max:200'],
            'social_links.*.url' => ['nullable', 'string', 'max:500', 'regex:/^(https?:\/\/|\/|mailto:)/i'],
            'social_links.*.icon' => ['nullable', 'string', 'max:100'],
        ]);

        $socials = collect($request->input('social_links', []))
            ->filter(fn ($row) => trim((string) ($row['label'] ?? '')) !== '')
            ->map(fn ($row) => [
                'label' => trim((string) $row['label']),
                'url' => trim((string) ($row['url'] ?? '')),
                'icon' => trim((string) ($row['icon'] ?? '')),
            ])
            ->values()
            ->all();

        SiteSetting::setJson('social_links', $socials);

        return redirect()->route('admin.site-content.socials')
            ->with('success', 'Social links updated.');
    }

    public function coffee(): View
    {
        return view('admin.site-content.coffee', [
            'coffee_enabled' => (bool) SiteSetting::get('coffee_enabled', true),
        ]);
    }

    public function updateCoffee(Request $request): RedirectResponse
    {
        $request->validate([
            'coffee_enabled' => ['sometimes', 'string'],
        ]);

        SiteSetting::set('coffee_enabled', $request->boolean('coffee_enabled') ? '1' : '0');

        return redirect()->route('admin.site-content.coffee')
            ->with('success', $request->boolean('coffee_enabled') ? 'Coffee support section enabled.' : 'Coffee support section hidden.');
    }

    public function indexLinks(): View
    {
        return view('admin.site-content.links', [
            'links' => SiteLink::query()
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
        ]);
    }

    public function createLink(): View
    {
        return view('admin.site-content.links-form', [
            'siteLink' => new SiteLink,
        ]);
    }

    public function storeLink(Request $request): RedirectResponse
    {
        $data = $this->validateLink($request);
        $data['is_active'] = $request->boolean('is_active');

        $data['sort_order'] = (SiteLink::max('sort_order') ?? 0) + 1;

        SiteLink::create($data);

        return redirect()->route('admin.site-content.links.index')
            ->with('success', 'Link card created.');
    }

    public function editLink(SiteLink $siteLink): View
    {
        return view('admin.site-content.links-form', compact('siteLink'));
    }

    public function updateLink(Request $request, SiteLink $siteLink): RedirectResponse
    {
        $data = $this->validateLink($request);
        $data['is_active'] = $request->boolean('is_active');

        $siteLink->update($data);

        return redirect()->route('admin.site-content.links.index')
            ->with('success', 'Link card updated.');
    }

    public function destroyLink(SiteLink $siteLink): RedirectResponse
    {
        $siteLink->delete();

        return redirect()->route('admin.site-content.links.index')
            ->with('success', 'Link card deleted.');
    }

    public function moveLink(SiteLink $siteLink, Request $request): RedirectResponse
    {
        $direction = (string) $request->string('direction');
        if (! in_array($direction, ['up', 'down'], true)) {
            abort(422);
        }

        $ordered = SiteLink::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->pluck('id');

        $index = $ordered->search($siteLink->id);
        if ($index === false) {
            return redirect()->back();
        }

        $target = $direction === 'up' ? $index - 1 : $index + 1;
        if ($target < 0 || $target >= $ordered->count()) {
            return redirect()->back();
        }

        DB::transaction(function () use ($ordered, $index, $target): void {
            $current = SiteLink::lockForUpdate()->findOrFail($ordered[$index]);
            $other = SiteLink::lockForUpdate()->findOrFail($ordered[$target]);

            $tmp = $current->sort_order;
            $current->update(['sort_order' => $other->sort_order]);
            $other->update(['sort_order' => $tmp]);
        });

        return redirect()->back()->with('success', 'Order updated.');
    }

    private function validateLink(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'sub' => ['nullable', 'string', 'max:200'],
            'url' => ['required', 'string', 'max:500', 'regex:/^(https?:\/\/|\/|mailto:)/i'],
            'about' => ['nullable', 'string', 'max:2000'],
            'icon' => ['nullable', 'string', 'max:100'],
            'is_active' => ['nullable', 'boolean'],
        ]);
    }

    public function toggleLink(SiteLink $siteLink): RedirectResponse
    {
        $siteLink->update(['is_active' => ! $siteLink->is_active]);

        return redirect()->back()
            ->with('success', $siteLink->is_active ? 'Link card shown.' : 'Link card hidden.');
    }

    private function deleteStoredImage(string $path): void
    {
        if (str_starts_with($path, '/storage/')) {
            Storage::disk('public')->delete(substr($path, 9));
        }
    }

    private function sanitizeHtml(string $html): string
    {
        $clean = strip_tags($html, '<a><b><strong><i><em><u><s><br><p><span>');
        $clean = preg_replace('/\son\w+\s*=\s*("[^"]*"|\'[^\']*\')/i', '', $clean);
        $clean = preg_replace('/href\s*=\s*(["\'])\s*(javascript:|data:text\/html)/i', 'href=$1#', $clean);

        return $clean ?: '';
    }
}
