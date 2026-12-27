<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fact;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule as ValidationRule;
use Illuminate\View\View;

class FactController extends Controller
{
    public function index(): View
    {
        $facts = Fact::orderBy('sort_order')->orderBy('code')->paginate(15);

        return view('admin.facts.index', compact('facts'));
    }

    public function create(): View
    {
        return view('admin.facts.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateFact($request);
        Fact::create($validated);

        return redirect()->route('admin.facts.index')
            ->with('sukses', 'Fakta berhasil ditambahkan.');
    }

    public function edit(Fact $fact): View
    {
        return view('admin.facts.edit', compact('fact'));
    }

    public function update(Request $request, Fact $fact): RedirectResponse
    {
        $validated = $this->validateFact($request, $fact);
        $fact->update($validated);

        return redirect()->route('admin.facts.index')
            ->with('sukses', 'Fakta berhasil diperbarui.');
    }

    public function destroy(Fact $fact): RedirectResponse
    {
        $fact->delete();

        return redirect()->route('admin.facts.index')
            ->with('sukses', 'Fakta berhasil dihapus.');
    }

    private function validateFact(Request $request, ?Fact $fact = null): array
    {
        return $request->validate([
            'code' => [
                'required',
                'string',
                'max:10',
                ValidationRule::unique('facts', 'code')->ignore($fact?->id),
            ],
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'in:usage,condition,budget'],
            'description' => ['nullable', 'string'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
        ], [
            'code.required' => 'Kode fakta wajib diisi.',
            'code.unique' => 'Kode fakta sudah digunakan.',
            'name.required' => 'Nama fakta wajib diisi.',
            'category.required' => 'Kategori fakta wajib dipilih.',
        ]);
    }
}
