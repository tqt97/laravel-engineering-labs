<?php
namespace App\Labs\DocumentAccess;
final readonly class AccessContext { public function __construct(public int $userId,public int $ownerId,public bool $teamMember,public string $classification) {} }
final readonly class AccessDecision { public function __construct(public bool $allowed,public string $reason) {} }
interface AccessRule { public function decide(AccessContext $c): ?AccessDecision; }
final class RestrictedClassificationRule implements AccessRule { public function decide(AccessContext $c): ?AccessDecision { return $c->classification==='restricted' && $c->userId!==$c->ownerId ? new AccessDecision(false,'restricted_owner_only') : null; } }
final class OwnerOrTeamRule implements AccessRule { public function decide(AccessContext $c): ?AccessDecision { return ($c->userId===$c->ownerId||$c->teamMember) ? new AccessDecision(true,'owner_or_team') : new AccessDecision(false,'not_authorized'); } }
final class DocumentAccessPolicy { public function __construct(private array $rules) {} public function decide(AccessContext $c): AccessDecision { foreach($this->rules as $r){$d=$r->decide($c);if($d) return $d;} return new AccessDecision(false,'default_deny'); } }
