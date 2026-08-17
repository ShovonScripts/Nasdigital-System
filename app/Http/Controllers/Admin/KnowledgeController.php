<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KnowledgeEntry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KnowledgeController extends Controller
{
    public function index(): View
    {
        $entries = KnowledgeEntry::orderBy('category')->paginate(20);

        return view('admin.knowledge.index', compact('entries'));
    }

    public function create(): View
    {
        return view('admin.knowledge.form', [
            'entry' => new KnowledgeEntry(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validate($request);

        KnowledgeEntry::create($data);

        return redirect()->route('admin.knowledge.index')
            ->with('success', 'Knowledge entry created.');
    }

    public function edit(KnowledgeEntry $entry): View
    {
        return view('admin.knowledge.form', compact('entry'));
    }

    public function update(Request $request, KnowledgeEntry $entry): RedirectResponse
    {
        $data = $this->validate($request);

        $entry->update($data);

        return redirect()->route('admin.knowledge.index')
            ->with('success', 'Knowledge entry updated.');
    }

    public function destroy(KnowledgeEntry $entry): RedirectResponse
    {
        $entry->delete();

        return redirect()->route('admin.knowledge.index')
            ->with('success', 'Knowledge entry deleted.');
    }

    private function validate(Request $request): array
    {
        return $request->validate([
            'category' => ['required', 'string', 'max:100'],
            'content' => ['required', 'string'],
            'keywords' => ['nullable', 'string'],
            'active' => ['sometimes', Rule::in(['0', '1', 0, 1, true, false])],
        ]) + ['active' => $request->boolean('active')];
    }
}