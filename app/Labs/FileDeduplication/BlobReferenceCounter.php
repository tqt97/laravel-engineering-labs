<?php
namespace App\Labs\FileDeduplication;
final class BlobReferenceCounter { public function hash(string $bytes): string { return hash('sha256',$bytes); } public function afterDetach(int $referenceCount): array { if ($referenceCount < 1) throw new \LogicException('Cannot detach from empty reference set.'); $left=$referenceCount-1; return ['references'=>$left,'delete_blob'=>$left===0]; } }
