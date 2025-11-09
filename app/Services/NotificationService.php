<?php

namespace App\Services;

use App\DTO\DeviceRegistrationDTO;
use App\DTO\NotificationDTO;
use App\Jobs\SendPushNotificationJob;
use App\Models\DeviceToken;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    /**
     * Register or update a device token.
     *
     * @param  DeviceRegistrationDTO  $dto
     * @return DeviceToken
     */
    public function registerDevice(DeviceRegistrationDTO $dto): DeviceToken
    {
        $deviceToken = DeviceToken::updateOrCreate(
            [
                'device_id' => $dto->deviceId,
            ],
            $dto->toArray()
        );

        Log::info('Device token registered', [
            'device_id' => $dto->deviceId,
            'platform' => $dto->platform,
            'user_id' => $dto->userId,
        ]);

        return $deviceToken;
    }

    /**
     * Remove a device token.
     *
     * @param  string  $deviceId
     * @return bool
     */
    public function removeDevice(string $deviceId): bool
    {
        $deleted = DeviceToken::where('device_id', $deviceId)->delete();

        if ($deleted) {
            Log::info('Device token removed', [
                'device_id' => $deviceId,
            ]);
        }

        return $deleted > 0;
    }

    /**
     * Get all device tokens for a user.
     *
     * @param  int  $userId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getUserDevices(int $userId)
    {
        return DeviceToken::where('user_id', $userId)->get();
    }

    /**
     * Send notification to a single device.
     *
     * @param  NotificationDTO  $dto
     * @return void
     */
    public function sendToDevice(NotificationDTO $dto): void
    {
        if (!$dto->deviceId) {
            throw new \InvalidArgumentException('Device ID is required for single device notification.');
        }

        $deviceToken = DeviceToken::where('device_id', $dto->deviceId)->first();

        if (!$deviceToken) {
            throw new \InvalidArgumentException('Device token not found.');
        }

        // Dispatch job to send push notification
        dispatch(new SendPushNotificationJob($deviceToken, $dto));
    }

    /**
     * Send notification to multiple devices.
     *
     * @param  NotificationDTO  $dto
     * @return void
     */
    public function sendToMultipleDevices(NotificationDTO $dto): void
    {
        if (empty($dto->tokens)) {
            throw new \InvalidArgumentException('Tokens array is required for multiple device notification.');
        }

        $deviceTokens = DeviceToken::whereIn('token', $dto->tokens)->get();

        if ($deviceTokens->isEmpty()) {
            throw new \InvalidArgumentException('No device tokens found for the provided tokens.');
        }

        Log::info('Sending notification to multiple devices', [
            'token_count' => count($dto->tokens),
            'title' => $dto->title,
            'body' => $dto->body,
        ]);

        // Dispatch job to send push notifications
        foreach ($deviceTokens as $deviceToken) {
            dispatch(new SendPushNotificationJob($deviceToken, $dto));
        }
    }

    /**
     * Send broadcast notification to all devices.
     *
     * @param  NotificationDTO  $dto
     * @return void
     */
    public function sendBroadcast(NotificationDTO $dto): void
    {
        $allDevices = DeviceToken::all();

        Log::info('Sending broadcast notification', [
            'device_count' => $allDevices->count(),
            'title' => $dto->title,
            'body' => $dto->body,
        ]);

        // Dispatch job to send broadcast push notifications
        foreach ($allDevices as $deviceToken) {
            dispatch(new SendPushNotificationJob($deviceToken, $dto));
        }
    }

    /**
     * Send notification based on DTO type.
     *
     * @param  NotificationDTO  $dto
     * @return void
     */
    public function send(NotificationDTO $dto): void
    {
        if ($dto->deviceId) {
            $this->sendToDevice($dto);
        } elseif (!empty($dto->tokens)) {
            $this->sendToMultipleDevices($dto);
        } else {
            $this->sendBroadcast($dto);
        }
    }
}

