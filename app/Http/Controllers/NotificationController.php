<?php

namespace App\Http\Controllers;

use App\DTO\DeviceRegistrationDTO;
use App\DTO\NotificationDTO;
use App\Http\Requests\Notification\RegisterTokenRequest;
use App\Http\Requests\Notification\SendNotificationRequest;
use App\Services\NotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function __construct(
        protected NotificationService $notificationService
    ) {}

    /**
     * Register or update a device push token.
     * POST /api/v1/notifications/register-token
     */
    public function registerToken(RegisterTokenRequest $request): JsonResponse
    {
        $dto = DeviceRegistrationDTO::fromArray([
            'deviceId' => $request->deviceId,
            'token' => $request->token,
            'platform' => $request->platform,
            'deviceInfo' => $request->deviceInfo ?? [],
            'userId' => $request->user()->id,
        ]);

        $deviceToken = $this->notificationService->registerDevice($dto);

        return response()->json([
            'message' => 'Device token registered successfully',
            'data' => $deviceToken,
        ], 201);
    }

    /**
     * Remove device token (logout).
     * PATCH /api/v1/notifications/remove-token/{deviceId}
     */
    public function removeToken(string $deviceId): JsonResponse
    {
        $removed = $this->notificationService->removeDevice($deviceId);

        if (!$removed) {
            return response()->json([
                'message' => 'Device token not found',
            ], 404);
        }

        return response()->json([
            'message' => 'Device token removed successfully',
        ], 200);
    }

    /**
     * List my registered devices.
     * GET /api/v1/notifications/devices
     */
    public function listDevices(Request $request): JsonResponse
    {
        $devices = $this->notificationService->getUserDevices($request->user()->id);

        return response()->json([
            'message' => 'Devices retrieved successfully',
            'data' => $devices,
        ], 200);
    }

    /**
     * Send notification to a single device/user.
     * POST /api/v1/notifications/send-notification
     */
    public function sendNotification(SendNotificationRequest $request): JsonResponse
    {
        $dto = NotificationDTO::forDevice(
            deviceId: $request->deviceId,
            title: $request->title,
            body: $request->body,
            data: $request->data ?? []
        );

        $this->notificationService->send($dto);

        return response()->json([
            'message' => 'Notification sent successfully',
        ], 200);
    }

    /**
     * Send broadcast notification to all.
     * POST /api/v1/notifications/send-notification-all
     */
    public function sendNotificationAll(SendNotificationRequest $request): JsonResponse
    {
        $dto = NotificationDTO::forBroadcast(
            title: $request->title,
            body: $request->body,
            data: $request->data ?? []
        );

        $this->notificationService->send($dto);

        return response()->json([
            'message' => 'Broadcast notification sent successfully',
        ], 200);
    }
}

