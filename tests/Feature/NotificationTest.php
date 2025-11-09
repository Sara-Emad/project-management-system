<?php

namespace Tests\Feature;

use App\Models\DeviceToken;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test user can register device token.
     */
    public function test_user_can_register_device_token(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/v1/notifications/register-token', [
                'deviceId' => 'test-device-123',
                'token' => 'test-push-token-123',
                'platform' => 'android',
                'deviceInfo' => [
                    'model' => 'Samsung Galaxy',
                    'brand' => 'Samsung',
                    'version' => '13.0',
                ],
            ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'message',
                'data' => [
                    'id',
                    'device_id',
                    'platform',
                ],
            ]);

        $this->assertDatabaseHas('device_tokens', [
            'device_id' => 'test-device-123',
            'user_id' => $user->id,
            'platform' => 'android',
        ]);
    }

    /**
     * Test user can list their devices.
     */
    public function test_user_can_list_their_devices(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        DeviceToken::factory()->count(3)->create(['user_id' => $user->id]);

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/v1/notifications/devices');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'message',
                'data' => [
                    '*' => [
                        'id',
                        'device_id',
                        'platform',
                    ],
                ],
            ]);
    }

    /**
     * Test user can remove device token.
     */
    public function test_user_can_remove_device_token(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        $deviceToken = DeviceToken::factory()->create([
            'device_id' => 'test-device-123',
            'user_id' => $user->id,
        ]);

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->patchJson('/api/v1/notifications/remove-token/test-device-123');

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'Device token removed successfully',
            ]);

        $this->assertDatabaseMissing('device_tokens', [
            'device_id' => 'test-device-123',
        ]);
    }

    /**
     * Test user can send notification to device.
     */
    public function test_user_can_send_notification_to_device(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        $deviceToken = DeviceToken::factory()->create([
            'device_id' => 'test-device-123',
        ]);

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/v1/notifications/send-notification', [
                'deviceId' => 'test-device-123',
                'title' => 'Test Notification',
                'body' => 'This is a test notification',
            ]);

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'Notification sent successfully',
            ]);
    }

    /**
     * Test user can send broadcast notification.
     */
    public function test_user_can_send_broadcast_notification(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/v1/notifications/send-notification-all', [
                'title' => 'Broadcast Notification',
                'body' => 'This is a broadcast notification',
            ]);

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'Broadcast notification sent successfully',
            ]);
    }
}

