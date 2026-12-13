<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class FeaturesController extends Controller
{
    public function edit(): View
    {
        return view('admin.features.edit', [
            'features' => [
                'image' => SiteSetting::get('features_image', '/nasir.jpg'),
                'image_alt' => SiteSetting::get('features_image_alt', ''),
                'name' => SiteSetting::get('features_name', ''),
                'title' => SiteSetting::get('features_title', ''),
                'title_enabled' => SiteSetting::get('features_title_enabled', '1') === '1',
                'eyebrow' => SiteSetting::get('features_eyebrow', 'Digital Growth Studio'),
                'description' => SiteSetting::get('features_description', ''),
                'content_enabled' => SiteSetting::get('features_content_enabled', '1'),
                'ticker_enabled' => SiteSetting::get('features_ticker_enabled', '1'),
                'ticker_text' => SiteSetting::get('features_ticker_text', 'Discover smarter digital growth with Nas Digital.'),
                'ticker_link' => SiteSetting::get('features_ticker_link', '/details'),
                'scroll_label' => SiteSetting::get('features_scroll_label', 'Scroll'),
                'swap_fab_enabled' => SiteSetting::get('features_swap_fab_enabled', '1') === '1',
                'swap_fab_label' => SiteSetting::get('features_swap_fab_label', 'Swap for Details'),
                'chatbot_enabled' => SiteSetting::get('features_chatbot_enabled', '1') === '1',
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
            ],
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'features_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_features_image' => ['sometimes', 'string'],
            'features_image_alt' => ['required', 'string', 'max:200'],
            'features_name' => ['required', 'string', 'max:100'],
            'features_title' => ['nullable', 'string', 'max:100'],
            'features_eyebrow' => ['nullable', 'string', 'max:100'],
            'features_description' => ['nullable', 'string', 'max:1000'],
            'features_content_enabled' => ['nullable', 'boolean'],
            'features_title_enabled' => ['nullable', 'boolean'],
            'features_ticker_enabled' => ['nullable', 'boolean'],
            'features_ticker_text' => ['nullable', 'string', 'max:220'],
            'features_ticker_link' => ['nullable', 'string', 'max:2048', 'regex:/^(https?:\\/\\/|\\/|mailto:)/i'],
            'features_scroll_label' => ['nullable', 'string', 'max:40'],
            'features_swap_fab_label' => ['nullable', 'string', 'max:40'],
            'features_chatbot_welcome' => ['nullable', 'string', 'max:500'],
            'features_chatbot_questions' => ['nullable', 'string', 'max:2000'],
        ]);

        $image = SiteSetting::get('features_image', '/nasir.jpg');

        if ($request->boolean('remove_features_image')) {
            $this->deleteStoredImage($image);
            $image = '/nasir.jpg';
        } elseif ($request->hasFile('features_image')) {
            $this->deleteStoredImage($image);
            $image = '/storage/'.$request->file('features_image')->store('site', 'public');
        }

        SiteSetting::set('features_image', $image);
        SiteSetting::set('features_image_alt', trim((string) $request->input('features_image_alt')));
        SiteSetting::set('features_name', trim((string) $request->input('features_name')));
        SiteSetting::set('features_title', trim((string) $request->input('features_title')));
        SiteSetting::set('features_eyebrow', trim(strip_tags((string) $request->input('features_eyebrow'))));
        SiteSetting::set('features_description', $this->sanitizeHtml(trim((string) $request->input('features_description'))));
        SiteSetting::set('features_content_enabled', $request->boolean('features_content_enabled') ? '1' : '0');
        SiteSetting::set('features_title_enabled', $request->boolean('features_title_enabled') ? '1' : '0');
        SiteSetting::set('features_ticker_enabled', $request->boolean('features_ticker_enabled') ? '1' : '0');
        SiteSetting::set('features_ticker_text', trim(strip_tags((string) $request->input('features_ticker_text'))));
        SiteSetting::set('features_ticker_link', trim((string) $request->input('features_ticker_link')));
        SiteSetting::set('features_scroll_label', trim(strip_tags((string) $request->input('features_scroll_label', ''))));
        SiteSetting::set('features_swap_fab_enabled', $request->boolean('features_swap_fab_enabled') ? '1' : '0');
        SiteSetting::set('features_swap_fab_label', trim(strip_tags((string) $request->input('features_swap_fab_label', ''))));
        SiteSetting::set('features_chatbot_enabled', $request->boolean('features_chatbot_enabled') ? '1' : '0');
        SiteSetting::set('features_chatbot_welcome', trim((string) $request->input('features_chatbot_welcome', '')));

        $questions = collect(preg_split('/\r\n|\r|\n/', (string) $request->input('features_chatbot_questions', '')))
            ->map(fn ($line) => trim($line))
            ->filter(fn ($line) => $line !== '')
            ->take(10)
            ->values()
            ->all();
        SiteSetting::setJson('features_chatbot_questions', $questions);

        return redirect()->route('admin.features.edit')
            ->with('success', 'Features page updated.');
    }

    public static function sectionSettings(): array
    {
        return [
            'pills_enabled' => SiteSetting::get('features_pills_enabled', '1') === '1',
            'cards_enabled' => SiteSetting::get('features_cards_enabled', '1') === '1',
            'cards_eyebrow' => SiteSetting::get('features_cards_eyebrow', 'Explore'),
            'cards_heading' => SiteSetting::get('features_cards_heading', 'Featured'),
            'contact_enabled' => SiteSetting::get('features_contact_enabled', '1') === '1',
            'contact_title' => SiteSetting::get('features_contact_title', 'Get in Touch'),
            'contact_subtitle' => SiteSetting::get("features_contact_subtitle", "Have a project in mind or need assistance? We're here to help."),
            'contact_button' => SiteSetting::get('features_contact_button', 'Start a Conversation'),
            'chatbot_enabled' => SiteSetting::get('features_chatbot_enabled', '1') === '1',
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
            'swap_fab_enabled' => SiteSetting::get('features_swap_fab_enabled', '1') === '1',
            'swap_fab_label' => SiteSetting::get('features_swap_fab_label', 'Swap for Details'),
            'scroll_label' => SiteSetting::get('features_scroll_label', 'Scroll'),
        ];
    }

    public function pills(): View
    {
        return view('admin.features.pills', [
            'pills' => SiteSetting::getJson('pills'),
            'pills_enabled' => SiteSetting::get('features_pills_enabled', '1') === '1',
        ]);
    }

    public function updatePills(Request $request): RedirectResponse
    {
        $request->validate([
            'pills' => ['nullable', 'array', 'max:10'],
            'pills.*.label' => ['nullable', 'string', 'max:200'],
            'pills.*.url' => ['nullable', 'string', 'max:500', 'regex:/^(https?:\/\/|\/|mailto:)/i'],
            'pills.*.icon' => ['nullable', 'string', 'max:100'],
        ]);

        $pills = collect($request->input('pills', []))
            ->filter(fn ($row) => trim((string) ($row['label'] ?? '')) !== '')
            ->map(fn ($row) => [
                'label' => trim((string) $row['label']),
                'url' => trim((string) $row['url'] ?? ''),
                'icon' => trim((string) $row['icon'] ?? ''),
            ])
            ->values()
            ->all();

        SiteSetting::setJson('pills', $pills);
        SiteSetting::set('features_pills_enabled', $request->boolean('pills_enabled') ? '1' : '0');

        return redirect()->route('admin.features.pills')
            ->with('success', 'Pills updated.');
    }

    protected function deleteStoredImage(string $path): void
    {
        if ($path !== '/nasir.jpg' && str_starts_with($path, '/storage/')) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $path));
        }
    }

    protected function sanitizeHtml(string $html): string
    {
        $clean = strip_tags($html, '<a><b><strong><i><em><u><s><br><p><span>');
        $clean = preg_replace('/\son\w+\s*=\s*("[^"]*"|\'[^\']*\')/i', '', $clean);
        $clean = preg_replace('/href\s*=\s*(["\'])\s*(javascript:|data:text\/html)/i', 'href=$1#', $clean);

        return $clean ?: '';
    }
}
