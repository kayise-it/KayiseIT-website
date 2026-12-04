<?php

namespace App\MediaDownsizer;

class ImageDownsizeResult
{
    public function __construct(
        public readonly string $path,
        public readonly string $filename,
        public readonly string $format,
        public readonly string $mime,
        public readonly int $originalBytes,
        public readonly int $newBytes,
        public readonly ?int $originalWidth,
        public readonly ?int $originalHeight,
        public readonly ?int $newWidth,
        public readonly ?int $newHeight,
        public readonly bool $resized,
        public readonly bool $unchanged = false,
    ) {
    }

    public function savingsPercent(): float
    {
        if ($this->originalBytes <= 0) {
            return 0.0;
        }

        return round((1 - $this->newBytes / $this->originalBytes) * 100, 1);
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'filename' => $this->filename,
            'format' => $this->format,
            'mime' => $this->mime,
            'original_bytes' => $this->originalBytes,
            'new_bytes' => $this->newBytes,
            'original_width' => $this->originalWidth,
            'original_height' => $this->originalHeight,
            'new_width' => $this->newWidth,
            'new_height' => $this->newHeight,
            'resized' => $this->resized,
            'unchanged' => $this->unchanged,
            'savings_percent' => $this->savingsPercent(),
        ];
    }
}
