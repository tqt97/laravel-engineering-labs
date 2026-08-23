<?php

namespace App\Models\Fixtures\Levels\Level2;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class PerTenantInvoiceNumberFixture extends Model
{
    use HasFactory;
    protected $table = 'lab_per_tenant_invoice_number';
    protected $guarded = [];
    protected static function newFactory(): \Database\Factories\Levels\Level2\PerTenantInvoiceNumberFactory { return \Database\Factories\Levels\Level2\PerTenantInvoiceNumberFactory::new(); }
}
