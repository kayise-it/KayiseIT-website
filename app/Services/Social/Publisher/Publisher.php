<?php

namespace App\Services\Social\Publisher;

interface Publisher
{
    /**
     * @param array<string, mixed> $account
     * @param array<string, mixed> $post
     */
    public function publish(array $account, array $post): PublishResult;

    /**
     * @param array<string, mixed> $account
     */
    public function delete(array $account, string $platformPostId): PublishResult;
}
