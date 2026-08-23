<?php

namespace App\Models\Fixtures\Levels\Level1;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class ContactFormAntiSpamFixture extends Model
{
    use HasFactory;
    protected $table = 'lab_contact_form_anti_spam';
    protected $guarded = [];
    protected static function newFactory(): \Database\Factories\Levels\Level1\ContactFormAntiSpamFactory { return \Database\Factories\Levels\Level1\ContactFormAntiSpamFactory::new(); }
}
