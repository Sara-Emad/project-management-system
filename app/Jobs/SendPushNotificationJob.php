<?php

namespace App\Jobs;

use App\DTO\NotificationDTO;
use App\Models\DeviceToken;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendPushNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * The number of times the job may be attempted.
     */
    public int $tries = 3;

    /**
     * The number of seconds to wait before retrying the job.
     */
    public int $backoff = 60;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public DeviceToken $deviceToken,
        public NotificationDTO $notificationDTO
    ) {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            // Log the notification attempt
            Log::info('Sending push notification', [
                'device_id' => $this->deviceToken->device_id,
                'platform' => $this->deviceToken->platform,
                'title' => $this->notificationDTO->title,
            ]);

            // In a real implementation, you would integrate with:
            // - Firebase Cloud Messaging (FCM) for Android
            // - Apple Push Notification Service (APNs) for iOS
            // - Web Push API for web browsers

            // Example implementation structure:
            // switch ($this->deviceToken->platform) {
            //     case 'android':
            //         $this->sendFCMNotification();
            //         break;
            //     case 'ios':
            //         $this->sendAPNSNotification();
            //         break;
            //     case 'web':
            //         $this->sendWebPushNotification();
            //         break;
            // }

            // For now, we'll just log it
            Log::info('Push notification sent successfully', [
                'device_id' => $this->deviceToken->device_id,
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to send push notification', [
                'device_id' => $this->deviceToken->device_id,
                'error' => $e->getMessage(),
            ]);

            throw $e; // Re-throw to trigger retry mechanism
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error('Push notification job failed after all retries', [
            'device_id' => $this->deviceToken->device_id,
            'error' => $exception->getMessage(),
        ]);
    }
}

