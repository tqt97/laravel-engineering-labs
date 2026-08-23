<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Database\Seeders\Levels\Level1\HoSoPlusAvatarSeeder;
use Database\Seeders\Levels\Level1\SoIaChiSeeder;
use Database\Seeders\Levels\Level1\WishlistSeeder;
use Database\Seeders\Levels\Level1\RecentlyViewedSeeder;
use Database\Seeders\Levels\Level1\ContactFormAntiSpamSeeder;
use Database\Seeders\Levels\Level1\DraftPublishBaiVietSeeder;
use Database\Seeders\Levels\Level1\TaggingBaiVietSeeder;
use Database\Seeders\Levels\Level1\CategoryTreeSeeder;
use Database\Seeders\Levels\Level1\MaintenanceBannerSeeder;
use Database\Seeders\Levels\Level1\DownloadOneTimeTokenSeeder;
use Database\Seeders\Levels\Level1\ReferralCodeSeeder;
use Database\Seeders\Levels\Level2\GuestCartUserCartSeeder;
use Database\Seeders\Levels\Level2\AbandonedCartReminderSeeder;
use Database\Seeders\Levels\Level2\OrderCancellationWindowSeeder;
use Database\Seeders\Levels\Level2\ReturnRefundWorkflowSeeder;
use Database\Seeders\Levels\Level2\GiftCardBalanceSeeder;
use Database\Seeders\Levels\Level2\StoreCreditSeeder;
use Database\Seeders\Levels\Level2\LoyaltyPointsSeeder;
use Database\Seeders\Levels\Level2\FlashSaleStockSeeder;
use Database\Seeders\Levels\Level2\EventSeatReservationSeeder;
use Database\Seeders\Levels\Level2\WarehouseAllocationSeeder;
use Database\Seeders\Levels\Level2\SplitShipmentSeeder;
use Database\Seeders\Levels\Level2\CreditNoteSeeder;
use Database\Seeders\Levels\Level2\RefundIdempotencySeeder;
use Database\Seeders\Levels\Level2\ImageProcessingJobsSeeder;
use Database\Seeders\Levels\Level2\VirusScanQuarantineSeeder;
use Database\Seeders\Levels\Level2\ExportJobPlusSignedLinkSeeder;
use Database\Seeders\Levels\Level2\MagicLinkLoginSeeder;
use Database\Seeders\Levels\Level2\TotpMfaSeeder;
use Database\Seeders\Levels\Level2\RecoveryCodesSeeder;
use Database\Seeders\Levels\Level2\ApiTokenScopesSeeder;
use Database\Seeders\Levels\Level2\ApiKeyRotationSeeder;
use Database\Seeders\Levels\Level2\CommentModerationSeeder;
use Database\Seeders\Levels\Level2\MentionNotificationsSeeder;
use Database\Seeders\Levels\Level2\ScheduledPublishSeeder;
use Database\Seeders\Levels\Level2\QueuePrioritySeeder;
use Database\Seeders\Levels\Level2\ScheduledJobDedupeSeeder;
use Database\Seeders\Levels\Level2\PerTenantInvoiceNumberSeeder;
use Database\Seeders\Levels\Level2\SecretPiiEncryptionSeeder;
use Database\Seeders\Levels\Level3\DeadlockReproductionSeeder;
use Database\Seeders\Levels\Level3\LockTimeoutSeeder;
use Database\Seeders\Levels\Level3\SkipLockedWorkerSeeder;
use Database\Seeders\Levels\Level3\PoisonQueueMessageSeeder;
use Database\Seeders\Levels\Level3\WebhookKeyRotationSeeder;
use Database\Seeders\Levels\Level3\EventSchemaVersioningSeeder;
use Database\Seeders\Levels\Level3\OutboxCleanupSeeder;
use Database\Seeders\Levels\Level3\SagaTimeoutSeeder;
use Database\Seeders\Levels\Level3\CompensationFailureSeeder;
use Database\Seeders\Levels\Level3\TamperEvidentAuditSeeder;
use Database\Seeders\Levels\Level3\GdprEraseVsLegalHoldSeeder;
use Database\Seeders\Levels\Level3\MultiTenantNoisyNeighborSeeder;
use Database\Seeders\Levels\Level3\LeasePlusFencingTokenSeeder;
use Database\Seeders\Levels\Level3\MultipartObjectUploadSeeder;
use Database\Seeders\Levels\Level3\CdnSignedUrlRotationSeeder;
use Database\Seeders\Levels\Level4\CrossModuleTransactionSeeder;
use Database\Seeders\Levels\Level4\CqrsReadModelSeeder;
use Database\Seeders\Levels\Level4\SearchProjectionSeeder;
use Database\Seeders\Levels\Level4\EventDrivenReservationSeeder;
use Database\Seeders\Levels\Level4\WorkflowProcessManagerSeeder;
use Database\Seeders\Levels\Level4\ZeroDowntimeIndexSeeder;
use Database\Seeders\Levels\Level4\SecretRotationPlatformSeeder;
use Database\Seeders\Levels\Level4\DataPartitioningSeeder;
use Database\Seeders\Levels\Level4\TenantShardingSeeder;
use Database\Seeders\Levels\Level4\Uuidv7SnowflakeIdsSeeder;

