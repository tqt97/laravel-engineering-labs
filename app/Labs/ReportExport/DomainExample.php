<?php
namespace App\Labs\ReportExport;
interface ReportExporter { public function format(): string; public function render(array $rows): string; }
final class CsvExporter implements ReportExporter { public function format(): string { return 'csv'; } public function render(array $rows): string { return implode("\n", array_map(fn(array $r) => implode(',', $r), $rows)); } }
final class PdfExporter implements ReportExporter { public function format(): string { return 'pdf'; } public function render(array $rows): string { return 'PDF:' . json_encode($rows, JSON_THROW_ON_ERROR); } }
final class ReportExporterFactory { public function __construct(private array $exporters) {} public function make(string $format): ReportExporter { foreach ($this->exporters as $e) if ($e->format()===$format) return $e; throw new \InvalidArgumentException('Unsupported format'); } }
final class ReportExportWorkflow { public function __construct(private ReportExporterFactory $factory) {} public function export(string $format,array $rows): string { $normalized=array_map(fn($r)=>array_map(fn($v)=>trim((string)$v),$r),$rows); return $this->factory->make($format)->render($normalized); } }
