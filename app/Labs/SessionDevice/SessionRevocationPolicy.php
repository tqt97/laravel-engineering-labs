<?php
namespace App\Labs\SessionDevice;
final class SessionRevocationPolicy { public function shouldRevoke(string $candidate,string $target,?string $keepCurrent=null): bool { if ($keepCurrent!==null && $candidate===$keepCurrent) return false; return $target==='*' || hash_equals($candidate,$target); } }
