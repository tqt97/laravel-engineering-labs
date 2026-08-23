<?php
declare(strict_types=1);
namespace App\Labs\ImportPipeline;
abstract class AbstractImporter { public function __construct(private Parser $parser, private ImportPipeline $pipeline) {} final public function import(string $content): array { $out=[]; foreach($this->parser->parse($content) as $offset=>$row){ $out[$offset]=$this->pipeline->process($this->normalize($row)); } return $out; } abstract protected function normalize(array $row): array; }
