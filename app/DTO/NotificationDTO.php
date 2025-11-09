<?php

namespace App\DTO;

readonly class NotificationDTO
{
    public function __construct(
        public string $title,
        public string $body,
        public ?string $deviceId = null,
        public ?array $tokens = null,
        public array $data = [],
    ) {
        // Validate: either deviceId or tokens should be provided
        if (!$deviceId && empty($tokens)) {
            throw new \InvalidArgumentException('Either deviceId or tokens must be provided');
        }
    }

    /**
     * Create for single device.
     */
    public static function forDevice(string $deviceId, string $title, string $body, array $data = []): self
    {
        return new self(
            title: $title,
            body: $body,
            deviceId: $deviceId,
            data: $data,
        );
    }

    /**
     * Create for multiple tokens.
     */
    public static function forTokens(array $tokens, string $title, string $body, array $data = []): self
    {
        return new self(
            title: $title,
            body: $body,
            tokens: $tokens,
            data: $data,
        );
    }

    /**
     * Create for broadcast (all devices).
     */
    public static function forBroadcast(string $title, string $body, array $data = []): self
    {
        return new self(
            title: $title,
            body: $body,
            data: $data,
        );
    }
}

