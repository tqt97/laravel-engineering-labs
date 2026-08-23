<?php
namespace App\Notifications\Contracts;
use App\Notifications\Data\NotificationMessage;
use App\Notifications\Data\SendResult;
interface NotificationChannel { public function send(NotificationMessage $message): SendResult; }
