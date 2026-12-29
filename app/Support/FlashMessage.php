<?php

namespace App\Support;

use App\Enums\ToastType;

readonly class FlashMessage
{
    public function __construct(
        public Toastatype $type,
        public string $message,
        public int $durationMs = 4000,
    ){}

    public function toSessiononArray(): array
    {
        return [
            'type' => $this->type->value,
            'message' => $this->message,
            'durationMs' => $this->durationMs,
        ];
    }
}