<?php

namespace App\Support;

use App\Enums\ToastType;

readonly class FlashMessage
{
    public function __construct(
        public ToastType $type,
        public string $message,
        public int $durationMs = 4000,
    ){}

    public function toSessionArray(): array
    {
        return [
            'type' => $this->type->value,
            'message' => $this->message,
            'durationMs' => $this->durationMs,
        ];
    }
}