<?php
namespace App\Labs\UniqueSlug;
final class SlugCandidates { public function candidates(string $base,int $limit=5): array { $result=[$base]; for($i=2;$i<=$limit;$i++) $result[]=$base.'-'.$i; return $result; } }