final class RoadmapLevelSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            HoSoPlusAvatarSeeder::class,
            SoIaChiSeeder::class,
            WishlistSeeder::class,
            RecentlyViewedSeeder::class,
            ContactFormAntiSpamSeeder::class,
            DraftPublishBaiVietSeeder::class,
            TaggingBaiVietSeeder::class,
            CategoryTreeSeeder::class,
            MaintenanceBannerSeeder::class,
            DownloadOneTimeTokenSeeder::class,
            ReferralCodeSeeder::class,
            GuestCartUserCartSeeder::class,
            AbandonedCartReminderSeeder::class,
            OrderCancellationWindowSeeder::class,
            ReturnRefundWorkflowSeeder::class,
            GiftCardBalanceSeeder::class,
            StoreCreditSeeder::class,
            LoyaltyPointsSeeder::class,
            FlashSaleStockSeeder::class,
            EventSeatReservationSeeder::class,
            WarehouseAllocationSeeder::class,
            SplitShipmentSeeder::class,
            CreditNoteSeeder::class,
            RefundIdempotencySeeder::class,
            ImageProcessingJobsSeeder::class,
            VirusScanQuarantineSeeder::class,
            ExportJobPlusSignedLinkSeeder::class,
            MagicLinkLoginSeeder::class,
            TotpMfaSeeder::class,
            RecoveryCodesSeeder::class,
            ApiTokenScopesSeeder::class,
            ApiKeyRotationSeeder::class,
            CommentModerationSeeder::class,
            MentionNotificationsSeeder::class,
            ScheduledPublishSeeder::class,
            QueuePrioritySeeder::class,
            ScheduledJobDedupeSeeder::class,
            PerTenantInvoiceNumberSeeder::class,
            SecretPiiEncryptionSeeder::class,
            DeadlockReproductionSeeder::class,
            LockTimeoutSeeder::class,
            SkipLockedWorkerSeeder::class,
            PoisonQueueMessageSeeder::class,
            WebhookKeyRotationSeeder::class,
            EventSchemaVersioningSeeder::class,
            OutboxCleanupSeeder::class,
            SagaTimeoutSeeder::class,
            CompensationFailureSeeder::class,
            TamperEvidentAuditSeeder::class,
            GdprEraseVsLegalHoldSeeder::class,
            MultiTenantNoisyNeighborSeeder::class,
            LeasePlusFencingTokenSeeder::class,
            MultipartObjectUploadSeeder::class,
            CdnSignedUrlRotationSeeder::class,
            CrossModuleTransactionSeeder::class,
            CqrsReadModelSeeder::class,
            SearchProjectionSeeder::class,
            EventDrivenReservationSeeder::class,
            WorkflowProcessManagerSeeder::class,
            ZeroDowntimeIndexSeeder::class,
            SecretRotationPlatformSeeder::class,
            DataPartitioningSeeder::class,
            TenantShardingSeeder::class,
            Uuidv7SnowflakeIdsSeeder::class,
        ]);
    }
}
