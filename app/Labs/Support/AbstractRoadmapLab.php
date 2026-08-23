<?php

namespace App\Labs\Support;

abstract class AbstractRoadmapLab extends AbstractIntermediateLab
{
    protected string $level = 'Level 1';
    protected string $failure = '';
    protected string $safeMechanism = '';

    public function controls(): array
    {
        return [
            ['name' => 'mode', 'label' => 'Mode', 'type' => 'select', 'options' => ['baseline' => 'Baseline dễ lỗi', 'safe' => 'Invariant-safe']],
            ['name' => 'load', 'label' => 'Tải mô phỏng', 'type' => 'number', 'value' => '10', 'min' => 1, 'max' => 1000],
        ];
    }

    public function run(array $input): array
    {
        $mode = $this->str($input, 'mode', 'baseline');
        $load = $this->int($input, 'load', 10, 1, 1000);
        $safe = $mode === 'safe';
        $risk = $safe ? max(0, intdiv($load, 25)) : min(100, 20 + intdiv($load, 2));

        return LabEvidence::result($safe ? 'safe' : 'risk', [
            'level' => $this->level,
            'mode' => $mode,
            'load' => $load,
            'risk_score' => $risk,
        ], [
            LabEvidence::row('problem', 'info', $this->problem),
            LabEvidence::row('failure', $safe ? 'resolved' : 'warning', $safe ? $this->safeMechanism : $this->failure),
            LabEvidence::row('invariant', $safe ? 'success' : 'risk', $this->invariant),
        ], [
            'mode' => $mode,
            'load' => $load,
            'mechanism' => $safe ? $this->safeMechanism : 'baseline',
        ]);
    }
}
