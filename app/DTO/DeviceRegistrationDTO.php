<?php

namespace App\DTO;

readonly class DeviceRegistrationDTO
{
    public function __construct(
        public string $deviceId,
        public string $token,
        public string $platform, // 'android', 'ios', 'web'
        public ?int $userId = null,
        public ?string $model = null,
        public ?string $brand = null,
        public ?string $version = null,
    ) {}

    /**
     * Create from array.
     */
    public static function fromArray(array $data): self
    {
        return new self(
            deviceId: $data['deviceId'],
            token: $data['token'],
            platform: $data['deviceInfo']['platform'] ?? $data['platform'] ?? 'web',
            userId: $data['userId'] ?? $data['user_id'] ?? null,
            model: $data['deviceInfo']['model'] ?? $data['model'] ?? null,
            brand: $data['deviceInfo']['brand'] ?? $data['brand'] ?? null,
            version: $data['deviceInfo']['version'] ?? $data['version'] ?? null,
        );
    }

    /**
     * Convert to array for database.
     */
    public function toArray(): array
    {
        return [
            'device_id' => $this->deviceId,
            'token' => $this->token,
            'user_id' => $this->userId,
            'platform' => $this->platform,
            'model' => $this->model,
            'brand' => $this->brand,
            'version' => $this->version,
            'registered_at' => now(),
        ];
    }
}

