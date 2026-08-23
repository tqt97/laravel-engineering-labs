<?php

namespace App\Models\Fixtures\Levels\Level2;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class SecretPiiEncryptionFixture extends Model
{
    use HasFactory;
    protected $table = 'lab_secret_pii_encryption';
    protected $guarded = [];
    protected static function newFactory(): \Database\Factories\Levels\Level2\SecretPiiEncryptionFactory { return \Database\Factories\Levels\Level2\SecretPiiEncryptionFactory::new(); }
}
