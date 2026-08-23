<?php

namespace App\Labs\DomainDepth;

use App\Labs\Contracts\ExecutableLab;
use App\Labs\Support\LabEvidence;

abstract class AbstractDomainJourneyLab implements ExecutableLab
{
    protected string $key;
    protected string $title;
    protected string $summary;
    /** @var list<string> */
    protected array $stages = [];
    protected string $invariant;

    public function key(): string { return $this->key; }
    public function title(): string { return $this->title; }
    public function category(): string { return 'Domain Depth'; }
    public function summary(): string { return $this->summary; }
    public function problem(): string { return 'Nhiều capability đúng riêng lẻ vẫn có thể sai khi ghép thành một product journey.'; }
    public function invariant(): string { return $this->invariant; }

    public function controls(): array
    {
        return [
            ['name' => 'failure', 'label' => 'Failure injection', 'type' => 'select', 'options' => [
                'none' => 'Happy path', 'duplicate' => 'Duplicate delivery', 'timeout' => 'Timeout sau commit',
                'out_of_order' => 'Out-of-order event', 'concurrent' => 'Concurrent command',
            ]],
        ];
    }

    public function run(array $input): array
    {
        $failure = (string) ($input['failure'] ?? 'none');
        $evidence = [];
        foreach ($this->stages as $i => $stage) {
            $status = 'success';
            $message = 'Capability hoàn tất và phát evidence/canonical result.';
            if ($failure !== 'none' && $i === 1) {
                $status = 'warning';
                $message = match ($failure) {
                    'duplicate' => 'Duplicate được nhận diện; downstream phải dedupe bằng business identity.',
                    'timeout' => 'Timeout sau commit: retry phải đọc canonical state thay vì lặp side effect.',
                    'out_of_order' => 'Event lệch thứ tự: projection giữ version/gap evidence trước khi apply.',
                    'concurrent' => 'Hai command cạnh tranh: constraint/version/atomic mutation quyết định winner.',
                    default => $message,
                };
            }
            $evidence[] = LabEvidence::row('stage-'.($i + 1), $status, $stage.' — '.$message, [
                'correlation_id' => 'domain-depth-demo', 'stage' => $i + 1, 'failure' => $failure,
            ]);
        }
        $evidence[] = LabEvidence::row('invariant', 'info', $this->invariant);

        return LabEvidence::result($failure === 'none' ? 'safe' : 'observed', [
            'journey_stages' => count($this->stages), 'failure' => $failure,
        ], $evidence, ['failure' => $failure, 'stages' => $this->stages]);
    }

    public function reset(): array
    {
        return LabEvidence::result('reset', ['journey_stages' => count($this->stages)], [
            LabEvidence::row('reset', 'success', 'Đã reset evidence mô phỏng; domain state thật phải có reset fixture riêng.'),
        ]);
    }
}
