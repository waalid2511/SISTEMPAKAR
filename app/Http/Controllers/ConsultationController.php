<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use App\Models\ConsultationResult;
use App\Models\Fact;
use App\Services\ForwardChainingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ConsultationController extends Controller
{
    public function __construct(
        private readonly ForwardChainingService $forwardChaining
    ) {}

    public function create(): View
    {
        $facts = Fact::orderBy('sort_order')->orderBy('code')->get();

        return view('consultation.form', [
            'usageFacts' => $facts->where('category', 'usage')->values(),
            'conditionFacts' => $facts->where('category', 'condition')->values(),
            'budgetFacts' => $facts->where('category', 'budget')->values(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'user_name' => ['nullable', 'string', 'max:100'],
            'facts' => ['nullable', 'array'],
            'facts.*' => ['integer', 'exists:facts,id'],
            'budget_fact_id' => ['nullable', 'integer', 'exists:facts,id'],
        ], [
            'facts.*.exists' => 'Fakta yang dipilih tidak valid.',
            'budget_fact_id.exists' => 'Pilihan anggaran tidak valid.',
        ]);

        $selectedIds = collect($validated['facts'] ?? []);
        if (! empty($validated['budget_fact_id'])) {
            $selectedIds->push((int) $validated['budget_fact_id']);
        }
        $selectedIds = $selectedIds->map(fn ($id) => (int) $id)->unique()->values()->all();

        $evaluation = $this->forwardChaining->evaluate($selectedIds);

        $consultation = DB::transaction(function () use ($validated, $selectedIds, $evaluation) {
            $consultation = Consultation::create([
                'session_code' => 'KSL-' . strtoupper(Str::random(8)),
                'user_name' => $validated['user_name'] ?? null,
                'has_recommendation' => $evaluation['has_recommendation'],
                'final_processor' => $evaluation['specifications']['processor'],
                'final_ram' => $evaluation['specifications']['ram'],
                'final_storage' => $evaluation['specifications']['storage'],
                'final_gpu' => $evaluation['specifications']['gpu'],
                'notes_summary' => $evaluation['notes']->map(fn ($note) => [
                    'code' => $note->code,
                    'title' => $note->title,
                    'description' => $note->description,
                ])->values()->all(),
                'triggered_rules' => $evaluation['triggered_rules'],
            ]);

            if (! empty($selectedIds)) {
                $consultation->facts()->attach($selectedIds);
            }

            $recordedHypotheses = [];
            foreach ($evaluation['triggered_rules'] as $triggered) {
                if (isset($recordedHypotheses[$triggered['hypothesis_id']])) {
                    continue;
                }
                $recordedHypotheses[$triggered['hypothesis_id']] = true;

                ConsultationResult::create([
                    'consultation_id' => $consultation->id,
                    'hypothesis_id' => $triggered['hypothesis_id'],
                    'rule_id' => $triggered['rule_id'],
                ]);
            }

            return $consultation;
        });

        return redirect()->route('consultation.show', $consultation->session_code);
    }

    public function show(string $sessionCode): View
    {
        $consultation = Consultation::with([
            'facts' => fn ($q) => $q->orderBy('sort_order')->orderBy('code'),
            'results.hypothesis',
            'results.rule',
        ])->where('session_code', $sessionCode)->firstOrFail();

        $hypotheses = $consultation->results
            ->pluck('hypothesis')
            ->filter()
            ->unique('id')
            ->sortBy('code')
            ->values();

        return view('consultation.result', [
            'consultation' => $consultation,
            'specHypotheses' => $hypotheses->where('is_note', false)->values(),
            'noteHypotheses' => $hypotheses->where('is_note', true)->values(),
        ]);
    }
}
