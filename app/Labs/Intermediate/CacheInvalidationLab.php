<?php

namespace App\Labs\Intermediate;

use App\Labs\Support\AbstractIntermediateLab;
use App\Labs\Support\LabEvidence;

final class CacheInvalidationLab extends AbstractIntermediateLab
{
    protected string $key = 'cache-invalidation';
    protected string $title = 'Cache invalidation theo dependency';
    protected string $category = 'Caching';
    protected string $summary = 'Product update nhưng listing cache vẫn stale.';
    protected string $problem = 'Product update nhưng listing cache vẫn stale.';
    protected string $invariant = 'Cache key/version của dependent view phải thay khi dependency thay đổi.';

    public function controls(): array
    {
        return [
            ['name' => 'entity_version', 'label' => 'Entity Version', 'type' => 'number', 'value' => '9'],
            ['name' => 'cache_version', 'label' => 'Cache Version', 'type' => 'number', 'value' => '8'],
            ['name' => 'strategy', 'label' => 'Strategy', 'type' => 'select', 'options' => ['ttl' => 'TTL only', 'versioned' => 'Version key']]
        ];
    }

    public function run(array $input): array
    {
        $entity=$this->int($input,'entity_version',9,0,999);$cache=$this->int($input,'cache_version',8,0,999);$strategy=$this->str($input,'strategy','versioned');$stale=$entity!==$cache;$after=$strategy==='versioned'?$entity:$cache;$ev=[LabEvidence::row('detect',$stale?'warning':'success','Compare dependency version.',['entity'=>$entity,'cache'=>$cache]),LabEvidence::row('strategy',$strategy==='versioned'?'success':'warning',$strategy==='versioned'?'Versioned key chuyển reader sang cache generation mới.':'TTL-only chấp nhận stale window.',['after'=>$after])];return LabEvidence::result($after===$entity?'fresh':'stale',['before'=>$cache,'entity'=>$entity,'after'=>$after],$ev);
    }
}
