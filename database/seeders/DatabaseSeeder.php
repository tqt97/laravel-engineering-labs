<?php

namespace Database\Seeders;

use Database\Seeders\Labs\StockReservationRecordSeeder;
use Database\Seeders\Labs\AppointmentRecordSeeder;
use Database\Seeders\Labs\UploadChunkRecordSeeder;
use Database\Seeders\Labs\ImportRowRecordSeeder;
use Database\Seeders\Labs\EmailChangeRecordSeeder;
use Database\Seeders\Labs\LoginSecurityEventRecordSeeder;
use Database\Seeders\Labs\CartRecordSeeder;
use Database\Seeders\Labs\CouponRedemptionRecordSeeder;
use Database\Seeders\Labs\WebhookInboxRecordSeeder;
use Database\Seeders\Labs\EmailDeliveryRecordSeeder;
use Database\Seeders\Labs\LongJobRecordSeeder;
use Database\Seeders\Labs\JobControlRecordSeeder;
use Database\Seeders\Labs\UnreadCounterRecordSeeder;
use Database\Seeders\Labs\IdempotencyRecordSeeder;
use Database\Seeders\Labs\EditableRecordSeeder;
use Database\Seeders\Labs\DownloadAuditRecordSeeder;
use Database\Seeders\Labs\SearchOutboxRecordSeeder;
use Database\Seeders\Labs\ConsistencyTokenRecordSeeder;
use Database\Seeders\Labs\CacheVersionRecordSeeder;
use Database\Seeders\Labs\DeleteBatchRecordSeeder;
use Database\Seeders\Labs\ApprovalDelegationRecordSeeder;
use Database\Seeders\Labs\ReconciliationItemRecordSeeder;
use Database\Seeders\Labs\InventoryTransferRecordSeeder;
use Database\Seeders\Labs\NotificationPreferenceRecordSeeder;
use Database\Seeders\Labs\FailureStockItemRecordSeeder;
use Database\Seeders\Labs\FailureIdempotencyReceiptRecordSeeder;
use Database\Seeders\DomainDepth\Marketplace\MarketplaceOrderRecordSeeder;
use Illuminate\Database\Seeder;

final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            StockReservationRecordSeeder::class,
            AppointmentRecordSeeder::class,
            UploadChunkRecordSeeder::class,
            ImportRowRecordSeeder::class,
            EmailChangeRecordSeeder::class,
            LoginSecurityEventRecordSeeder::class,
            CartRecordSeeder::class,
            CouponRedemptionRecordSeeder::class,
            WebhookInboxRecordSeeder::class,
            EmailDeliveryRecordSeeder::class,
            LongJobRecordSeeder::class,
            JobControlRecordSeeder::class,
            UnreadCounterRecordSeeder::class,
            IdempotencyRecordSeeder::class,
            EditableRecordSeeder::class,
            DownloadAuditRecordSeeder::class,
            SearchOutboxRecordSeeder::class,
            ConsistencyTokenRecordSeeder::class,
            CacheVersionRecordSeeder::class,
            DeleteBatchRecordSeeder::class,
            ApprovalDelegationRecordSeeder::class,
            ReconciliationItemRecordSeeder::class,
            InventoryTransferRecordSeeder::class,
            NotificationPreferenceRecordSeeder::class,
            FailureStockItemRecordSeeder::class,
            FailureIdempotencyReceiptRecordSeeder::class,
            RoadmapLevelSeeder::class,
            DomainCaseSeeder::class,
            MarketplaceOrderRecordSeeder::class,
        ]);
    }
}
