<?php
namespace App\Notifications\Enums;
enum NotificationStatus: string { case PENDING='pending'; case PROCESSING='processing'; case SUCCESS='success'; case PARTIAL_SUCCESS='partial_success'; case FAILED='failed'; }
