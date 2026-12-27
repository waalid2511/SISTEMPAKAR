<?php

namespace Database\Seeders;

use App\Models\Fact;
use App\Models\Hypothesis;
use App\Models\Rule;
use App\Models\RuleCondition;
use Illuminate\Database\Seeder;

class RuleSeeder extends Seeder
{
    public function run(): void
    {
        $facts = Fact::pluck('id', 'code');
        $hypotheses = Hypothesis::pluck('id', 'code');

        $rules = [
            [
                'code' => 'R01',
                'hypothesis' => 'H01',
                'needs_expert_validation' => false,
                'conditions' => [
                    ['fact' => 'F01', 'is_negated' => false],
                    ['fact' => 'F07', 'is_negated' => false],
                ],
            ],
            [
                'code' => 'R02',
                'hypothesis' => 'H02',
                'needs_expert_validation' => false,
                'conditions' => [
                    ['fact' => 'F02', 'is_negated' => false],
                    ['fact' => 'F07', 'is_negated' => false],
                ],
            ],
            [
                'code' => 'R03',
                'hypothesis' => 'H03',
                'needs_expert_validation' => false,
                'conditions' => [
                    ['fact' => 'F03', 'is_negated' => false],
                ],
            ],
            [
                'code' => 'R04',
                'hypothesis' => 'H04',
                'needs_expert_validation' => false,
                'conditions' => [
                    ['fact' => 'F04', 'is_negated' => false],
                ],
            ],
            [
                'code' => 'R05',
                'hypothesis' => 'H05',
                'needs_expert_validation' => false,
                'conditions' => [
                    ['fact' => 'F05', 'is_negated' => false],
                ],
            ],
            [
                'code' => 'R06',
                'hypothesis' => 'H06',
                'needs_expert_validation' => false,
                'conditions' => [
                    ['fact' => 'F06', 'is_negated' => false],
                ],
            ],
            [
                'code' => 'R07',
                'hypothesis' => 'H07',
                'needs_expert_validation' => false,
                'conditions' => [
                    ['fact' => 'F07', 'is_negated' => false],
                    ['fact' => 'F04', 'is_negated' => true],
                    ['fact' => 'F05', 'is_negated' => true],
                    ['fact' => 'F06', 'is_negated' => true],
                ],
            ],
            [
                'code' => 'R08',
                'hypothesis' => 'H08',
                'needs_expert_validation' => false,
                'conditions' => [
                    ['fact' => 'F05', 'is_negated' => false],
                ],
            ],
            [
                'code' => 'R09',
                'hypothesis' => 'H08',
                'needs_expert_validation' => false,
                'conditions' => [
                    ['fact' => 'F06', 'is_negated' => false],
                ],
            ],
            [
                'code' => 'R10',
                'hypothesis' => 'H12',
                'needs_expert_validation' => false,
                'conditions' => [
                    ['fact' => 'F08', 'is_negated' => false],
                ],
            ],
            [
                'code' => 'R11',
                'hypothesis' => 'H11',
                'needs_expert_validation' => false,
                'conditions' => [
                    ['fact' => 'F11', 'is_negated' => false],
                ],
            ],
            [
                'code' => 'R12',
                'hypothesis' => 'H09',
                'needs_expert_validation' => false,
                'conditions' => [
                    ['fact' => 'F09', 'is_negated' => false],
                ],
            ],
            [
                'code' => 'R13',
                'hypothesis' => 'H10',
                'needs_expert_validation' => false,
                'conditions' => [
                    ['fact' => 'F07', 'is_negated' => false],
                    ['fact' => 'F10', 'is_negated' => false],
                ],
            ],
            [
                'code' => 'R14',
                'hypothesis' => 'H03',
                'needs_expert_validation' => true,
                'conditions' => [
                    ['fact' => 'F01', 'is_negated' => false],
                    ['fact' => 'F03', 'is_negated' => false],
                ],
            ],
        ];

        foreach ($rules as $ruleData) {
            $rule = Rule::updateOrCreate(
                ['code' => $ruleData['code']],
                [
                    'hypothesis_id' => $hypotheses[$ruleData['hypothesis']],
                    'needs_expert_validation' => $ruleData['needs_expert_validation'],
                    'is_active' => true,
                ]
            );

            $rule->conditions()->delete();
            foreach ($ruleData['conditions'] as $cond) {
                RuleCondition::create([
                    'rule_id' => $rule->id,
                    'fact_id' => $facts[$cond['fact']],
                    'is_negated' => $cond['is_negated'],
                ]);
            }
        }
    }
}
