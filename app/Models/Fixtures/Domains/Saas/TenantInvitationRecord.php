<?php

namespace App\Models\Fixtures\Domains\Saas;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Database\Factories\Domains\Saas\TenantInvitationRecordFactory;
use Illuminate\Database\Eloquent\Model;

final class TenantInvitationRecord extends Model
{
    use HasFactory;
    protected $table = 'lab_domain_tenant_invitation';
    protected $guarded = [];
    protected static function newFactory(): Factory { return TenantInvitationRecordFactory::new(); }
    protected function casts(): array { return ['context' => 'array', 'effective_at' => 'datetime']; }
}
