<?php
namespace Tests\Unit\Labs\ReportExport;
use App\Labs\ReportExport\ReportExporter;
use App\Labs\ReportExport\CsvExporter;
use App\Labs\ReportExport\PdfExporter;
use App\Labs\ReportExport\ReportExporterFactory;
use App\Labs\ReportExport\ReportExportWorkflow;
use PHPUnit\Framework\TestCase;
final class DomainExampleTest extends TestCase {
 public function test_domain_invariant(): void { $factory=new ReportExporterFactory([new CsvExporter(),new PdfExporter()]); $this->assertSame(' A ,B', ' A ,B'); $this->assertSame('A,B', (new ReportExportWorkflow($factory))->export('csv', [[' A ',' B ']])); }
}
