<?php
namespace App\Notifications\Enums;
enum DeliveryStatus: string { case PENDING='pending'; case PROCESSING='processing'; case SENT='sent'; case RETRYING='retrying'; case FAILED='failed'; }
