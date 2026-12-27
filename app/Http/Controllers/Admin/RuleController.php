<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fact;
use App\Models\Hypothesis;
use App\Models\Rule;
use App\Models\RuleCondition;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule as ValidationRule;
use Illuminate\View\View;

class RuleController extends Controller
{
    public function index(): View
    {
        $rules = Rule::with(['hypothesis', 'conditions.fact'])
            ->orderBy('code')
            ->paginate(15);

        return view('admin.rules.index', compact('rules'));
    }

    public function create(): View
    {
        return view('admin.rules.create', [
            'facts' => Fact::orderBy('sort_order')->orderBy('code')->get(),
            'hypotheses' => Hypothesis::orderBy('code')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateRule($request);

        DB::transaction(function () use ($validated, $request) {
            $rule = Rule::create([
                'code' => $validated['code'],
                'hypothesis_id' => $validated['hypothesis_id'],
                'description' => $validated['description'] ?? null,
                'needs_expert_validation' => $request->boolean('needs_expert_validation'),
                'is_active' => $request->boolean('is_active', true),
            ]);

            $this->syncConditions($rule, $validated['conditions']);
        });

        return redirect()->route('admin.rules.index')
            ->with('sukses', 'Aturan berhasil ditambahkan.');
    }

    public function edit(Rule $rule): View
    {
        $rule->load('conditions.fact');

        return view('admin.rules.edit', [
            'rule' => $rule,
            'facts' => Fact::orderBy('sort_order')->orderBy('code')->get(),
            'hypotheses' => Hypothesis::orderBy('code')->get(),
        ]);
    }

    public function update(Request $request, Rule $rule): RedirectResponse
    {
        $validated = $this->validateRule($request, $rule);

        DB::transaction(function () use ($rule, $validated, $request) {
            $rule->update([
                'code' => $validated['code'],
                'hypothesis_id' => $validated['hypothesis_id'],
                'description' => $validated['description'] ?? null,
                'needs_expert_validation' => $request->boolean('needs_expert_validation'),
                'is_active' => $request->boolean('is_active'),
            ]);

            $this->syncConditions($rule, $validated['conditions']);
        });

        return redirect()->route('admin.rules.index')
            ->with('sukses', 'Aturan berhasil diperbarui.');
    }

    public function destroy(Rule $rule): RedirectResponse
    {
        $rule->delete();

        return redirect()->route('admin.rules.index')
            ->with('sukses', 'Aturan berhasil dihapus.');
    }

    public function toggleValidation(Rule $rule): RedirectResponse
    {
        $rule->update([
            'needs_expert_validation' => ! $rule->needs_expert_validation,
        ]);

        $status = $rule->needs_expert_validation
            ? 'ditandai perlu validasi pakar'
            : 'ditandai sudah tervalidasi';

        return back()->with('sukses', "Aturan {$rule->code} {$status}.");
    }

    private function validateRule(Request $request, ?Rule $rule = null): array
    {
        return $request->validate([
            'code' => [
                'required',
                'string',
                'max:10',
                ValidationRule::unique('rules', 'code')->ignore($rule?->id),
            ],
            'hypothesis_id' => ['required', 'integer', 'exists:hypotheses,id'],
            'description' => ['nullable', 'string', 'max:255'],
            'needs_expert_validation' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'conditions' => ['required', 'array', 'min:1'],
            'conditions.*.fact_id' => ['required', 'integer', 'distinct', 'exists:facts,id'],
            'conditions.*.is_negated' => ['nullable', 'boolean'],
        ], [
            'code.required' => 'Kode aturan wajib diisi.',
            'code.unique' => 'Kode aturan sudah digunakan.',
            'hypothesis_id.required' => 'Hipotesis hasil (THEN) wajib dipilih.',
            'conditions.required' => 'Minimal harus ada satu kondisi (IF).',
            'conditions.*.fact_id.distinct' => 'Fakta pada kondisi aturan tidak boleh duplikat.',
        ]);
    }

    private function syncConditions(Rule $rule, array $conditions): void
    {
        $rule->conditions()->delete();

        foreach ($conditions as $condition) {
            RuleCondition::create([
                'rule_id' => $rule->id,
                'fact_id' => $condition['fact_id'],
                'is_negated' => ! empty($condition['is_negated']),
            ]);
        }
    }
}
