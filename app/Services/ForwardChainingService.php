<?php

namespace App\Services;

use App\Models\Fact;
use App\Models\Hypothesis;
use App\Models\Rule;
use Illuminate\Support\Collection;

class ForwardChainingService
{
    /**
     * Jalankan proses inferensi Forward Chaining berdasarkan ID fakta yang dipilih pengguna.
     *
     * @param  array<int, int|string>  $selectedFactIds
     * @return array{
     *     selected_facts: Collection<int, Fact>,
     *     triggered_rules: array<int, array<string, mixed>>,
     *     hypotheses: Collection<int, Hypothesis>,
     *     notes: Collection<int, Hypothesis>,
     *     specifications: array{processor: ?string, ram: ?string, storage: ?string, gpu: ?string},
     *     has_recommendation: bool,
     *     has_hardware_spec: bool
     * }
     */
    public function evaluate(array $selectedFactIds): array
    {
        $factIdSet = collect($selectedFactIds)
            ->map(fn ($id) => (int) $id)
            ->filter(fn (int $id) => $id > 0)
            ->unique()
            ->values();

        $selectedFacts = Fact::whereIn('id', $factIdSet)
            ->orderBy('sort_order')
            ->orderBy('code')
            ->get();

        $factLookup = $factIdSet->flip();

        $rules = Rule::with(['conditions.fact', 'hypothesis'])
            ->where('is_active', true)
            ->orderBy('code')
            ->get();

        $triggeredRules = [];
        $uniqueHypotheses = collect();

        foreach ($rules as $rule) {
            if ($rule->conditions->isEmpty() || ! $rule->hypothesis) {
                continue;
            }

            if (! $this->isRuleSatisfied($rule, $factLookup)) {
                continue;
            }

            $triggeredRules[] = [
                'rule_id' => $rule->id,
                'code' => $rule->code,
                'expression' => $rule->expression,
                'hypothesis_id' => $rule->hypothesis->id,
                'hypothesis_code' => $rule->hypothesis->code,
                'hypothesis_title' => $rule->hypothesis->title,
                'needs_expert_validation' => (bool) $rule->needs_expert_validation,
            ];

            if (! $uniqueHypotheses->has($rule->hypothesis->id)) {
                $uniqueHypotheses->put($rule->hypothesis->id, $rule->hypothesis);
            }
        }

        $hypotheses = $uniqueHypotheses->sortBy('code')->values();
        $specHypotheses = $hypotheses->where('is_note', false)->values();
        $notes = $hypotheses->where('is_note', true)->values();

        $specifications = $this->aggregateSpecifications($specHypotheses);
        $hasHardwareSpec = collect($specifications)->filter()->isNotEmpty();

        return [
            'selected_facts' => $selectedFacts,
            'triggered_rules' => $triggeredRules,
            'hypotheses' => $hypotheses,
            'notes' => $notes,
            'specifications' => $specifications,
            'has_recommendation' => count($triggeredRules) > 0,
            'has_hardware_spec' => $hasHardwareSpec,
        ];
    }

    /**
     * Periksa apakah seluruh kondisi pada aturan terpenuhi oleh fakta pengguna.
     */
    private function isRuleSatisfied(Rule $rule, Collection $factLookup): bool
    {
        foreach ($rule->conditions as $condition) {
            $factPresent = $factLookup->has($condition->fact_id);

            if ($condition->is_negated && $factPresent) {
                return false;
            }

            if (! $condition->is_negated && ! $factPresent) {
                return false;
            }
        }

        return true;
    }

    /**
     * Gabungkan spesifikasi dari beberapa hipotesis dengan mengambil tingkat tertinggi per komponen.
     *
     * @param  Collection<int, Hypothesis>  $specHypotheses
     * @return array{processor: ?string, ram: ?string, storage: ?string, gpu: ?string}
     */
    private function aggregateSpecifications(Collection $specHypotheses): array
    {
        $processorTier = 0;
        $processorSpec = null;

        $ramGb = 0;
        $ramSpec = null;

        $storageGb = 0;
        $storageSpec = null;

        $gpuTier = 0;
        $gpuSpec = null;

        foreach ($specHypotheses as $hypothesis) {
            if ($hypothesis->processor_tier > $processorTier && $hypothesis->processor_spec) {
                $processorTier = $hypothesis->processor_tier;
                $processorSpec = $hypothesis->processor_spec;
            }

            if ($hypothesis->ram_gb > $ramGb && $hypothesis->ram_spec) {
                $ramGb = $hypothesis->ram_gb;
                $ramSpec = $hypothesis->ram_spec;
            }

            if ($hypothesis->storage_gb > $storageGb && $hypothesis->storage_spec) {
                $storageGb = $hypothesis->storage_gb;
                $storageSpec = $hypothesis->storage_spec;
            }

            if ($hypothesis->gpu_tier > $gpuTier && $hypothesis->gpu_spec) {
                $gpuTier = $hypothesis->gpu_tier;
                $gpuSpec = $hypothesis->gpu_spec;
            }
        }

        return [
            'processor' => $processorSpec,
            'ram' => $ramSpec,
            'storage' => $storageSpec,
            'gpu' => $gpuSpec,
        ];
    }
}
