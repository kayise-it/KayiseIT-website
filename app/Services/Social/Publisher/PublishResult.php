<?php

namespace App\Services\Social\Publisher;

class PublishResult
{
    private function __construct(
        public readonly bool $success,
        public readonly ?string $platformPostId,
        public readonly ?string $error
    ) {
    }

    public static function ok(?string $platformPostId): self
    {
        return new self(true, $platformPostId, null);
    }

    public static function fail(string $error): self
    {
        return new self(false, null, $error);
    }
}
