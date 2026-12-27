<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hypothesis;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule as ValidationRule;
use Illuminate\View\View;

class HypothesisController extends Controller
{
    public function index(): View
    {
        $hypotheses = Hypothesis::orderBy('code')->paginate(15);

        return view('admin.hypotheses.index', compact('hypotheses'));
    }

    public function create(): View
    {
        return view('admin.hypotheses.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateHypothesis($request);
        Hypothesis::create($validated);

        return redirect()->route('admin.hypotheses.index')
            ->with('sukses', 'Hipotesis berhasil ditambahkan.');
    }

    public function edit(Hypothesis $hypothesis): View
    {
        return view('admin.hypotheses.edit', compact('hypothesis'));
    }

    public function update(Request $request, Hypothesis $hypothesis): RedirectResponse
    {
        $validated = $this->validateHypothesis($request, $hypothesis);
        $hypothesis->update($validated);

        return redirect()->route('admin.hypotheses.index')
            ->with('sukses', 'Hipotesis berhasil diperbarui.');
    }

    public function destroy(Hypothesis $hypothesis): RedirectResponse
    {
        $hypothesis->delete();

        return redirect()->route('admin.hypotheses.index')
            ->with('sukses', 'Hipotesis berhasil dihapus.');
    }

    private function validateHypothesis(Request $request, ?Hypothesis $hypothesis = null): array
    {
        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:10',
                ValidationRule::unique('hypotheses', 'code')->ignore($hypothesis?->id),
            ],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'is_note' => ['nullable', 'boolean'],
            'processor_tier' => ['required', 'integer', 'min:0', 'max:10'],
            'processor_spec' => ['nullable', 'string', 'max:255'],
            'ram_gb' => ['required', 'integer', 'min:0', 'max:512'],
            'ram_spec' => ['nullable', 'string', 'max:255'],
            'storage_gb' => ['required', 'integer', 'min:0', 'max:10000'],
            'storage_spec' => ['nullable', 'string', 'max:255'],
            'gpu_tier' => ['required', 'integer', 'min:0', 'max:10'],
            'gpu_spec' => ['nullable', 'string', 'max:255'],
        ], [
            'code.required' => 'Kode hipotesis wajib diisi.',
            'code.unique' => 'Kode hipotesis sudah digunakan.',
            'title.required' => 'Judul hipotesis wajib diisi.',
            'description.required' => 'Deskripsi hipotesis wajib diisi.',
        ]);

        $validated['is_note'] = $request->boolean('is_note');

        return $validated;
    }
}
