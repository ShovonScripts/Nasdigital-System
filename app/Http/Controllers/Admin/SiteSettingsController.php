<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SiteSettingsController extends Controller
{
    protected array $keys = [
        'site_name',
        'site_tagline',
        'footer_copyright',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'meta_author',
        'google_analytics_id',
        'contact_notify_email',
    ];

    public function edit(): View
    {
        $settings = collect($this->keys)
            ->mapWithKeys(fn (string $key) => [$key => SiteSetting::get($key, '')])
            ->put('favicon', SiteSetting::get('favicon', '/fav.png'));

        return view('admin.site-settings.edit', [
            'settings' => $settings,
            'adminEmail' => auth()->user()->email,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'site_name' => ['required', 'string', 'max:120'],
            'site_tagline' => ['nullable', 'string', 'max:200'],
            'favicon' => ['nullable', 'file', 'mimes:png,ico,jpg,jpeg,webp', 'max:1024'],
            'remove_favicon' => ['sometimes', 'string'],
            'footer_copyright' => ['nullable', 'string', 'max:200'],
            'meta_title' => ['nullable', 'string', 'max:180'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'meta_keywords' => ['nullable', 'string', 'max:500'],
            'meta_author' => ['nullable', 'string', 'max:120'],
            'google_analytics_id' => ['nullable', 'string', 'max:60'],
            'contact_notify_email' => ['nullable', 'email', 'max:150'],
        ]);

        $this->updateAdminAccess($request);

        $favicon = SiteSetting::get('favicon', '/fav.png');

        if ($request->boolean('remove_favicon')) {
            $this->deleteStoredIcon($favicon);
            $favicon = '/fav.png';
        } elseif ($request->hasFile('favicon')) {
            $this->deleteStoredIcon($favicon);
            $favicon = '/storage/'.$request->file('favicon')->store('site', 'public');
        }

        SiteSetting::set('favicon', $favicon);

        foreach ($this->keys as $key) {
            SiteSetting::set($key, trim((string) $request->input($key)));
        }

        return redirect()->route('admin.site-settings.edit')
            ->with('success', 'Site settings updated.');
    }

    protected function updateAdminAccess(Request $request): void
    {
        $admin = auth()->user();

        $email = strtolower(trim((string) $request->input('admin_email')));
        $password = (string) $request->input('password');

        $emailChanged = $email !== '' && $email !== strtolower($admin->email);
        $passwordSet = $password !== '';

        if (! $emailChanged && ! $passwordSet) {
            return;
        }

        $rules = [
            'current_password' => ['required', 'string'],
        ];

        if ($emailChanged) {
            $rules['admin_email'] = ['required', 'email', 'max:200', 'unique:users,email,'.$admin->id];
        }

        if ($passwordSet) {
            $rules['password'] = ['required', 'string', 'min:8', 'confirmed'];
        }

        $request->validate($rules);

        if (! Hash::check((string) $request->input('current_password'), $admin->password)) {
            throw ValidationException::withMessages([
                'current_password' => 'The current password is incorrect.',
            ]);
        }

        if ($emailChanged) {
            $admin->email = $email;
        }

        if ($passwordSet) {
            $admin->password = Hash::make($password);
        }

        $admin->save();
    }

    protected function deleteStoredIcon(string $path): void
    {
        if ($path !== '/fav.png' && str_starts_with($path, '/storage/')) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $path));
        }
    }
}
