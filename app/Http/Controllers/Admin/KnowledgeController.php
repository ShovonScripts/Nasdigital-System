<?php

namespace App\Http\Controllers\Admin;

 use App\Http\Controllers\Controller;
 use App\Models\KnowledgeEntry;
 use Illuminate\Http\RedirectResponse;
 use Illuminate\Http\Request;
 use Illuminate\Support\Facades\DB;
 use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KnowledgeController extends Controller
{
    public function index(Request $request): View
    {
        $query = KnowledgeEntry::query();

        if ($request->filled('q')) {
            $search = $request->string('q');
            $query->where(function ($q) use ($search) {
                $q->where('category', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%")
                    ->orWhere('keywords', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->string('category'));
        }

        if ($request->filled('status')) {
            $query->where('active', (string) $request->string('status') === 'active');
        }

        $entries = $query->orderBy('sort_order')->orderBy('id')->paginate(15)->withQueryString();

        $categories = KnowledgeEntry::query()
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('admin.knowledge.index', compact('entries', 'categories'));
    }

    public function create(): View
    {
        return view('admin.knowledge.form', [
            'knowledge' => new KnowledgeEntry,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validate($request);

        $data['sort_order'] = (KnowledgeEntry::max('sort_order') ?? 0) + 1;

        KnowledgeEntry::create($data);

        return redirect()->route('admin.knowledge.index')
            ->with('success', 'Knowledge entry created.');
    }

    public function edit(KnowledgeEntry $knowledge): View
    {
        return view('admin.knowledge.form', compact('knowledge'));
    }

    public function update(Request $request, KnowledgeEntry $knowledge): RedirectResponse
    {
        $data = $this->validate($request);

        $knowledge->update($data);

        return redirect()->route('admin.knowledge.index')
            ->with('success', 'Knowledge entry updated.');
    }

    public function destroy(KnowledgeEntry $knowledge): RedirectResponse
    {
        $knowledge->delete();

        return redirect()->route('admin.knowledge.index')
            ->with('success', 'Knowledge entry deleted.');
    }

    public function move(KnowledgeEntry $knowledge, Request $request): RedirectResponse
    {
        $direction = (string) $request->string('direction');
        if (! in_array($direction, ['up', 'down'], true)) {
            abort(422);
        }

        $ordered = KnowledgeEntry::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->pluck('id');

        $index = $ordered->search($knowledge->id);
        if ($index === false) {
            return redirect()->back();
        }

        $target = $direction === 'up' ? $index - 1 : $index + 1;
        if ($target < 0 || $target >= $ordered->count()) {
            return redirect()->back();
        }

        DB::transaction(function () use ($ordered, $index, $target): void {
            $current = KnowledgeEntry::lockForUpdate()->findOrFail($ordered[$index]);
            $other = KnowledgeEntry::lockForUpdate()->findOrFail($ordered[$target]);

            $tmp = $current->sort_order;
            $current->update(['sort_order' => $other->sort_order]);
            $other->update(['sort_order' => $tmp]);
        });

        return redirect()->back()->with('success', 'Order updated.');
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
