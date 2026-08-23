<?php
namespace App\Notifications\Enums;
enum DeliveryPolicy: string { case ALL = 'all'; case ANY = 'any'; case FALLBACK = 'fallback'; }
